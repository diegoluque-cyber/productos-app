@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')

<div style="background:white; padding:40px; border-radius:10px; text-align:center; box-shadow:0 2px 6px rgba(0,0,0,0.1);">

    <h1>Bienvenido al Administrador de Productos</h1>

    @auth
        <p>Hola, <strong>{{ Auth::user()->name }}</strong></p>
    @endauth

    <div style="display:flex; justify-content:center; gap:30px; margin:30px 0; flex-wrap:wrap;">

        <div style="background:#f1f7ff; padding:20px; border-radius:10px; width:150px;">
            <h2 style="color:#1a73e8;">{{ $totalCategorias }}</h2>
            <p>Categorías</p>
        </div>

        <div style="background:#f1f7ff; padding:20px; border-radius:10px; width:150px;">
            <h2 style="color:#1a73e8;">{{ $totalProductos }}</h2>
            <p>Productos</p>
        </div>

    </div>

    <div style="margin-top:20px;">
        <a href="{{ route('categorias.index') }}" class="btn">Ver Categorías</a>
        <a href="{{ route('productos.index') }}" class="btn">Ver Productos</a>
    </div>

</div>

@endsection