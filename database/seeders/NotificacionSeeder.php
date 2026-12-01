<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Notificacion;
use App\Models\User;
use App\Models\Torneo;

class NotificacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $participante = User::where('rol', 'Participante')->first();
        $torneo = Torneo::first();

        $userId = $participante ? $participante->id : 2;
        $nombreTorneo = $torneo ? $torneo->nombre : 'Torneo Inaugural';

        Notificacion::create([
            'user_id' => $userId,
            'mensaje' => "Recordatorio ({$nombreTorneo}): Tienes encuentros programados esta semana. Revisa tu calendario y tabla de posiciones.",
            'leida'   => false,
        ]);
    }
}
