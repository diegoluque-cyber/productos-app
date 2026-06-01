@extends('layouts.app')

@section('titulo', 'Carrito')

@section('contenido')

<h1>Carrito de Compras</h1>

@if(empty($carrito))
    <p>No hay productos en el carrito.</p>
@else

<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Total</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>

        @php $total = 0; @endphp

        @foreach($carrito as $id => $item)
            @php
                $subtotal = $item['precio'] * $item['cantidad'];
                $total += $subtotal;
            @endphp

            <tr>
                <td>{{ $item['nombre'] }}</td>
                <td>S/. {{ number_format($item['precio'], 2) }}</td>
                <td>{{ $item['cantidad'] }}</td>
                <td>S/. {{ number_format($subtotal, 2) }}</td>
                <td>
                    <form action="{{ route('carrito.quitar', $id) }}" method="POST">
                        @csrf
                        <button>❌</button>
                    </form>
                </td>
            </tr>
        @endforeach

    </tbody>
</table>

<h2>Total: S/. {{ number_format($total, 2) }}</h2>

<form action="{{ route('carrito.vaciar') }}" method="POST">
    @csrf
    <button>🧹 Vaciar carrito</button>
</form>

@endif

@endsection