<?php

namespace App\Http\Controllers;

use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pour récupérer l'ID de l'utilisateur connecté
use Illuminate\Support\Facades\Gate; // Pour vérifier les permissions (Policy)

class PartitionController extends Controller
{
    /**
     * Affiche la liste (publique).
     */
    public function index(Request $request)
    {
        // On charge aussi le créateur pour l'afficher (eager loading)
        $query = Partition::with('createur');

        // Cas 1 : Page d'accueil (limité à 6)
        if ($request->routeIs('accueil')) {
            $partitions = $query->latest('date_creation')->take(6)->get();
            return view('statics.accueil', compact('partitions'));
        }

        // Cas 2 : Page /partitions (liste complète)
        $partitions = $query->latest('date_creation')->get();

        // Attention : assurez-vous que votre vue est bien dans resources/views/partitions/index.blade.php
        return view('partitions.index', compact('partitions'));
    }

    /**
     * Affiche une seule partition (publique ou connectée).
     */
    public function show(Partition $partition)
    {
        // Pas de restriction spéciale ici (tout le monde peut voir),
        // sauf si vous voulez restreindre aux connectés :
        // Gate::authorize('view', $partition);

        return view('partitions.show', compact('partition'));
    }

    /**
     * Affiche le formulaire de création.
     * 🔒 SÉCURITÉ : Arrangeur ou Admin seulement.
     */
    public function create()
    {
        Gate::authorize('create', Partition::class);

        return view('partitions.create');
    }

    /**
     * Enregistre la nouvelle partition en base.
     * 🔒 SÉCURITÉ : Arrangeur ou Admin seulement.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Partition::class);

        // 1. Validation des données du formulaire
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            // Ajoutez ici vos autres champs (ex: instrument, description...)
            // 'description' => 'nullable|string',
        ]);

        // 2. Création et lien avec l'utilisateur connecté
        Partition::create([
            'titre' => $validated['titre'],
            // ... autres champs ...
            'id_createur' => Auth::id(), // C'est ici qu'on lie l'auteur !
            'date_creation' => now(),
        ]);

        return redirect()->route('partitions.index')
            ->with('success', 'Partition créée avec succès !');
    }

    /**
     * Affiche le formulaire de modification.
     * 🔒 SÉCURITÉ : Propriétaire ou Admin seulement.
     */
    public function edit(Partition $partition)
    {
        Gate::authorize('update', $partition);

        return view('partitions.edit', compact('partition'));
    }

    /**
     * Met à jour la partition en base.
     * 🔒 SÉCURITÉ : Propriétaire ou Admin seulement.
     */
    public function update(Request $request, Partition $partition)
    {
        Gate::authorize('update', $partition);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            // ... autres validations ...
        ]);

        $partition->update($validated);

        return redirect()->route('partitions.index')
            ->with('success', 'Partition mise à jour !');
    }

    /**
     * Supprime la partition.
     * 🔒 SÉCURITÉ : Propriétaire ou Admin seulement.
     */
    public function destroy(Partition $partition)
    {
        Gate::authorize('delete', $partition);

        $partition->delete();

        return redirect()->route('partitions.index')
            ->with('success', 'Partition supprimée.');
    }
}
