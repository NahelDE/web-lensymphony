<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Partition;

class PartitionFactory extends Factory
{
    protected $model = Partition::class;

    public function definition(): array
    {
        // On récupère l'ID d'un utilisateur existant
        $userId = User::inRandomOrder()->first()->id ?? User::factory()->create()->id;

        return [
            'nom' => fake()->sentence(3),
            'categorie' => fake()->randomElement(['Classique', 'Jazz', 'Pop', 'Rock', 'Musique de Film']),

            // CHAMPS AJOUTÉS :
            'description' => fake()->optional()->paragraph(2),
            'fichier_musicxml' => 'partitions/' . fake()->slug() . '.xml',

            'id_createur' => $userId,
        ];
    }
}
