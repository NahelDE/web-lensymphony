<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required',
                'string',
                // Voici la règle stricte du PDF
                Password::min(8)
                    ->mixedCase() // Majuscule + Minuscule
                    ->numbers()   // Chiffre
                    ->confirmed(),
            ],
        ])->validate();

        return User::create([
            'nom' => $input['nom'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'role' => 'utilisateur', // Rôle par défaut [cite: 88]
            'date_creation' => now(), // Ajouté car présent dans ta BDD
        ]);
    }
}
