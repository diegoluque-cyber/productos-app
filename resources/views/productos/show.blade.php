@extends('layouts.app')

@section('titulo', 'Detalle del Producto')

@section('contenido')

<h1>Detalle del Producto</h1>

<div style="display:flex; gap:30px; flex-wrap:wrap; background:white; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">

    <!-- IMAGEN -->
    <div>
        <img src="{{ asset('img/productos/' . $producto->foto) }}"
             style="width:300px; border-radius:10px;">
    </div>

    <!-- INFORMACIÓN -->
    <div>
        <h2>{{ $producto->nombre }}</h2>

        <p><strong>Marca:</strong> {{ $producto->marca }}</p>

        <p><strong>Precio:</strong> 
            <span style="color:#1a73e8; font-weight:bold;">
                S/. {{ number_format($producto->precio, 2) }}
            </span>
        </p>

        <p><strong>Stock:</strong> {{ $producto->stock }}</p>

        <p><strong>Categoría:</strong> 
            {{ $producto->categoria->descripcion ?? 'Sin categoría' }}
        </p>

        <!-- BOTÓN CARRITO -->
        <form action="{{ route('carrito.agregar', $producto->id_producto) }}" method="POST">
            @csrf
            <button class="btn" style="margin-top:10px;">
                🛒 Agregar al carrito
            </button>
        </form>

        <br>

        <a href="{{ url('/galeria') }}" class="btn">← Volver a galería</a>
    </div>

</div>

<!-- GALERÍA EXTRA -->
<h3 style="margin-top:30px;">Más imágenes</h3>

<div style="display:flex; gap:15px; flex-wrap:wrap;">
    @foreach($imagenes as $img)
        <img src="{{ $img }}" style="width:150px; border-radius:8px;">
    @endforeach
</div>

@endsection