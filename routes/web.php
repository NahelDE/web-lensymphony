<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArrangementController;

/* ==========================================================================
 * ROUTES PUBLIQUES
 * Accessibles par : Tout le monde (Visiteurs, Non-Vérifiés, Vérifiés)
 * ========================================================================== */
Route::get('/', [PartitionController::class, 'home'])->name('accueil');
Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');
Route::get('/partitions/{partition}', [PartitionController::class, 'show'])->name('partitions.show');

Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');


/* ==========================================================================
 * ROUTES AUTHENTIFIÉES MAIS RESTREINTES
 * Accessibles par : Tout utilisateur connecté (Vérifié ou NON)
 * ========================================================================== */
Route::middleware('auth')->group(function () {
    // On laisse l'accès au profil de base pour qu'il puisse au moins se déconnecter
    // ou voir ses infos, mais tu peux aussi déplacer cela dans 'verified' si tu veux être strict.
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
});


/* ==========================================================================
 * ROUTES PRIVILÉGIÉES (BONUS)
 * Accessibles par : Utilisateurs connectés ET ayant validé leur e-mail
 * ========================================================================== */
Route::middleware(['auth', 'verified'])->group(function () {

    /* --- ÉDITION PROFIL --- */
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /* --- PARTITIONS (CRUD) --- */
    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');
    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');
    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');

    /* --- TÉLÉCHARGEMENTS --- */
    Route::get('/partitions/{partition}/download/musicxml', [PartitionController::class, 'downloadMusicXML'])->name('partitions.download.musicxml');
    Route::get('/partitions/{partition}/download/pdf', [PartitionController::class, 'downloadPDF'])->name('partitions.download.pdf');

    /* --- ARRANGEMENTS --- */
    Route::get('/partitions/{partition}/arrangements/create', [ArrangementController::class, 'create'])->name('arrangements.create');
    Route::post('/partitions/{partition}/arrangements', [ArrangementController::class, 'store'])->name('arrangements.store');
    Route::get('/arrangements/{arrangement}/edit', [ArrangementController::class, 'edit'])->name('arrangements.edit');
    Route::put('/arrangements/{arrangement}', [ArrangementController::class, 'update'])->name('arrangements.update');
    Route::delete('/arrangements/{arrangement}', [ArrangementController::class, 'destroy'])->name('arrangements.destroy');
});
