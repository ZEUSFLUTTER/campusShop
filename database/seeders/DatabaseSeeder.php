<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Créer ou récupérer un modérateur
        User::firstOrCreate(
            ['email' => 'mod@gmail.com'],
            [
                'name' => 'mod',
                'password' => bcrypt('12345678'),
                'role' => 'moderateur',
                'pseudo' => 'moderateur',
                'first_name' => 'Modérateur',
                'last_name' => 'System',
                'filiere' => 'ADMIN',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // Créer ou récupérer un second modérateur
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'admin',
                'password' => bcrypt('12345678'),
                'role' => 'moderateur',
                'pseudo' => 'admin',
                'first_name' => 'Administrateur',
                'last_name' => 'System',
                'filiere' => 'ADMIN',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // Créer ou récupérer un utilisateur de test
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'role' => 'membre',
                'pseudo' => 'testuser',
                'first_name' => 'Test',
                'last_name' => 'User',
                'filiere' => 'TEST',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
    }
}
