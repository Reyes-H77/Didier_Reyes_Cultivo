@extends('administrador.layout')

@section('content')
<div class="container mt-4">
    <h2>Crear Nueva Cosecha</h2>

    <form action="{{ route('cosechas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre de la Cosecha</label>
            <input type="text" name="nombre_cosecha" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha Fin</label>
            <input type="date" name="fecha_fin" class="form-control">
        </div>

<div class="mb-3">
    <label class="form-label">Seleccionar Trabajador</label>
    <select name="trabajador_id" class="form-control" required>
        <option value="">Seleccione un trabajador</option>

        @foreach ($trabajadores as $t)
            <option value="{{ $t->id }}">{{ $t->name }}</option>
        @endforeach
    </select>
</div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('cosechas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
