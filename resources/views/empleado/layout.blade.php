<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <!-- Header -->
    <header class="bg-dark py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <!-- Texto a la izquierda, blanco y más grande -->
            <h3 class="mb-0 text-white fw-semibold">Usted es empleado</h3>

            <!-- Botón rojo ligeramente más grande -->
            <a href="{{ route('logout') }}" class="btn btn-danger btn-md"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Cerrar sesión
            </a>
        </div>
    </header>

    <!-- Navegación secundaria (opcional) -->
    @hasSection('extra-buttons')
        <nav class="bg-secondary p-2 text-center mb-4">
            @yield('extra-buttons')
        </nav>
    @endif

    <!-- Contenido principal -->
    <main class="container">
        @yield('content')
    </main>

    <!-- Formulario oculto para logout -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
