<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Materia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActividadController extends Controller
{
    public function create(Materia $materia): View
    {
        $tipos = ['Tarea', 'Actividad', 'Quick test', 'Examen parcial', 'Examen final', 'Proyecto', 'Presentación', 'Otro'];
        return view('actividades.create', compact('materia', 'tipos'));
    }

    public function store(Request $request, Materia $materia): RedirectResponse
    {
        $validated = $request->validate([
            'tipo' => 'required|string|max:255',
            'calificacion' => 'required|numeric|min:0|max:100',
            'fecha' => 'required|date',
            'descripcion' => 'nullable|string|max:500',
        ]);

        $materia->actividades()->create($validated);

        return redirect()->route('materias.show', $materia)->with('success', 'Actividad agregada correctamente.');
    }

    public function edit(Materia $materia, Actividad $actividad): View
    {
        $tipos = ['Tarea', 'Actividad', 'Quick test', 'Examen parcial', 'Examen final', 'Proyecto', 'Presentación', 'Otro'];
        return view('actividades.edit', compact('materia', 'actividad', 'tipos'));
    }

    public function update(Request $request, Materia $materia, Actividad $actividad): RedirectResponse
    {
        $validated = $request->validate([
            'tipo' => 'required|string|max:255',
            'calificacion' => 'required|numeric|min:0|max:100',
            'fecha' => 'required|date',
            'descripcion' => 'nullable|string|max:500',
        ]);

        $actividad->update($validated);

        return redirect()->route('materias.show', $materia)->with('success', 'Actividad actualizada correctamente.');
    }

    public function destroy(Materia $materia, Actividad $actividad): RedirectResponse
    {
        $actividad->delete();

        return redirect()->route('materias.show', $materia)->with('success', 'Actividad eliminada correctamente.');
    }
}