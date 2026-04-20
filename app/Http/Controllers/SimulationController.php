<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Movement;
use Illuminate\Http\Request;

class SimulationController extends Controller
{
    public function index()
    {
        $articles = Article::with('movements')->get();
        
        return view('simulations.index', compact('articles'));
    }

    public function simulate(Request $request)
    {
        $validated = $request->validate([
            'increase_percentage' => 'required|numeric|min:0.1|max:500',
        ]);

        $percentage = $validated['increase_percentage'];
        $articles = Article::with('movements')->get();

        // Calculer les statistiques actuelles
        $currentStats = $this->calculateStats($articles);

        // Calculer les statistiques simulées
        $simulatedStats = $this->calculateSimulatedStats($articles, $percentage);

        return response()->json([
            'success' => true,
            'percentage' => $percentage,
            'current' => $currentStats,
            'simulated' => $simulatedStats,
            'impact' => $this->calculateImpact($currentStats, $simulatedStats),
        ]);
    }

    private function calculateStats($articles)
    {
        $byArticle = [];
        $totalQuantity = 0;
        $totalMovements = 0;
        $articlesWithCriticalStock = 0;

        foreach ($articles as $article) {
            $movements = $article->movements()->get();
            $quantity = $movements->sum('quantity');
            $count = $movements->count();

            $byArticle[$article->id] = [
                'item_code' => $article->item_code,
                'designation' => $article->designation,
                'quantity' => $quantity,
                'movements_count' => $count,
                'current_stock' => $article->current_stock,
                'is_critical' => $article->is_critical,
            ];

            $totalQuantity += $quantity;
            $totalMovements += $count;

            if ($article->is_critical) {
                $articlesWithCriticalStock++;
            }
        }

        return [
            'total_quantity' => $totalQuantity,
            'total_movements' => $totalMovements,
            'articles_with_critical_stock' => $articlesWithCriticalStock,
            'articles_count' => count($articles),
            'by_article' => $byArticle,
        ];
    }

    private function calculateSimulatedStats($articles, $percentage)
    {
        $byArticle = [];
        $totalQuantity = 0;
        $totalMovements = 0;
        $articlesWithCriticalStock = 0;
        $multiplier = 1 + ($percentage / 100);

        foreach ($articles as $article) {
            $movements = $article->movements()->get();
            
            // Augmenter les mouvements simulés
            $simulatedQuantity = round($movements->sum('quantity') * $multiplier);
            $simulatedCount = ceil($movements->count() * $multiplier);

            // Stock simulé après augmentation
            $simulatedStock = round($article->current_stock - ($simulatedQuantity - $movements->sum('quantity')));

            $byArticle[$article->id] = [
                'item_code' => $article->item_code,
                'designation' => $article->designation,
                'quantity' => $simulatedQuantity,
                'movements_count' => $simulatedCount,
                'current_stock' => $simulatedStock,
                'is_critical' => $simulatedStock <= 10, // Considérer critique si < 10 après simulation
                'stock_change' => $simulatedStock - $article->current_stock,
            ];

            $totalQuantity += $simulatedQuantity;
            $totalMovements += $simulatedCount;

            if ($simulatedStock <= 10) {
                $articlesWithCriticalStock++;
            }
        }

        return [
            'total_quantity' => $totalQuantity,
            'total_movements' => $totalMovements,
            'articles_with_critical_stock' => $articlesWithCriticalStock,
            'articles_count' => count($articles),
            'by_article' => $byArticle,
        ];
    }

    private function calculateImpact($current, $simulated)
    {
        return [
            'quantity_change' => $simulated['total_quantity'] - $current['total_quantity'],
            'quantity_change_percent' => $current['total_quantity'] > 0 
                ? round((($simulated['total_quantity'] - $current['total_quantity']) / $current['total_quantity']) * 100, 2)
                : 0,
            'movements_change' => $simulated['total_movements'] - $current['total_movements'],
            'critical_articles_change' => $simulated['articles_with_critical_stock'] - $current['articles_with_critical_stock'],
            'articles_becoming_critical' => $this->getArticlesBecomingCritical($current, $simulated),
        ];
    }

    private function getArticlesBecomingCritical($current, $simulated)
    {
        $articles = [];

        foreach ($simulated['by_article'] as $id => $simArticle) {
            $currArticle = $current['by_article'][$id] ?? null;

            if ($currArticle && !$currArticle['is_critical'] && $simArticle['is_critical']) {
                $articles[] = [
                    'item_code' => $simArticle['item_code'],
                    'designation' => $simArticle['designation'],
                    'current_stock' => $currArticle['current_stock'],
                    'simulated_stock' => $simArticle['current_stock'],
                ];
            }
        }

        return $articles;
    }
}
