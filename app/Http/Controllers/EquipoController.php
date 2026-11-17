<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Partido;
use Carbon\Carbon;

class EquipoController extends Controller
{
    public function show(string $id)
    {
        $torneo = Torneo::with(['equipos', 'partidos.local', 'partidos.visitante'])->findOrFail($id);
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
        $torneo = Torneo::with('equipos')->findOrFail($torneo_id);
        $equipos = $torneo->equipos;

        if ($equipos->count() < 2) {
            return redirect()->route('organizador.torneos.show', $torneo_id)
                ->withErrors(['fixture' => 'Se necesitan al menos 2 equipos para generar el fixture.']);
        }

        $fechaPartido = Carbon::now()->addDays(3)->setTime(15, 0); 
        $totalEquipos = $equipos->count();

        for ($i = 0; $i < $totalEquipos; $i++) {
            for ($j = $i + 1; $j < $totalEquipos; $j++) {
                Partido::create([
                    'torneo_id'    => $torneo->id,
                    'local_id'     => $equipos[$i]->id,
                    'visitante_id' => $equipos[$j]->id,
                    'fecha_hora'   => $fechaPartido->copy(),
                    'estado'       => 'Pendiente',
                ]);

                $fechaPartido->addHours(2);
            }
        }

        $torneo->update(['estado' => 'Activo']);

        return redirect()->route('organizador.torneos.show', $torneo_id)
            ->with('success', '¡Fixture generado! Se han programado los partidos y el torneo ahora está Activo.');
    }
}