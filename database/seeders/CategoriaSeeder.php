<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::truncate();

        $categorias = [
            ['descripcion' => 'Electrónica'],
            ['descripcion' => 'Ropa'],
            ['descripcion' => 'Alimentos'],
        ];

        foreach ($categorias as $c) {
            Categoria::create($c);
        }
    }
}