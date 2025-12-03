@extends('trabajador.layout')

@section('title', 'Mis Cosechas')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4 text-center">🌱 Mis Cosechas</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre de la Cosecha</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Detalles</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cosechas as $cosecha)
                <tr>
                    <td>{{ $cosecha->id_cosecha }}</td>
                    <td>{{ $cosecha->nombre_cosecha }}</td>
                    <td>{{ $cosecha->fecha_inicio }}</td>
                    <td>{{ $cosecha->fecha_fin }}</td>
                    <td>
                        <a href="{{ route('cosechas.show', $cosecha->id_cosecha) }}" class="btn btn-info btn-sm">
                            Ver
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
