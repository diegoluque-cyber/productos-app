@extends('layouts.app')
@section('titulo', 'Categorías')

@section('contenido')
<h1>Categorías ({{ $categorias->count() }})</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Descripción</th>
            <th>N° Productos</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categorias as $categoria)
        <tr>
            <td>{{ $categoria->id_categoria }}</td>
            <td>{{ $categoria->descripcion }}</td>
            <td>{{ $categoria->productos->count() }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection