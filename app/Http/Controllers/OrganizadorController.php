<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrganizadorController extends Controller
{
    public function index(){
        $torneos = [
            ['id'=>1, 'nombre'=> 'Campeonato 2026','formato'=>'Eliminacion', 'estado '=> 'Activo'],
             ['id'=>2, 'nombre'=> 'Sport 2026','formato'=>'Grupos', 'estado '=> 'Borrador'],

        ];
        return view('admin.torneos.index', compact ('torneos'));

    }

    public function create(){
        return view('admin.torneos.create');
    }
}
