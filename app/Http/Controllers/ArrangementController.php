<?php

namespace App\Http\Controllers;

use App\Models\Arrangement;
use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ArrangementController extends Controller
{
    /**
     * Affiche le formulaire de création d'un arrangement pour une partition donnée.
     */
    public function create(Partition $partition)
    {
        Gate::authorize('create', Arrangement::class);

        return view('arrangements.create', compact('partition'));
    }

    /**
     * Enregistre le nouvel arrangement.
     */
    public function store(Request $request, Partition $partition)
    {
        Gate::authorize('create', Arrangement::class);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fichier_audio' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
        ]);

        $path = null;
        if ($request->hasFile('fichier_audio')) {
            $path = $request->file('fichier_audio')->store('arrangements', 'public');
        }

        Arrangement::create([
            'nom' => $validated['nom'],
            'description' => $validated['description'] ?? null,
            'fichier_audio' => $path,
            'id_partition' => $partition->id,
            'id_arrangeur' => Auth::id(),
        ]);

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Arrangement créé avec succès !');
    }

    /**
     * Affiche le formulaire d'édition d'un arrangement.
     */
    public function edit(Arrangement $arrangement)
    {
        Gate::authorize('update', $arrangement);

        return view('arrangements.edit', compact('arrangement'));
    }

    /**
     * Met à jour un arrangement.
     */
    public function update(Request $request, Arrangement $arrangement)
    {
        Gate::authorize('update', $arrangement);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fichier_audio' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
        ]);

        $dataToUpdate = [
            'nom' => $validated['nom'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('fichier_audio')) {
            if ($arrangement->fichier_audio && Storage::disk('public')->exists($arrangement->fichier_audio)) {
                Storage::disk('public')->delete($arrangement->fichier_audio);
            }

            $dataToUpdate['fichier_audio'] = $request->file('fichier_audio')->store('arrangements', 'public');
        }

        $arrangement->update($dataToUpdate);

        return redirect()->route('partitions.show', $arrangement->partition)
            ->with('success', 'Arrangement mis à jour avec succès !');
    }

    /**
     * Supprime un arrangement.
     */
    public function destroy(Arrangement $arrangement)
    {
        // Vérification des permissions : admin ou propriétaire
        Gate::authorize('delete', $arrangement);

        // 1️⃣ Supprimer le fichier audio si présent
        if ($arrangement->fichier_audio && Storage::disk('public')->exists($arrangement->fichier_audio)) {
            Storage::disk('public')->delete($arrangement->fichier_audio);
        }

        // 2️⃣ Supprimer les relations pivot pour éviter les contraintes
        if ($arrangement->instruments()->exists()) {
            $arrangement->instruments()->detach();
        }

        if ($arrangement->likes()->exists()) {
            $arrangement->likes()->detach();
        }

        // 3️⃣ Supprimer les commentaires liés
        if ($arrangement->commentaires()->exists()) {
            $arrangement->commentaires()->delete();
        }

        // 4️⃣ Supprimer l'arrangement
        $partition = $arrangement->partition; // On garde la partition pour la redirection
        $arrangement->delete();

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Arrangement supprimé avec succès.');
    }
}
