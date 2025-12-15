<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Partition;
use App\Models\User;

class ArrangementFactory extends Factory
{
    public function definition(): array
    {
        // S'assurer qu'il y a des partitions et des arrangeurs
        $partitionId = Partition::inRandomOrder()->first()->id;
        $arrangeurId = User::where('role', 'arrangeur')->inRandomOrder()->first()->id ?? User::inRandomOrder()->first()->id;

        return [
            'nom' => fake()->words(3, true) . ' (Arrangement)',
            'description' => fake()->optional()->paragraph(3),
            'fichier_audio' => 'audio/' . fake()->slug() . '.wav',
            'id_partition' => $partitionId,
            'id_arrangeur' => $arrangeurId,
        ];
    }
}
