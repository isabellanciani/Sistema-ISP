<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PlanServicioController;
use App\Http\Controllers\EquipoInventarioController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\TicketSoporteController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\PapeleraController;
use App\Http\Controllers\UsuarioController;
use App\Models\Cliente;
use App\Models\PlanServicio;
use App\Models\EquipoInventario;
use App\Models\Empleado;
use App\Models\TicketSoporte;
use App\Models\Factura;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        $user = Auth::user();
        $data = [];

        if ($user->role === 'admin') {
            $data['estadisticas'] = [
                'clientes_total' => Cliente::count(),
                'clientes_activos' => Cliente::where('estado', 'activo')->count(),
                'planes_total' => PlanServicio::count(),
                'equipos_total' => EquipoInventario::count(),
                'tickets_total' => TicketSoporte::where('estado', '!=', 'resuelto')->count(),
                'facturas_total' => Factura::count(),
            ];
            $data['clientesRecientes'] = Cliente::latest()->limit(5)->get();
        } elseif ($user->role === 'tecnico') {
            $data['estadisticas'] = [
                'tickets_asignados' => TicketSoporte::where('tecnico_id', $user->empleado_id)->count(),
                'tickets_pendientes' => TicketSoporte::where('tecnico_id', $user->empleado_id)->where('estado', '!=', 'resuelto')->count(),
                'equipos_a_cargo' => EquipoInventario::count(),
                'tickets_resueltos' => TicketSoporte::where('tecnico_id', $user->empleado_id)->where('estado', 'resuelto')->count(),
            ];
            $data['ticketsRecientes'] = TicketSoporte::with('cliente')
                ->where('tecnico_id', $user->empleado_id)
                ->latest()
                ->limit(5)
                ->get();
        } elseif ($user->role === 'cliente') {
            $cliente = Cliente::with('serviciosAdicionales')->find($user->cliente_id);
            $data['cliente'] = $cliente;
            $data['estadisticas'] = [
                'facturas_total' => Factura::where('cliente_id', $user->cliente_id)->count(),
                'facturas_pendientes' => Factura::where('cliente_id', $user->cliente_id)->where('estado', 'pendiente')->count(),
                'tickets_abiertos' => TicketSoporte::where('cliente_id', $user->cliente_id)->where('estado', '!=', 'resuelto')->count(),
                'servicios_activos' => $cliente ? $cliente->serviciosAdicionales->count() : 0,
            ];
            $data['facturasRecientes'] = Factura::where('cliente_id', $user->cliente_id)->latest()->limit(5)->get();
            $data['serviciosContratados'] = $cliente ? $cliente->serviciosAdicionales : collect();
        }

        return view('inicio', $data);
    })->name('inicio');

    Route::get('/perfil', function () {
        return view('perfil');
    })->name('perfil');

    Route::put('/perfil/password', [UsuarioController::class, 'updatePassword'])->name('perfil.password.update');

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('clientes', ClienteController::class);
        Route::resource('planes-servicio', PlanServicioController::class);
        Route::resource('empleados', EmpleadoController::class);

        Route::get('/papelera', [PapeleraController::class, 'index'])->name('papelera.index');
        Route::post('/papelera/clientes/{id}/restaurar', [PapeleraController::class, 'restaurarCliente'])->name('papelera.clientes.restaurar');
        Route::post('/papelera/facturas/{id}/restaurar', [PapeleraController::class, 'restaurarFactura'])->name('papelera.facturas.restaurar');
        Route::post('/papelera/tickets/{id}/restaurar', [PapeleraController::class, 'restaurarTicket'])->name('papelera.tickets.restaurar');
    });

    Route::middleware(['role:admin,tecnico'])->group(function () {
        Route::resource('inventario-equipos', EquipoInventarioController::class);
    });

    Route::resource('tickets-soporte', TicketSoporteController::class);
    Route::resource('facturacion', FacturaController::class);
});
