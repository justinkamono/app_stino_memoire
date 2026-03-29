<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Article;
use Illuminate\Http\Request;

class MovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movements = Movement::with('article')
            ->orderBy('transaction_date', 'desc')
            ->paginate(20);

        return view('movements.index', compact('movements'));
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'quantity' => 'required|integer',
            'transaction_date' => 'required|date',
            'production_tonnage' => 'nullable|numeric|min:0',
            'reference_jde' => 'nullable|string|max:255',
        ]);

        Movement::create($validated);

        // Update article stock
        $article = Article::find($validated['article_id']);
        $article->current_stock += $validated['quantity'];
        $article->save();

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
    public function update(Request $request, Movement $movement)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'quantity' => 'required|integer',
            'transaction_date' => 'required|date',
            'production_tonnage' => 'nullable|numeric|min:0',
            'reference_jde' => 'nullable|string|max:255',
        ]);

        // Reverse previous stock change
        $oldArticle = $movement->article;
        $oldArticle->current_stock -= $movement->quantity;
        $oldArticle->save();

        $movement->update($validated);

        // Apply new stock change
        $newArticle = Article::find($validated['article_id']);
        $newArticle->current_stock += $validated['quantity'];
        $newArticle->save();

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
        // Reverse stock change
        $article = $movement->article;
        $article->current_stock -= $movement->quantity;
        $article->save();

        $movement->delete();

        return redirect()->route('movements.index')
            ->with('success', 'Mouvement supprimé avec succès.');
    }
}
