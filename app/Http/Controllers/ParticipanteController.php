<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParticipanteController extends Controller
{
    public function index(){
        $partidos = [
            ['fecha' => '2026-09-05', 'rival'=>'Ciencias', 'torneo'=>'Campeonato 2026'],

        ];
        return view('participante.calendario.index',compact ('partidos'));
    }
}
