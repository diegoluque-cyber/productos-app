<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')->get();
        return view('productos.index', compact('productos'));
    }

    public function galeria()
    {
        $productos = Producto::all();
        return view('productos.galeria', compact('productos'));
    }

    public function show($id)
    {
        $producto = Producto::with('categoria')->findOrFail($id);

        $imagenes = [
            'https://via.placeholder.com/300x200?text=Imagen+1',
            'https://via.placeholder.com/300x200?text=Imagen+2',
            'https://via.placeholder.com/300x200?text=Imagen+3'
        ];

        return view('productos.show', compact('producto', 'imagenes'));
    }
}