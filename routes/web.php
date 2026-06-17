<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\SimulationController;
use App\Http\Controllers\AITestController;
use App\Http\Controllers\AlerteRuptureController;
use App\Http\Controllers\CommandeFournisseurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ModelePredictifController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ImportController;
use Illuminate\Support\Facades\Route;

// Redirection de la racine vers le tableau de bord ou la connexion
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Routes protégées par l'authentification
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export-stocks', [DashboardController::class, 'exportStocksPredictions'])->name('dashboard.export_stocks');

    /**
     * GESTION DES ARTICLES ET IA
     */
    // IMPORTANT : Ces routes doivent être AVANT le resource pour être prioritaire
    
    Route::post('/articles/destroy-multiple', [ArticleController::class, 'destroyMultiple'])
        ->name('articles.destroyMultiple');

    // CRUD Complet des Articles
    Route::resource('articles', ArticleController::class);

    Route::post('/articles/{article}/predict', [ArticleController::class, 'predict'])
        ->name('articles.predict');
    
    // Export/Import Articles
    Route::get('/articles/export/excel', [ArticleController::class, 'exportExcel'])->name('articles.export.excel');
    Route::get('/articles/export/csv', [ArticleController::class, 'exportCsv'])->name('articles.export.csv');
    Route::get('/articles/import', [ArticleController::class, 'showImport'])->name('articles.import.show');
    Route::post('/articles/import', [ArticleController::class, 'importRetail'])->name('articles.import.store');
    Route::post('/articles/import-sample', [ArticleController::class, 'importSample'])->name('articles.import.sample');




    /**
     * INVENTAIRE & MOUVEMENTS
     */
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/{article}', [InventoryController::class, 'show'])->name('inventory.show');

    Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::get('/stocks/clear', fn() => redirect()->route('stocks.index')); // Fallback en cas de requête GET accidentelle
    Route::post('/stocks/clear', [StockController::class, 'clear'])->name('stocks.clear');
    Route::get('/stocks/{stock}', [StockController::class, 'show'])->name('stocks.show')->where('stock', '[0-9]+');
    Route::post('/stocks/{stock}/predict', [StockController::class, 'predict'])->name('stocks.predict')->where('stock', '[0-9]+');

    // Mouvements de stock
    Route::resource('movements', MovementController::class);
    Route::get('/movements/export/jde', [MovementController::class, 'exportJde'])->name('movements.jde.export');

    // Statistiques
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics.index');

    /**
     * ANALYSES, TESTS ET SIMULATIONS
     */
    // Test de connexion IA (Python)
    Route::get('/ai-test', [AITestController::class, 'checkConnection'])->name('ai.test');

    // Historique des prédictions
    Route::resource('predictions', PredictionController::class);
    
    // Export Prédictions
    Route::get('/predictions/export/excel', [PredictionController::class, 'exportExcel'])->name('predictions.export.excel');
    Route::get('/predictions/export/csv', [PredictionController::class, 'exportCsv'])->name('predictions.export.csv');

    // Simulations
    Route::get('/simulations', [SimulationController::class, 'index'])->name('simulations.index');
    Route::post('/simulations/run', [SimulationController::class, 'simulate'])->name('simulations.simulate');

    // Nouveaux modules métier
    Route::resource('fournisseurs', FournisseurController::class)->only(['index', 'show']);
    Route::resource('commande-fournisseurs', CommandeFournisseurController::class)->only(['index', 'show']);
    Route::resource('alertes', AlerteRuptureController::class)->only(['index', 'show']);
    Route::resource('modeles-predictifs', ModelePredictifController::class)->only(['index', 'show']);


    //Import vers python
    Route::get('/imports', [App\Http\Controllers\ImportController::class, 'index'])->name('imports.index');
    Route::get('/imports/template', [App\Http\Controllers\ImportController::class, 'downloadTemplate'])->name('imports.template');
    Route::post('/imports/process', [App\Http\Controllers\ImportController::class, 'store'])->name('imports.process');
    Route::get('/imports/{id}/progress', [App\Http\Controllers\ImportController::class, 'progress'])->name('imports.progress');
    Route::post('/imports/{id}/cancel', [App\Http\Controllers\ImportController::class, 'cancel'])->name('imports.cancel');

    /**
     * GESTION DES UTILISATEURS (ADMIN)
     */
    Route::middleware('admin')->group(function () {
        Route::resource('users', App\Http\Controllers\UserController::class)->except(['show']);
        Route::post('users/{user}/revoke', [App\Http\Controllers\UserController::class, 'revoke'])->name('users.revoke');
        Route::resource('warehouses', App\Http\Controllers\WarehouseController::class)->except(['show']);
    });

    /**
     * PROFIL UTILISATEUR
     */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';