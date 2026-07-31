<?php

namespace Database\Factories;

use App\Models\PlanServicio;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlanServicioFactory extends Factory
{
    protected $model = PlanServicio::class;

    public function definition(): array
    {
        $plan = $this->faker->unique()->randomElement([
            ['nombre' => 'Plan Bronce', 'desc' => 'Conexión básica ideal para navegación y redes sociales.'],
            ['nombre' => 'Plan Plata', 'desc' => 'Velocidad intermedia perfecta para streaming en HD y teletrabajo.'],
            ['nombre' => 'Plan Oro', 'desc' => 'Alta velocidad para múltiples dispositivos y streaming 4K.'],
            ['nombre' => 'Plan Fibra 100', 'desc' => 'Fibra óptica pura con 100 megas simétricos de velocidad.'],
            ['nombre' => 'Plan Fibra 500', 'desc' => 'Ultra velocidad para hogares conectados y descarga de archivos pesados.'],
            ['nombre' => 'Plan Gamer Pro', 'desc' => 'Latencia mínima y máxima prioridad para gaming competitivo y streaming.'],
        ]);

        return [
            'nombre_plan' => $plan['nombre'],
            'velocidad_mbps' => $this->faker->randomElement([50, 100, 200, 500, 1000]),
            'precio_mensual' => $this->faker->randomFloat(2, 20, 100),
            'descripcion' => $plan['desc'],
        ];
    }
}
