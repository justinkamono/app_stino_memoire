<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display a listing of the critical inventory items.
     */
    public function index(Request $request)
    {
        $articles = Article::query()
            ->where('is_critical', true)
            ->orderBy('current_stock', 'asc')
            ->get();

        foreach ($articles as $article) {
            $rec = $this->aiRecommendation($article);

            // Attach computed fields for the view.
            $article->safety_stock = $rec['safety_stock'];
            $article->reorder_point = $rec['reorder_point'];
            $article->recommended_order_qty = $rec['recommended_order_qty'];
            $article->is_rupture_imminente = $rec['is_rupture_imminente'];
        }

        return view('articles.index', compact('articles'));
    }

    /**
     * Display the specified critical article details.
     */
    public function show(Article $article)
    {
        $this->authorizeCriticalArticle($article);

        $movements = $article->movements()
            ->orderBy('transaction_date', 'desc')
            ->take(30)
            ->get();

        $rec = $this->aiRecommendation($article);

        $article->safety_stock = $rec['safety_stock'];
        $article->reorder_point = $rec['reorder_point'];
        $article->recommended_order_qty = $rec['recommended_order_qty'];
        $article->is_rupture_imminente = $rec['is_rupture_imminente'];

        return view('articles.show', compact('article', 'movements'));
    }

    private function aiRecommendation(Article $article): array
    {
        // Fictive model: safety stock is derived from lead time.
        $safetyStock = max(10, (int) ceil($article->lead_time_days * 0.5));
        $reorderPoint = $safetyStock; // reorder when stock falls below safety stock

        $isRuptureImminente = (int) $article->current_stock <= $reorderPoint;

        // If stock is below reorder point, recommend ordering enough to reach 2x safety stock.
        $targetStock = 2 * $safetyStock;
        $recommended = max(0, (int) $targetStock - (int) $article->current_stock);

        return [
            'safety_stock' => $safetyStock,
            'reorder_point' => $reorderPoint,
            'recommended_order_qty' => $recommended,
            'is_rupture_imminente' => $isRuptureImminente,
        ];
    }

    private function authorizeCriticalArticle(Article $article): void
    {
        // Keep the route focused on "critical articles" as requested.
        if (! $article->is_critical) {
            abort(404);
        }
    }
}

