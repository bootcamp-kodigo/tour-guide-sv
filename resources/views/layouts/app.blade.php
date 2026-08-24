<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Guía Turística de El Salvador')</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    @yield('content')

    <footer>
        <div class="container">
            <p>&copy; 2026 Guía Turística de El Salvador. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>
