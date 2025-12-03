@extends('administrador.layout') 

@section('title', 'Index Administrador') 

@section('content')
<div class="container mt-4">

    <div class="row g-4">

        <!-- Cuadro Creación de Usuarios -->
        <div class="col-md-6">
            <div class="card shadow-sm border-primary h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="text-primary fw-bold mb-3">Usuarios</h3>
                        <p>Aquí podrás crear, editar, actualizar o eliminar usuarios.</p>
                    </div>
                    <a href="{{ route('administrador.creacion_usu') }}" class="btn btn-primary mt-3 w-100">
                        ➕ Crear Usuario
                    </a>
                </div>
            </div>
        </div>

        <!-- Cuadro Creación de Cosechas -->
        <div class="col-md-6">
            <div class="card shadow-sm border-success h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="text-success fw-bold mb-3">Cosechas</h3>
                        <p>Gestionar todas las cosechas y asignar trabajadores.</p>
                    </div>
                    <a href="{{ route('cosechas.index') }}" class="btn btn-success mt-3 w-100">
                        🌱 Administrar Cosechas
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
