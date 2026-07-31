<?php

namespace Database\Factories;

use App\Models\EquipoInventario;
use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipoInventarioFactory extends Factory
{
    protected $model = EquipoInventario::class;

    public function definition(): array
    {
        return [
            'codigo_mac' => strtoupper($this->faker->unique()->lexify('??:??:??:??:??:??')),
            'marca' => $this->faker->randomElement(['MikroTik', 'Ubiquiti', 'Huawei', 'TP-Link', 'Cisco']),
            'modelo' => $this->faker->bothify('Model-###??'),
            'estado' => 'disponible',
            'cliente_id' => null,
        ];
    }
}
