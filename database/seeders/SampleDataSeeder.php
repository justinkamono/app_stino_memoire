<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Movement;
use App\Models\Prediction;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Créer des articles d'exemple
        $articles = [
            [
                'item_code' => 'ART001',
                'designation' => 'Tuyau en cuivre 1/2"',
                'category' => 'A',
                'unit_price' => 15.50,
                'lead_time_days' => 7,
                'current_stock' => 150,
                'is_critical' => true,
            ],
            [
                'item_code' => 'ART002',
                'designation' => 'Vanne de régulation',
                'category' => 'B',
                'unit_price' => 45.00,
                'lead_time_days' => 14,
                'current_stock' => 75,
                'is_critical' => true,
            ],
            [
                'item_code' => 'ART003',
                'designation' => 'Joint d\'étanchéité',
                'category' => 'C',
                'unit_price' => 2.25,
                'lead_time_days' => 3,
                'current_stock' => 500,
                'is_critical' => false,
            ],
            [
                'item_code' => 'ART004',
                'designation' => 'Pompe hydraulique',
                'category' => 'A',
                'unit_price' => 1250.00,
                'lead_time_days' => 30,
                'current_stock' => 5,
                'is_critical' => true,
            ],
        ];

        foreach ($articles as $articleData) {
            Article::create($articleData);
        }

        // Créer des mouvements d'exemple
        $movements = [
            [
                'article_id' => 1,
                'quantity' => 25,
                'movement_type' => 'sortie',
                'transaction_date' => now()->subDays(5),
                'production_tonnage' => 150.5,
                'reference_jde' => 'JDE-2024-001',
            ],
            [
                'article_id' => 1,
                'quantity' => 100,
                'movement_type' => 'entree',
                'transaction_date' => now()->subDays(3),
                'reference_jde' => 'JDE-2024-002',
            ],
            [
                'article_id' => 2,
                'quantity' => 10,
                'movement_type' => 'sortie',
                'transaction_date' => now()->subDays(7),
                'production_tonnage' => 75.2,
                'reference_jde' => 'JDE-2024-003',
            ],
            [
                'article_id' => 3,
                'quantity' => 200,
                'movement_type' => 'sortie',
                'transaction_date' => now()->subDays(2),
                'reference_jde' => 'JDE-2024-004',
            ],
            [
                'article_id' => 4,
                'quantity' => 2,
                'movement_type' => 'sortie',
                'transaction_date' => now()->subDays(10),
                'production_tonnage' => 25.0,
                'reference_jde' => 'JDE-2024-005',
            ],
        ];

        foreach ($movements as $movementData) {
            Movement::create($movementData);
        }

        // Créer des prédictions d'exemple
        $predictions = [
            [
                'article_id' => 1,
                'prediction_date' => now(),
                'target_period' => now()->addDays(30),
                'predicted_demand' => 200,
                'suggested_reorder_point' => 50,
                'suggested_eoq' => 150,
                'confidence_score' => 85.5,
            ],
            [
                'article_id' => 2,
                'prediction_date' => now(),
                'target_period' => now()->addDays(30),
                'predicted_demand' => 80,
                'suggested_reorder_point' => 25,
                'suggested_eoq' => 60,
                'confidence_score' => 78.2,
            ],
            [
                'article_id' => 4,
                'prediction_date' => now(),
                'target_period' => now()->addDays(30),
                'predicted_demand' => 8,
                'suggested_reorder_point' => 3,
                'suggested_eoq' => 5,
                'confidence_score' => 92.1,
            ],
        ];

        foreach ($predictions as $predictionData) {
            Prediction::create($predictionData);
        }
    }
}