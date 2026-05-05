<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Article;
use App\Models\Prediction;
use Exception;

class PythonIAService
{
    /**
     * URL du micro-service Flask (définie dans le .env)
     */
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('PYTHON_IA_SERVICE_URL', 'http://127.0.0.1:5000');
    }

    /**
     * Demande une prédiction au moteur Python pour un article spécifique
     */
    public function predictStock($articleId)
    {
        try {
            // Appel à l'API Flask (le endpoint /predict/<id> de ton app.py)
            $response = Http::timeout(30)
                ->connectTimeout(5)
                ->acceptJson()
                ->get("{$this->baseUrl}/predict/{$articleId}");

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['error']) && $data['error'] === true) {
                    return [
                        'error' => true,
                        'message' => $data['message'] ?? 'Erreur du service IA.',
                    ];
                }

                if (isset($data['results']) && is_array($data['results'])) {
                    return $this->storePrediction($articleId, $data['results']);
                }

                return [
                    'error' => true,
                    'message' => 'Réponse IA invalide : résultats manquants.',
                ];
            }

            return [
                'error' => true,
                'message' => 'Erreur IA HTTP ' . $response->status() . ' : ' . $response->body(),
            ];

        } catch (Exception $e) {
            return ['error' => true, 'message' => 'Service IA indisponible : ' . $e->getMessage()];
        }
    }

    /**
     * Vérifie l'état du service Python/Flask
     */
    public function checkServiceStatus()
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/health");
            
            if ($response->successful()) {
                $data = $response->json();
                return [
                    'status' => 'online',
                    'message' => 'Service IA actif',
                    'version' => $data['version'] ?? 'unknown',
                    'timestamp' => now()
                ];
            }
            
            return [
                'status' => 'offline',
                'message' => 'Service IA indisponible (erreur HTTP)',
                'timestamp' => now()
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 'offline',
                'message' => 'Service IA indisponible',
                'error' => $e->getMessage(),
                'timestamp' => now()
            ];
        }
    }

    /**
     * Enregistre les résultats dans la base de données
     */
    private function storePrediction($articleId, $results)
    {
        return Prediction::create([
            'article_id' => $articleId,
            'prediction_date' => now(),
            'target_period' => now()->addMonth()->startOfMonth(),
            'predicted_demand' => $results['predicted_demand'],
            'suggested_reorder_point' => $results['reorder_point'],
            'suggested_eoq' => $results['suggested_eoq'],
            'confidence_score' => $results['confidence_score'] * 100,
        ]);
    }
}