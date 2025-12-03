@extends('empleado.layout')

@section('title', 'Mis Cosechas')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-success fw-bold">🌱 Mis Cosechas</h3>

    @if($cosechas->isEmpty())
        <div class="alert alert-info">
            No tienes cosechas asignadas.
        </div>
    @else
        <div class="row g-4">
            @foreach($cosechas as $cosecha)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-success h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title text-success fw-bold">{{ $cosecha->nombre_cosecha }}</h5>
                                <p class="card-text text-muted mb-1">
                                    Inicio: {{ $cosecha->fecha_inicio ?? 'Sin definir' }}
                                </p>
                                <p class="card-text text-muted mb-1">
                                    Fin: {{ $cosecha->fecha_fin ?? 'Sin definir' }}
                                </p>
                                <p class="card-text text-muted mb-0">
                                    Encargado: {{ $cosecha->trabajador->name ?? 'No asignado' }}
                                </p>
                            </div>
                            <a href="{{ route('empleado.cosechas') }}" class="btn btn-success mt-3 w-100">
                                Ver Detalles
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
