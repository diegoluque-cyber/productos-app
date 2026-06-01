<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::truncate();

        $productos = [

            ['nombre' => 'Laptop HP 15', 'marca' => 'HP', 'precio' => 2500.00, 'stock' => 10, 'id_categoria' => 1, 'foto' => 'laptop.jpg'],
            ['nombre' => 'Audífonos Bluetooth', 'marca' => 'Sony', 'precio' => 120.50, 'stock' => 25, 'id_categoria' => 1, 'foto' => 'audifonos.jpg'],
            ['nombre' => 'Teclado Mecánico', 'marca' => 'Logitech', 'precio' => 189.90, 'stock' => 15, 'id_categoria' => 1, 'foto' => 'teclado.jpg'],

            ['nombre' => 'Polo Deportivo', 'marca' => 'Adidas', 'precio' => 45.00, 'stock' => 50, 'id_categoria' => 2, 'foto' => 'polo.jpg'],
            ['nombre' => 'Gorra Casual', 'marca' => 'Nike', 'precio' => 35.00, 'stock' => 30, 'id_categoria' => 2, 'foto' => 'gorra.jpg'],

            ['nombre' => 'Café Orgánico 250g', 'marca' => 'Altomayo', 'precio' => 18.90, 'stock' => 100, 'id_categoria' => 3, 'foto' => 'cafe.jpg'],
            ['nombre' => 'Avena Natural', 'marca' => 'Quaker', 'precio' => 10.00, 'stock' => 40, 'id_categoria' => 3, 'foto' => 'avena.jpg'],

            ['nombre' => 'Lámpara LED', 'marca' => 'Xiaomi', 'precio' => 60.00, 'stock' => 20, 'id_categoria' => 1, 'foto' => 'lampara.jpg'],
            ['nombre' => 'Pelota Fútbol', 'marca' => 'Nike', 'precio' => 70.00, 'stock' => 15, 'id_categoria' => 2, 'foto' => 'pelota.jpg'],
        ];

        foreach ($productos as $p) {
            Producto::create($p);
        }
    }
}