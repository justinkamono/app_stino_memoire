<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Article;
use App\Models\Movement;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\RetailInventoryImport;

echo "=== TEST IMPORT CSV ===\n";
echo "Articles actuels: " . Article::count() . "\n";
echo "Mouvements actuels: " . Movement::count() . "\n\n";

try {
    $import = new RetailInventoryImport();
    $filePath = 'c:/Users/Stino/Downloads/retail_store_inventory.csv';
    
    // Essayer différents formats de chemin
    $possiblePaths = [
        'c:/Users/Stino/Downloads/retail_store_inventory.csv',
        'c:\\Users\\Stino\\Downloads\\retail_store_inventory.csv',
        '/c/Users/Stino/Downloads/retail_store_inventory.csv',
    ];
    
    $foundPath = null;
    foreach ($possiblePaths as $path) {
        if (file_exists($path)) {
            $foundPath = $path;
            echo "✓ Fichier trouvé: $path\n\n";
            break;
        }
    }
    
    if (!$foundPath) {
        echo "❌ Fichier non trouvé dans aucun chemin:\n";
        foreach ($possiblePaths as $path) {
            echo "  - $path\n";
        }
        exit(1);
    }
    
    echo "📁 Import en cours...\n";
    Excel::import($import, $foundPath);
    
    echo "\n✓ Import terminé!\n";
    echo "- Articles créés/modifiés: " . count($import->articlesCreated) . "\n";
    echo "- Mouvements créés: " . $import->movementsCreated . "\n";
    echo "- Erreurs: " . $import->errorCount . "\n";
    
    if (!empty($import->errors)) {
        echo "\nPremières erreurs:\n";
        foreach (array_slice($import->errors, 0, 3) as $error) {
            echo "  • $error\n";
        }
    }
    
    echo "\n=== RÉSUMÉ ===\n";
    echo "Articles total: " . Article::count() . "\n";
    echo "Mouvements total: " . Movement::count() . "\n";
    
    $articlesWithManyMovements = Article::withCount('movements')
        ->where('movements_count', '>=', 5)
        ->count();
    echo "Articles avec 5+ mouvements: $articlesWithManyMovements\n";
    
} catch (\Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . "\n";
    echo "Ligne: " . $e->getLine() . "\n";
}
