<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partido;

class ParticipanteController extends Controller
{
    public function index()
    {
        $partidos = Partido::with(['torneo', 'local', 'visitante'])
            ->orderBy('fecha_hora', 'asc')
            ->get();

        return view('participante.calendario.index', compact('partidos'));
    }
}