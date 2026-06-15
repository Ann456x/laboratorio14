<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamamos al seeder de productos que creamos para el laboratorio
        $this->call(ProductSeeder::class);

        // Esto lo dejamos por si acaso el proyecto pide un usuario de prueba más adelante
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}