<?php

namespace App\Http\Controllers;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizadorController extends Controller
{
    public function index()
    {
        $torneos = Torneo::where('organizador_id', Auth::id())->get();

        return view('admin.torneos.index', compact('torneos'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'formato' => 'required|string|max:255'
        ], [
            'nombre.required' => 'El nombre del torneo es obligatorio',
            'formato.required' => 'Se debe seleccionar un formato de competencia'
        ]);

        Torneo::create([
            'nombre' => $request->nombre,
            'formato' => $request->formato,
            'estado' => 'Borrador',
            'organizador_id' => Auth::id(),
        ]);

        return redirect()->route('admin.torneos.index')->with('success', 'Creacion de torneo exitosa');
    }
}
