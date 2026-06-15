<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Article;
use App\Models\Prediction;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    /**
     * Display statistics dashboard
     */
    public function index()
    {
        $sixtyDaysAgo = now()->subDays(60)->startOfDay();
        $today = now()->endOfDay();

        // Statistiques globales
        $totalMovements = Movement::whereBetween('transaction_date', [$sixtyDaysAgo, $today])->count();
        $totalEntrees = Movement::whereBetween('transaction_date', [$sixtyDaysAgo, $today])
            ->where('movement_type', 'entree')
            ->sum('quantity');
        $totalSorties = Movement::whereBetween('transaction_date', [$sixtyDaysAgo, $today])
            ->where('movement_type', 'sortie')
            ->sum('quantity');
        $articles = Article::count();
        $predictions = Prediction::whereBetween('created_at', [$sixtyDaysAgo, $today])->count();

        return view('statistics.index', compact(
            'totalMovements',
            'totalEntrees',
            'totalSorties',
            'articles',
            'predictions',
            'sixtyDaysAgo',
            'today'
        ));
    }
}
