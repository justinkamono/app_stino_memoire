#!/usr/bin/env php
<?php

$start = microtime(true);

require_once __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Jobs\GenerateAIPredictions;
use App\Models\Article;
use App\Models\Prediction;

echo "=== TEST GÉNÉRATION DE PRÉDICTIONS ===\n\n";

// Récupère les articles avec 5+ mouvements
$articlesCount = Article::whereHas('movements', function ($query) {
    $query->selectRaw('article_id')
        ->groupBy('article_id')
        ->havingRaw('count(*) >= 5');
})->count();

echo "📊 Articles avec 5+ mouvements: $articlesCount\n";

// Teste le Job
echo "\n🔄 Lancement du Job...\n";
$job = new GenerateAIPredictions();

try {
    // Récupère les services nécessaires
    $iaService = app()->make(\App\Services\PythonIAService::class);
    
    $job->handle($iaService);
    
    echo "\n✓ Job exécuté avec succès!\n";
} catch (\Exception $e) {
    echo "\n❌ Erreur: " . $e->getMessage() . "\n";
}

// Statistiques finales
echo "\n=== STATISTIQUES ===\n";
$totalPredictions = Prediction::count();
echo "✓ Prédictions totales: $totalPredictions\n";

$elapsed = round(microtime(true) - $start, 2);
echo "⏱️ Temps écoulé: {$elapsed}s\n";
