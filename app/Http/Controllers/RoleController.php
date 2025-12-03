<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function create()
    {
        // Retorna la vista de creación de roles
        return view('administrador.creacion_usu'); 
    }
}

