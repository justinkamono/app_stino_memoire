<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovementRequest;
use App\Models\Movement;
use App\Models\Article;
use App\Models\MovementHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Movement::with('article')->orderBy('transaction_date', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('article', function ($q) use ($search) {
                    $q->where('designation', 'like', "%{$search}%")
                        ->orWhere('item_code', 'like', "%{$search}%");
                })
                ->orWhere('reference_jde', 'like', "%{$search}%");
            });
        }

        if ($request->filled('article_id')) {
            $query->where('article_id', $request->input('article_id'));
        }

        if ($request->filled('movement_type')) {
            $query->where('movement_type', $request->input('movement_type'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->input('date_to'));
        }

        $movements = $query->paginate(20)->withQueryString();
        $articles = Article::orderBy('designation')->get();

        return view('movements.index', compact('movements', 'articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $articles = Article::orderBy('designation')->get();
        return view('movements.create', compact('articles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MovementRequest $request)
    {
        $validated = $request->validated();

        $article = Article::findOrFail($validated['article_id']);
        $stockDelta = $validated['movement_type'] === 'entree' ? $validated['quantity'] : -$validated['quantity'];
        $newStock = $article->current_stock + $stockDelta;

        if ($newStock < $article->safety_stock) {
            return back()->withInput()->with('error', 'Mouvement refusé : le stock ne peut pas descendre sous le seuil de sécurité de ' . $article->safety_stock . ' unités.');
        }

        DB::transaction(function () use ($validated, &$movement) {
            $movement = Movement::create($validated);

            $article = Article::findOrFail($validated['article_id']);
            $stockDelta = $validated['movement_type'] === 'entree' ? $validated['quantity'] : -$validated['quantity'];
            $stockBefore = $article->current_stock;
            $article->current_stock += $stockDelta;
            $article->save();

            $this->logStockHistory($movement, 'created', $article, $stockBefore, $article->current_stock, 'Création du mouvement');
        });

        return redirect()->route('movements.index')
            ->with('success', 'Mouvement enregistré avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Movement $movement)
    {
        $movement->load('article');
        return view('movements.show', compact('movement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movement $movement)
    {
        $articles = Article::orderBy('designation')->get();
        return view('movements.edit', compact('movement', 'articles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MovementRequest $request, Movement $movement)
    {
        $validated = $request->validated();

        $oldArticle = $movement->article;
        $oldDelta = $movement->movement_type === 'sortie' ? -$movement->quantity : $movement->quantity;
        $oldArticleNewStock = $oldArticle->current_stock - $oldDelta;

        $newArticle = Article::findOrFail($validated['article_id']);
        $newDelta = $validated['movement_type'] === 'entree' ? $validated['quantity'] : -$validated['quantity'];

        if ($oldArticle->id === $newArticle->id) {
            $finalStock = $oldArticle->current_stock - $oldDelta + $newDelta;
            if ($finalStock < $oldArticle->safety_stock) {
                return back()->withInput()->with('error', 'Modification refusée : le stock final descendrait en dessous du seuil de sécurité de ' . $oldArticle->safety_stock . ' unités.');
            }
        } else {
            if ($oldArticleNewStock < $oldArticle->safety_stock) {
                return back()->withInput()->with('error', 'Modification refusée : la suppression de l’ancien mouvement ferait descendre le stock de l’article d’origine sous son seuil de sécurité.');
            }

            $newArticleNewStock = $newArticle->current_stock + $newDelta;
            if ($newArticleNewStock < $newArticle->safety_stock) {
                return back()->withInput()->with('error', 'Modification refusée : l’application du nouveau mouvement ferait descendre le stock sous le seuil de sécurité de ' . $newArticle->safety_stock . ' unités.');
            }
        }

        DB::transaction(function () use ($validated, $movement, $oldArticle, $oldDelta, $newArticle, $newDelta) {
            $oldStockBefore = $oldArticle->current_stock;
            $oldArticle->current_stock -= $oldDelta;
            $oldArticle->save();

            $movement->update($validated);

            $newArticle->refresh();
            $newStockBefore = $newArticle->current_stock;
            $newArticle->current_stock += $newDelta;
            $newArticle->save();

            $this->logStockHistory($movement, 'updated', $newArticle, $newStockBefore, $newArticle->current_stock, 'Mouvement modifié');
        });

        return redirect()->route('movements.index')
            ->with('success', 'Mouvement modifié avec succès.');
    }

    /**
     * Export JDE data for movements.
     */
    public function exportJde()
    {
        $fileName = 'jde_movements_export_' . now()->format('Ymd_His') . '.csv';
        $movements = Movement::with('article')
            ->whereNotNull('reference_jde')
            ->orderBy('transaction_date', 'desc')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $columns = ['reference_jde', 'transaction_date', 'article_code', 'designation', 'quantity', 'production_tonnage', 'current_stock'];

        $callback = function () use ($movements, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($movements as $movement) {
                fputcsv($file, [
                    $movement->reference_jde,
                    $movement->transaction_date?->format('Y-m-d') ?? '',
                    $movement->article->item_code ?? '',
                    $movement->article->designation ?? '',
                    $movement->quantity,
                    $movement->production_tonnage !== null ? number_format($movement->production_tonnage, 2, '.', '') : '',
                    $movement->article->current_stock ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movement $movement)
    {
        $article = $movement->article;
        $stockDelta = $movement->movement_type === 'entree' ? -$movement->quantity : $movement->quantity;
        $newStock = $article->current_stock + $stockDelta;

        if ($newStock < $article->safety_stock) {
            return back()->with('error', 'Suppression refusée : le retrait de ce mouvement ferait descendre le stock sous le seuil de sécurité de ' . $article->safety_stock . ' unités.');
        }

        DB::transaction(function () use ($movement, $article, $stockDelta) {
            $stockBefore = $article->current_stock;
            $article->current_stock += $stockDelta;
            $article->save();

            $this->logStockHistory($movement, 'deleted', $article, $stockBefore, $article->current_stock, 'Mouvement supprimé');

            $movement->delete();
        });

        return redirect()->route('movements.index')
            ->with('success', 'Mouvement supprimé avec succès.');
    }

    protected function logStockHistory(Movement $movement, string $action, Article $article, int $stockBefore, int $stockAfter, string $notes)
    {
        MovementHistory::create([
            'movement_id' => $movement->id,
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'action' => $action,
            'quantity' => $movement->quantity,
            'movement_type' => $movement->movement_type,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'transaction_date' => $movement->transaction_date,
            'reference_jde' => $movement->reference_jde,
            'production_tonnage' => $movement->production_tonnage,
            'notes' => $notes,
        ]);
    }

    /**
     * Get chart data for the last 60 days of movements
     */
    public function getChartData()
    {
        $sixtyDaysAgo = now()->subDays(60)->startOfDay();
        $today = now()->endOfDay();

        // Group movements by date and type
        $movements = Movement::whereBetween('transaction_date', [$sixtyDaysAgo, $today])
            ->selectRaw('DATE(transaction_date) as date, movement_type, SUM(quantity) as total_quantity')
            ->groupBy('date', 'movement_type')
            ->orderBy('date')
            ->get();

        // Prepare labels (dates) and datasets
        $dates = [];
        $entrees = [];
        $sorties = [];

        $currentDate = $sixtyDaysAgo;
        while ($currentDate <= $today) {
            $dateStr = $currentDate->format('Y-m-d');
            $dates[] = $currentDate->format('d/m');

            $entree = $movements->where('date', $dateStr)->where('movement_type', 'entree')->first();
            $sortie = $movements->where('date', $dateStr)->where('movement_type', 'sortie')->first();

            $entrees[] = $entree ? (int)$entree->total_quantity : 0;
            $sorties[] = $sortie ? (int)$sortie->total_quantity : 0;

            $currentDate->addDay();
        }

        return response()->json([
            'labels' => $dates,
            'datasets' => [
                [
                    'label' => 'Entrées (stock +)',
                    'data' => $entrees,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'tension' => 0.3,
                    'fill' => true,
                ],
                [
                    'label' => 'Sorties (stock -)',
                    'data' => $sorties,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'tension' => 0.3,
                    'fill' => true,
                ],
            ],
        ]);
    }
}
