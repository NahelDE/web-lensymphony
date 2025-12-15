<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Instrument;

class InstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $instruments = [
            ['nom' => 'Piano'],
            ['nom' => 'Guitare'],
            ['nom' => 'Violon'],
            ['nom' => 'Flûte'],
            ['nom' => 'Saxophone'],
            ['nom' => 'Batterie'],
        ];

        foreach ($instruments as $instrument) {
            Instrument::firstOrCreate($instrument);
        }
    }
}
