<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Equipo;
use App\Models\Torneo;

class EquipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $torneos = Torneo::all();
    
        foreach ($torneos as $torneo) {
            Equipo::factory()->count(4)->create([
                'torneo_id' => $torneo->id
            ]);
        }
    }
}
