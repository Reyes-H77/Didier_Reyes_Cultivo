@extends('administrador.layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-primary fw-bold">Listado de Cosechas</h2>

<div class="mb-3 d-flex justify-content-between">
    <a href="{{ route('cosechas.create') }}" 
       class="btn btn-success btn-lg shadow-sm text-white"
       style="transition: transform 0.2s;">
         Crear nueva cosecha
    </a>

    <a href="{{ route('administrador.index') }}" 
       class="btn btn-dark btn-lg shadow-sm text-white"
       style="transition: transform 0.2s;">
         Volver
    </a>
</div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Nombre de la Cosecha</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Trabajador</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cosechas as $cosecha)
                    <tr class="text-center">
                        <td>{{ $cosecha->id_cosecha }}</td>
                        <td>{{ $cosecha->nombre_cosecha }}</td>
                        <td>{{ $cosecha->fecha_inicio }}</td>
                        <td>{{ $cosecha->fecha_fin }}</td>
                        <td>{{ $cosecha->trabajador->name }}</td>
                        <td>
                            <a href="{{ route('cosechas.edit', $cosecha->id_cosecha) }}" class="btn btn-warning btn-sm me-1">
                                 Editar
                            </a>

                            <form action="{{ route('cosechas.destroy', $cosecha->id_cosecha) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro deseas eliminar esta cosecha?')">
                                     Eliminar
                                </button>
                            </form>

                            <a href="{{ route('cosechas.show', $cosecha->id_cosecha) }}" class="btn btn-info btn-sm ms-1">
                                 Ver
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
