<?php

namespace App\Http\Controllers;

use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PartitionController extends Controller
{
    /**
     * Affiche la liste (publique).
     */
    public function index(Request $request)
    {
        $query = Partition::with('createur');

        if ($request->routeIs('accueil')) {
            $partitions = $query->latest('date_creation')->take(6)->get();
            return view('statics.accueil', compact('partitions'));
        }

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
     * Met à jour la partition.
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
     * Supprime la partition.
     */
    public function destroy(Partition $partition)
    {
        Gate::authorize('delete', $partition);

        if ($partition->fichier_musicxml && Storage::disk('public')->exists($partition->fichier_musicxml)) {
            Storage::disk('public')->delete($partition->fichier_musicxml);
        }

        $partition->delete();

        return redirect()->route('partitions.index')
            ->with('success', 'Partition supprimée.');
    }
    /**
     * Télécharge le fichier MusicXML associé.
     */
    public function download(Partition $partition)
    {
        if (!$partition->fichier_musicxml) {
            return back()->withErrors(['msg' => 'Aucun fichier n\'est associé à cette partition.']);
        }

        if (!Storage::disk('public')->exists($partition->fichier_musicxml)) {
            return back()->withErrors(['msg' => 'Le fichier est introuvable sur le serveur.']);
        }

        $nomFichier = \Illuminate\Support\Str::slug($partition->nom) . '.musicxml';

        return Storage::disk('public')->download($partition->fichier_musicxml, $nomFichier);
    }
}
