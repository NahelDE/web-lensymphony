<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            InstrumentSeeder::class,
        ]);

        $this->call([
            PartitionSeeder::class,
        ]);

        $this->call([
            ArrangementSeeder::class,
        ]);

        $this->call([
            CommentaireSeeder::class,
        ]);
    }
}
