<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentaireController extends Controller
{
    // Editer un commentaire
    public function edit(Commentaire $commentaire)
    {
        $this->authorizeAction($commentaire);

        return view('commentaires.edit', compact('commentaire'));
    }

    // Mettre à jour un commentaire
    public function update(Request $request, Commentaire $commentaire)
    {
        $this->authorizeAction($commentaire);

        $request->validate([
            'titre' => 'required|string|max:100',
            'contenu' => 'required|string',
            'note' => 'required|numeric|between:0,5',
        ]);

        $commentaire->update($request->only('titre', 'contenu', 'note'));

        // Redirige vers l'arrangement lié
        return redirect()->route('arrangements.show', $commentaire->arrangement)
            ->with('success', 'Commentaire mis à jour !');
    }

    // Supprimer un commentaire
    public function destroy(Commentaire $commentaire)
    {
        $this->authorizeAction($commentaire);

        $arrangement = $commentaire->arrangement; // sauvegarde avant suppression
        $commentaire->delete();

        // Redirige vers l'arrangement lié
        return redirect()->route('arrangements.show', $arrangement)
            ->with('success', 'Commentaire supprimé !');
    }

    // Vérifie si l'utilisateur est owner ou admin
    private function authorizeAction(Commentaire $commentaire)
    {
        $user = Auth::user();

        if ($user->id !== $commentaire->id_user && !$user->isAdmin()) {
            abort(403, 'Vous n’avez pas la permission de faire ça.');
        }
    }
}
