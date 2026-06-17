<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Prediction;
use App\Models\Stock;
use Exception;
use Illuminate\Support\Facades\Http;

class PythonIAService
{
    protected string $baseUrl;

    protected int $timeout;

    protected string $defaultAccuracy;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.python_ia.url', 'http://127.0.0.1:5000'), '/');
        $this->timeout = (int) config('services.python_ia.timeout', 30);
        $this->defaultAccuracy = (string) config('services.python_ia.model_accuracy', '91.17%');
    }

    /**
     * Appelle Optimine 243 : GET /api/prediction/predict/{article_code}
     */
    public function predictByArticleCode(string $articleCode): array
    {
        $articleCode = trim($articleCode);

        if ($articleCode === '') {
            return $this->errorPayload('Code article invalide.');
        }

        try {
            $response = Http::timeout($this->timeout)
                ->connectTimeout(5)
                ->acceptJson()
                ->get("{$this->baseUrl}/api/prediction/predict/{$articleCode}");

            if (! $response->successful()) {
                $body = $response->json();
                $message = $body['message'] ?? $response->body();

                return $this->errorPayload(
                    "Erreur IA HTTP {$response->status()} : {$message}",
                    $body
                );
            }

            $json = $response->json();

            if (($json['status'] ?? '') !== 'success') {
                return $this->errorPayload(
                    $json['message'] ?? 'Réponse IA non valide.',
                    $json
                );
            }

            return $this->normalizeOptimineResponse($json);

        } catch (Exception $e) {
            return $this->errorPayload(
                'Service IA indisponible. Démarrez Flask : python app.py (port 5000). ' . $e->getMessage()
            );
        }
    }

    /**
     * Appelle Optimine 243 : POST /api/prediction/batch-predict
     */
    public function predictBatch(array $articleCodes): array
    {
        try {
            $response = Http::timeout(120)
                ->connectTimeout(5)
                ->acceptJson()
                ->post("{$this->baseUrl}/api/prediction/batch-predict", [
                    'articles' => array_values($articleCodes),
                ]);

            if (! $response->successful()) {
                $body = $response->json();
                $message = $body['message'] ?? $response->body();

                return $this->errorPayload(
                    "Erreur IA HTTP {$response->status()} : {$message}",
                    $body
                );
            }

            $json = $response->json();

            return [
                'error' => false,
                'status' => 'success',
                'predictions' => $json['data']['predictions'] ?? [],
                'errors' => $json['data']['errors'] ?? [],
            ];

        } catch (Exception $e) {
            return $this->errorPayload('Service IA indisponible pour le batch. ' . $e->getMessage());
        }
    }

    /**
     * Ancienne méthode (ID Laravel) — redirige vers le code article.
     */
    public function predictStock(int|string $articleIdOrCode): array
    {
        if (is_numeric($articleIdOrCode)) {
            $article = Article::find($articleIdOrCode);
            if (! $article) {
                return $this->errorPayload('Article introuvable.');
            }
            $code = $article->item_code;
        } else {
            $code = (string) $articleIdOrCode;
        }

        $result = $this->predictByArticleCode($code);

        if ($result['error'] ?? false) {
            return $result;
        }

        $article = Article::where('item_code', $code)->first();
        if ($article) {
            return $this->persistPrediction($article, $result);
        }

        return $result;
    }

    /**
     * Enregistre la prédiction Optimine en base Laravel.
     */
    public function persistPrediction(Article $article, array $result): array
    {
        $accuracy = $this->parseAccuracyPercent($result['model_accuracy'] ?? $this->defaultAccuracy);

        $prediction = Prediction::create([
            'article_id' => $article->id,
            'prediction_date' => now(),
            'target_period' => now()->addMonth()->startOfMonth(),
            'predicted_demand' => (int) ($result['ai_predicted_demand'] ?? 0),
            'suggested_reorder_point' => (int) ($result['reorder_point'] ?? 0),
            'predicted_safety_stock' => (int) ($result['reorder_point'] ?? 0),
            'suggested_eoq' => (int) ($result['suggested_order_qty'] ?? 0),
            'confidence_score' => $accuracy,
        ]);

        $this->syncStockRow($article->item_code, $result);

        $article->update([
            'current_stock' => (int) ($result['current_stock'] ?? $article->current_stock),
        ]);

        return array_merge($result, [
            'error' => false,
            'prediction_id' => $prediction->id,
            'stored' => true,
        ]);
    }

    public function checkServiceStatus(): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/api/prediction/health");

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'status' => 'online',
                    'message' => 'Optimine 243 — moteur IA actif',
                    'version' => $data['version'] ?? 'unknown',
                    'engine' => $data['engine'] ?? null,
                    'timestamp' => now(),
                ];
            }

            $legacy = Http::timeout(3)->get("{$this->baseUrl}/health");
            if ($legacy->successful()) {
                return [
                    'status' => 'online',
                    'message' => 'Service IA actif (health legacy)',
                    'version' => $legacy->json('version', 'unknown'),
                    'timestamp' => now(),
                ];
            }

            return [
                'status' => 'offline',
                'message' => 'Service IA indisponible (erreur HTTP)',
                'timestamp' => now(),
            ];

        } catch (Exception $e) {
            return [
                'status' => 'offline',
                'message' => 'Service IA indisponible',
                'error' => $e->getMessage(),
                'timestamp' => now(),
            ];
        }
    }

    private function normalizeOptimineResponse(array $json): array
    {
        $data = $json['data'] ?? $json;

        $logistics = $data['logistics_metrics'] ?? [];
        $decision = $data['decision_support'] ?? [];
        $model = $data['model_info'] ?? [];

        $urgency = strtoupper((string) ($decision['urgency'] ?? 'LOW'));

        return [
            'error' => false,
            'status' => 'success',
            'model_accuracy' => $this->defaultAccuracy,
            'request_id' => $json['request_id'] ?? null,
            'timestamp' => $json['timestamp'] ?? now()->toIso8601String(),
            'article_code' => $data['article_code'] ?? null,
            'designation' => $data['designation'] ?? null,
            'ai_predicted_demand' => (int) ($data['ai_predicted_demand'] ?? 0),
            'current_stock' => (int) ($logistics['current_stock'] ?? $data['current_stock'] ?? 0),
            'reorder_point' => (int) ($logistics['reorder_point'] ?? $data['reorder_point'] ?? 0),
            'suggested_order_qty' => (int) ($logistics['suggested_order_qty'] ?? $data['suggested_order_qty'] ?? 0),
            'recommendation' => (string) ($decision['recommendation'] ?? $data['recommendation'] ?? ''),
            'urgency' => $urgency,
            'is_rupture_imminente' => $urgency === 'HIGH' || (int) ($logistics['current_stock'] ?? 0) <= (int) ($logistics['reorder_point'] ?? 0),
            'model_info' => $model,
        ];
    }

    public function syncStockRow(string $articleCode, array $result): void
    {
        $stocks = Stock::where('article_code', $articleCode)->get();

        if ($stocks->isEmpty()) {
            return;
        }

        foreach ($stocks as $stock) {
            $stock->update([
                'ai_predicted_demand' => $result['ai_predicted_demand'] ?? 0,
                'stock_on_hand' => $result['current_stock'] ?? $stock->stock_on_hand,
                'calculated_reorder_point' => $result['reorder_point'] ?? $stock->calculated_reorder_point,
                'calculated_eoq' => $result['suggested_order_qty'] ?? $stock->calculated_eoq,
            ]);
        }
    }

    private function parseAccuracyPercent(string $value): float
    {
        $numeric = (float) preg_replace('/[^0-9.]/', '', $value);

        return round(min(100, max(0, $numeric)), 2);
    }

    private function errorPayload(string $message, ?array $details = null): array
    {
        return [
            'error' => true,
            'message' => $message,
            'details' => $details,
        ];
    }
}
