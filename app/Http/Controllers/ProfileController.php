<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Ajout de la façade Storage
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Affiche le profil de l'utilisateur.
     * Correspond à la vue 'users.show'.
     */
    public function show(Request $request)
    {
        return view('users.show', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Affiche le formulaire de modification du profil de l'utilisateur.
     * Correspond à la vue 'users.edit'.
     */
    public function edit()
    {
        return view('users.edit');
    }

    /**
     * Met à jour le profil de l'utilisateur, incluant la photo de profil.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Validation des données
        $validated = $request->validate([
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            // Nouvelle règle pour l'image
            'profile_photo' => ['nullable', 'image', 'max:20480'],
        ]);

        // 2. Mise à jour des informations de base
        $user->name = $validated['prenom'] . ' ' . $validated['nom'];
        $user->email = $validated['email'];

        // --- GESTION DE LA PHOTO DE PROFIL (AVATAR) ---

        // 3. Cas 1: L'utilisateur a soumis une nouvelle photo
        if ($request->hasFile('profile_photo')) {

            // Supprimer l'ancienne photo si elle existe (utilise la colonne 'avatar')
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Stocker la nouvelle image dans storage/app/public/avatars
            // J'utilise le sous-dossier 'avatars' ici, assurez-vous qu'il correspond à vos attentes.
            $path = $request->file('profile_photo')->store('avatars', 'public');

            // Mettre à jour la base de données (utilise la colonne 'avatar')
            $user->avatar = $path;

            // 4. Cas 2: L'utilisateur a cliqué sur le bouton "Supprimer"
        } elseif ($request->has('remove_photo') && $user->avatar) {

            // Supprimer le fichier du disque de stockage (utilise la colonne 'avatar')
            Storage::disk('public')->delete($user->avatar);

            // Supprimer le chemin dans la base de données (utilise la colonne 'avatar')
            $user->avatar = null;
        }

        // 5. Sauvegarde finale
        $user->save();

        return redirect()->route('profile.show')->with('status', 'Votre profil a été mis à jour avec succès!');
    }
}
