<?php

namespace Database\Factories;

use App\Models\Empleado;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmpleadoFactory extends Factory
{
    protected $model = Empleado::class;

    public function definition(): array
    {
        return [
            'identificacion' => $this->faker->unique()->numerify('##########'),
            'nombre_completo' => $this->faker->name(),
            'cargo' => $this->faker->randomElement(['Técnico de Campo', 'Soporte Nivel 1', 'Administrador', 'Ventas']),
            'telefono' => $this->faker->numerify('09########'),
            'zona_cobertura' => $this->faker->randomElement(['Sector Norte', 'Sector Sur', 'Centro Histórico', 'Valle Los Chillos', 'Cumbayá']),
        ];
    }
}
