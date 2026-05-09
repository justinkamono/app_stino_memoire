<?php

namespace App\Http\Controllers;

use App\Services\PythonIAService;
use App\Models\Article;
use App\Models\Movement;
use App\Models\Prediction;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $pythonIAService;

    public function __construct(PythonIAService $pythonIAService)
    {
        $this->pythonIAService = $pythonIAService;
    }

    /**
     * Affiche le dashboard avec l'état du service Python
     */
    public function index(): View
    {
        $pythonServiceStatus = $this->pythonIAService->checkServiceStatus();

        // Statistiques générales
        $totalArticles = Article::count();
        $activeArticles = Article::where('current_stock', '>', 0)->count();
        //$totalStockValue = Article::sum(\DB::raw('unit_price * current_stock'));
        $totalStockValue = Article::sum(DB::raw('unit_price * current_stock'));
        $criticalArticles = Article::where('is_critical', true)->count();
        $lowStockArticles = Article::where('current_stock', '<=', 10)->count();

        // Mouvements récents (5 derniers)
        $recentMovements = Movement::with('article')
            ->orderBy('transaction_date', 'desc')
            ->limit(5)
            ->get();

        // Prédictions actives
        $activePredictions = Prediction::where('target_period', '>', now())
            ->orderBy('target_period', 'asc')
            ->limit(3)
            ->get();

        // Articles en rupture ou en dessous du seuil de sécurité
        $criticalAlerts = Article::whereColumn('current_stock', '<=', 'safety_stock')
            ->orderBy('current_stock', 'asc')
            ->limit(3)
            ->get();

        // Calcul de la précision IA (moyenne des scores de confiance des prédictions récentes)
        $aiAccuracy = Prediction::where('prediction_date', '>=', now()->subDays(30))
            ->avg('confidence_score') ?? 0;
        $aiAccuracyPercentage = round($aiAccuracy, 1);

        // Dernière prédiction
        $latestPrediction = Prediction::with('article')
            ->orderBy('prediction_date', 'desc')
            ->first();

        // Données pour le graphique de tendance (derniers mouvements sur 30 jours)
        $chartData = Movement::selectRaw('DATE(transaction_date) as date, SUM(quantity) as total_quantity')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->pluck('total_quantity', 'date')
            ->toArray();

        return view('dashboard', [
            'pythonServiceStatus' => $pythonServiceStatus,
            'totalArticles' => $totalArticles,
            'activeArticles' => $activeArticles,
            'totalStockValue' => $totalStockValue,
            'criticalArticles' => $criticalArticles,
            'lowStockArticles' => $lowStockArticles,
            'recentMovements' => $recentMovements,
            'activePredictions' => $activePredictions,
            'criticalAlerts' => $criticalAlerts,
            'aiAccuracyPercentage' => $aiAccuracyPercentage,
            'latestPrediction' => $latestPrediction,
            'chartData' => $chartData,
        ]);
    }
}
