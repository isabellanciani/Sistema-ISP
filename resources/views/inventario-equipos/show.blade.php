@extends('layouts.app')

@section('page_title', 'Detalles del Equipo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-start mb-5 flex-wrap gap-3">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Información del Dispositivo</h1>
                        <p class="text-muted mb-0">Detalle técnico y estado actual en el sistema.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('inventario-equipos.edit', $equipo) }}" class="btn btn-outline-secondary py-2 px-4 rounded-3 fw-bold">
                            <i class="bi bi-pencil me-1"></i> Editar
                        </a>
                        <a href="{{ route('inventario-equipos.index') }}" class="btn btn-isp px-4">
                            Regresar
                        </a>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-12">
                        <div class="p-4 rounded-4" style="background: linear-gradient(135deg, var(--green-jujube) 0%, var(--delltone) 100%); color: white;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="text-white text-uppercase opacity-75 fw-bold" style="font-size: 0.7rem; letter-spacing: 0.1em;">Código MAC</small>
                                <span class="badge rounded-pill bg-white text-dark fw-bold px-3 py-1.5 shadow-sm">
                                    {{ strtoupper($equipo->estado) }}
                                </span>
                            </div>
                            <h2 class="display-5 fw-bold mb-0" style="letter-spacing: -0.02em;">{{ $equipo->codigo_mac }}</h2>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 card-tint-aqua h-100">
                            <small class="text-muted d-block fw-bold text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Marca</small>
                            <span class="fs-5 fw-bold">{{ $equipo->marca }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 card-tint-periwinkle h-100">
                            <small class="text-muted d-block fw-bold text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Modelo</small>
                            <span class="fs-5 fw-bold">{{ $equipo->modelo }}</span>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-4 rounded-4 bg-light border border-light-subtle">
                            <h6 class="fw-bold mb-4 text-uppercase text-muted" style="font-size: 0.75rem; letter-spacing: 0.1em;">Asignación de Servicio</h6>

                            @if($equipo->cliente)
                                <div class="d-flex align-items-center gap-4">
                                    <div class="brand-logo" style="width: 60px; height: 60px; font-size: 2rem;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">{{ $equipo->cliente->nombres }} {{ $equipo->cliente->apellidos }}</h5>
                                        <p class="text-muted mb-0">
                                            <i class="bi bi-card-text me-1"></i> {{ $equipo->cliente->documento_identidad }}<br>
                                            <i class="bi bi-geo-alt me-1"></i> {{ $equipo->cliente->direccion }}
                                        </p>
                                        <a href="{{ route('clientes.show', $equipo->cliente) }}" class="btn btn-link p-0 mt-2 text-decoration-none fw-bold" style="color: var(--green-jujube); font-size: 0.85rem;">
                                            Ver expediente del cliente <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-box-seam fs-1 text-muted opacity-25 d-block mb-3"></i>
                                    <p class="text-muted mb-0">Este equipo se encuentra actualmente en **stock disponible**.</p>
                                    <a href="{{ route('inventario-equipos.edit', $equipo) }}" class="btn btn-outline-secondary btn-sm mt-3 fw-bold px-3">
                                        Asignar ahora
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-top">
                    <div class="d-flex justify-content-between text-muted small">
                        <span><i class="bi bi-calendar-plus me-1"></i> Ingreso al sistema: {{ $equipo->created_at->format('d/m/Y H:i') }}</span>
                        <span><i class="bi bi-clock-history me-1"></i> Último movimiento: {{ $equipo->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
