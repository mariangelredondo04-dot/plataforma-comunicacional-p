<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuario Administrador
        User::create([
            'name' => 'Director General',
            'email' => 'admin@et.com',
            'password' => Hash::make('admin123'), // Contraseña específica
            'role' => 'Administrador',
        ]);

        // 2. Usuario Coordinadora
        User::create([
            'name' => 'Coordinadora Pedagógica',
            'email' => 'coordinadora@et.com',
            'password' => Hash::make('coord123'), // Contraseña específica
            'role' => 'Coordinadora',
        ]);

        // 3. Usuario Docente
        User::create([
            'name' => 'Profesor José',
            'email' => 'docente@et.com',
            'password' => Hash::make('docente123'), // Contraseña específica
            'role' => 'Docente',
        ]);
    }
}