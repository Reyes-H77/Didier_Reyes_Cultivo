<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CosechaController;

// Página principal
Route::get('/', function () {
    return view('welcome');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Dashboard por rol
Route::get('/administrador', function () {
    return view('administrador.index');
})->middleware(['auth', 'role:administrador'])
  ->name('administrador.index');

Route::get('/empleado', function () {
    return view('empleado.index');
})->middleware(['auth', 'role:empleado']);

Route::get('/trabajador', function () {
    return view('trabajador.index');
})->middleware(['auth', 'role:trabajador']);

// Usuarios
Route::get('/index', [UserController::class, 'index'])
     ->name('administrador.index');

Route::get('/creacion_usu', [UserController::class, 'create'])
     ->name('administrador.creacion_usu');

Route::resource('personas', UserController::class);

// Roles
//Route::get('/creacion_rol', [RoleController::class, 'create'])->name('roles.create');


// ADMINISTRADOR → CRUD completo
Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::resource('cosechas', CosechaController::class);
});

Route::get('/mis-cosechas', [CosechaController::class, 'empleadoIndex'])->name('empleado.cosechas');

