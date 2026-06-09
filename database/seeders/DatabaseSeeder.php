<?php

namespace Database\Seeders; // <- ¡Esta es la línea que faltaba!

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Equipo Administrativo / Técnicos de Compufix
        $equipo = [
            'Eliezer Manolo Jiménez Laínez',
            'José Ángel Jiménez Laínez',
            'Néstor Adriel Valencia Pérez',
            'Patrick Alexandro Salguero Hernández'
        ];

        foreach ($equipo as $index => $nombre) {
            User::create([
                'name' => $nombre,
                // Genera correos simples como tecnico0@compufix.com, tecnico1@compufix.com, etc.
                'email' => 'tecnico' . $index . '@compufix.com', 
                'password' => Hash::make('Compufix2026'),
                'is_admin' => true,
            ]);
        }
    }
}