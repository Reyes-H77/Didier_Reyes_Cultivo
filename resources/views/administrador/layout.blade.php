<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand mb-0 h1">Panel de Administrador</span>

        <!-- Botón cerrar sesión -->
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="ms-auto m-0">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                🔒 Cerrar sesión
            </button>
        </form>
    </nav>

    <!-- Barra opcional para botones extra -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light px-4 mb-4">
        @hasSection('extra-buttons')
            @yield('extra-buttons')
        @endif
    </nav>

    <!-- Contenido principal -->
    <main class="container">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
