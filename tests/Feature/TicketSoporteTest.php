<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketSoporteTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrador_puede_crear_ticket(): void
    {
        $admin = Usuario::factory()->create(['role' => 'admin']);
        $cliente = Cliente::factory()->create();
        $tecnico = Empleado::factory()->create(['cargo' => 'Técnico']);

        $response = $this->actingAs($admin)->post('/tickets-soporte', [
            'numero_ticket' => 'TK-TEST-001',
            'cliente_id' => $cliente->id,
            'descripcion_problema' => 'Problema de prueba',
            'tecnico_id' => $tecnico->id,
            'fecha_reporte' => now()->format('Y-m-d'),
            'estado' => 'abierto',
        ]);

        $response->assertRedirect('/tickets-soporte');
        $this->assertDatabaseHas('tickets_soporte', [
            'numero_ticket' => 'TK-TEST-001'
        ]);
    }
}
