<?php

namespace App\Http\Controllers;

use App\Models\ImportHistory;
use App\Models\Stock;
use App\Services\PythonIAService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Stock::query()->orderBy('stock_on_hand', 'asc');

        // Filtre par recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('article_code', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%");
            });
        }

        // Filtre par urgence (rupture) (ancien système)
        if ($request->filled('urgency') && $request->urgency === 'high') {
            $query->whereColumn('stock_on_hand', '<=', 'calculated_reorder_point');
        }

        // --- NOUVEAUTÉ : Filtre dynamique par état ---
        if ($request->filled('filter')) {
            $filter = $request->input('filter');
            if ($filter === 'urgent') {
                // Correspond à $urgentRuptures
                $query->where('stock_on_hand', '<=', 0)
                      ->where(function ($q) {
                          $q->where('ai_predicted_demand', '>', 0)
                            ->orWhere('calculated_reorder_point', '>', 0)
                            ->orWhere('avg_monthly_consumption', '>', 0);
                      });
            } elseif ($filter === 'inactive') {
                // Correspond à $inactiveCount (Stock <= 0 sans urgence)
                $query->where('stock_on_hand', '<=', 0)
                      ->where(function ($q) {
                          $q->whereNull('ai_predicted_demand')->orWhere('ai_predicted_demand', '<=', 0);
                      })
                      ->where(function ($q) {
                          $q->whereNull('calculated_reorder_point')->orWhere('calculated_reorder_point', '<=', 0);
                      })
                      ->where(function ($q) {
                          $q->whereNull('avg_monthly_consumption')->orWhere('avg_monthly_consumption', '<=', 0);
                      });
            } elseif ($filter === 'under_rop') {
                // Correspond à $underRop
                $query->where('stock_on_hand', '>', 0)
                      ->whereColumn('stock_on_hand', '<=', 'calculated_reorder_point');
            } elseif ($filter === 'dead') {
                // Correspond à $deadStockCount
                $query->where('stock_on_hand', '>', 0)
                      ->whereColumn('stock_on_hand', '>', 'calculated_reorder_point')
                      ->where(function ($q) {
                          $q->whereNull('calculated_reorder_point')->orWhere('calculated_reorder_point', '<=', 0);
                      })
                      ->where(function ($q) {
                          $q->whereNull('avg_monthly_consumption')->orWhere('avg_monthly_consumption', '<=', 0);
                      });
            } elseif ($filter === 'healthy') {
                // Correspond à $activeHealthy
                $query->where('stock_on_hand', '>', 0)
                      ->whereColumn('stock_on_hand', '>', 'calculated_reorder_point')
                      ->where(function($q) {
                          $q->where('calculated_reorder_point', '>', 0)
                            ->orWhere('avg_monthly_consumption', '>', 0);
                      });
            }
        }

        // --- NOUVEAUTÉ : Filtre dynamique par magasin (Admin uniquement) ---
        $warehouses = [];
        $selectedWarehouse = null;
        if (auth()->check() && auth()->user()->role === 'admin') {
            $stockWarehouses = Stock::whereNotNull('warehouse')->distinct()->pluck('warehouse')->toArray();
            $adminWarehouses = \App\Models\Warehouse::pluck('name')->toArray();
            $warehouses = array_unique(array_merge($stockWarehouses, $adminWarehouses));
            sort($warehouses);

            if ($request->filled('warehouse')) {
                $selectedWarehouse = $request->input('warehouse');
                $query->where('warehouse', $selectedWarehouse);
            }
        }

        // --- NOUVEAUTÉ : Interception de la requête d'export ---
        if ($request->has('export') && $request->export === 'csv') {
            return $this->exportCsv($query);
        }

        $stocks = $query->paginate(25)->withQueryString();
        $search = $request->input('search', '');
        $alertCount = Stock::where('stock_on_hand', '<=', 0)
            ->where(function ($query) {
                $query->where('ai_predicted_demand', '>', 0)
                      ->orWhere('calculated_reorder_point', '>', 0)
                      ->orWhere(function($q) {
                          $q->whereNull('ai_predicted_demand')
                            ->where('avg_monthly_consumption', '>', 0);
                      });
            })->count();

        // Job d'import actif (pour la barre de progression)
        $activeJob = ImportHistory::whereIn('status', ['queued', 'processing'])
            ->latest()
            ->first();

        $totalStockValue = Stock::sum('inventory_value');

        return view('stocks.index', compact('stocks', 'search', 'alertCount', 'activeJob', 'totalStockValue', 'warehouses', 'selectedWarehouse'));
    }

    // --- NOUVEAUTÉ : Logique de génération du CSV ---
    private function exportCsv($query)
    {
        $stocks = $query->get(); // On récupère tout sans la pagination
        $filename = "kamoa_stocks_optimine_" . date('Y_m_d_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Code Article', 'Désignation', 'Classe', 'Stock Actuel', 'Demande IA', 'EOQ', 'ROP'];

        $callback = function() use($stocks, $columns) {
            $file = fopen('php://output', 'w');
            
            // Ajout du BOM UTF-8 pour la bonne lecture des accents (Désignation) sur Excel
            fputs($file, "\xEF\xBB\xBF");
            
            // On utilise le point-virgule comme séparateur pour la compatibilité Excel francophone
            fputcsv($file, $columns, ';'); 

            foreach ($stocks as $stock) {
                fputcsv($file, [
                    $stock->article_code,
                    $stock->designation,
                    $stock->category_class ?? 'N/A',
                    $stock->stock_on_hand,
                    $stock->ai_predicted_demand,
                    $stock->calculated_eoq,
                    $stock->calculated_reorder_point
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function show(Stock $stock, PythonIAService $iaService)
    {
        $aiResult = session('aiResult');
        if (! $aiResult || ($aiResult['article_code'] ?? null) !== $stock->article_code) {
            $aiResult = $iaService->predictByArticleCode($stock->article_code);
        }

        $iaOnline = ($iaService->checkServiceStatus()['status'] ?? 'offline') === 'online';
        $article = $stock->article;

        return view('stocks.show', compact('stock', 'aiResult', 'iaOnline', 'article'));
    }

    public function predict(Stock $stock, PythonIAService $iaService)
    {
        $result = $iaService->predictByArticleCode($stock->article_code);

        if ($result['error'] ?? false) {
            return back()->with('error', 'Erreur IA : ' . ($result['message'] ?? 'Échec.'));
        }

        $iaService->syncStockRow($stock->article_code, $result);
        $stock->refresh();

        if ($article = $stock->article) {
            $iaService->persistPrediction($article, $result);
        } else {
            $stock->update([
                'ai_predicted_demand' => $result['ai_predicted_demand'] ?? 0,
                'stock_on_hand' => $result['current_stock'] ?? $stock->stock_on_hand,
                'calculated_reorder_point' => $result['reorder_point'] ?? $stock->calculated_reorder_point,
                'calculated_eoq' => $result['suggested_order_qty'] ?? $stock->calculated_eoq,
            ]);
        }

        return back()
            ->with('success', 'Prédiction Optimine enregistrée pour ' . $stock->article_code)
            ->with('aiResult', $result);
    }

    public function clear()
    {
        Stock::query()->delete();
        ImportHistory::query()->delete();
        return back()->with('success', 'Catalogue et historique des imports vidés avec succès. Vous pouvez faire un nouvel import propre.');
    }
}