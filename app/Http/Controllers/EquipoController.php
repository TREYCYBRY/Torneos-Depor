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
        $tablaPosiciones = $torneo->calcularTablaPosiciones();
        return view('admin.torneos.show', compact('torneo', 'tablaPosiciones'));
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
    public function registrarResultado(Request $request, string $partido_id)
    {
        $request->validate([
            'goles_local'     => 'required|integer|min:0',
            'goles_visitante' => 'required|integer|min:0',
        ], [
            'goles_local.required'     => 'El marcador local es obligatorio.',
            'goles_local.integer'      => 'El marcador local debe ser un número entero.',
            'goles_local.min'          => 'El marcador local no puede ser negativo.',
            'goles_visitante.required' => 'El marcador visitante es obligatorio.',
            'goles_visitante.integer'  => 'El marcador visitante debe ser un número entero.',
            'goles_visitante.min'      => 'El marcador visitante no puede ser negativo.',
        ]);

        $partido = Partido::findOrFail($partido_id);

        $partido->update([
            'goles_local'     => $request->goles_local,
            'goles_visitante' => $request->goles_visitante,
            'estado'          => 'Jugado',
        ]);

        return redirect()->route('organizador.torneos.show', $partido->torneo_id)
            ->with('success', 'Resultado registrado correctamente.');
    }
}