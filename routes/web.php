<?php

use App\Http\Controllers\ClienteController;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $tieneClientes = Schema::hasTable('clientes');
    $tienePlanes = Schema::hasTable('planes_servicio');
    $tieneEquipos = Schema::hasTable('equipos_inventario');
    $tieneEmpleados = Schema::hasTable('empleados');
    $tieneTickets = Schema::hasTable('tickets_soporte');
    $tieneFacturas = Schema::hasTable('facturas');

    $estadisticas = [
        'clientes_total' => $tieneClientes ? Cliente::count() : 0,
        'clientes_activos' => $tieneClientes ? Cliente::where('estado', 'activo')->count() : 0,
        'planes_total' => $tienePlanes ? DB::table('planes_servicio')->count() : 0,
        'equipos_total' => $tieneEquipos ? DB::table('equipos_inventario')->count() : 0,
        'empleados_total' => $tieneEmpleados ? DB::table('empleados')->count() : 0,
        'tickets_total' => $tieneTickets ? DB::table('tickets_soporte')->count() : 0,
        'facturas_total' => $tieneFacturas ? DB::table('facturas')->count() : 0,
    ];

    $clientesRecientes = $tieneClientes
        ? Cliente::query()
            ->select('nombres', 'apellidos', 'documento_identidad', 'estado', 'created_at')
            ->latest('id')
            ->limit(5)
            ->get()
        : collect();

    return view('inicio', compact('estadisticas', 'clientesRecientes'));
})->name('inicio');

Route::view('/planes-servicio', 'modulos.placeholder', [
    'titulo' => 'Planes de Servicio',
    'descripcion' => 'Catálogo de planes de internet, velocidades, precios y descripciones.',
])->name('planes-servicio.index');

Route::view('/inventario-equipos', 'modulos.placeholder', [
    'titulo' => 'Inventario de Equipos',
    'descripcion' => 'Routers, antenas y ONUs asignados o disponibles en almacén.',
])->name('inventario-equipos.index');

Route::view('/empleados', 'modulos.placeholder', [
    'titulo' => 'Empleados / Técnicos',
    'descripcion' => 'Registro del personal, cargos, teléfonos y zonas de cobertura.',
])->name('empleados.index');

Route::view('/tickets-soporte', 'modulos.placeholder', [
    'titulo' => 'Soporte (Tickets)',
    'descripcion' => 'Gestión de averías, técnicos asignados y estados de atención.',
])->name('tickets-soporte.index');

Route::view('/facturacion', 'modulos.placeholder', [
    'titulo' => 'Facturación / Pagos',
    'descripcion' => 'Facturas, montos, vencimientos y control de pagos.',
])->name('facturacion.index');

Route::resource('clientes', ClienteController::class);
