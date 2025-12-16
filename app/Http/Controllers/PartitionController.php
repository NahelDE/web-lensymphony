<?php

namespace App\Http\Controllers;

use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pour l'ID utilisateur
use Illuminate\Support\Facades\Gate; // Pour les permissions
use Illuminate\Support\Facades\Storage; // 👈 Pour gérer les fichiers (suppression)

class PartitionController extends Controller
{
    /**
     * Affiche la liste (publique).
     */
    public function index(Request $request)
    {
        // Chargement optimisé avec le créateur
        $query = Partition::with('createur');

        // Cas 1 : Page d'accueil (limité à 6)
        if ($request->routeIs('accueil')) {
            $partitions = $query->latest('date_creation')->take(6)->get();
            return view('statics.accueil', compact('partitions'));
        }

        // Cas 2 : Page /partitions (liste complète)
        $partitions = $query->latest('date_creation')->get();

        return view('partitions.index', compact('partitions'));
    }

    /**
     * Affiche une seule partition.
     */
    public function show(Partition $partition)
    {
        return view('partitions.show', compact('partition'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        Gate::authorize('create', Partition::class);

        return view('partitions.create');
    }

    /**
     * Enregistre la nouvelle partition.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Partition::class);

        // 1. Validation : On change 'required' par 'nullable'
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'categorie' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'fichier_musicxml' => 'nullable|file|mimes:xml,musicxml|max:10240', // 👈 C'est devenu optionnel
        ]);

        // 2. Gestion du fichier (seulement s'il y en a un)
        $path = null;
        if ($request->hasFile('fichier_musicxml')) {
            $path = $request->file('fichier_musicxml')->store('partitions', 'public');
        }

        // 3. Création (le path sera NULL si pas de fichier, et la BDD l'acceptera maintenant)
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
     * Met à jour la partition.
     */
    public function update(Request $request, Partition $partition)
    {
        Gate::authorize('update', $partition);

        // 1. Validation
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'categorie' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'fichier_musicxml' => 'nullable|file|mimes:xml,musicxml|max:10240',
        ]);

        // 2. Préparation des données à mettre à jour
        $dataToUpdate = [
            'nom' => $validated['titre'], // Mapping titre -> nom
            'categorie' => $validated['categorie'],
            'description' => $validated['description'],
        ];

        // 3. Gestion de l'upload (SI un nouveau fichier est envoyé)
        if ($request->hasFile('fichier_musicxml')) {
            // A. Supprimer l'ancien fichier s'il existe pour ne pas encombrer le serveur
            if ($partition->fichier_musicxml && Storage::disk('public')->exists($partition->fichier_musicxml)) {
                Storage::disk('public')->delete($partition->fichier_musicxml);
            }

            // B. Sauvegarder le nouveau
            $path = $request->file('fichier_musicxml')->store('partitions', 'public');
            $dataToUpdate['fichier_musicxml'] = $path;
        }

        // 4. Mise à jour en base
        $partition->update($dataToUpdate);

        return redirect()->route('partitions.index')
            ->with('success', 'Partition mise à jour avec succès !');
    }

    /**
     * Supprime la partition.
     */
    public function destroy(Partition $partition)
    {
        Gate::authorize('delete', $partition);

        // 1. Supprimer le fichier physique du disque
        if ($partition->fichier_musicxml && Storage::disk('public')->exists($partition->fichier_musicxml)) {
            Storage::disk('public')->delete($partition->fichier_musicxml);
        }

        // 2. Supprimer l'entrée en base de données
        // Note : Si vous avez mis "onDelete('cascade')" dans la migration,
        // les commentaires/likes liés partiront tout seuls.
        $partition->delete();

        return redirect()->route('partitions.index')
            ->with('success', 'Partition supprimée.');
    }
    /**
     * Télécharge le fichier MusicXML associé.
     */
    public function download(Partition $partition)
    {
        // 1. Vérifier si un fichier est bien enregistré en base
        if (!$partition->fichier_musicxml) {
            return back()->withErrors(['msg' => 'Aucun fichier n\'est associé à cette partition.']);
        }

        // 2. Vérifier si le fichier existe physiquement sur le disque
        if (!Storage::disk('public')->exists($partition->fichier_musicxml)) {
            return back()->withErrors(['msg' => 'Le fichier est introuvable sur le serveur.']);
        }

        // 3. Lancer le téléchargement
        // On renomme le fichier à la volée pour qu'il ait un nom propre (ex: "titre-de-la-partition.xml")
        $nomFichier = \Illuminate\Support\Str::slug($partition->nom) . '.musicxml';

        return Storage::disk('public')->download($partition->fichier_musicxml, $nomFichier);
    }
}
