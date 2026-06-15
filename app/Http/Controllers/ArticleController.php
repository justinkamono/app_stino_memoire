<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Movement;
use App\Models\Prediction;
use App\Exports\ArticlesExport;
use App\Imports\RetailInventoryImport;
use App\Jobs\GenerateAIPredictions;
use Illuminate\Http\Request;
use App\Services\PythonIAService;
use Maatwebsite\Excel\Facades\Excel;

class ArticleController extends Controller
{
    /**
     * Affiche la liste des articles avec leurs dernières prédictions.
     */
    public function index(Request $request)
    {
        $query = Article::withCount('movements')
            ->with(['predictions' => function ($query) {
                $query->latest()->limit(1);
            }, 'stockRecord']);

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
    public function show(Article $article, PythonIAService $iaService)
    {
        $movements = $article->movements()
            ->orderBy('transaction_date', 'desc')
            ->take(30)
            ->get();

        $latestPrediction = $article->predictions()->latest()->first();
        $stockRecord = $article->stockRecord;

        $aiResult = session('aiResult');
        if (! $aiResult) {
            $aiResult = $iaService->predictByArticleCode($article->item_code);
        }

        $iaOnline = ($iaService->checkServiceStatus()['status'] ?? 'offline') === 'online';

        return view('articles.show', compact(
            'article',
            'movements',
            'latestPrediction',
            'stockRecord',
            'aiResult',
            'iaOnline'
        ));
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
        $result = $iaService->predictStock($article->item_code);

        if ($result['error'] ?? false) {
            return back()->with('error', 'Erreur IA : ' . ($result['message'] ?? 'Échec de l\'analyse.'));
        }

        return back()
            ->with('success', 'Analyse Optimine 243 terminée pour ' . $article->item_code)
            ->with('aiResult', $result);
    }

    /**
     * Exporte les articles en Excel
     */
    public function exportExcel()
    {
        return Excel::download(new ArticlesExport, 'articles_' . date('Y-m-d_H-i-s') . '.xlsx');
    }

    /**
     * Exporte les articles en CSV
     */
    public function exportCsv()
    {
        return Excel::download(new ArticlesExport, 'articles_' . date('Y-m-d_H-i-s') . '.csv');
    }

    /**
     * Affiche le formulaire d'import
     */
    public function showImport()
    {
        return view('articles.import');
    }

    /**
     * Importe les données depuis le fichier retail_store_inventory.csv
     */
    public function importRetail(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:10240',
        ]);

        try {
            $import = new RetailInventoryImport();
            Excel::import($import, $request->file('file'));

            $articlesCount = count($import->articlesCreated);
            $movementsCount = $import->movementsCreated;
            $errorCount = $import->errorCount;

            $message = "✓ Import réussi ! ";
            $message .= $articlesCount . " article(s) créé(s) ou mis à jour, ";
            $message .= $movementsCount . " mouvement(s) enregistré(s)";

            if ($errorCount > 0) {
                $message .= " avec $errorCount erreur(s)";
            }

            if (!empty($import->errors)) {
                $errorDetails = implode(" | ", array_slice($import->errors, 0, 5));
                if (count($import->errors) > 5) {
                    $errorDetails .= " ... et " . (count($import->errors) - 5) . " autres erreurs";
                }
                $message .= ". Détails: " . $errorDetails;
            }

            $message .= " • Les articles auront besoin de 5+ mouvements pour les analyses IA.";

            GenerateAIPredictions::dispatch();
            $message .= " Génération de prédictions en cours...";

            return redirect()->route('articles.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Import CSV Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Erreur lors de l\'import : ' . $e->getMessage());
        }
    }

    /**
     * Importe un sample du fichier pour tester (100 premières lignes)
     */
    public function importSample(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:10240',
        ]);

        try {
            $file = $request->file('file');
            $handle = fopen($file->getRealPath(), 'r');
            
            $tempFile = storage_path('app/import_sample_' . time() . '.csv');
            $tempHandle = fopen($tempFile, 'w');
            
            $lineCount = 0;
            while ($line = fgets($handle) && $lineCount < 101) {
                fwrite($tempHandle, $line);
                $lineCount++;
            }
            
            fclose($handle);
            fclose($tempHandle);

            $import = new RetailInventoryImport();
            Excel::import($import, $tempFile);

            $articlesCount = count($import->articlesCreated);
            $movementsCount = $import->movementsCreated;

            unlink($tempFile);

            $message = "✓ Import Sample réussi ! " . $articlesCount . " article(s) et " . $movementsCount . " mouvement(s)";
            if (!empty($import->errors)) {
                foreach (array_slice($import->errors, 0, 2) as $error) {
                    $message .= " • " . $error;
                }
            }

            return redirect()->route('articles.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Import Sample Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Erreur lors de l\'import du sample : ' . $e->getMessage());
        }
    }

    /**
     * Supprime plusieurs articles en même temps avec tous leurs mouvements et prédictions
     */
    public function destroyMultiple(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|string',
        ]);

        $ids = array_filter(array_map('intval', explode(',', $validated['ids'])));

        if (empty($ids)) {
            return redirect()->route('articles.index')
                ->with('error', 'Aucun article sélectionné.');
        }

        try {
            $articlesDeleted = 0;
            $movementsDeleted = 0;
            $predictionsDeleted = 0;

            foreach ($ids as $id) {
                $article = Article::find($id);

                if (!$article) {
                    continue;
                }

                $movementsCount = $article->movements()->count();
                $predictionsCount = $article->predictions()->count();

                $article->predictions()->delete();
                $predictionsDeleted += $predictionsCount;

                $article->movements()->delete();
                $movementsDeleted += $movementsCount;

                $article->delete();
                $articlesDeleted++;
            }

            $message = "✓ Suppression réussie ! ";
            $message .= "$articlesDeleted article(s) supprimé(s), ";
            $message .= "$movementsDeleted mouvement(s) supprimé(s), ";
            $message .= "$predictionsDeleted prédiction(s) supprimée(s)";

            return redirect()->route('articles.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Bulk Delete Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }
}