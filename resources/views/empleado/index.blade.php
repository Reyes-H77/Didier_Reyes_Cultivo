@extends('empleado.layout')

@section('title', 'Panel del Empleado')

@section('content')
<div class="container mt-4">
    <div class="row g-4">

        <!-- Tarjeta de Bienvenida -->
        <div class="col-md-12">
            <div class="card shadow-sm border-info h-100">
                <div class="card-body">
                    <h3 class="text-info fw-bold mb-2">💼 Panel del Empleado</h3>
                    <p class="text-muted mb-0">
                        Bienvenido. Aquí puedes consultar tus cosechas asignadas y mantenerte al día con tus tareas.
                    </p>
                </div>
            </div>
        </div>

        <!-- Tarjeta Ver Cosechas -->
        <div class="col-md-12">
            <div class="card shadow-sm border-success h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="text-success fw-bold mb-3">🌱 Mis Cosechas</h3>
                        <p>Consulta las cosechas que te han sido asignadas por el administrador.</p>
                    </div>
<a href="{{ route('empleado.cosechas') }}" class="btn btn-success mt-3 w-100">
    Ver Cosechas
</a>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
