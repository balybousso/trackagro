<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\EtapeTracabiliteController;
use App\Http\Controllers\SignalementController;
use App\Http\Controllers\CodeQrController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes protégées (utilisateur connecté)
Route::middleware('auth')->group(function () {

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Produits
    Route::resource('produits', ProduitController::class);

    // Étapes de traçabilité
    Route::resource('etapes', EtapeTracabiliteController::class);

    // Signalements
    Route::resource('signalements', SignalementController::class);

    // QR Code
    Route::get('/qr/{produit}', [CodeQrController::class, 'show'])->name('qr.show');

});

// Scanner QR (accessible sans connexion)
Route::get('/scan/{code}', [CodeQrController::class, 'scan'])->name('qr.scan');

require __DIR__.'/auth.php';
