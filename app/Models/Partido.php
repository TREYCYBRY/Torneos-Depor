<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Partido extends Model
{
    use HasFactory;

    protected $fillable = [
        'torneo_id',
        'local_id',
        'visitante_id',
        'goles_local',
        'goles_visitante',
        'fecha_hora',
        'estado',
        'ronda',
    ];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    public function local()
    {
        return $this->belongsTo(Equipo::class, 'local_id');
    }

    public function visitante()
    {
        return $this->belongsTo(Equipo::class, 'visitante_id');
    }
}