<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommercantController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LivreurController;
use App\Http\Controllers\Admin\VilleController;
use App\Http\Controllers\Admin\CommandeController;
use App\Http\Controllers\Admin\FactureController as AdminFactureController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\RetourController as AdminRetourController;
use App\Http\Controllers\Livreur\DashboardController;
use App\Http\Controllers\Commercant\RamassageController;
use App\Http\Controllers\Commercant\RetourController;
use App\Http\Controllers\Commercant\FactureController;
use App\Http\Controllers\Commercant\ProduitController;
use App\Http\Controllers\Commercant\BlacklistController;
use App\Http\Controllers\Commercant\ProfileController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/commercant/dashboard');
    }
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::get('/commercant/dashboard', [CommercantController::class, 'dashboard']);
    Route::get('/commercant/commandes', [CommercantController::class, 'index']);
    Route::get('/commercant/commandes/create', [CommercantController::class, 'create']);
    Route::post('/commercant/commandes', [CommercantController::class, 'store']);
    Route::get('/commercant/commandes/{id}/edit', [CommercantController::class, 'edit']);
    Route::put('/commercant/commandes/{id}', [CommercantController::class, 'update']);
    Route::put('/commercant/commandes/{id}/annuler', [CommercantController::class, 'annuler']);
    Route::post('/commercant/commandes/{id}/supprimer', [CommercantController::class, 'supprimer'])->name('commercant.commandes.supprimer');
    Route::get('/commercant/commandes/{id}/suivi', [CommercantController::class, 'suivi']);

    Route::get('/notifications', [CommercantController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/lire', [CommercantController::class, 'marquerLues'])->name('notifications.lire');
    Route::post('/notifications/mark-all-read', [CommercantController::class, 'marquerToutesLues'])->name('commercant.notifications.markAllRead');
    Route::post('/notifications/{id}/mark-read', function($id) {
        auth()->user()->notifications()->findOrFail($id)->markAsRead();
        return back();
    })->name('commercant.notifications.markRead');

    Route::get('/commercant/ramassages', [RamassageController::class, 'index'])->name('commercant.ramassages.index');
    Route::get('/commercant/ramassages/create', [RamassageController::class, 'create'])->name('commercant.ramassages.create');
    Route::post('/commercant/ramassages', [RamassageController::class, 'store'])->name('commercant.ramassages.store');

    Route::get('/commercant/retours', [RetourController::class, 'index'])->name('commercant.retours.index');
    Route::get('/commercant/retours/create', [RetourController::class, 'create'])->name('commercant.retours.create');
    Route::post('/commercant/retours', [RetourController::class, 'store'])->name('commercant.retours.store');

    Route::get('/commercant/factures', [FactureController::class, 'index'])->name('commercant.factures.index');
    Route::get('/commercant/factures/non-factures', [FactureController::class, 'nonFactures'])->name('commercant.factures.non_factures');
    Route::get('/commercant/factures/{id}/pdf', [FactureController::class, 'pdf'])->name('commercant.factures.pdf');
    Route::get('/commercant/factures/{id}', [FactureController::class, 'show'])->name('commercant.factures.show');

    Route::get('/commercant/blacklist', [BlacklistController::class, 'index'])->name('commercant.blacklist.index');
    Route::post('/commercant/blacklist', [BlacklistController::class, 'store'])->name('commercant.blacklist.store');
    Route::delete('/commercant/blacklist/{id}', [BlacklistController::class, 'destroy'])->name('commercant.blacklist.destroy');

    Route::get('/commercant/produits', [ProduitController::class, 'index'])->name('commercant.produits.index');
    Route::get('/commercant/produits/create', [ProduitController::class, 'create'])->name('commercant.produits.create');
    Route::post('/commercant/produits', [ProduitController::class, 'store'])->name('commercant.produits.store');
    Route::get('/commercant/produits/{id}/edit', [ProduitController::class, 'edit'])->name('commercant.produits.edit');
    Route::put('/commercant/produits/{id}', [ProduitController::class, 'update'])->name('commercant.produits.update');
    Route::delete('/commercant/produits/{id}', [ProduitController::class, 'destroy'])->name('commercant.produits.destroy');

    Route::get('/commercant/aide', function() {
        return view('commercant.aide');
    })->name('commercant.aide');

    Route::get('/profil', [App\Http\Controllers\ProfileController::class, 'show'])->name('profil.show');
    Route::put('/profil', [App\Http\Controllers\ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profil.password');

    Route::post('/livreur/notifications/{id}/lue', function ($id) {
        auth()->user()->notifications()->find($id)?->markAsRead();
        return back();
    })->name('livreur.notif.lue');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('livreurs', LivreurController::class);

    Route::get('/commercants', [AdminController::class, 'commercants'])->name('commercants.index');
    Route::get('/commercants/create', [AdminController::class, 'createCommercant'])->name('commercants.create');
    Route::post('/commercants', [AdminController::class, 'storeCommercant'])->name('commercants.store');
    Route::get('/commercants/{id}/edit', [AdminController::class, 'editCommercant'])->name('commercants.edit');
    Route::put('/commercants/{id}', [AdminController::class, 'updateCommercant'])->name('commercants.update');
    Route::delete('/commercants/{id}', [AdminController::class, 'destroyCommercant'])->name('commercants.destroy');

    Route::resource('villes', VilleController::class);
    Route::get('/commandes', [CommandeController::class, 'index'])->name('commandes.index');
    Route::get('/commandes/{id}', [CommandeController::class, 'show'])->name('commandes.show');
    Route::post('/commandes/{id}/affecter', [CommandeController::class, 'affecter'])->name('commandes.affecter');
    Route::post('/commandes/{id}/supprimer', [CommandeController::class, 'supprimer'])->name('commandes.supprimer');

    Route::get('/factures', [AdminFactureController::class, 'index'])->name('factures.index');
    Route::post('/factures/generate', [AdminFactureController::class, 'generate'])->name('factures.generate');
    Route::put('/factures/{id}/payer', [AdminFactureController::class, 'payer'])->name('factures.payer');
    Route::put('/factures/{id}/frais', [AdminFactureController::class, 'updateFrais'])->name('factures.updateFrais');
    Route::delete('/factures/{id}', [AdminFactureController::class, 'destroy'])->name('factures.destroy');

    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/mark-all-read', function() {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Toutes les notifications marquées comme lues.');
    })->name('notifications.markAllRead');
    Route::post('/notifications/{id}/mark-read', function($id) {
        auth()->user()->notifications()->findOrFail($id)->markAsRead();
        return back();
    })->name('notifications.markRead');

    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::get('/retours', [AdminRetourController::class, 'index'])->name('retours.index');
    Route::post('/retours/{id}/affecter', [AdminRetourController::class, 'affecter'])->name('retours.affecter');
    Route::post('/retours/commande/{id}/affecter', [AdminRetourController::class, 'affecterCommande'])->name('retours.affecterCommande');
    Route::post('/retours/{id}/retourne', [AdminRetourController::class, 'retourne'])->name('retours.retourne');
    Route::post('/retours/{id}/annuler', [AdminRetourController::class, 'annuler'])->name('retours.annuler');
});

Route::middleware(['auth', 'livreur'])->prefix('livreur')->name('livreur.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/commandes', [DashboardController::class, 'commandes'])->name('commandes');
    Route::post('/commandes/{id}/statut', [DashboardController::class, 'changerStatut'])->name('changerStatut');
    Route::get('/commandes/{id}', [DashboardController::class, 'show'])->name('commandes.show');
    Route::get('/historique', [DashboardController::class, 'historique'])->name('historique');
    Route::get('/gains', [DashboardController::class, 'gains'])->name('gains');
    Route::get('/notifications', [DashboardController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/mark-all-read', [DashboardController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::get('/retours', [DashboardController::class, 'retours'])->name('retours');
    Route::post('/retours/{id}/en-cours', [DashboardController::class, 'retourEnCours'])->name('retours.enCours');
    Route::post('/retours/{id}/au-depot', [DashboardController::class, 'retourAuDepot'])->name('retours.auDepot');
});