<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Derecho Penal Ciudadano</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>⚖️ Derecho Penal Ciudadano</h1>
        <nav>
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('chatbot') }}">Chatbot</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>© 2025 – Proyecto Derecho y Diseño | Argentina</p>
    </footer>
</body>
</html>
