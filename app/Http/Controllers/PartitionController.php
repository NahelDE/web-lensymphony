<?php

namespace App\Http\Controllers;

use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartitionController extends Controller
{
    /**
     * Affiche la liste des partitions avec filtrage complet.
     */
    public function index(Request $request)
    {
        // Initialisation de la requête avec la relation créateur pour éviter les problèmes N+1
        $query = Partition::with('createur');

        // --- LOGIQUE DE FILTRAGE ---

        // Filtrage par nom de la partition (Titre)
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        // Filtrage par catégorie (Genre)
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        // Filtrage par compositeur (recherche dans le nom de l'utilisateur lié)
        if ($request->filled('compositeur')) {
            $query->whereHas('createur', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->compositeur . '%');
            });
        }



        // Pagination à 9 éléments par page pour que ce soit plus beau, en vrai ça rend bcp mieux
        // withQueryString() permet de conserver les filtres lors du changement de page du coup
        $partitions = $query->latest('date_creation')->paginate(12)->withQueryString();

        // Récupération des catégories uniques pour le menu déroulant du filtre
        $categories = Partition::whereNotNull('categorie')
            ->distinct()
            ->pluck('categorie');

        return view('partitions.index', compact('partitions', 'categories'));
    }

    /**
     * Affiche les détails d'une seule partition.
     */
    public function show(Partition $partition)
    {
        return view('partitions.show', compact('partition'));
    }

    /**
     * Affiche le formulaire de création (réservé aux utilisateurs autorisés).
     */
    public function create()
    {
        Gate::authorize('create', Partition::class);

        return view('partitions.create');
    }

    /**
     * Enregistre une nouvelle partition en base de données.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Partition::class);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'categorie' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'fichier_musicxml' => 'nullable|file|mimes:xml,musicxml|max:10240',
        ]);

        $path = null;
        if ($request->hasFile('fichier_musicxml')) {
            $path = $request->file('fichier_musicxml')->store('partitions', 'public');
        }

        Partition::create([
            'nom' => $validated['titre'],
            'categorie' => $validated['categorie'] ?? null,
            'description' => $validated['description'] ?? null,
            'fichier_musicxml' => $path,
            'id_createur' => Auth::id(),
            'date_creation' => now(),
        ]);

        return redirect()->route('partitions.index')
            ->with('success', 'Partition créée avec succès !');
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(Partition $partition)
    {
        Gate::authorize('update', $partition);

        return view('partitions.edit', compact('partition'));
    }

    /**
     * Met à jour les informations d'une partition.
     */
    public function update(Request $request, Partition $partition)
    {
        Gate::authorize('update', $partition);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'categorie' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'fichier_musicxml' => 'nullable|file|mimes:xml,musicxml|max:10240',
        ]);

        $dataToUpdate = [
            'nom' => $validated['titre'],
            'categorie' => $validated['categorie'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('fichier_musicxml')) {
            // Suppression de l'ancien fichier si un nouveau est uploadé
            if ($partition->fichier_musicxml && Storage::disk('public')->exists($partition->fichier_musicxml)) {
                Storage::disk('public')->delete($partition->fichier_musicxml);
            }

            $path = $request->file('fichier_musicxml')->store('partitions', 'public');
            $dataToUpdate['fichier_musicxml'] = $path;
        }

        $partition->update($dataToUpdate);

        return redirect()->route('partitions.index')
            ->with('success', 'Partition mise à jour avec succès !');
    }

    /**
     * Supprime une partition et son fichier associé.
     */
    public function destroy(Partition $partition)
    {
        Gate::authorize('delete', $partition);

        if ($partition->fichier_musicxml && Storage::disk('public')->exists($partition->fichier_musicxml)) {
            Storage::disk('public')->delete($partition->fichier_musicxml);
        }

        $partition->delete();

        return redirect()->route('partitions.index')
            ->with('success', 'Partition supprimée avec succès.');
    }

    /**
     * Gère le téléchargement du fichier MusicXML.
     */
    public function download(Partition $partition)
    {
        if (!$partition->fichier_musicxml || !Storage::disk('public')->exists($partition->fichier_musicxml)) {
            return back()->withErrors(['msg' => 'Le fichier est introuvable sur le serveur.']);
        }

        $nomFichier = Str::slug($partition->nom) . '.musicxml';

        return Storage::disk('public')->download($partition->fichier_musicxml, $nomFichier);
    }

    public function home(Request $request)
    {
        // 1. Récupération d'un ensemble aléatoire de partitions (pour "À la Une")
        // Pas de pagination pour la page d'accueil, juste un échantillon limité.
        $partitions = Partition::with('createur')
            ->inRandomOrder() // <-- SÉLECTION ALÉATOIRE
            ->limit(6)       // Limiter le nombre d'éléments
            ->get();         // Récupérer la collection

        // 2. Récupération des catégories (cette partie est conservée si les filtres sont aussi sur la page d'accueil,
        // mais si c'est juste pour la liste complète (/partitions), vous pouvez la supprimer ici)
        $categories = Partition::whereNotNull('categorie')
            ->distinct()
            ->pluck('categorie');

        // Assurez-vous que la vue 'statics.accueil' utilise les variables appropriées
        return view('statics.accueil', compact('partitions', 'categories'));
    }
}
