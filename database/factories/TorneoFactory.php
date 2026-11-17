<?php

namespace Database\Factories;

use App\Models\Torneo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Torneo>
 */
class TorneoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->city() . ' Cup ' . fake()->year(),
            'formato' => fake()->randomElement(['Grupos', 'Eliminación directa', 'Round-Robin']),
            'estado' => 'Borrador',
            'organizador_id' => 1,
        ];
    }
}
