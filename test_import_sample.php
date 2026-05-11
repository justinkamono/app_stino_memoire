<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Article;
use App\Models\Movement;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\RetailInventoryImport;

echo "=== TEST IMPORT SAMPLE ===\n";
echo "Articles avant: " . Article::count() . "\n";
echo "Mouvements avant: " . Movement::count() . "\n\n";

try {
    $import = new RetailInventoryImport();
    $filePath = 'storage/app/test_sample.csv';
    
    echo "📁 Import du sample en cours...\n";
    Excel::import($import, $filePath);
    
    echo "\n✓ Import terminé!\n";
    echo "- Articles créés: " . count($import->articlesCreated) . "\n";
    echo "- Mouvements créés: " . $import->movementsCreated . "\n";
    echo "- Erreurs: " . $import->errorCount . "\n";
    
    echo "\n=== RÉSUMÉ ===\n";
    echo "Articles total: " . Article::count() . "\n";
    echo "Mouvements total: " . Movement::count() . "\n";
    
    $articlesWithManyMovements = Article::whereHas('movements', function ($q) {
        $q->selectRaw('article_id, count(*) as movements_count')
            ->groupBy('article_id')
            ->havingRaw('count(*) >= 5');
    })->count();
    echo "Articles avec 5+ mouvements: $articlesWithManyMovements\n";
    
    echo "\n=== EXEMPLES D'ARTICLES ===\n";
    $articles = Article::withCount('movements')->orderByDesc('movements_count')->take(5)->get();
    foreach ($articles as $article) {
        echo "- {$article->item_code}: {$article->movements_count} mouvements\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
