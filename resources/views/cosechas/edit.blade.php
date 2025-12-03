@extends('administrador.layout')

@section('content')
<div class="container mt-4">
    <h2>Editar Cosecha</h2>

    <form action="{{ route('cosechas.update', $cosecha->id_cosecha) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre de la Cosecha</label>
            <input type="text" name="nombre_cosecha" value="{{ $cosecha->nombre_cosecha }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" value="{{ $cosecha->fecha_inicio }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha Fin</label>
            <input type="date" name="fecha_fin" value="{{ $cosecha->fecha_fin }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('cosechas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
