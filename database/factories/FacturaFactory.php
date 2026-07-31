<?php

namespace Database\Factories;

use App\Models\Factura;
use App\Models\Cliente;
use App\Models\PlanServicio;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacturaFactory extends Factory
{
    protected $model = Factura::class;

    public function definition(): array
    {
        $fechaEmision = $this->faker->dateTimeBetween('-6 months', 'now');
        return [
            'numero_factura' => 'FAC-' . $this->faker->unique()->numerify('#####'),
            'cliente_id' => Cliente::factory(),
            'plan_id' => PlanServicio::factory(),
            'monto' => $this->faker->randomFloat(2, 20, 150),
            'fecha_emision' => $fechaEmision,
            'fecha_vencimiento' => (clone $fechaEmision)->modify('+15 days'),
            'estado' => $this->faker->randomElement(['pagado', 'pendiente']),
        ];
    }
}
