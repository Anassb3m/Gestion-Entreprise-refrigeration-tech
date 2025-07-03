<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FactureController;

// Redirect root to login
Route::redirect('/', '/login');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées
Route::middleware('auth')->group(function () {
    // Dashboard (only for manager)
    Route::get('/dashboard', function() {
        $user = auth()->user();
        if ($user->role === 'technicien') {
            return redirect()->route('tache_plannings.index');
        }
        return app(\App\Http\Controllers\HomeController::class)->index();
    })->name('dashboard');
    Route::get('/dashboard/report', function() {
        $user = auth()->user();
        if ($user->role === 'technicien') {
            return redirect()->route('tache_plannings.index');
        }
        return app(\App\Http\Controllers\HomeController::class)->report();
    })->name('dashboard.report');

    // Home
    Route::get('/home', function() {
        $user = auth()->user();
        if ($user->role === 'technicien') {
            return redirect()->route('tache_plannings.index');
        }
        return app(\App\Http\Controllers\HomeController::class)->index();
    })->name('home');

    // Employe
    Route::resource('employes', App\Http\Controllers\EmployeController::class);

    // Article
    Route::resource('articles', App\Http\Controllers\ArticleController::class);

    // Fournisseur
    Route::resource('fournisseurs', App\Http\Controllers\FournisseurController::class);

    // Cheques
    Route::resource('cheques', App\Http\Controllers\ChequeController::class);

    // Factures
    Route::resource('factures', FactureController::class);
    Route::get('factures/{facture}/download', [FactureController::class, 'download'])->name('factures.download');
    // Devis
    Route::resource('devis', App\Http\Controllers\DevisController::class);
    Route::get('devis/{devis}/download', [App\Http\Controllers\DevisController::class, 'download'])->name('devis.download');
    // Bon Commandes
    Route::resource('bon_commandes', App\Http\Controllers\BonCommandeController::class);
    Route::get('bon_commandes/{bonCommande}/download', [App\Http\Controllers\BonCommandeController::class, 'download'])->name('bon_commandes.download');
    // Bon Livraisons
    Route::resource('bon_livraisons', App\Http\Controllers\BonLivraisonController::class);
    Route::get('bon_livraisons/{bonLivraison}/download', [App\Http\Controllers\BonLivraisonController::class, 'download'])->name('bon_livraisons.download');

    // Encaissement Client
    Route::resource('encaissement_clients', App\Http\Controllers\EncaissementClientController::class);

    // Gazoil
    Route::resource('gazoils', App\Http\Controllers\GazoilController::class);

    // Mouvement Stock
    Route::resource('mouvement_stocks', App\Http\Controllers\MouvementStockController::class);

    // Operation Caisse
    Route::resource('operation_caisses', App\Http\Controllers\OperationCaisseController::class);

    // Reparation
    Route::resource('reparations', App\Http\Controllers\ReparationController::class);

    // Tache Planning
    Route::resource('tache_plannings', App\Http\Controllers\TachePlanningController::class);
    Route::post('tache_plannings/{id}/finish', [App\Http\Controllers\TachePlanningController::class, 'finish'])->name('tache_plannings.finish');

    // Rapport
    Route::get('rapport/pdf/{id}', [App\Http\Controllers\RapportController::class, 'pdf'])->name('rapport.pdf');
    Route::resource('rapport', App\Http\Controllers\RapportController::class)->except(['edit', 'update', 'destroy']);
});