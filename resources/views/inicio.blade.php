@extends('layouts.app')

@section('content')
<style>
    .btn-modulo {
        border: 1.5px solid var(--wisteria-blue);
        color: var(--wisteria-blue);
        font-weight: 600;
        border-radius: 0.75rem;
        padding: 0.5rem 1.2rem;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        background: transparent;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-modulo:hover {
        background: linear-gradient(135deg, var(--wisteria-blue), var(--pearl-aqua));
        border-color: transparent;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(117, 201, 200, 0.3);
    }
    .btn-modulo:active {
        transform: translateY(0);
    }
    .stat-box-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        transition: transform 0.3s ease;
    }
    .card-interactive:hover .stat-box-icon {
        transform: scale(1.1) rotate(4deg);
    }
</style>

<section class="card card-soft card-tint-periwinkle p-4 p-lg-5 mb-4 fade-up">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <h1 class="display-5 fw-extrabold mb-3" style="letter-spacing: -0.02em; font-weight: 800;">Gestión operativa centralizada para clientes, soporte, inventario y cobranza.</h1>
            <p class="text-secondary mb-4 fs-6" style="max-width: 680px;">
                Este panel está pensado para el trabajo diario de administración: monitorear el estado general, navegar rápidamente entre módulos y controlar la operación técnica del ISP.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('clientes.index') }}" class="btn btn-isp btn-lg">
                    <i class="bi bi-people-fill me-2"></i>Ir a Clientes
                </a>
                <a href="#modulos" class="btn btn-outline-secondary btn-lg" style="border-radius: 0.75rem; font-weight: 500; padding: 0.65rem 1.4rem;">
                    <i class="bi bi-grid-1x2-fill me-2"></i>Ir a módulos
                </a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="p-4 rounded-4 h-100" style="background: linear-gradient(135deg, rgba(192, 185, 221, 0.22), rgba(117, 201, 200, 0.22)); border: 1px solid rgba(255, 255, 255, 0.45); backdrop-filter: blur(4px);">
                <h2 class="h6 text-uppercase text-isp fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-activity"></i> Resumen inmediato
                </h2>
                <div class="d-flex justify-content-between align-items-center py-2.5 border-bottom border-secondary-subtle">
                    <span class="text-secondary">Clientes registrados</span>
                    <span class="fw-bold">{{ $estadisticas['clientes_total'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2.5">
                    <span class="text-secondary">Clientes activos</span>
                    <span class="fw-bold text-success">{{ $estadisticas['clientes_activos'] }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3 fade-up delay-1">
        <div class="card card-soft card-tint-aqua card-interactive h-100 p-4 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-secondary fw-semibold d-block mb-1" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.02em;">Planes de servicio</span>
                    <span class="display-5 fw-bold text-dark">{{ $estadisticas['planes_total'] }}</span>
                </div>
                <div class="stat-box-icon" style="background: rgba(117, 201, 200, 0.15); color: var(--pearl-aqua);">
                    <i class="bi bi-speedometer2 fs-4"></i>
                </div>
            </div>
            <div class="position-absolute start-0 bottom-0 end-0" style="height: 4px; background: var(--pearl-aqua); opacity: 0.8;"></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3 fade-up delay-2">
        <div class="card card-soft card-tint-wisteria card-interactive h-100 p-4 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-secondary fw-semibold d-block mb-1" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.02em;">Equipos Inventario</span>
                    <span class="display-5 fw-bold text-dark">{{ $estadisticas['equipos_total'] }}</span>
                </div>
                <div class="stat-box-icon" style="background: rgba(128, 161, 212, 0.15); color: var(--wisteria-blue);">
                    <i class="bi bi-router-fill fs-4"></i>
                </div>
            </div>
            <div class="position-absolute start-0 bottom-0 end-0" style="height: 4px; background: var(--wisteria-blue); opacity: 0.8;"></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3 fade-up delay-3">
        <div class="card card-soft card-tint-periwinkle card-interactive h-100 p-4 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-secondary fw-semibold d-block mb-1" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.02em;">Tickets Soporte</span>
                    <span class="display-5 fw-bold text-dark">{{ $estadisticas['tickets_total'] }}</span>
                </div>
                <div class="stat-box-icon" style="background: rgba(192, 185, 221, 0.2); color: var(--periwinkle);">
                    <i class="bi bi-life-preserver fs-4"></i>
                </div>
            </div>
            <div class="position-absolute start-0 bottom-0 end-0" style="height: 4px; background: var(--periwinkle); opacity: 0.8;"></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3 fade-up delay-1">
        <div class="card card-soft card-tint-lavender card-interactive h-100 p-4 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-secondary fw-semibold d-block mb-1" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.02em;">Facturas Emitidas</span>
                    <span class="display-5 fw-bold text-dark">{{ $estadisticas['facturas_total'] }}</span>
                </div>
                <div class="stat-box-icon" style="background: rgba(222, 217, 226, 0.35); color: #7b689a;">
                    <i class="bi bi-receipt-cutoff fs-4"></i>
                </div>
            </div>
            <div class="position-absolute start-0 bottom-0 end-0" style="height: 4px; background: #7b689a; opacity: 0.8;"></div>
        </div>
    </div>
</section>

<section class="card card-soft card-tint-lavender p-4 mb-4 fade-up delay-2">
    <ul class="nav nav-pills mb-4" id="dashboardTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-operativo" data-bs-toggle="pill" data-bs-target="#pane-operativo" type="button" role="tab">
                <i class="bi bi-grid-fill me-2"></i>Operativo
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-clientes" data-bs-toggle="pill" data-bs-target="#pane-clientes" type="button" role="tab">
                <i class="bi bi-people-fill me-2"></i>Clientes recientes
            </button>
        </li>
    </ul>

    <div class="tab-content" id="dashboardTabsContent">
        <div class="tab-pane fade show active" id="pane-operativo" role="tabpanel" aria-labelledby="tab-operativo">
            <div class="row g-3">
                <div class="col-md-6 col-xl-3">
                    <div class="p-3 rounded-3 border-start border-3" style="background: rgba(247, 244, 234, 0.75); border-left-color: var(--pearl-aqua) !important; border-top: 1px solid rgba(255,255,255,0.4); border-bottom: 1px solid rgba(0,0,0,0.03); border-right: 1px solid rgba(0,0,0,0.03);">
                        <small class="text-secondary d-block mb-1 fw-semibold">Clientes inactivos</small>
                        <strong class="fs-4">{{ $estadisticas['clientes_total'] - $estadisticas['clientes_activos'] }}</strong>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="p-3 rounded-3 border-start border-3" style="background: rgba(222, 217, 226, 0.55); border-left-color: #7b689a !important; border-top: 1px solid rgba(255,255,255,0.4); border-bottom: 1px solid rgba(0,0,0,0.03); border-right: 1px solid rgba(0,0,0,0.03);">
                        <small class="text-secondary d-block mb-1 fw-semibold">Personal / Empleados</small>
                        <strong class="fs-4">{{ $estadisticas['empleados_total'] }}</strong>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="p-3 rounded-3 border-start border-3" style="background: rgba(192, 185, 221, 0.5); border-left-color: var(--periwinkle) !important; border-top: 1px solid rgba(255,255,255,0.4); border-bottom: 1px solid rgba(0,0,0,0.03); border-right: 1px solid rgba(0,0,0,0.03);">
                        <small class="text-secondary d-block mb-1 fw-semibold">Dispositivos en Stock</small>
                        <strong class="fs-4">{{ $estadisticas['equipos_total'] }}</strong>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="p-3 rounded-3 border-start border-3" style="background: rgba(128, 161, 212, 0.35); border-left-color: var(--wisteria-blue) !important; border-top: 1px solid rgba(255,255,255,0.4); border-bottom: 1px solid rgba(0,0,0,0.03); border-right: 1px solid rgba(0,0,0,0.03);">
                        <small class="text-secondary d-block mb-1 fw-semibold">Facturación total</small>
                        <strong class="fs-4">{{ $estadisticas['facturas_total'] }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pane-clientes" role="tabpanel" aria-labelledby="tab-clientes">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="--bs-table-bg: transparent; --bs-table-hover-bg: rgba(128, 161, 212, 0.08);">
                    <thead>
                        <tr class="text-secondary">
                            <th class="border-bottom py-3">Documento</th>
                            <th class="border-bottom py-3">Nombre Completo</th>
                            <th class="border-bottom py-3">Estado</th>
                            <th class="border-bottom py-3">Fecha Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($clientesRecientes as $cliente)
                        <tr>
                            <td class="fw-semibold py-3">{{ $cliente->documento_identidad }}</td>
                            <td class="py-3">{{ $cliente->nombres }} {{ $cliente->apellidos }}</td>
                            <td class="py-3">
                                <span class="badge rounded-pill {{ $cliente->estado === 'activo' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }} px-3 py-1.5">
                                    {{ ucfirst($cliente->estado) }}
                                </span>
                            </td>
                            <td class="text-secondary py-3">{{ $cliente->created_at?->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-secondary text-center py-4">Aún no hay clientes registrados.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section id="modulos" class="row g-3">
    @php
        $modulos = [
            [
                'nombre' => 'Clientes',
                'icono' => 'people-fill',
                'ruta' => route('clientes.index'),
                'estado' => 'Implementado',
                'descripcion' => 'Gestión de suscriptores: altas, bajas, información personal y estado del servicio.',
                'bg' => 'rgba(117, 201, 200, 0.15)',
                'fg' => 'var(--pearl-aqua)',
                'tint' => 'card-tint-aqua'
            ],
            [
                'nombre' => 'Planes de Servicio',
                'icono' => 'speedometer2',
                'ruta' => route('planes-servicio.index'),
                'estado' => 'Pendiente',
                'descripcion' => 'Catálogo de planes de internet ofrecidos, velocidades en Mbps, precios mensuales y detalles.',
                'bg' => 'rgba(128, 161, 212, 0.15)',
                'fg' => 'var(--wisteria-blue)',
                'tint' => 'card-tint-wisteria'
            ],
            [
                'nombre' => 'Inventario de Equipos',
                'icono' => 'router-fill',
                'ruta' => route('inventario-equipos.index'),
                'estado' => 'Pendiente',
                'descripcion' => 'Registro de routers, antenas y ONUs asignados a clientes o disponibles en almacén.',
                'bg' => 'rgba(192, 185, 221, 0.2)',
                'fg' => 'var(--periwinkle)',
                'tint' => 'card-tint-periwinkle'
            ],
            [
                'nombre' => 'Empleados / Técnicos',
                'icono' => 'person-vcard-fill',
                'ruta' => route('empleados.index'),
                'estado' => 'Pendiente',
                'descripcion' => 'Personal operativo y técnico, datos de contacto y zonas de cobertura asignadas.',
                'bg' => 'rgba(222, 217, 226, 0.35)',
                'fg' => '#7b689a',
                'tint' => 'card-tint-lavender'
            ],
            [
                'nombre' => 'Soporte (Tickets)',
                'icono' => 'life-preserver',
                'ruta' => route('tickets-soporte.index'),
                'estado' => 'Pendiente',
                'descripcion' => 'Gestión de averías reportadas, asignación de técnicos y seguimiento de estados.',
                'bg' => 'rgba(128, 161, 212, 0.15)',
                'fg' => 'var(--wisteria-blue)',
                'tint' => 'card-tint-wisteria'
            ],
            [
                'nombre' => 'Facturación / Pagos',
                'icono' => 'receipt-cutoff',
                'ruta' => route('facturacion.index'),
                'estado' => 'Pendiente',
                'descripcion' => 'Control de cobranza, facturas emitidas, vencimientos y estados de pago.',
                'bg' => 'rgba(117, 201, 200, 0.15)',
                'fg' => 'var(--pearl-aqua)',
                'tint' => 'card-tint-aqua'
            ],
        ];
    @endphp

    @foreach($modulos as $modulo)
        <div class="col-md-6 col-xl-4 fade-up delay-{{ ($loop->iteration % 3) + 1 }}">
            <article class="card card-soft {{ $modulo['tint'] }} card-interactive h-100 p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-box-icon" style="background: {{ $modulo['bg'] }}; color: {{ $modulo['fg'] }};">
                        <i class="bi bi-{{ $modulo['icono'] }} fs-4"></i>
                    </div>
                    <span class="badge {{ $modulo['estado'] === 'Implementado' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }} px-3 py-1.5 rounded-pill fw-semibold">{{ $modulo['estado'] }}</span>
                </div>
                <h2 class="h5 fw-bold text-dark mb-2">{{ $modulo['nombre'] }}</h2>
                <p class="text-secondary mb-4" style="font-size: 0.92rem; line-height: 1.55;">{{ $modulo['descripcion'] }}</p>
                <div class="mt-auto">
                    <a href="{{ $modulo['ruta'] }}" class="btn-modulo">
                        Abrir módulo <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </article>
        </div>
    @endforeach
</section>
@endsection
