<?php

namespace App\Jobs;

use App\Models\Article;
use App\Services\PythonIAService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateAIPredictions implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 minutes

    /**
     * Génère automatiquement les prédictions pour les articles avec 5+ mouvements
     */
    public function handle(PythonIAService $iaService)
    {
        // Récupère les articles avec au moins 5 mouvements
        $articles = Article::whereHas('movements', function ($query) {
            $query->selectRaw('article_id')
                ->groupBy('article_id')
                ->havingRaw('count(*) >= 5');
        })->get();

        \Log::info('Génération de prédictions IA', ['articles_count' => $articles->count()]);

        $successCount = 0;
        $errorCount = 0;

        foreach ($articles as $article) {
            try {
                $result = $iaService->predictStock($article->id);

                if (!isset($result['error']) || !$result['error']) {
                    $successCount++;
                    \Log::info("Prédiction IA générée pour {$article->item_code}");
                } else {
                    $errorCount++;
                    \Log::warning("Erreur prédiction IA pour {$article->item_code}: " . ($result['message'] ?? 'Erreur inconnue'));
                }
            } catch (\Exception $e) {
                $errorCount++;
                \Log::error("Exception lors de la prédiction pour {$article->item_code}: " . $e->getMessage());
            }
        }

        \Log::info("Génération de prédictions terminée", [
            'succès' => $successCount,
            'erreurs' => $errorCount,
        ]);
    }
}
