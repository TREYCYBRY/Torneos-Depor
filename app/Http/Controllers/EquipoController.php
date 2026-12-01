<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Notificacion;
use App\Models\User;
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
        $torneo = Torneo::findOrFail($torneo_id);

        if ($torneo->estado !== 'Borrador') {
            return redirect()->route('organizador.torneos.show', $torneo_id)
                ->withErrors(['fixture' => 'No se pueden inscribir equipos en un torneo iniciado.']);
        }

        $request->validate([
            'nombre' => 'required|string|max:255'
        ], [
            'nombre.required' => 'El nombre del equipo es obligatorio.'
        ]);

        Equipo::create([
            'nombre'    => $request->nombre,
            'torneo_id' => $torneo_id
        ]);

        return redirect()->route('organizador.torneos.show', $torneo_id)
            ->with('success', 'Equipo registrado exitosamente.');
    }
    public function destroyEquipo(string $id)
    {
        $equipo = Equipo::with('torneo')->findOrFail($id);
        $torneoId = $equipo->torneo_id;

        if ($equipo->torneo->estado !== 'Borrador') {
            return redirect()->route('organizador.torneos.show', $torneoId)
                ->withErrors(['fixture' => 'No se pueden eliminar equipos de un torneo activo.']);
        }

        $equipo->delete();

        return redirect()->route('organizador.torneos.show', $torneoId)
            ->with('success', 'Equipo retirado del torneo.');
    }

    public function generarFixture(string $torneo_id)
    {
        $torneo = Torneo::with('equipos')->findOrFail($torneo_id);
        $equipos = $torneo->equipos->shuffle()->values();

        if ($equipos->count() < 2) {
            return redirect()->route('organizador.torneos.show', $torneo_id)
                ->withErrors(['fixture' => 'Se necesitan al menos 2 equipos para generar el fixture.']);
        }

        $fechaPartido = Carbon::now()->addDays(2)->setTime(15, 0);
        $totalEquipos = $equipos->count();

        if ($torneo->formato === 'Eliminación directa') {
            $rondaNombre = $totalEquipos <= 2 ? 'Final' : ($totalEquipos <= 4 ? 'Semifinal' : 'Ronda Eliminatoria');
            for ($i = 0; $i + 1 < $totalEquipos; $i += 2) {
                Partido::create([
                    'torneo_id'    => $torneo->id,
                    'ronda'        => $rondaNombre,
                    'local_id'     => $equipos[$i]->id,
                    'visitante_id' => $equipos[$i + 1]->id,
                    'fecha_hora'   => $fechaPartido->copy(),
                    'estado'       => 'Pendiente',
                ]);
                $fechaPartido->addHours(2);
            }
        } elseif ($torneo->formato === 'Grupos' && $totalEquipos >= 4) {
            $mitad = (int) ceil($totalEquipos / 2);
            $grupos = [
                'Grupo A' => $equipos->slice(0, $mitad)->values(),
                'Grupo B' => $equipos->slice($mitad)->values(),
            ];
            foreach ($grupos as $nombreGrupo => $lista) {
                for ($i = 0; $i < $lista->count(); $i++) {
                    for ($j = $i + 1; $j < $lista->count(); $j++) {
                        Partido::create([
                            'torneo_id'    => $torneo->id,
                            'ronda'        => $nombreGrupo,
                            'local_id'     => $lista[$i]->id,
                            'visitante_id' => $lista[$j]->id,
                            'fecha_hora'   => $fechaPartido->copy(),
                            'estado'       => 'Pendiente',
                        ]);
                        $fechaPartido->addHours(2);
                    }
                }
            }
        } else {
            for ($i = 0; $i < $totalEquipos; $i++) {
                for ($j = $i + 1; $j < $totalEquipos; $j++) {
                    Partido::create([
                        'torneo_id'    => $torneo->id,
                        'ronda'        => 'Todos contra Todos',
                        'local_id'     => $equipos[$i]->id,
                        'visitante_id' => $equipos[$j]->id,
                        'fecha_hora'   => $fechaPartido->copy(),
                        'estado'       => 'Pendiente',
                    ]);
                    $fechaPartido->addHours(2);
                }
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
    public function finalizarTorneo(string $torneo_id)
    {
        $torneo = Torneo::findOrFail($torneo_id);
        $torneo->update(['estado' => 'Finalizado']);

        return redirect()->route('organizador.torneos.show', $torneo_id)
            ->with('success', 'El torneo ha sido marcado como Finalizado.');
    }

    public function enviarRecordatorio(string $torneo_id)
    {
        $torneo = Torneo::with('partidos')->findOrFail($torneo_id);
        $pendientes = $torneo->partidos->where('estado', 'Pendiente')->count();

        if ($pendientes === 0) {
            return redirect()->route('organizador.torneos.show', $torneo_id)
                ->withErrors(['fixture' => 'No hay partidos pendientes para enviar recordatorios.']);
        }

        $participantes = User::where('rol', 'Participante')->get();
        foreach ($participantes as $usuario) {
            Notificacion::create([
                'user_id' => $usuario->id,
                'mensaje' => "Recordatorio ({$torneo->nombre}): Tienes {$pendientes} partido(s) pendiente(s) programado(s). Revisa tu calendario.",
                'leida'   => false,
            ]);
        }

        return redirect()->route('organizador.torneos.show', $torneo_id)
            ->with('success', "Se enviaron recordatorios a {$participantes->count()} participante(s).");
    }
}