<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Arrangement;
use App\Models\User;

class CommentaireFactory extends Factory
{
    public function definition(): array
    {
        // S'assurer qu'il y a des arrangements et des utilisateurs
        $arrangementId = Arrangement::inRandomOrder()->first()->id;
        $userId = User::inRandomOrder()->first()->id;

        return [
            'titre' => fake()->sentence(2),
            'contenu' => fake()->text(200),
            'note' => fake()->randomFloat(1, 1, 5), // Note entre 1 et 5
            'id_arrangement' => $arrangementId,
            'id_user' => $userId,
        ];
    }
}
