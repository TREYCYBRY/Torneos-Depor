<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partido;
use App\Models\Torneo;
use App\Models\Notificacion;
use Illuminate\Support\Facades\Auth;

class ParticipanteController extends Controller
{
    public function index(Request $request)
    {
        $torneosDisponibles = Torneo::whereIn('estado', ['Activo', 'Finalizado'])->get();
        $torneoSeleccionado = $request->input('torneo_id');

        $queryPartidos = Partido::with(['torneo', 'local', 'visitante'])->orderBy('fecha_hora', 'asc');
        if ($torneoSeleccionado) {
            $queryPartidos->where('torneo_id', $torneoSeleccionado);
        }
        $partidos = $queryPartidos->get();

        $torneosTabla = Torneo::with(['equipos', 'partidos'])
            ->whereIn('estado', ['Activo', 'Finalizado'])
            ->when($torneoSeleccionado, fn($q) => $q->where('id', $torneoSeleccionado))
            ->get();

        $tablasPosiciones = [];
        foreach ($torneosTabla as $torneo) {
            $tablasPosiciones[] = [
                'torneo'     => $torneo->nombre,
                'formato'    => $torneo->formato,
                'estado'     => $torneo->estado,
                'posiciones' => $torneo->calcularTablaPosiciones(),
            ];
        }

        $notificaciones = Notificacion::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('participante.calendario.index', compact(
            'partidos',
            'tablasPosiciones',
            'torneosDisponibles',
            'torneoSeleccionado',
            'notificaciones'
        ));
    }

    public function marcarLeida(string $id)
    {
        $notificacion = Notificacion::where('user_id', Auth::id())->findOrFail($id);
        $notificacion->update(['leida' => true]);

        return redirect()->route('participante.calendario')
            ->with('success', 'Notificación marcada como leída.');
    }
}