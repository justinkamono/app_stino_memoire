<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Movement;
use App\Models\Prediction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Page principale des rapports
     */
    public function index()
    {
        $predictionsCount = Prediction::count();
        $articlesCount = Article::count();
        $movementsCount = Movement::count();
        
        $recentPredictions = Prediction::latest()->limit(5)->get();
        $topArticles = Article::withCount('predictions')->orderByDesc('predictions_count')->limit(5)->get();
        
        return view('reports.index', [
            'predictionsCount' => $predictionsCount,
            'articlesCount' => $articlesCount,
            'movementsCount' => $movementsCount,
            'recentPredictions' => $recentPredictions,
            'topArticles' => $topArticles
        ]);
    }

    /**
     * Export des prédictions en CSV
     */
    public function exportPredictionsCSV()
    {
        $predictions = Prediction::with('article')->get();
        
        $filename = 'predictions_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $handle = fopen('php://memory', 'r+');
        
        // Headers
        fputcsv($handle, [
            'ID Prédiction',
            'Article',
            'Date Prédiction',
            'Période Cible',
            'Demande Prévue',
            'Point Réappro',
            'EOQ Suggéré',
            'Score Confiance'
        ]);
        
        // Data
        foreach ($predictions as $prediction) {
            fputcsv($handle, [
                $prediction->id,
                $prediction->article?->name ?? 'N/A',
                $prediction->prediction_date->format('Y-m-d H:i:s'),
                $prediction->target_period->format('Y-m-d'),
                $prediction->predicted_demand,
                $prediction->suggested_reorder_point,
                $prediction->suggested_eoq,
                round($prediction->confidence_score, 2) . '%'
            ]);
        }
        
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }

    /**
     * Export des mouvements de stock en CSV
     */
    public function exportMovementsCSV()
    {
        $movements = Movement::with('article', 'user')->latest()->get();
        
        $filename = 'movements_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $handle = fopen('php://memory', 'r+');
        
        // Headers
        fputcsv($handle, [
            'ID Mouvement',
            'Article',
            'Type',
            'Quantité',
            'Stock Avant',
            'Stock Après',
            'Date',
            'Utilisateur',
            'Observations'
        ]);
        
        // Data
        foreach ($movements as $movement) {
            fputcsv($handle, [
                $movement->id,
                $movement->article?->name ?? 'N/A',
                $movement->movement_type,
                $movement->quantity,
                $movement->stock_before,
                $movement->stock_after,
                $movement->created_at->format('Y-m-d H:i:s'),
                $movement->user?->name ?? 'System',
                $movement->notes ?? ''
            ]);
        }
        
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }

    /**
     * Rapport des prédictions PDF
     */
    public function reportPredictionsHTML()
    {
        $predictions = Prediction::with('article')
            ->latest('prediction_date')
            ->get();
        
        $totalArticles = Article::count();
        $averageConfidence = Prediction::avg('confidence_score');
        $dateRange = [
            'start' => $predictions->min('prediction_date')?->format('d/m/Y') ?? 'N/A',
            'end' => $predictions->max('prediction_date')?->format('d/m/Y') ?? 'N/A'
        ];
        
        return view('reports.predictions-report', [
            'predictions' => $predictions,
            'totalArticles' => $totalArticles,
            'averageConfidence' => $averageConfidence,
            'dateRange' => $dateRange
        ]);
    }

    /**
     * Rapport des mouvements de stock
     */
    public function reportMovementsHTML()
    {
        $startDate = request('start_date') ? Carbon::parse(request('start_date')) : now()->subMonth();
        $endDate = request('end_date') ? Carbon::parse(request('end_date')) : now();
        
        $movements = Movement::with('article', 'user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();
        
        // Statistics
        $totalMovements = $movements->count();
        $inboundQuantity = $movements->where('movement_type', 'entree')->sum('quantity');
        $outboundQuantity = $movements->where('movement_type', 'sortie')->sum('quantity');
        
        return view('reports.movements-report', [
            'movements' => $movements,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalMovements' => $totalMovements,
            'inboundQuantity' => $inboundQuantity,
            'outboundQuantity' => $outboundQuantity
        ]);
    }

    /**
     * Statistiques pour le dashboard
     */
    public function getDashboardStats()
    {
        $predictions = Prediction::latest('prediction_date')->limit(30)->get();
        $movements = Movement::latest()->limit(30)->get();
        
        // Stats par jour pour les prédictions
        $predictionsByDay = Prediction::selectRaw('DATE(prediction_date) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Stats des mouvements par jour
        $movementsByDay = Movement::selectRaw('DATE(created_at) as date, movement_type, SUM(quantity) as total')
            ->groupBy('date', 'movement_type')
            ->orderBy('date')
            ->get();
        
        return response()->json([
            'predictionsByDay' => $predictionsByDay,
            'movementsByDay' => $movementsByDay,
            'recentPredictions' => $predictions,
            'recentMovements' => $movements
        ]);
    }
}
