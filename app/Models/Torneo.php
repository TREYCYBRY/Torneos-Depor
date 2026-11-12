<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Torneo extends Model
{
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
}
