<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Partido;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            UserSeeder::class,
            TorneoSeeder::class,
            EquipoSeeder::class,
        ]);

        // Activar el primer torneo y generar partidos de prueba con 2 resultados jugados
        $torneo = Torneo::with('equipos')->first();
        if ($torneo && $torneo->equipos->count() >= 4) {
            $equipos = $torneo->equipos;
            $fecha = Carbon::now()->addDays(1)->setTime(15, 0);

            $p1 = Partido::create([
                'torneo_id'       => $torneo->id,
                'local_id'        => $equipos[0]->id,
                'visitante_id'    => $equipos[1]->id,
                'goles_local'     => 3,
                'goles_visitante' => 1,
                'fecha_hora'      => $fecha->copy(),
                'estado'          => 'Jugado',
            ]);

            Partido::create([
                'torneo_id'       => $torneo->id,
                'local_id'        => $equipos[2]->id,
                'visitante_id'    => $equipos[3]->id,
                'goles_local'     => 2,
                'goles_visitante' => 2,
                'fecha_hora'      => $fecha->copy()->addHours(2),
                'estado'          => 'Jugado',
            ]);

            Partido::create([
                'torneo_id'    => $torneo->id,
                'local_id'     => $equipos[0]->id,
                'visitante_id' => $equipos[2]->id,
                'fecha_hora'   => $fecha->copy()->addDays(2),
                'estado'       => 'Pendiente',
            ]);

            $torneo->update(['estado' => 'Activo']);
        
        }
    }
}
