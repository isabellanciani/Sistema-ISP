@extends('layouts.app')

@section('page_title', 'Dashboard Principal')

@section('content')
<style>
    .stat-box-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        transition: transform 0.3s ease;
    }
</style>

<!-- Bienvenida Dinámica -->
<div class="row g-4 mb-4 fade-up">
    <div class="col-lg-8">
        <div class="card card-soft border-0 h-100 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-left: 5px solid var(--green-jujube) !important; box-shadow: 0 15px 45px rgba(132, 191, 147, 0.2) !important;">
            <div class="card-body p-5">
                <h1 class="display-5 fw-bolder mb-3" style="letter-spacing: -0.02em; color: var(--text-main);">
                    Hola, {{ auth()->user()->name }}
                </h1>
                <p class="fs-5 mb-4 fw-medium" style="color: #2d3748;">
                    @if(auth()->user()->role === 'admin')
                        Bienvenido al panel de control total. Aquí tienes la visión global de tu infraestructura y clientes.
                    @elseif(auth()->user()->role === 'tecnico')
                        Bienvenido al centro de operaciones técnicas. Revisa tus tickets asignados y el estado del inventario.
                    @else
                        Gracias por confiar en nuestro servicio. Aquí puedes gestionar tus pagos, servicios y reportar averías.
                    @endif
                </p>
                <div class="d-flex gap-2">
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('clientes.index') }}" class="btn btn-isp shadow-sm">Gestionar Clientes</a>
                        <a href="{{ route('planes-servicio.index') }}" class="btn btn-light py-2 px-4 rounded-3 fw-bold border shadow-sm" style="background: white; color: var(--green-jujube); border-color: rgba(154, 191, 23, 0.3) !important;">Ver Planes</a>
                    @elseif(auth()->user()->role === 'tecnico')
                        <a href="{{ route('tickets-soporte.index') }}" class="btn btn-isp shadow-sm">Mis Tickets</a>
                        <a href="{{ route('inventario-equipos.index') }}" class="btn btn-light py-2 px-4 rounded-3 fw-bold border shadow-sm" style="background: white; color: var(--green-jujube); border-color: rgba(154, 191, 23, 0.3) !important;">Inventario</a>
                    @else
                        <a href="{{ route('facturacion.index') }}" class="btn btn-isp shadow-sm">Mis Facturas</a>
                        <a href="{{ route('tickets-soporte.create') }}" class="btn btn-light py-2 px-4 rounded-3 fw-bold border shadow-sm" style="background: white; color: var(--green-jujube); border-color: rgba(154, 191, 23, 0.3) !important;">Nuevo Ticket</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas de Impacto Rápido -->
    <div class="col-lg-4">
        <div class="card card-soft border-0 h-100 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Resumen de Cuenta</h5>
                @if(auth()->user()->role === 'admin')
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-4 mb-3" style="background: rgba(154, 191, 23, 0.12);">
                        <div><small class="text-muted fw-bold d-block">CLIENTES TOTALES</small><span class="fs-2 fw-bolder text-gradient">{{ $estadisticas['clientes_total'] }}</span></div>
                        <div class="stat-box-icon bg-white text-success shadow-sm"><i class="bi bi-people fs-4"></i></div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-4" style="background: rgba(132, 191, 147, 0.12);">
                        <div><small class="text-muted fw-bold d-block">CLIENTES ACTIVOS</small><span class="fs-2 fw-bolder" style="color: var(--delltone);">{{ $estadisticas['clientes_activos'] }}</span></div>
                        <div class="stat-box-icon bg-white shadow-sm" style="color: var(--delltone);"><i class="bi bi-person-check fs-4"></i></div>
                    </div>
                @elseif(auth()->user()->role === 'tecnico')
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-4 mb-3" style="background: rgba(154, 191, 23, 0.12);">
                        <div><small class="text-muted fw-bold d-block">TICKETS ASIGNADOS</small><span class="fs-2 fw-bolder text-gradient">{{ $estadisticas['tickets_asignados'] }}</span></div>
                        <div class="stat-box-icon bg-white text-success shadow-sm"><i class="bi bi-life-preserver fs-4"></i></div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-4" style="background: rgba(132, 191, 147, 0.12);">
                        <div><small class="text-muted fw-bold d-block">PENDIENTES</small><span class="fs-2 fw-bolder" style="color: var(--delltone);">{{ $estadisticas['tickets_pendientes'] }}</span></div>
                        <div class="stat-box-icon bg-white shadow-sm" style="color: var(--delltone);"><i class="bi bi-clock-history fs-4"></i></div>
                    </div>
                @else
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-4 mb-3" style="background: rgba(154, 191, 23, 0.12);">
                        <div><small class="text-muted fw-bold d-block">TOTAL FACTURAS</small><span class="fs-2 fw-bolder text-gradient">{{ $estadisticas['facturas_total'] }}</span></div>
                        <div class="stat-box-icon bg-white text-success shadow-sm"><i class="bi bi-receipt fs-4"></i></div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-4" style="background: rgba(255, 107, 107, 0.1);">
                        <div><small class="text-danger fw-bold d-block">POR PAGAR</small><span class="fs-2 fw-bolder text-danger">{{ $estadisticas['facturas_pendientes'] }}</span></div>
                        <div class="stat-box-icon bg-white shadow-sm text-danger"><i class="bi bi-exclamation-triangle fs-4"></i></div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Grid de Mini Estadísticas -->
<div class="row g-4 mb-4 fade-up delay-1">
    @if(auth()->user()->role === 'admin')
        <div class="col-md-6 col-xl-3"><div class="card card-soft card-interactive p-4 border-0 text-center"><div class="stat-box-icon mx-auto mb-3" style="background: rgba(154, 191, 23, 0.15); color: var(--green-jujube);"><i class="bi bi-speedometer2 fs-4"></i></div><h6 class="text-muted fw-bold">Planes</h6><h2 class="fw-bolder mb-0">{{ $estadisticas['planes_total'] }}</h2></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-soft card-interactive p-4 border-0 text-center"><div class="stat-box-icon mx-auto mb-3" style="background: rgba(132, 191, 147, 0.15); color: var(--delltone);"><i class="bi bi-router fs-4"></i></div><h6 class="text-muted fw-bold">Equipos</h6><h2 class="fw-bolder mb-0">{{ $estadisticas['equipos_total'] }}</h2></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-soft card-interactive p-4 border-0 text-center"><div class="stat-box-icon mx-auto mb-3" style="background: rgba(212, 219, 116, 0.2); color: var(--avocado-cream);"><i class="bi bi-life-preserver fs-4"></i></div><h6 class="text-muted fw-bold">Tickets</h6><h2 class="fw-bolder mb-0">{{ $estadisticas['tickets_total'] }}</h2></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-soft card-interactive p-4 border-0 text-center"><div class="stat-box-icon mx-auto mb-3" style="background: rgba(174, 217, 197, 0.3); color: var(--peppermint);"><i class="bi bi-receipt fs-4"></i></div><h6 class="text-muted fw-bold">Facturas</h6><h2 class="fw-bolder mb-0">{{ $estadisticas['facturas_total'] }}</h2></div></div>
    @elseif(auth()->user()->role === 'tecnico')
        <div class="col-md-6 col-xl-4"><div class="card card-soft card-interactive p-4 border-0 text-center"><div class="stat-box-icon mx-auto mb-3" style="background: rgba(132, 191, 147, 0.15); color: var(--delltone);"><i class="bi bi-check2-circle fs-4"></i></div><h6 class="text-muted fw-bold">Resueltos</h6><h2 class="fw-bolder mb-0">{{ $estadisticas['tickets_resueltos'] }}</h2></div></div>
        <div class="col-md-6 col-xl-4"><div class="card card-soft card-interactive p-4 border-0 text-center"><div class="stat-box-icon mx-auto mb-3" style="background: rgba(212, 219, 116, 0.2); color: var(--avocado-cream);"><i class="bi bi-tools fs-4"></i></div><h6 class="text-muted fw-bold">Equipos Asignados</h6><h2 class="fw-bolder mb-0">{{ $estadisticas['equipos_a_cargo'] }}</h2></div></div>
        <div class="col-md-6 col-xl-4"><div class="card card-soft card-interactive p-4 border-0 text-center"><div class="stat-box-icon mx-auto mb-3" style="background: rgba(174, 217, 197, 0.3); color: var(--peppermint);"><i class="bi bi-activity fs-4"></i></div><h6 class="text-muted fw-bold">Rendimiento</h6><h2 class="fw-bolder mb-0">Óptimo</h2></div></div>
    @else
        <div class="col-md-6 col-xl-6"><div class="card card-soft card-interactive p-4 border-0 text-center"><div class="stat-box-icon mx-auto mb-3" style="background: rgba(212, 219, 116, 0.2); color: var(--avocado-cream);"><i class="bi bi-life-preserver fs-4"></i></div><h6 class="text-muted fw-bold">Tickets Abiertos</h6><h2 class="fw-bolder mb-0">{{ $estadisticas['tickets_abiertos'] }}</h2></div></div>
        <div class="col-md-6 col-xl-6"><div class="card card-soft card-interactive p-4 border-0 text-center"><div class="stat-box-icon mx-auto mb-3" style="background: rgba(174, 217, 197, 0.3); color: var(--peppermint);"><i class="bi bi-gear-fill fs-4"></i></div><h6 class="text-muted fw-bold">Servicios Contratados</h6><h2 class="fw-bolder mb-0">{{ $estadisticas['servicios_activos'] }}</h2></div></div>
    @endif
</div>

<!-- Tablas de Actividad Reciente -->
<div class="row g-4 fade-up delay-2">
    <div class="col-lg-12">
        <div class="card card-soft border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    @if(auth()->user()->role === 'admin') Clientes Registrados Recientemente
                    @elseif(auth()->user()->role === 'tecnico') Mis Tickets Pendientes
                    @else Mi Última Actividad
                    @endif
                </h5>
                @php
                    $route = auth()->user()->role === 'admin' ? 'clientes.index' : (auth()->user()->role === 'tecnico' ? 'tickets-soporte.index' : 'facturacion.index');
                @endphp
                <a href="{{ route($route) }}" class="btn btn-light btn-sm fw-bold">Ver todos</a>
            </div>
            <div class="table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        @if(auth()->user()->role === 'admin')
                            <tr><th>Documento</th><th>Nombre Completo</th><th>Estado</th><th>Registro</th></tr>
                        @elseif(auth()->user()->role === 'tecnico')
                            <tr><th>Ticket #</th><th>Cliente</th><th>Problema</th><th>Estado</th></tr>
                        @else
                            <tr><th>Factura #</th><th>Monto</th><th>Vencimiento</th><th>Estado</th></tr>
                        @endif
                    </thead>
                    <tbody>
                        @if(auth()->user()->role === 'admin')
                            @forelse($clientesRecientes as $cliente)
                                <tr><td>{{ $cliente->documento_identidad }}</td><td>{{ $cliente->nombres }} {{ $cliente->apellidos }}</td><td><span class="badge rounded-pill {{ $cliente->estado === 'activo' ? 'badge-isp-active' : 'badge-isp-inactive' }}">{{ ucfirst($cliente->estado) }}</span></td><td class="text-muted">{{ $cliente->created_at?->format('d/m/Y') }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-5 text-muted">Sin actividad.</td></tr>
                            @endforelse
                        @elseif(auth()->user()->role === 'tecnico')
                            @forelse($ticketsRecientes as $ticket)
                                <tr><td class="fw-bold">{{ $ticket->numero_ticket }}</td><td>{{ $ticket->cliente->nombres }}</td><td class="text-truncate" style="max-width: 200px;">{{ $ticket->descripcion_problema }}</td><td><span class="badge rounded-pill border px-2 py-1 {{ $ticket->estado === 'abierto' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning' }}">{{ ucfirst($ticket->estado) }}</span></td></tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-5 text-muted">No tienes tickets asignados pendientes.</td></tr>
                            @endforelse
                        @else
                            @forelse($facturasRecientes as $factura)
                                <tr><td class="fw-bold">{{ $factura->numero_factura }}</td><td class="fw-bold">${{ number_format($factura->monto, 2) }}</td><td class="text-muted">{{ $factura->fecha_vencimiento->format('d/m/Y') }}</td><td><span class="badge rounded-pill {{ $factura->estado === 'pagado' ? 'badge-isp-active' : 'bg-warning text-white' }}">{{ ucfirst($factura->estado) }}</span></td></tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-5 text-muted">No hay facturas registradas.</td></tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(auth()->user()->role === 'cliente')
    <!-- Sección Especial para el Cliente: Sus Servicios -->
    <div class="col-lg-12">
        <div class="card card-soft border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-0">Mis Servicios Adicionales</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    @forelse($serviciosContratados as $servicio)
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 shadow-sm border-start border-4 border-success h-100" style="background: rgba(255, 255, 255, 0.6); border: 1px solid rgba(132, 191, 147, 0.15);">
                                <strong class="d-block">{{ $servicio->nombre }}</strong>
                                <small class="text-muted d-block mb-2">{{ $servicio->descripcion }}</small>
                                <span class="badge badge-isp-active">${{ number_format($servicio->precio, 2) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><div class="p-4 rounded-4 text-center bg-light text-muted">No tienes servicios adicionales contratados.</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
