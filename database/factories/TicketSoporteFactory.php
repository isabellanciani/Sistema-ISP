<?php

namespace Database\Factories;

use App\Models\TicketSoporte;
use App\Models\Cliente;
use App\Models\Empleado;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketSoporteFactory extends Factory
{
    protected $model = TicketSoporte::class;

    public function definition(): array
    {
        $problemas = [
            'Intermitencia en la señal durante las tardes.',
            'Lentitud extrema al realizar videollamadas.',
            'El router muestra una luz roja y no hay navegación.',
            'Necesito cambio de clave de la red Wi-Fi.',
            'Corte total del servicio desde hace 2 horas.',
            'Pérdida de paquetes al jugar en línea.',
            'La señal no llega a las habitaciones del segundo piso.',
        ];

        return [
            'numero_ticket' => 'TK-' . strtoupper($this->faker->bothify('??####')),
            'cliente_id' => Cliente::factory(),
            'descripcion_problema' => $this->faker->randomElement($problemas),
            'tecnico_id' => Empleado::factory(),
            'fecha_reporte' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'estado' => $this->faker->randomElement(['abierto', 'en_proceso', 'resuelto']),
        ];
    }
}
