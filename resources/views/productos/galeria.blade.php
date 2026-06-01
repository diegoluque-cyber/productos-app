@extends('layouts.app')

@section('titulo', 'Galería de Productos')

@section('contenido')

<h1>Galería de Productos</h1>

<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap:20px;">

    @foreach($productos as $producto)
        <div style="background:white; border-radius:10px; padding:12px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">

            <a href="{{ route('productos.show', $producto->id_producto) }}">
                <img src="{{ asset('img/productos/' . $producto->foto) }}"
                     style="width:100%; height:150px; object-fit:cover; border-radius:8px;">
            </a>

            <h3 style="margin:10px 0 5px 0;">{{ $producto->nombre }}</h3>

            <p style="color:#666;">{{ $producto->marca }}</p>

            <p style="color:#1a73e8; font-weight:bold;">
                S/. {{ number_format($producto->precio, 2) }}
            </p>

            <p>
                <span style="background:#e3f2fd; padding:4px 10px; border-radius:10px;">
                    {{ $producto->categoria->descripcion ?? 'Sin categoría' }}
                </span>
            </p>

            <!-- BOTÓN CARRITO -->
            <form action="{{ route('carrito.agregar', $producto->id_producto) }}" method="POST">
                @csrf
                <button class="btn" style="width:100%; margin-top:10px;">
                    🛒 Agregar al carrito
                </button>
            </form>

        </div>
    @endforeach

</div>

@endsection