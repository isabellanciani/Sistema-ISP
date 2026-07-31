<?php

namespace App\Jobs;

use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProcesarNuevoCliente implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $cliente;
    public $password;

    public function __construct(Cliente $cliente, string $password)
    {
        $this->cliente = $cliente;
        $this->password = $password;
    }

    public function handle(): void
    {
        $clienteActualizado = Cliente::with('plan')->find($this->cliente->id);

        if (!$clienteActualizado) return;

        Usuario::updateOrCreate(
            ['email' => $clienteActualizado->email],
            [
                'name' => $clienteActualizado->nombres . ' ' . $clienteActualizado->apellidos,
                'password' => Hash::make($this->password),
                'role' => 'cliente',
                'cliente_id' => $clienteActualizado->id
            ]
        );

        $plan = $clienteActualizado->plan;

        if ($plan) {
            $numeroFactura = 'FAC-AUTO-' . now()->format('Ymd') . '-' . $clienteActualizado->id;

            Factura::updateOrCreate(
                ['numero_factura' => $numeroFactura],
                [
                    'cliente_id' => $clienteActualizado->id,
                    'plan_id' => $plan->id,
                    'monto' => $plan->precio_mensual,
                    'fecha_emision' => now(),
                    'fecha_vencimiento' => now()->addDays(15),
                    'estado' => 'pendiente'
                ]
            );
            Log::info("Factura automática procesada (Idempotente) con plan {$plan->nombre_plan} para {$clienteActualizado->email}");
        }
    }
}
