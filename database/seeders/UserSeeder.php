<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Jean Lepetit',
            'email' => 'Jean.Lepetit@domain.fr',
            'password' => Hash::make('GrosSecret25'),
            'role' => 'utilisateur',
            'date_creation' => now()->format('Y-m-d'),
            'email_verified_at' => now(),
        ]);
        User::create([
            'name' => 'Gerard Getta',
            'email' => 'Gerard.Getta@domain.fr',
            'password' => Hash::make('GrosSecret25'),
            'role' => 'arrangeur',
            'date_creation' => now()->format('Y-m-d'),
            'email_verified_at' => now(),
        ]);
        User::create([
            'name' => 'Robert Manitou',
            'email' => 'Robert.Manitou@domain.fr',
            'password' => Hash::make('GrosSecret25'),
            'role' => 'administrateur',
            'date_creation' => now()->format('Y-m-d'),
            'email_verified_at' => now(),
        ]);
    }
}
