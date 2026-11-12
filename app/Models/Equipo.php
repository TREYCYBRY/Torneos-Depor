<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Equipo extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'torneo_id',
    ];
    
    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }
}
