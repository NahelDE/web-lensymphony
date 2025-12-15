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
        $userId = User::inRandomOrder()->first()->id ?? User::factory()->create()->id;
        //where ("role","arrangeur")

        return [
            'nom' => fake()->sentence(3),
            'categorie' => fake()->randomElement(['Classique', 'Jazz', 'Pop', 'Rock', 'Musique de Film']),

            'description' => fake()->optional()->paragraph(2),
            'fichier_musicxml' => 'partitions/' . fake()->slug() . '.xml',

            'id_createur' => $userId,
        ];
    }
}
