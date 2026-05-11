<?php

namespace App\Imports;

use App\Models\Article;
use App\Models\Movement;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Collection;

class RetailInventoryImport implements WithHeadingRow, WithChunkReading, ToCollection
{
    public $articlesCreated = [];
    public $movementsCreated = 0;
    public $errorCount = 0;
    public $errors = [];

    /**
     * Traite la collection par chunks (pour les gros fichiers)
     */
    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            $this->errors[] = "Le fichier est vide";
            return;
        }

        foreach ($rows as $index => $row) {
            try {
                // Les en-têtes sont converties automatiquement en minuscules avec _ par Maatwebsite
                // "Units Sold" devient "units_sold", "Store ID" devient "store_id", etc.
                
                // Vérifie que les données essentielles sont présentes
                $productId = $row['product_id'] ?? null;
                $storeId = $row['store_id'] ?? null;
                
                if (empty($productId) || empty($storeId)) {
                    continue;
                }

                // Génère un code unique pour chaque produit
                $productId = trim($productId);
                $storeId = trim($storeId);
                $itemCode = $productId . '-' . $storeId;
                $category = trim($row['category'] ?? 'Product');
                $designation = $category . ' - Store ' . $storeId . ' (' . $productId . ')';

                // Vérifie ou crée l'article
                $article = Article::firstOrCreate(
                    ['item_code' => $itemCode],
                    [
                        'designation' => $designation,
                        'category' => $this->mapCategory($category),
                        'unit_price' => (float) ($row['price'] ?? 10.00),
                        'lead_time_days' => 7,
                        'current_stock' => (int) ($row['inventory_level'] ?? 0),
                        'safety_stock' => max(10, (int) ($row['demand_forecast'] ?? 50)),
                        'is_critical' => false,
                    ]
                );

                // Enregistre les articles créés
                if (!isset($this->articlesCreated[$article->id])) {
                    $this->articlesCreated[$article->id] = $article;
                }

                // Crée des mouvements pour chaque transaction
                $date = Carbon::parse($row['date'] ?? now())->startOfDay();
                
                $unitsSold = isset($row['units_sold']) ? (int) $row['units_sold'] : 0;
                $unitsOrdered = isset($row['units_ordered']) ? (int) $row['units_ordered'] : 0;
                
                // Mouvement de vente
                if ($unitsSold > 0) {
                    Movement::create([
                        'article_id' => $article->id,
                        'transaction_date' => $date,
                        'movement_type' => 'sale',
                        'quantity' => $unitsSold,
                        'reference' => $storeId,
                        'notes' => 'Import CSV - Vente',
                    ]);
                    $this->movementsCreated++;
                }

                // Mouvement de commande
                if ($unitsOrdered > 0) {
                    Movement::create([
                        'article_id' => $article->id,
                        'transaction_date' => $date,
                        'movement_type' => 'order',
                        'quantity' => $unitsOrdered,
                        'reference' => $storeId,
                        'notes' => 'Import CSV - Commande',
                    ]);
                    $this->movementsCreated++;
                }

            } catch (\Exception $e) {
                $this->errorCount++;
                if ($this->errorCount <= 5) {
                    $this->errors[] = "Ligne " . ($index + 2) . ": " . $e->getMessage();
                }
            }
        }
    }

    /**
     * Traite les lignes par chunks de 1000 pour optimiser la mémoire
     */
    public function chunkSize(): int
    {
        return 1000;
    }

    /**
     * Mappe les catégories du CSV aux catégories du système (A, B, C)
     */
    private function mapCategory($csvCategory)
    {
        $categoryMap = [
            'Groceries' => 'A',
            'Electronics' => 'A',
            'Furniture' => 'B',
            'Clothing' => 'B',
            'Toys' => 'C',
        ];

        return $categoryMap[trim($csvCategory)] ?? 'C';
    }
}
