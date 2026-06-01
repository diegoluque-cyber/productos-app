<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::truncate();

        // ADMIN
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@productosapp.com',
            'password' => Hash::make('admin123'),
            'rol' => 'admin'
        ]);

        // USUARIO NORMAL
        User::create([
            'name' => 'Usuario Demo',
            'email' => 'demo@productosapp.com',
            'password' => Hash::make('demo123'),
            'rol' => 'user'
        ]);

        // LLAMAR OTROS SEEDERS
        $this->call([
            CategoriaSeeder::class,
            ProductoSeeder::class,
        ]);
    }
}