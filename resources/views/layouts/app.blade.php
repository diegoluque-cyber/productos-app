<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos App – @yield('titulo', 'Inicio')</title>

    <style>
        :root {
            --primary: #1a73e8;
            --secondary: #0d47a1;
            --bg: #f4f6f8;
            --text: #333;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        /* NAVBAR */
        nav {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-left, .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 0.95rem;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .brand {
            font-weight: bold;
            font-size: 1.1rem;
        }

        .btn-logout {
            background: rgba(255,255,255,0.2);
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
        }

        /* CONTENEDOR */
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        h1 {
            margin-bottom: 20px;
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
            padding-bottom: 5px;
        }

        /* TARJETAS */
        .card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        /* TABLAS */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: var(--primary);
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f7ff;
        }

        /* BOTONES */
        .btn {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn:hover {
            background: var(--secondary);
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 20px;
            color: #777;
            margin-top: 40px;
        }

    </style>
</head>
<body>

<nav>
    <div class="nav-left">
        <a href="{{ route('home') }}" class="brand">🛒 Productos App</a>
        <a href="{{ route('home') }}">Inicio</a>
        <a href="{{ route('categorias.index') }}">Categorías</a>
        <a href="{{ route('productos.index') }}">Productos</a>
        <a href="{{ url('/galeria') }}">Galería</a>
    </div>

    <div class="nav-right">
        @auth
            <span style="color:white;">👤 {{ Auth::user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout">Cerrar Sesión</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</nav>

<div class="container">
    @yield('contenido')
</div>

<footer>
    Productos App © {{ date('Y') }}
</footer>

</body>
</html>