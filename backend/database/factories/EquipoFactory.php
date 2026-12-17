<?php

namespace Database\Factories;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipo>
 */
class EquipoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('EQ-####??'),
            'tipo' => fake()->randomElement(['Laptop', 'Monitor', 'Impresora', 'Tablet', 'Desktop', 'Proyector']),
            'cliente' => fake()->company(),
            'estado' => fake()->randomElement(['Disponible', 'Alquilado', 'En mantenimiento', 'Devuelto']),
            'fecha_entrega' => fake()->optional(0.8)->dateTimeBetween('-1 year', '+3 months')?->format('Y-m-d'),
        ];
    }
}
