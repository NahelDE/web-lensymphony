<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Affiche le profil de l'utilisateur.
     * Correspond à la vue 'users.show'.
     */
    public function show()
    {
        $user = Auth::user()->load([
            'commentaires' => function($query) {
                $query->orderBy('created_at', 'desc'); // tri du plus récent au plus vieux
            },
            'commentaires.arrangement'
        ]);

        return view('users.show', compact('user'));
    }

    /**
     * Affiche le formulaire de modification du profil de l'utilisateur.
     * Correspond à la vue 'users.edit'.
     */
    public function edit()
    {
        return view('users.edit', [
            'user' => Auth::user(),
        ]);
    }


    /**
     * Met à jour le profil de l'utilisateur, incluant la photo de profil.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'profile_photo' => ['nullable', 'image', 'max:20480'],
        ]);

        $user->name = $validated['prenom'] . ' ' . $validated['nom'];
        $user->email = $validated['email'];

        if ($request->hasFile('profile_photo')) {

            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('profile_photo')->store('avatars', 'public');

            $user->avatar = $path;

        } elseif ($request->has('remove_photo') && $user->avatar) {

            Storage::disk('public')->delete($user->avatar);

            $user->avatar = null;
        }

        $user->save();

        return redirect()->route('profile.show')->with('status', 'Votre profil a été mis à jour avec succès!');
    }
}
