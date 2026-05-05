<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Movement;
use Illuminate\Database\Seeder;

class MovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupère tous les articles et en crée 10 mouvements pour chacun
        Article::all()->each(function ($article) {
            for ($i = 1; $i <= 10; $i++) {
                Movement::create([
                    'article_id' => $article->id,
                    'transaction_date' => now()->subDays(50 - ($i * 5)),
                    'reference_jde' => 'MOV-' . $article->item_code . '-' . $i,
                    'quantity' => rand(10, 100),
                    'movement_type' => rand(0, 1) ? 'entree' : 'sortie',
                    'production_tonnage' => rand(1, 10)
                ]);
            }
        });
    }
}
