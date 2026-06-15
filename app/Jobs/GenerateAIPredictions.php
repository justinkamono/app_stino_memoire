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
        $articles = Article::has('movements', '>=', 5)->get();

        \Log::info('Génération de prédictions IA (Batch)', ['articles_count' => $articles->count()]);

        $successCount = 0;
        $errorCount = 0;

        $chunks = $articles->chunk(50);

        foreach ($chunks as $chunk) {
            $articleMap = $chunk->keyBy('item_code');
            $codes = $articleMap->keys()->toArray();
            
            try {
                $result = $iaService->predictBatch($codes);

                if (isset($result['error']) && $result['error']) {
                    $errorCount += count($codes);
                    \Log::error("Erreur batch IA: " . ($result['message'] ?? 'Erreur inconnue'));
                    continue;
                }

                $predictions = $result['predictions'] ?? [];
                $errorsList = $result['errors'] ?? [];

                // Traiter les succès
                foreach ($predictions as $row) {
                    $code = $row['Code Article'] ?? $row['article_code'] ?? '';
                    $article = $articleMap->get($code);

                    if ($article) {
                        $normalizedResult = [
                            'ai_predicted_demand' => (float) ($row['Demande IA'] ?? $row['ai_predicted_demand'] ?? 0),
                            'reorder_point' => (float) ($row['ROP'] ?? $row['reorder_point'] ?? 0),
                            'suggested_order_qty' => (float) ($row['EOQ'] ?? $row['suggested_order_qty'] ?? 0),
                            'current_stock' => $article->current_stock,
                        ];

                        if (isset($row['confidence_score'])) {
                            $normalizedResult['model_accuracy'] = (string) $row['confidence_score'];
                        }

                        $iaService->persistPrediction($article, $normalizedResult);
                        $successCount++;
                        \Log::info("Prédiction IA générée en batch pour {$article->item_code}");
                    }
                }
                
                // Traiter les erreurs
                foreach ($errorsList as $err) {
                    $errorCount++;
                    $errCode = $err['article_code'] ?? 'Inconnu';
                    $errMsg = $err['error'] ?? 'Erreur inconnue';
                    \Log::warning("Erreur prédiction IA pour {$errCode}: {$errMsg}");
                }

            } catch (\Exception $e) {
                $errorCount += count($codes);
                \Log::error("Exception lors du batch: " . $e->getMessage());
            }
        }

        \Log::info("Génération de prédictions terminée", [
            'succès' => $successCount,
            'erreurs' => $errorCount,
        ]);
    }
}
