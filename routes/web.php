<?php

use App\Http\Controllers\CommentaireController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArrangementController;

Route::middleware('auth')->group(function () {

    /* =======================
     * PROFIL
     * ======================= */
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /* =======================
     * PARTITIONS
     * ======================= */
    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');
    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');
    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');

    /* =======================
     * TÉLÉCHARGEMENTS
     * ======================= */
    Route::get('/partitions/{partition}/download/musicxml', [PartitionController::class, 'downloadMusicXML'])
        ->name('partitions.download.musicxml');
    Route::get('/partitions/{partition}/download/pdf', [PartitionController::class, 'downloadPDF'])
        ->name('partitions.download.pdf');

    /* =======================
     * ARRANGEMENTS
     * ======================= */
    Route::get('/partitions/{partition}/arrangements/create', [ArrangementController::class, 'create'])
        ->name('arrangements.create');
    Route::post('/partitions/{partition}/arrangements', [ArrangementController::class, 'store'])
        ->name('arrangements.store');
    Route::get('/arrangements/{arrangement}/edit', [ArrangementController::class, 'edit'])
        ->name('arrangements.edit');
    Route::put('/arrangements/{arrangement}', [ArrangementController::class, 'update'])
        ->name('arrangements.update');
    Route::delete('/arrangements/{arrangement}', [ArrangementController::class, 'destroy'])
        ->name('arrangements.destroy');

    /* =======================
     * ARRANGEMENTS - SHOW / LIKE / DISLIKE / COMMENTAIRE
     * ======================= */
    Route::get('/arrangements/{arrangement}', [ArrangementController::class, 'show'])
        ->name('arrangements.show');
    Route::post('/arrangements/{arrangement}/commentaire', [ArrangementController::class, 'storeCommentaire'])
        ->name('arrangements.commentaire.store');
    Route::post('/arrangements/{arrangement}/like', [ArrangementController::class, 'like'])
        ->name('arrangements.like');
    Route::post('/arrangements/{arrangement}/dislike', [ArrangementController::class, 'dislike'])
        ->name('arrangements.dislike');

    /* =======================
     * COMMENTAIRES CRUD
     * ======================= */
    Route::get('/commentaires/{commentaire}/edit', [CommentaireController::class, 'edit'])->name('commentaires.edit');
    Route::put('/commentaires/{commentaire}', [CommentaireController::class, 'update'])->name('commentaires.update');
    Route::delete('/commentaires/{commentaire}', [CommentaireController::class, 'destroy'])->name('commentaires.destroy');
});

/* =======================
 * PAGES PUBLIQUES
 * ======================= */
Route::get('/', [PartitionController::class, 'home'])->name('accueil');
Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');

Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');
Route::get('/partitions/{partition}', [PartitionController::class, 'show'])->name('partitions.show');
Route::get('/partitions/{partition}/download', [PartitionController::class, 'download'])->name('partitions.download');
