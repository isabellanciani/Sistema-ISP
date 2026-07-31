<?php

namespace Database\Seeders;

use App\Models\Usuario;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\PlanServicio;
use App\Models\Factura;
use App\Models\TicketSoporte;
use App\Models\ServicioAdicional;
use App\Models\EquipoInventario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ServicioAdicionalSeeder::class,
        ]);

        Usuario::create([
            'name' => 'Super Administrador',
            'email' => 'admin@sistema-isp.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        Empleado::factory(3)->create(['cargo' => 'Técnico'])->each(function ($empleado) {
            Usuario::create([
                'name' => $empleado->nombre_completo,
                'email' => strtolower(explode(' ', $empleado->nombre_completo)[0]) . '@tecnico.com',
                'password' => Hash::make('tecnico123'),
                'role' => 'tecnico',
                'empleado_id' => $empleado->id
            ]);
        });

        $planes = PlanServicio::factory(5)->create();

        // Crear equipos disponibles
        EquipoInventario::factory(10)->create();

        Cliente::factory(50)->create()->each(function ($cliente) use ($planes) {
            $planAsignado = $planes->random();
            $cliente->update(['plan_id' => $planAsignado->id]);

            // Asignar un equipo a algunos clientes (50% de probabilidad)
            if (rand(0, 1)) {
                EquipoInventario::factory()->create([
                    'cliente_id' => $cliente->id,
                    'estado' => 'asignado'
                ]);
            }

            Usuario::create([
                'name' => $cliente->nombres . ' ' . $cliente->apellidos,
                'email' => $cliente->email,
                'password' => Hash::make('cliente123'),
                'role' => 'cliente',
                'cliente_id' => $cliente->id
            ]);

            Factura::factory(rand(1, 3))->create([
                'cliente_id' => $cliente->id,
                'plan_id' => $planAsignado->id,
                'monto' => $planAsignado->precio_mensual
            ]);

            if (rand(0, 1)) {
                TicketSoporte::factory()->create([
                    'cliente_id' => $cliente->id,
                    'tecnico_id' => Empleado::where('cargo', 'Técnico')->get()->random()->id
                ]);
            }

            $servicios = ServicioAdicional::all()->random(rand(0, 2));
            $cliente->serviciosAdicionales()->attach($servicios);
        });
    }
}
