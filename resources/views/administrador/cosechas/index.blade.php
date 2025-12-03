@extends('administrador.layout')

@section('title', 'Cosechas - Administrador')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Cosechas</h2>
        <a href="{{ route('cosechas.create') }}" class="btn btn-primary">Crear Cosecha</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre de Cosecha</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Trabajador</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cosechas as $cosecha)
                <tr>
                    <td>{{ $cosecha->id }}</td>
                    <td>{{ $cosecha->nombre_cosecha }}</td>
                    <td>{{ $cosecha->fecha_inicio ?? 'N/A' }}</td>
                    <td>{{ $cosecha->fecha_fin ?? 'N/A' }}</td>
                    <td>{{ $cosecha->trabajador->name ?? 'Sin asignar' }}</td>
                    <td>
                        <a href="{{ route('cosechas.edit', $cosecha) }}" class="btn btn-sm btn-warning">Editar</a>

                        <form action="{{ route('cosechas.destroy', $cosecha) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('¿Está seguro de eliminar esta cosecha?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No hay cosechas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
