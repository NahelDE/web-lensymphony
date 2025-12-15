<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Partition;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Partition>
 */
class PartitionFactory extends Factory
{
    protected $model = Partition::class;

    public function definition(): array
    {
        return [
            'nom' => fake()->sentence(3),
            'categorie' => fake()->randomElement(['Classique', 'Jazz', 'Pop', 'Rock']),
            'id_createur' => function () {
                // Prend un utilisateur existant, ou en crée un si nécessaire
                return User::inRandomOrder()->first()->id ?? User::factory()->create()->id;
            },
        ];
    }
}
