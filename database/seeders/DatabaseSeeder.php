<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Creamos un usuario administrador
        User::create([
            'name' => 'Profesor Admin',
            'email' => 'admin@miaulapp.com', // Puedes usar este correo
            'password' => Hash::make('password'),
            'role' => 'profesor',
        ]);

        // Creamos 10 usuarios de prueba (alumnos)
        User::factory(10)->create();
    }
}
