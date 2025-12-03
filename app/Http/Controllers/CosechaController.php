<?php

namespace App\Http\Controllers;

use App\Models\Cosecha;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CosechaController extends Controller
{
    /**
     * Mostrar todas las cosechas (solo admin).
     */
    public function index()
    {
        // Solo admin accede a esta función (rutas protegidas con middleware)
        $cosechas = Cosecha::all();
        return view('administrador.cosechas.index', compact('cosechas'));
    }

    /**
     * Método específico para que el empleado vea solo sus cosechas.
     */
    public function empleadoIndex()
    {
        $cosechas = Cosecha::where('trabajador_id', Auth::id())->get();
        return view('empleado.cosechas.index', compact('cosechas'));
    }

    /**
     * Formulario de creación (solo admin).
     */
    public function create()
    {
        $trabajadores = User::whereHas('role', function ($q) {
            $q->where('id', '2');
        })->get();

        return view('administrador.cosechas.create', compact('trabajadores'));
    }

    /**
     * Guardar nueva cosecha (solo admin).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_cosecha' => 'required|string|max:255',
            'fecha_inicio'   => 'nullable|date',
            'fecha_fin'      => 'nullable|date|after_or_equal:fecha_inicio',
            'trabajador_id'  => 'required|exists:users,id',
        ]);

        Cosecha::create([
            'nombre_cosecha' => $request->nombre_cosecha,
            'fecha_inicio'   => $request->fecha_inicio,
            'fecha_fin'      => $request->fecha_fin,
            'trabajador_id'  => $request->trabajador_id,
        ]);

        return redirect()->route('cosechas.index')
                         ->with('success', 'Cosecha creada exitosamente.');
    }

    /**
     * Mostrar una cosecha específica (solo admin).
     */
    public function show($id)
    {
        $cosecha = Cosecha::findOrFail($id);
        return view('administrador.cosechas.show', compact('cosecha'));
    }

    /**
     * Editar cosecha (solo admin).
     */
    public function edit($id)
    {
        $cosecha = Cosecha::findOrFail($id);
        $trabajadores = User::whereHas('role', function ($q) {
            $q->where('tipo_rol', 'trabajador');
        })->get();

        return view('administrador.cosechas.edit', compact('cosecha', 'trabajadores'));
    }

    /**
     * Actualizar cosecha (solo admin).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_cosecha' => 'required|string|max:255',
            'fecha_inicio'   => 'nullable|date',
            'fecha_fin'      => 'nullable|date|after_or_equal:fecha_inicio',
            'trabajador_id'  => 'required|exists:users,id',
        ]);

        $cosecha = Cosecha::findOrFail($id);
        $cosecha->update($request->all());

        return redirect()->route('cosechas.index')
                         ->with('success', 'Cosecha actualizada correctamente.');
    }

    /**
     * Eliminar cosecha (solo admin).
     */
    public function destroy($id)
    {
        $cosecha = Cosecha::findOrFail($id);
        $cosecha->delete();

        return redirect()->route('cosechas.index')
                         ->with('success', 'Cosecha eliminada correctamente.');
    }
}
