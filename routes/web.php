<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArrangementController;

/*
|--------------------------------------------------------------------------
| ROUTES AUTHENTIFIÉES (Requiert middleware('auth'))
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Profil (CRUD)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Partitions (Création/Édition/Suppression)
    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');
    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');
    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');

    // Arrangements (CRUD)
    Route::get('/partitions/{partition}/arrangements/create', [ArrangementController::class, 'create'])->name('arrangements.create');
    Route::post('/partitions/{partition}/arrangements', [ArrangementController::class, 'store'])->name('arrangements.store');
    Route::get('/arrangements/{arrangement}/edit', [ArrangementController::class, 'edit'])->name('arrangements.edit');
    Route::put('/arrangements/{arrangement}', [ArrangementController::class, 'update'])->name('arrangements.update');
    Route::delete('/arrangements/{arrangement}', [ArrangementController::class, 'destroy'])->name('arrangements.destroy');
});


/*
|--------------------------------------------------------------------------
| ROUTES PUBLIQUES (Pas de middleware 'auth')
|--------------------------------------------------------------------------
*/

// Accueil & Statiques
Route::get('/', [PartitionController::class, 'home'])->name('accueil'); // Page d'accueil avec partitions "À la Une"
Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');

// Liste et Vue Détaillée des Partitions
Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');
Route::get('/partitions/{partition}', [PartitionController::class, 'show'])->name('partitions.show');


/* =========================================
 * TÉLÉCHARGEMENTS (Ouvert à tous, même non-auth)
 * ========================================= */

// Téléchargement MusicXML
Route::get(
    '/partitions/{partition}/download/musicxml',
    [PartitionController::class, 'downloadMusicXML']
)->name('partitions.download.musicxml');

// Téléchargement PDF
Route::get(
    '/partitions/{partition}/download/pdf',
    [PartitionController::class, 'downloadPDF']
)->name('partitions.download.pdf');
