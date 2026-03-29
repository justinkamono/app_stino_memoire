<?php

namespace App\Http\Controllers;

use App\Models\Prediction;
use App\Models\Article;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $predictions = Prediction::with('article')
            ->orderBy('prediction_date', 'desc')
            ->paginate(20);

        return view('predictions.index', compact('predictions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $articles = Article::orderBy('designation')->get();
        return view('predictions.create', compact('articles'));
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
    
}
