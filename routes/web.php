<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArrangementController;

/*
|--------------------------------------------------------------------------
| 1. ROUTES D'AUTHENTIFICATION
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| 2. ROUTES PROTÉGÉES (Connectés seulement)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // --- GESTION DU PROFIL ---
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- GESTION DES PARTITIONS ---
    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');
    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');
    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');

    // --- GESTION DES ARRANGEMENTS ---
    // Création d'un arrangement pour une partition
    Route::get('/partitions/{partition}/arrangements/create', [ArrangementController::class, 'create'])->name('arrangements.create');
    Route::post('/partitions/{partition}/arrangements', [ArrangementController::class, 'store'])->name('arrangements.store');

    // Edition / mise à jour d'un arrangement
    Route::get('/arrangements/{arrangement}/edit', [ArrangementController::class, 'edit'])->name('arrangements.edit');
    Route::put('/arrangements/{arrangement}', [ArrangementController::class, 'update'])->name('arrangements.update');

    // Suppression d'un arrangement
    Route::delete('/arrangements/{arrangement}', [ArrangementController::class, 'destroy'])->name('arrangements.destroy');
});

/*
|--------------------------------------------------------------------------
| 3. ROUTES PUBLIQUES
|--------------------------------------------------------------------------
*/

// Accueil
Route::get('/', [PartitionController::class, 'index'])->name('accueil');

// Pages statiques
Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');

// Liste des partitions
Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');

// Voir une partition (Détail) - doit être **après** les routes create pour éviter les conflits
Route::get('/partitions/{partition}', [PartitionController::class, 'show'])->name('partitions.show');
Route::get('/partitions/{partition}/download', [PartitionController::class, 'download'])->name('partitions.download');
