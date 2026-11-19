<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partido;
use App\Models\Torneo;

class ParticipanteController extends Controller
{
public function index()
    {
        $partidos = Partido::with(['torneo', 'local', 'visitante'])
            ->orderBy('fecha_hora', 'asc')
            ->get();

        $torneosActivos = Torneo::with(['equipos', 'partidos'])
            ->where('estado', 'Activo')
            ->get();

        $tablasPosiciones = [];
        foreach ($torneosActivos as $torneo) {
            $tablasPosiciones[] = [
                'torneo'     => $torneo->nombre,
                'formato'    => $torneo->formato,
                'posiciones' => $torneo->calcularTablaPosiciones(),
            ];
        }

        return view('participante.calendario.index', compact('partidos', 'tablasPosiciones'));
    }
}