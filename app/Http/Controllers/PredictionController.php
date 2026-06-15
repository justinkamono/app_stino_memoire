<?php

namespace App\Http\Controllers;

use App\Exports\PredictionsExport;
use App\Models\Article;
use App\Models\Prediction;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PredictionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (auth()->check() && auth()->user()->isAdmin() && !$request->has('warehouse')) {
            $warehouses = \App\Models\Stock::whereNotNull('warehouse')->distinct()->pluck('warehouse');
            return view('predictions.warehouses', compact('warehouses'));
        }

        $query = Prediction::with(['article', 'article.stockRecord'])
            ->orderBy('prediction_date', 'desc');

        if (auth()->check() && auth()->user()->isAdmin() && $request->has('warehouse')) {
            $warehouse = $request->input('warehouse');
            $query->whereHas('article.stockRecord', function ($q) use ($warehouse) {
                $q->where('warehouse', $warehouse);
            });
        }

        // Ajouter le filtre de recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('article', function ($q) use ($search) {
                $q->where('item_code', 'like', '%'.$search.'%')
                    ->orWhere('designation', 'like', '%'.$search.'%');
            })->orWhere('confidence_score', 'like', '%'.$search.'%');
        }

        $predictions = $query->paginate(20);
        $search = $request->input('search', '');

        return view('predictions.index', compact('predictions', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $articles = Article::orderBy('designation')->get();

        return view('predictions.create', compact('articles,p'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'prediction_date' => 'required|date',
            'target_period' => 'required|date|after_or_equal:prediction_date',
            'predicted_demand' => 'required|integer|min:0',
            'suggested_reorder_point' => 'required|integer|min:0',
            'suggested_eoq' => 'required|integer|min:0',
            'confidence_score' => 'required|numeric|min:0|max:100',
        ]);

        Prediction::create($validated);

        return redirect()->route('predictions.index')
            ->with('success', 'Prédiction créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prediction $prediction)
    {
        $prediction->load('article');

        return view('predictions.show', compact('prediction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prediction $prediction)
    {
        $articles = Article::orderBy('designation')->get();

        return view('predictions.edit', compact('prediction', 'articles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prediction $prediction)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'prediction_date' => 'required|date',
            'target_period' => 'required|date|after_or_equal:prediction_date',
            'predicted_demand' => 'required|integer|min:0',
            'suggested_reorder_point' => 'required|integer|min:0',
            'suggested_eoq' => 'required|integer|min:0',
            'confidence_score' => 'required|numeric|min:0|max:100',
        ]);

        $prediction->update($validated);

        return redirect()->route('predictions.index')
            ->with('success', 'Prédiction modifiée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prediction $prediction)
    {
        $prediction->delete();

        return redirect()->route('predictions.index')
            ->with('success', 'Prédiction supprimée avec succès.');
    }

    /**
     * Exporte les prédictions en Excel
     */
    public function exportExcel()
    {
        return Excel::download(new PredictionsExport, 'predictions_'.date('Y-m-d_H-i-s').'.xlsx');
    }

    /**
     * Exporte les prédictions en CSV
     */
    public function exportCsv()
    {
        return Excel::download(new PredictionsExport, 'predictions_'.date('Y-m-d_H-i-s').'.csv');
    }
}
