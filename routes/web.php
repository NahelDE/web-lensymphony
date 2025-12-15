<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;
use App\Http\Controllers\ArrangementController; // Si vous avez ce contrôleur
use App\Http\Controllers\UserController;        // Pour l'admin
use App\Models\Partition;                       // Pour la référence de classe

/*
|--------------------------------------------------------------------------
| 1. ROUTES PUBLIQUES (Visiteurs & Tout le monde)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome'); // Page d'accueil
})->name('home');

// Liste des partitions (Tout le monde peut voir la liste)
Route::get('/partitions', [PartitionController::class, 'index'])
    ->name('partitions.index');


/*
|--------------------------------------------------------------------------
| 2. ROUTES PROTÉGÉES (Utilisateurs connectés uniquement)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // --- VISUALISATION ---
    // Voir une partition en détail (et jouer les arrangements)
    // La Policy 'view' s'assure qu'on a le droit (ici tout le monde connecté)
    Route::get('/partitions/{partition}', [PartitionController::class, 'show'])
        ->name('partitions.show')
        ->can('view', 'partition');


    // --- CRÉATION (Arrangeurs & Admins) ---
    // Notez qu'on passe la CLASSE 'App\Models\Partition' et pas une variable
    // car la partition n'existe pas encore.
    Route::get('/partitions/create', [PartitionController::class, 'create'])
        ->name('partitions.create')
        ->can('create', Partition::class);

    Route::post('/partitions', [PartitionController::class, 'store'])
        ->name('partitions.store')
        ->can('create', Partition::class);


    // --- MODIFICATION & SUPPRESSION (Propriétaire ou Admin) ---
    // Ici, le middleware 'can:update,partition' va :
    // 1. Récupérer la partition via l'ID dans l'URL.
    // 2. Vérifier PartitionPolicy::update(user, partition).

    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])
        ->name('partitions.edit')
        ->can('update', 'partition');

    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])
        ->name('partitions.update')
        ->can('update', 'partition');

    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])
        ->name('partitions.destroy')
        ->can('delete', 'partition');


    // --- GESTION DES ARRANGEMENTS (Bonus structure) ---
    // Si vous gérez les arrangements, la logique est la même :
    Route::post('/partitions/{partition}/arrangements', [ArrangementController::class, 'store'])
        ->name('arrangements.store')
        ->can('create', \App\Models\Arrangement::class); // Ou via PartitionPolicy si lié


    // --- ADMINISTRATION (Admin uniquement) ---
    // Gérer les utilisateurs. Nécessite d'avoir défini le Gate 'access-admin'
    // dans AppServiceProvider.
    Route::resource('users', UserController::class)
        ->middleware('can:access-admin');


});

require __DIR__.'/auth.php'; // Routes d'authentification (Breeze/Fortify)
