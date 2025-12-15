<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Arrangement;
use App\Models\Instrument;
use App\Models\User;

class ArrangementSeeder extends Seeder
{
    public function run(): void
    {
        Arrangement::factory(10)->create()->each(function ($arrangement) {
            $instruments = Instrument::inRandomOrder()->take(fake()->numberBetween(1, 3))->pluck('id');
            $pistesData = $instruments->mapWithKeys(function ($id, $index) {
                return [$id => ['numero_piste' => $index + 1]];
            });
            $arrangement->instruments()->attach($pistesData);

            $likers = User::inRandomOrder()->take(fake()->numberBetween(0, 5))->pluck('id');
            $likesData = $likers->mapWithKeys(function ($id) {
                return [$id => ['est_like' => fake()->boolean(80)]];
            });
            $arrangement->likes()->attach($likesData);
        });
    }
}
