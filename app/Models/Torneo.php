<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Torneo extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'formato',
        'estado',
        'organizador_id',
    ];

    public function organizador(){
        return $this->belongsTo(User::class, 'organizador_id');
    }

    public function equipos(){
        return $this->hasMany(Equipo::class);
    }
    public function partidos()
    {
        return $this->hasMany(Partido::class);
    }
    public function calcularTablaPosiciones(): array
    {
        $tabla = [];

        foreach ($this->equipos as $equipo) {
            $tabla[$equipo->id] = [
                'equipo_id' => $equipo->id,
                'nombre'    => $equipo->nombre,
                'pj'        => 0,
                'pg'        => 0,
                'pe'        => 0,
                'pp'        => 0,
                'gf'        => 0,
                'gc'        => 0,
                'dg'        => 0,
                'puntos'    => 0,
            ];
        }

        foreach ($this->partidos->where('estado', 'Jugado') as $partido) {
            $localId = $partido->local_id;
            $visitanteId = $partido->visitante_id;

            if (!isset($tabla[$localId]) || !isset($tabla[$visitanteId])) {
                continue;
            }

            $golesLocal = (int) $partido->goles_local;
            $golesVisitante = (int) $partido->goles_visitante;

            $tabla[$localId]['pj']++;
            $tabla[$visitanteId]['pj']++;

            $tabla[$localId]['gf'] += $golesLocal;
            $tabla[$localId]['gc'] += $golesVisitante;

            $tabla[$visitanteId]['gf'] += $golesVisitante;
            $tabla[$visitanteId]['gc'] += $golesLocal;

            if ($golesLocal > $golesVisitante) {
                $tabla[$localId]['pg']++;
                $tabla[$localId]['puntos'] += 3;
                $tabla[$visitanteId]['pp']++;
            } elseif ($golesLocal < $golesVisitante) {
                $tabla[$visitanteId]['pg']++;
                $tabla[$visitanteId]['puntos'] += 3;
                $tabla[$localId]['pp']++;
            } else {
                $tabla[$localId]['pe']++;
                $tabla[$localId]['puntos'] += 1;
                $tabla[$visitanteId]['pe']++;
                $tabla[$visitanteId]['puntos'] += 1;
            }
        }

        foreach ($tabla as &$fila) {
            $fila['dg'] = $fila['gf'] - $fila['gc'];
        }
        unset($fila);

        $posiciones = array_values($tabla);

        usort($posiciones, function ($a, $b) {
            if ($b['puntos'] !== $a['puntos']) {
                return $b['puntos'] <=> $a['puntos'];
            }
            if ($b['dg'] !== $a['dg']) {
                return $b['dg'] <=> $a['dg'];
            }
            return $b['gf'] <=> $a['gf'];
        });

        return $posiciones;
    }
}
