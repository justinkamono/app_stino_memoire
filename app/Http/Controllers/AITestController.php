<?php

namespace App\Http\Controllers;

use App\Services\PythonIAService;

class AITestController extends Controller
{
    public function __construct(
        protected PythonIAService $pythonIA
    ) {}

    public function checkConnection()
    {
        $status = $this->pythonIA->checkServiceStatus();

        return response()->json([
            'status' => $status['status'] === 'online' ? 'success' : 'error',
            'message' => $status['message'],
            'payload' => $status,
        ], $status['status'] === 'online' ? 200 : 503);
    }

    public function getPrediction(string $article_code)
    {
        $result = $this->pythonIA->predictByArticleCode($article_code);

        if ($result['error'] ?? false) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
                'details' => $result['details'] ?? null,
            ], 503);
        }

        return response()->json([
            'status' => 'success',
            'model_accuracy' => $result['model_accuracy'],
            'prediction' => [
                'data' => [
                    'article_code' => $result['article_code'],
                    'designation' => $result['designation'],
                    'ai_predicted_demand' => $result['ai_predicted_demand'],
                    'logistics_metrics' => [
                        'current_stock' => $result['current_stock'],
                        'reorder_point' => $result['reorder_point'],
                        'suggested_order_qty' => $result['suggested_order_qty'],
                    ],
                    'decision_support' => [
                        'recommendation' => $result['recommendation'],
                        'urgency' => $result['urgency'],
                    ],
                    'model_info' => $result['model_info'] ?? [],
                ],
            ],
            'request_id' => $result['request_id'] ?? null,
            'timestamp' => $result['timestamp'] ?? now()->toIso8601String(),
        ]);
    }
}
