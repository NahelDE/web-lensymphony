<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| 1. ROUTES D'AUTHENTIFICATION
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| 2. ROUTES PROTÉGÉES (Connectés seulement)
|--------------------------------------------------------------------------
| Ces routes doivent être placées AVANT les routes publiques avec des {id}
| pour éviter les conflits (ex: /partitions/create vs /partitions/{id}).
*/
Route::middleware('auth')->group(function () {

    // --- GESTION DU PROFIL ---

    // 1. Voir le profil (Lecture seule)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // 2. Modifier le profil (Formulaire) -> On ajoute /edit dans l'URL
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    // 3. Mettre à jour et Supprimer
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // --- GESTION DES PARTITIONS (Création / Edition) ---

    // Créer (Doit être avant 'show')
    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');

    // Modifier
    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');

    // Supprimer
    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');
});


/*
|--------------------------------------------------------------------------
| 3. ROUTES PUBLIQUES (Accessibles à tous)
|--------------------------------------------------------------------------
*/

// Accueil
Route::get('/', [PartitionController::class, 'index'])->name('accueil');

// Pages statiques
Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');

// Liste des partitions
Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');

// Voir une partition (Détail)
// ⚠️ Cette route capture tout ce qui ressemble à /partitions/{quelquechose}
// C'est pourquoi on la met tout à la fin, après /partitions/create
Route::get('/partitions/{partition}', [PartitionController::class, 'show'])->name('partitions.show');
// Télécharger le fichier MusicXML
Route::get('/partitions/{partition}/download', [PartitionController::class, 'download'])->name('partitions.download');
