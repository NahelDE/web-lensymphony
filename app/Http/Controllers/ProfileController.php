<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
     * Met à jour le profil de l'utilisateur.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->name = $validated['prenom'] . ' ' . $validated['nom'];
        $user->email = $validated['email'];

        $user->save();

        return redirect()->route('profile.show')->with('status', 'Votre profil a été mis à jour avec succès!');
    }
}
