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
            'email' => 'jean.lepetit@domain.fr',
            'password' => Hash::make('GrosSecret25'),
            'role' => 'user',
            'date_creation' => now()->format('Y-m-d'),
            'email_verified_at' => now(),
        ]);
        User::create([
            'name' => 'Gerard Getta',
            'email' => 'gerard.getta@domain.fr',
            'password' => Hash::make('GrosSecret25'),
            'role' => 'arrangeur',
            'date_creation' => now()->format('Y-m-d'),
            'email_verified_at' => now(),
        ]);
        User::create([
            'name' => 'Robert Manitou',
            'email' => 'robert.manitou@domain.fr',
            'password' => Hash::make('GrosSecret25'),
            'role' => 'admin',
            'date_creation' => now()->format('Y-m-d'),
            'email_verified_at' => now(),
        ]);
    }
}
