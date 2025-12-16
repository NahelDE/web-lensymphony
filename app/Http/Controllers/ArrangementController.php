<?php

namespace App\Http\Controllers;

use App\Models\Arrangement;
use App\Models\Commentaire;
use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ArrangementController extends Controller
{
    public function create(Partition $partition)
    {
        Gate::authorize('create', Arrangement::class);

        return view('arrangements.create', compact('partition'));
    }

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

    public function edit(Arrangement $arrangement)
    {
        Gate::authorize('update', $arrangement);

        return view('arrangements.edit', compact('arrangement'));
    }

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

    public function destroy(Arrangement $arrangement)
    {
        Gate::authorize('delete', $arrangement);

        if ($arrangement->fichier_audio && Storage::disk('public')->exists($arrangement->fichier_audio)) {
            Storage::disk('public')->delete($arrangement->fichier_audio);
        }

        if ($arrangement->instruments()->exists()) {
            $arrangement->instruments()->detach();
        }

        if ($arrangement->likes()->exists()) {
            $arrangement->likes()->detach();
        }

        if ($arrangement->commentaires()->exists()) {
            $arrangement->commentaires()->delete();
        }

        $partition = $arrangement->partition;
        $arrangement->delete();

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Arrangement supprimé avec succès.');
    }

    //like et com

    public function show(Arrangement $arrangement)
    {
        $arrangement->load(['commentaires' => function($query) {
            $query->orderBy('created_at', 'desc'); // du plus récent au plus vieux
        }, 'commentaires.user', 'likes']);

        $likesCount = $arrangement->likes()->wherePivot('est_like', true)->count();
        $dislikesCount = $arrangement->likes()->wherePivot('est_like', false)->count();

        $userLiked = Auth::check()
            ? $arrangement->likes()->where('id_user', Auth::id())->wherePivot('est_like', true)->exists()
            : false;

        $userDisliked = Auth::check()
            ? $arrangement->likes()->where('id_user', Auth::id())->wherePivot('est_like', false)->exists()
            : false;

        return view('arrangements.show', compact(
            'arrangement',
            'likesCount',
            'dislikesCount',
            'userLiked',
            'userDisliked'
        ));
    }

    public function storeCommentaire(Request $request, Arrangement $arrangement)
    {
        $request->validate([
            'titre' => 'required|string|max:100',
            'contenu' => 'required|string',
            'note' => 'required|numeric|between:0,5',
        ]);

        $arrangement->commentaires()->create([
            'id_user' => Auth::id(),
            'titre' => $request->titre,
            'contenu' => $request->contenu,
            'note' => $request->note,
        ]);

        return back()->with('success', 'Commentaire ajouté !');
    }

    public function like(Arrangement $arrangement)
    {
        $userId = Auth::id();
        $arrangement->likes()->syncWithoutDetaching([$userId => ['est_like' => true]]);
        return back();
    }

    public function dislike(Arrangement $arrangement)
    {
        $userId = Auth::id();
        $arrangement->likes()->syncWithoutDetaching([$userId => ['est_like' => false]]);
        return back();
    }
}
