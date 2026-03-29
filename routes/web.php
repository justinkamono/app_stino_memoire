<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\SimulationController;
use App\Http\Controllers\AITestController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Redirection de la racine vers le tableau de bord ou la connexion
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
});

// Routes protégées par l'authentification
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /**
     * GESTION DES ARTICLES ET IA
     */
    // IMPORTANT : Cette route doit être AVANT le resource pour être prioritaire
    

    // CRUD Complet des Articles
    Route::resource('articles', ArticleController::class);

    Route::post('/articles/{article}/predict', [ArticleController::class, 'predict'])
        ->name('articles.predict');

    /**
     * INVENTAIRE & MOUVEMENTS
     */
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/{article}', [InventoryController::class, 'show'])->name('inventory.show');

    // Mouvements de stock
    Route::resource('movements', MovementController::class);
    Route::get('/movements/export/jde', [MovementController::class, 'exportJde'])->name('movements.jde.export');

    /**
     * ANALYSES, TESTS ET SIMULATIONS
     */
    // Test de connexion IA (Python)
    Route::get('/ai-test', [AITestController::class, 'checkConnection'])->name('ai.test');

    // Historique des prédictions
    Route::resource('predictions', PredictionController::class);

    // Simulations
    Route::get('/simulations', [SimulationController::class, 'index'])->name('simulations.index');
    Route::post('/simulations/run', [SimulationController::class, 'simulate'])->name('simulations.simulate');

    /**
     * PROFIL UTILISATEUR
     */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';