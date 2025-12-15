<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partition;
use App\Models\User;

class PartitionSeeder extends Seeder
{
    public function run(): void
    {
        // Crée 20 partitions
        Partition::factory()->count(20)->create();
    }
}
