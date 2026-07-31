@extends('layouts.app')

@section('content')
<div class="card card-soft border-0 fade-up">
    <div class="card-body p-4 p-lg-5">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Detalle de cliente</h1>
                <p class="text-secondary mb-0">Información completa del suscriptor.</p>
            </div>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>

        <div class="row g-3 mb-5">
            <div class="col-md-6">
                <div class="p-3 rounded-4 shadow-sm h-100" style="background: rgba(221, 236, 241, 0.3); border: 1px solid rgba(132, 191, 147, 0.1);">
                    <small class="text-secondary d-block fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">DNI/Cédula</small>
                    <strong class="fs-5 text-gradient">{{ $cliente->documento_identidad }}</strong>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-4 shadow-sm h-100" style="background: rgba(221, 236, 241, 0.3); border: 1px solid rgba(132, 191, 147, 0.1);">
                    <small class="text-secondary d-block fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Estado</small>
                    <span class="badge {{ $cliente->estado === 'activo' ? 'badge-isp-active' : 'badge-isp-inactive' }} rounded-pill px-3">
                        {{ ucfirst($cliente->estado) }}
                    </span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-4 shadow-sm h-100" style="background: rgba(221, 236, 241, 0.3); border: 1px solid rgba(132, 191, 147, 0.1);">
                    <small class="text-secondary d-block fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Nombre Completo</small>
                    <strong class="fs-5">{{ $cliente->nombres }} {{ $cliente->apellidos }}</strong>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-4 shadow-sm h-100" style="background: rgba(221, 236, 241, 0.3); border: 1px solid rgba(132, 191, 147, 0.1);">
                    <small class="text-secondary d-block fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Email</small>
                    <strong class="fs-5 text-break">{{ $cliente->email }}</strong>
                </div>
            </div>
            <div class="col-12">
                <div class="p-3 rounded-4 shadow-sm h-100" style="background: rgba(221, 236, 241, 0.3); border: 1px solid rgba(132, 191, 147, 0.1);">
                    <small class="text-secondary d-block fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Dirección</small>
                    <strong class="fs-5">{{ $cliente->direccion }}</strong>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-4 shadow-sm h-100" style="background: rgba(221, 236, 241, 0.3); border: 1px solid rgba(132, 191, 147, 0.1);">
                    <small class="text-secondary d-block fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Teléfono</small>
                    <strong class="fs-5">{{ $cliente->telefono }}</strong>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-3"><i class="bi bi-gear-fill text-isp me-2"></i>Servicios Adicionales Habilitados</h5>
        <div class="row g-3">
            @forelse($cliente->serviciosAdicionales as $servicio)
                <div class="col-md-6">
                    <div class="p-3 rounded-4 shadow-sm h-100 border-start border-4 border-success" style="background: rgba(255, 255, 255, 0.6); border: 1px solid rgba(132, 191, 147, 0.15);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="d-block">{{ $servicio->nombre }}</strong>
                                <small class="text-muted">{{ $servicio->descripcion }}</small>
                            </div>
                            <span class="badge badge-isp-active">${{ number_format($servicio->precio, 2) }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-4 rounded-4 text-center border-dashed" style="border: 2px dashed rgba(132, 191, 147, 0.3); background: rgba(132, 191, 147, 0.05);">
                        <p class="text-muted mb-0">El cliente no tiene servicios adicionales contratados.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="d-flex gap-2 mt-5 pt-4 border-top">
            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-isp px-4">
                <i class="bi bi-pencil-square me-2"></i>Editar Cliente
            </a>
            <a href="{{ route('clientes.index') }}" class="btn btn-light px-4 border">Volver</a>
        </div>
    </div>
</div>
@endsection
