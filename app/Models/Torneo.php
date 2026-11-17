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
}
