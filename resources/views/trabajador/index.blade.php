@extends('trabajador.layout')

@section('title', 'Panel del Trabajador')

@section('content')

<div class="card shadow p-4">

    <h3 class="text-center mb-3">Bienvenido Trabajador</h3>
    <p class="text-muted text-center">
        Aquí puedes consultar tus actividades y cosechas asignadas.
    </p>

    <a href="{{ route('trabajador.cosechas') }}" class="btn btn-success w-100 mt-4">
         Mis Cosechas
    </a>

</div>

@endsection
