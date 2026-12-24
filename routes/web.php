<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\JobBillingController;
use App\Http\Controllers\OrganizationRegistrationController;
use App\Http\Controllers\PasswordRecoveryController;
use App\Http\Controllers\ServiceCatalogController;
use App\Http\Controllers\StaffInvitationController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/ready', \App\Http\Controllers\ReadinessController::class)->middleware('throttle:30,1');

// Redirect root to login
Route::redirect('/', '/login');

Route::post('/visite', [AuthController::class, 'enterDemo'])->middleware('throttle:12,1')->name('demo.enter');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::middleware(['guest', 'throttle:6,1'])->group(function () {
    Route::view('/forgot-password', 'auth.passwords.email')->name('password.request');
    Route::post('/forgot-password', [PasswordRecoveryController::class, 'send'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordRecoveryController::class, 'form'])->name('password.reset');
    Route::post('/reset-password', [PasswordRecoveryController::class, 'update'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [OrganizationRegistrationController::class, 'create'])
    ->middleware('guest')
    ->name('organizations.register');
Route::post('/register', [OrganizationRegistrationController::class, 'store'])
    ->middleware(['guest', 'throttle:10,1'])
    ->name('organizations.register.store');
Route::get('/staff-invitations/{token}', [StaffInvitationController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('staff-invitations.show');
Route::post('/staff-invitations/{token}', [StaffInvitationController::class, 'accept'])
    ->middleware('throttle:10,1')
    ->name('staff-invitations.accept');

// Routes protégées
Route::middleware('auth')->group(function () {
    Route::get('/service-catalog', [ServiceCatalogController::class, 'index'])->name('service-catalog.index');
    Route::post('/service-catalog/customers', [ServiceCatalogController::class, 'storeCustomer'])->name('service-catalog.customers.store');
    Route::post('/service-catalog/sites', [ServiceCatalogController::class, 'storeSite'])->name('service-catalog.sites.store');
    Route::post('/service-catalog/assets', [ServiceCatalogController::class, 'storeAsset'])->name('service-catalog.assets.store');

    Route::get('/work-orders', [WorkOrderController::class, 'index'])->name('work-orders.index');
    Route::get('/work-orders/create', [WorkOrderController::class, 'create'])->name('work-orders.create');
    Route::post('/work-orders', [WorkOrderController::class, 'store'])->name('work-orders.store');
    Route::get('/work-orders/{workOrder}', [WorkOrderController::class, 'show'])->name('work-orders.show');
    Route::post('/work-orders/{workOrder}/schedule', [WorkOrderController::class, 'schedule'])->name('work-orders.schedule');
    Route::patch('/work-orders/{workOrder}/status', [WorkOrderController::class, 'changeStatus'])->name('work-orders.status');

    Route::post('/work-orders/{workOrder}/parts', [JobBillingController::class, 'parts'])->name('jobs.parts');
    Route::middleware('role:manager')->group(function () {
        Route::post('/work-orders/{workOrder}/draft', [JobBillingController::class, 'draft'])->name('jobs.draft');
        Route::post('/work-orders/{workOrder}/issue', [JobBillingController::class, 'issue'])->name('jobs.issue');
        Route::post('/factures/{facture}/payments', [JobBillingController::class, 'payment'])->name('jobs.payment');
    });

    // Dashboard (only for manager)
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->role === 'technicien') {
            return redirect()->route('work-orders.index');
        }

        return app(\App\Http\Controllers\HomeController::class)->index();
    })->name('dashboard');
    Route::get('/dashboard/report', function () {
        $user = auth()->user();
        if ($user->role === 'technicien') {
            return redirect()->route('tache_plannings.index');
        }

        return app(\App\Http\Controllers\HomeController::class)->report();
    })->name('dashboard.report');

    // Home
    Route::get('/home', function () {
        $user = auth()->user();
        if ($user->role === 'technicien') {
            return redirect()->route('tache_plannings.index');
        }

        return app(\App\Http\Controllers\HomeController::class)->index();
    })->name('home');

    // Employe
    Route::post('employes/{employe}/invite', [App\Http\Controllers\EmployeController::class, 'invite'])->name('employes.invite');
    Route::resource('employes', App\Http\Controllers\EmployeController::class);

    // Article
    Route::resource('articles', App\Http\Controllers\ArticleController::class);

    // Fournisseur
    Route::resource('fournisseurs', App\Http\Controllers\FournisseurController::class);

    Route::middleware('role:manager')->group(function () {
        Route::get('company', [App\Http\Controllers\CompanyController::class, 'edit'])->name('company.edit');
        Route::put('company', [App\Http\Controllers\CompanyController::class, 'update'])->name('company.update');
        // Cheques
        Route::resource('cheques', App\Http\Controllers\ChequeController::class);

        Route::post('factures/{facture}/transition', [FactureController::class, 'transition'])->name('factures.transition');
        // Factures
        Route::resource('factures', FactureController::class);
        Route::get('factures/{facture}/download', [FactureController::class, 'download'])->name('factures.download');
        // Devis
        Route::resource('devis', App\Http\Controllers\DevisController::class)->parameters(['devis' => 'devis']);
        Route::get('devis/{devis}/download', [App\Http\Controllers\DevisController::class, 'download'])->name('devis.download');
        // Bon Commandes
        Route::resource('bon_commandes', App\Http\Controllers\BonCommandeController::class);
        Route::get('bon_commandes/{bonCommande}/download', [App\Http\Controllers\BonCommandeController::class, 'download'])->name('bon_commandes.download');
        // Bon Livraisons
        Route::resource('bon_livraisons', App\Http\Controllers\BonLivraisonController::class);
        Route::get('bon_livraisons/{bonLivraison}/download', [App\Http\Controllers\BonLivraisonController::class, 'download'])->name('bon_livraisons.download');

        // Encaissement Client
        Route::resource('encaissement_clients', App\Http\Controllers\EncaissementClientController::class);

    });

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
    Route::get('rapport/{rapport}/photo', [App\Http\Controllers\RapportController::class, 'photo'])->name('rapport.photo');
    Route::get('rapport/pdf/{id}', [App\Http\Controllers\RapportController::class, 'pdf'])->name('rapport.pdf');
    Route::resource('rapport', App\Http\Controllers\RapportController::class)->except(['edit', 'update', 'destroy']);
});
