<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Movement;
use App\Models\Prediction;
use Illuminate\Http\Request;
use App\Services\PythonIAService;

class ArticleController extends Controller
{
    /**
     * Affiche la liste des articles avec leurs dernières prédictions.
     */
    public function index(Request $request)
    {
        // Récupère tous les articles avec la prédiction la plus récente
        $query = Article::with(['predictions' => function($query) {
            $query->latest()->limit(1);
        }]);

        // Ajouter le filtre de recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('item_code', 'like', '%' . $search . '%')
                  ->orWhere('designation', 'like', '%' . $search . '%')
                  ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        $articles = $query->get();
        $search = $request->input('search', '');

        return view('articles.index', compact('articles', 'search'));
    }

    /**
     * Affiche le formulaire de création d'un article.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Enregistre un nouvel article dans la base de données.
     */
    public function store(Request $request)
    {
        // On pré-traite la checkbox avant la validation pour éviter les conflits
        $request->merge([
            'is_critical' => $request->has('is_critical') ? true : false,
        ]);

        $validated = $request->validate([
            'item_code'      => 'required|string|max:255|unique:articles',
            'designation'    => 'required|string|max:255',
            'category'       => 'required|in:A,B,C',
            'unit_price'     => 'required|numeric|min:0',
            'lead_time_days' => 'required|integer|min:1',
            'current_stock'  => 'required|integer|min:0',
            'safety_stock'   => 'required|integer|min:0',
            'is_critical'    => 'required|boolean',
        ]);

        Article::create($validated);

        return redirect()->route('articles.index')
            ->with('success', 'L\'article ' . $validated['item_code'] . ' a été créé avec succès.');
    }

    /**
     * Affiche les détails d'un article, son historique et sa prédiction IA.
     */
    public function show(Article $article)
    {
        $movements = $article->movements()
            ->orderBy('transaction_date', 'desc')
            ->take(30)
            ->get();
        
        $latestPrediction = $article->predictions()->latest()->first();
        
        return view('articles.show', compact('article', 'movements', 'latestPrediction'));
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    /**
     * Met à jour les informations d'un article.
     */
    public function update(Request $request, Article $article)
    {
        // On pré-traite la checkbox
        $request->merge([
            'is_critical' => $request->has('is_critical') ? true : false,
        ]);

        $validated = $request->validate([
            'item_code'      => 'required|string|max:255|unique:articles,item_code,' . $article->id,
            'designation'    => 'required|string|max:255',
            'category'       => 'required|in:A,B,C',
            'unit_price'     => 'required|numeric|min:0',
            'lead_time_days' => 'required|integer|min:1',
            'current_stock'  => 'required|integer|min:0',
            'safety_stock'   => 'required|integer|min:0',
            'is_critical'    => 'required|boolean',
        ]);

        $article->update($validated);

        return redirect()->route('articles.index')
            ->with('success', 'L\'article ' . $article->item_code . ' a été mis à jour.');
    }

    /**
     * Supprime un article s'il n'a pas d'historique.
     */
    public function destroy(Article $article)
    {
        if ($article->movements()->count() > 0) {
            return redirect()->route('articles.index')
                ->with('error', 'Action impossible : Cet article possède un historique de mouvements (sécurité des données).');
        }

        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', 'Article supprimé avec succès.');
    }

    /**
     * Action pour déclencher l'analyse IA.
     */
    public function predict(Article $article, PythonIAService $iaService)
    {
        if ($article->movements()->count() < 5) {
            return back()->with('error', 'Impossible de lancer l’analyse : cet article doit avoir au moins 5 mouvements.');
        }

        $result = $iaService->predictStock($article->id);

        if (isset($result['error']) && $result['error']) {
            return back()->with('error', 'Erreur IA : ' . $result['message']);
        }

        return back()->with('success', 'Analyse IA terminée pour ' . $article->designation);
    }
}