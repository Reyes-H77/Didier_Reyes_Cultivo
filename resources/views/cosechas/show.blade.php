@extends('administrador.layout')

@section('content')
<div class="container mt-4">
    <h2>Detalles de la Cosecha</h2>

    <div class="card p-3">
        <p><strong>ID:</strong> {{ $cosecha->id_cosecha }}</p>
        <p><strong>Nombre:</strong> {{ $cosecha->nombre_cosecha }}</p>
        <p><strong>Fecha Inicio:</strong> {{ $cosecha->fecha_inicio }}</p>
        <p><strong>Fecha Fin:</strong> {{ $cosecha->fecha_fin }}</p>
        <p><strong>Trabajador:</strong> {{ $cosecha->trabajador->name }}</p>
    </div>

    <a href="{{ route('cosechas.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>
@endsection
