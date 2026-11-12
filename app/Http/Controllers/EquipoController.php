<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\Equipo;

class EquipoController extends Controller
{

    public function show(string $id)
    {
        $torneo = Torneo::with('equipos')->findOrFail($id);
        return view('admin.torneos.show', compact('torneo'));
    }

    public function store(Request $request, string $torneo_id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ], [
            'nombre.required' => 'El nombre del equipo es obligatorio.'
        ]);

        Equipo::create([
            'nombre' => $request->nombre,
            'torneo_id' => $torneo_id
        ]);

        return redirect()->route('organizador.torneos.show', $torneo_id)->with('success', 'Equipo registrado exitosamente.');
    }

    public function generarFixture(string $torneo_id)
    {
        $torneo = Torneo::findOrFail($torneo_id);
        
        if ($torneo->equipos->count() < 2) {
            return redirect()->route('organizador.torneos.show', $torneo_id)->withErrors(['fixture' => 'Se necesitan al menos 2 equipos para generar el fixture.']);
        }

        $torneo->update(['estado' => 'Activo']);

        return redirect()->route('organizador.torneos.show', $torneo_id)->with('success', '¡Fixture generado! El torneo ahora está Activo.');
    }
}