<?php

namespace App\Jobs;

use App\Models\Article;
use App\Models\ImportHistory;
use App\Models\Prediction;
use App\Models\Stock;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessCsvImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 7200;
    public int $tries   = 1;

    private const FLASK_BATCH_SIZE = 500;
    private const DB_BATCH_SIZE    = 200;

    public function __construct(
        private readonly int    $historyId,
        private readonly string $storagePath,
        private readonly string $delimiter,
        private readonly int    $codeColumnIndex,
        private readonly ?string $forceWarehouse = null
    ) {}

    public function handle(): void
    {
        $history = ImportHistory::findOrFail($this->historyId);
        $history->update(['status' => 'processing']);

        $tmpPath = Storage::path($this->storagePath);

        if (!file_exists($tmpPath)) {
            $history->update([
                'status'        => 'failed',
                'error_message' => 'Fichier CSV introuvable sur le serveur.',
            ]);
            return;
        }

        try {
            // ══════════════════════════════════════════════════════════
            // PHASE 1 — Lire le CSV et créer/mettre à jour les stocks
            // ══════════════════════════════════════════════════════════
            $handle  = fopen($tmpPath, 'r');
            $rawHeaders = fgetcsv($handle, 0, $this->delimiter);
            $rawHeaders = array_map(function($val) {
                return mb_convert_encoding((string)$val, 'UTF-8', 'ISO-8859-1, Windows-1252, UTF-8');
            }, $rawHeaders ?? []);
            $headers    = array_map(fn($h) => mb_strtolower(trim($h)), $rawHeaders);

            // Mapping des colonnes CSV → champs Stock
            $colMap = $this->buildColumnMap($headers);
            Log::info("Job #{$this->historyId} — Headers du fichier : " . json_encode($headers));
            Log::info("Job #{$this->historyId} — Mapping colonnes: " . json_encode($colMap));

            // Auto-detect Code Article column if possible
            $codeIndex = $this->codeColumnIndex;
            $codeAliases = ['itemno', '2nd item number', 'item number', 'item_number', 'code article', 'article_code', 'article', 'code', 'item', 'short item no', '3rd item number', 'numero article', 'num article'];
            foreach ($codeAliases as $alias) {
                $idx = array_search($alias, $headers);
                if ($idx !== false) {
                    $codeIndex = $idx;
                    break;
                }
            }
            Log::info("Job #{$this->historyId} — Index Code Article détecté : " . $codeIndex);

            $rows = [];
            while (($row = fgetcsv($handle, 0, $this->delimiter)) !== false) {
                $row = array_map(function($val) {
                    return mb_convert_encoding((string)$val, 'UTF-8', 'ISO-8859-1, Windows-1252, UTF-8');
                }, $row);
                
                $code = trim($row[$codeIndex] ?? '');
                if ($code === '' || $code === '0' || strtolower($code) === 'n/a') {
                    continue;
                }
                $rows[$code] = $row; // déduplique par code
            }
            fclose($handle);
            Storage::delete($this->storagePath);

            $articleCodes = array_keys($rows);
            $total        = count($articleCodes);

            if ($total === 0) {
                $history->update(['status' => 'failed', 'error_message' => 'Aucun code article valide trouvé dans le CSV.']);
                return;
            }

            $history->update(['total_rows' => $total, 'processed_rows' => 0, 'progress_percent' => 0]);
            Log::info("Job #{$this->historyId}: {$total} codes uniques — Phase 1 : création stocks.");

            // Insertion en base par lots (upsert pour éviter doublons)
            $stockBatch = [];
            $now        = now()->toDateTimeString();

            foreach ($rows as $code => $row) {
                $stockBatch[] = $this->buildStockRecord($code, $row, $colMap, $headers, $now);

                if (count($stockBatch) >= self::DB_BATCH_SIZE) {
                    Stock::upsert($stockBatch, ['article_code', 'warehouse'], $this->stockUpdateColumns());
                    $stockBatch = [];
                }
            }
            if (!empty($stockBatch)) {
                Stock::upsert($stockBatch, ['article_code', 'warehouse'], $this->stockUpdateColumns());
            }

            Log::info("Job #{$this->historyId}: Phase 1 terminée — {$total} stocks insérés/mis à jour.");

            // ══════════════════════════════════════════════════════════
            // PHASE 2 — Envoi à Flask par lots pour les prédictions IA
            // ══════════════════════════════════════════════════════════
            $chunks         = array_chunk($articleCodes, self::FLASK_BATCH_SIZE);
            $allPredictions = [];
            $allErrors      = [];
            $processed      = 0;

            foreach ($chunks as $chunkIdx => $chunk) {
                // Check if user cancelled the job
                if (\App\Models\ImportHistory::where('id', $this->historyId)->value('status') === 'cancelled') {
                    Log::info("Job #{$this->historyId} a été annulé par l'utilisateur.");
                    return;
                }

                try {
                    $response = Http::timeout(120)
                        ->acceptJson()
                        ->post('http://127.0.0.1:5000/api/prediction/batch-predict', [
                            'articles' => $chunk,
                        ]);

                    if ($response->successful()) {
                        $json           = $response->json();
                        $predictions    = $json['data']['predictions'] ?? [];
                        $errors         = $json['data']['errors']      ?? [];
                        $allPredictions = array_merge($allPredictions, $predictions);
                        $allErrors      = array_merge($allErrors, $errors);

                        $this->updateStocksWithPredictions($predictions);
                    } else {
                        Log::warning("Job #{$this->historyId} — Lot {$chunkIdx} HTTP {$response->status()}: " . substr($response->body(), 0, 200));
                        $allErrors[] = ['article_code' => "Lot {$chunkIdx}", 'error' => "HTTP {$response->status()}"];
                    }
                } catch (\Exception $e) {
                    Log::warning("Job #{$this->historyId} — Lot {$chunkIdx} exception: " . $e->getMessage());
                    $allErrors[] = ['article_code' => "Lot {$chunkIdx}", 'error' => $e->getMessage()];
                }

                $processed += count($chunk);
                $percent    = (int) round(($processed / $total) * 100);
                $history->update(['processed_rows' => $processed, 'progress_percent' => $percent]);
                Log::info("Job #{$this->historyId}: {$processed}/{$total} ({$percent}%)");
            }

            // ── Comptage alertes ──
            $alertsCount = Stock::whereRaw('stock_on_hand <= calculated_reorder_point')
                                ->where('calculated_reorder_point', '>', 0)
                                ->count();

            $history->update([
                'status'           => 'completed',
                'rows_analyzed'    => count($allPredictions),
                'alerts_generated' => $alertsCount,
                'processed_rows'   => $total,
                'progress_percent' => 100,
                'error_message'    => count($allErrors) > 0
                    ? count($allErrors) . ' codes non reconnus par Optimine.'
                    : null,
            ]);

            Log::info("Job #{$this->historyId} terminé : {$total} stocks, " . count($allPredictions) . " prédictions IA, " . count($allErrors) . " erreurs.");

        } catch (\Throwable $e) {
            Log::error("Job #{$this->historyId} ÉCHEC CRITIQUE: " . $e->getMessage() . " — " . $e->getFile() . ":" . $e->getLine());
            $history->update([
                'status'        => 'failed',
                'error_message' => substr($e->getMessage(), 0, 500),
            ]);
        }
    }

    /**
     * Construit le mapping colonne CSV → champ Stock à partir des en-têtes.
     */
    private function buildColumnMap(array $headers): array
    {
        $map = [];

        $candidates = [
            'designation'           => ['itemdesc', 'designation', 'desc', 'description', 'libelle', 'libellé', 'item description', 'description article', 'item desc'],
            'category_class'        => ['itemclassificationlong', 'category', 'classe', 'class', 'abc', 'category_class', 'categorie', 'catégorie'],
            'stock_on_hand'         => ['soh item balance', 'stock', 'qty on hand', 'quantity on hand', 'stock_on_hand', 'on hand', 'qoh', 'qty oh', 'quantite', 'quantité', 'available', 'stock disponible'],
            'unit_cost'             => ['avgcost', 'unit cost', 'unit_cost', 'cout unitaire', 'coût unitaire', 'price', 'prix', 'cost'],
            'warehouse'             => ['warehouse', 'entrepot', 'entrepôt', 'depot', 'dépôt', 'branch', 'branch plant'],
            'current_min_qty'       => ['min  qty', 'min qty', 'minimum qty', 'min_qty', 'qte min', 'quantite min'],
            'current_max_qty'       => ['max qty', 'maximum qty', 'max_qty', 'qte max', 'quantite max'],
            'lead_time_days'        => ['lead time', 'lead_time', 'delai', 'délai', 'lead time days', 'avg or to first rec'],
            'quantity_on_order'     => ['open po qty', 'qty on order', 'on order', 'qty_on_order', 'quantity on order'],
            'last_3_months_cons'    => ['last 3 cons units', '3 months', 'last 3', 'l3m', '3m consumption', '3 mois'],
            'last_6_months_cons'    => ['last 6 cons units', '6 months', 'last 6', 'l6m', '6m consumption', '6 mois'],
            'last_12_months_cons'   => ['last 12 cons units', '12 months', 'last 12', 'l12m', '12m consumption', '12 mois', 'annual consumption', 'ytd'],
            'last_18_months_cons'   => ['last 18 cons units', '18 months', 'last 18', 'l18m', '18 mois'],
            'last_24_months_cons'   => ['last 24 cons units', '24 months', 'last 24', 'l24m', '24 mois'],
            'avg_monthly_consumption' => ['avg cons units / month', 'avg monthly', 'average monthly', 'avg_monthly', 'consommation moyenne', 'monthly avg'],
            'inventory_value'       => ['inventory value', 'valeur stock', 'total value', 'value'],
        ];

        foreach ($candidates as $field => $aliases) {
            foreach ($aliases as $alias) {
                $idx = array_search($alias, $headers);
                if ($idx !== false) {
                    $map[$field] = $idx;
                    break;
                }
            }
        }

        return $map;
    }

    /**
     * Construit un tableau de données pour un enregistrement Stock.
     */
    private function buildStockRecord(string $code, array $row, array $colMap, array $headers, string $now): array
    {
        $get = fn(string $field, $default = null) =>
            isset($colMap[$field]) ? (trim($row[$colMap[$field]] ?? '') ?: $default) : $default;

        $numericGet = function (string $field, $default = 0) use ($colMap, $row) {
            if (!isset($colMap[$field])) return $default;
            $val = (string) ($row[$colMap[$field]] ?? '');
            if ($val === '') return $default;
            
            // 1. Remplacer virgule par point (pour les décimales françaises)
            $val = str_replace(',', '.', $val);
            // 2. Supprimer tout ce qui n'est pas chiffre, point ou tiret (supprime espaces, $, €, etc.)
            $val = preg_replace('/[^\d\.\-]/', '', $val);
            
            return $val === '' ? $default : (float) $val;
        };

        $rawLeadTime = $numericGet('lead_time_days', 30);
        $isWeeks = false;
        
        if (isset($colMap['lead_time_days'])) {
            $headerName = strtolower(trim($headers[$colMap['lead_time_days']] ?? ''));
            if (str_contains($headerName, 'avg or to first rec') || str_contains($headerName, 'weeks')) {
                $isWeeks = true;
            }
        }
        
        if ($isWeeks) {
            $leadTime = (int) round($rawLeadTime * 7);
        } else {
            $leadTime = (int) round($rawLeadTime);
        }
        
        if ($leadTime <= 0) {
            $leadTime = 30; // fallback
        }
        $avgDemand = $numericGet('avg_monthly_consumption');
        
        // CORRECTION : Si le coût moyen est 0, on met un minimum de 1 pour ne pas fausser l'EOQ
        $unitCost = $numericGet('unit_cost');
        if ($unitCost <= 0) $unitCost = 1.0; 
        
        $minQty = $numericGet('current_min_qty');
        
        // CORRECTION : Empêcher le stock physique négatif
        $stockOnHand = max(0, $numericGet('stock_on_hand'));
        
        $safetyStock = $minQty;
        $rop = ceil(($avgDemand / 30) * $leadTime + $safetyStock);
        
        $annualDemand = $avgDemand * 12;
        $orderCost = 50; // Coût de commande estimé à 50$
        $holdingRate = 0.20; // 20% de coût de possession
        $holdingCost = ($unitCost * $holdingRate) > 0 ? ($unitCost * $holdingRate) : 1;
        $eoq = ceil(sqrt((2 * $annualDemand * $orderCost) / $holdingCost));

        return [
            'article_code'            => $code,
            'designation'             => $get('designation', $code),
            'category_class'          => strtoupper(substr($get('category_class', 'C'), 0, 1)),
            'stock_on_hand'           => $stockOnHand,
            'unit_cost'               => $unitCost,
            'warehouse'               => $this->forceWarehouse ?? $get('warehouse', 'MAIN'),
            'current_min_qty'         => $minQty,
            'current_max_qty'         => $numericGet('current_max_qty'),
            'lead_time_days'          => $leadTime,
            'quantity_on_order'       => $numericGet('quantity_on_order'),
            'last_3_months_cons'      => $numericGet('last_3_months_cons'),
            'last_6_months_cons'      => $numericGet('last_6_months_cons'),
            'last_12_months_cons'     => $numericGet('last_12_months_cons'),
            'last_18_months_cons'     => $numericGet('last_18_months_cons'),
            'last_24_months_cons'     => $numericGet('last_24_months_cons'),
            'avg_monthly_consumption' => $avgDemand,
            'inventory_value'         => $numericGet('inventory_value') ?: ($stockOnHand * $unitCost),
            'calculated_eoq'          => $eoq,
            'calculated_reorder_point'=> $rop,
            'calculated_safety_stock' => $safetyStock,
            'ai_predicted_demand'     => 0,
            'is_critical'             => false,
            'created_at'              => $now,
            'updated_at'              => $now,
        ];
    }

    /**
     * Colonnes à mettre à jour lors d'un upsert (tout sauf article_code et created_at).
     */
    private function stockUpdateColumns(): array
    {
        return [
            'designation', 'category_class', 'stock_on_hand', 'unit_cost',
            'warehouse', 'current_min_qty', 'current_max_qty', 'lead_time_days',
            'quantity_on_order', 'last_3_months_cons', 'last_6_months_cons',
            'last_12_months_cons', 'last_18_months_cons', 'last_24_months_cons',
            'avg_monthly_consumption', 'inventory_value', 'updated_at',
            'calculated_eoq', 'calculated_reorder_point', 'calculated_safety_stock',
        ];
    }

    /**
     * Met à jour les champs IA dans stocks + écrit dans predictions.
     */
    private function updateStocksWithPredictions(array $predictions): void
    {
        if (empty($predictions)) {
            return;
        }

        $codes = [];
        foreach ($predictions as $p) {
            if (!empty($p['Code Article'])) {
                $codes[] = $p['Code Article'];
            } elseif (!empty($p['article_code'])) {
                $codes[] = $p['article_code'];
            }
        }
        
        // Fetch all matching stocks from any warehouse
        $stocks = Stock::whereIn('article_code', $codes)->get()->groupBy('article_code');

        $now = now()->toDateTimeString();
        $targetPeriod = now()->addMonth()->startOfMonth()->toDateString();

        $stocksBatch = [];
        $articlesBatch = [];

        foreach ($predictions as $row) {
            $code  = $row['Code Article'] ?? $row['article_code'] ?? '';
            $stocksForCode = $stocks->get($code);

            if (!$stocksForCode) {
                continue; // Le stock doit exister après la Phase 1
            }

            foreach ($stocksForCode as $stock) {
                $demand = (float) ($row['Demande IA'] ?? $row['ai_predicted_demand'] ?? 0);
                $rop    = (float) ($row['ROP']          ?? $row['reorder_point']       ?? 0);
                $eoq    = (float) ($row['EOQ']          ?? $row['suggested_order_qty'] ?? 0);
                $classe = $row['Classe'] ?? $stock->category_class ?? 'C';

                $predDesignation = $row['Désignation'] ?? $row['designation'] ?? 'Article Inconnu';
                $designation = $predDesignation === 'Article Inconnu' ? $stock->designation : $predDesignation;

                // Prepare Stock data for upsert
                $stockData = $stock->getAttributes();
                $stockData['ai_predicted_demand'] = isset($row['Demande IA']) ? (float)$row['Demande IA'] : (isset($row['ai_predicted_demand']) ? (float)$row['ai_predicted_demand'] : $demand);
                $stockData['calculated_reorder_point'] = isset($row['ROP']) ? (float)$row['ROP'] : (isset($row['reorder_point']) ? (float)$row['reorder_point'] : $stock->calculated_reorder_point);
                $stockData['calculated_eoq'] = isset($row['EOQ']) ? (float)$row['EOQ'] : (isset($row['suggested_order_qty']) ? (float)$row['suggested_order_qty'] : $stock->calculated_eoq);
                $stockData['designation'] = $designation;
                $stockData['category_class'] = $classe;
                $stockData['updated_at'] = $now;
                
                $stocksBatch[] = $stockData;

                // Prepare Article data for upsert
                $articlesBatch[] = [
                    'item_code' => $code,
                    'designation' => $designation,
                    'category' => $classe,
                    'unit_price' => $stock->unit_cost ?? 0,
                    'lead_time_days' => $stock->lead_time_days ?? 30,
                    'current_stock' => (int) $stock->stock_on_hand,
                    'safety_stock' => 0,
                    'is_critical' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (!empty($stocksBatch)) {
            Stock::upsert($stocksBatch, ['article_code', 'warehouse'], ['ai_predicted_demand', 'calculated_reorder_point', 'calculated_eoq', 'designation', 'category_class', 'updated_at']);
        }

        if (!empty($articlesBatch)) {
            Article::upsert($articlesBatch, ['item_code'], ['designation', 'category', 'unit_price', 'lead_time_days', 'current_stock', 'updated_at']);
        }

        // Fetch IDs for predictions
        $articleIds = Article::whereIn('item_code', $codes)->pluck('id', 'item_code');
        $predictionsBatch = [];

        foreach ($predictions as $row) {
            $code  = $row['Code Article'] ?? $row['article_code'] ?? '';
            if (!isset($articleIds[$code])) continue;

            $demand = (float) ($row['Demande IA'] ?? $row['ai_predicted_demand'] ?? 0);
            $rop    = (float) ($row['ROP']          ?? $row['reorder_point']       ?? 0);
            $eoq    = (float) ($row['EOQ']          ?? $row['suggested_order_qty'] ?? 0);
            $confidence = (float) ($row['confidence_score'] ?? 0);

            $predictionsBatch[] = [
                'article_id' => $articleIds[$code],
                'target_period' => $targetPeriod,
                'prediction_date' => $now,
                'predicted_demand' => (int) $demand,
                'suggested_reorder_point' => (int) $rop,
                'suggested_eoq' => (int) $eoq,
                'confidence_score' => $confidence,
                'predicted_safety_stock' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($predictionsBatch)) {
            Prediction::upsert($predictionsBatch, ['article_id', 'target_period'], ['prediction_date', 'predicted_demand', 'suggested_reorder_point', 'suggested_eoq', 'confidence_score', 'predicted_safety_stock', 'updated_at']);
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("Job ProcessCsvImportJob #{$this->historyId} a échoué: " . $exception->getMessage());
        ImportHistory::find($this->historyId)?->update([
            'status'        => 'failed',
            'error_message' => substr($exception->getMessage(), 0, 500),
        ]);
    }
}
