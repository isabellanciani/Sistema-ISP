@extends('layouts.app')

@section('page_title', 'Perfil del Empleado')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-start mb-5 flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-4">
                        <div class="brand-logo" style="width: 70px; height: 70px; font-size: 2.5rem;">
                            <i class="bi bi-person-vcard"></i>
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ $empleado->nombre_completo }}</h1>
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5">{{ $empleado->cargo }}</span>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-outline-secondary py-2 px-4 rounded-3 fw-bold">
                            <i class="bi bi-pencil me-1"></i> Editar
                        </a>
                        <a href="{{ route('empleados.index') }}" class="btn btn-isp px-4">
                            Volver
                        </a>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-white border h-100">
                            <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.1em;">Información Personal</h6>
                            <div class="mb-3">
                                <small class="text-muted d-block">Identificación</small>
                                <span class="fw-bold">{{ $empleado->identificacion }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Teléfono</small>
                                <span class="fw-bold"><i class="bi bi-telephone me-1 text-success"></i> {{ $empleado->telefono }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4" style="background: var(--sparkling-frost); border: 1px solid var(--peppermint); h-100">
                            <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.1em;">Asignación de Operaciones</h6>
                            <div>
                                <small class="text-muted d-block">Zona de Cobertura</small>
                                <span class="fw-bold fs-5"><i class="bi bi-geo-alt me-1 text-success"></i> {{ $empleado->zona_cobertura }}</span>
                            </div>
                            <div class="mt-3 p-3 rounded-3 bg-white bg-opacity-50">
                                <small class="text-muted d-block">Estado Operativo</small>
                                <span class="text-success fw-bold"><i class="bi bi-circle-fill me-1" style="font-size: 0.6rem;"></i> Activo / Disponible</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-top">
                    <div class="row text-center g-4">
                        <div class="col-4">
                            <h4 class="fw-bold mb-0">0</h4>
                            <small class="text-muted">Tickets Resueltos</small>
                        </div>
                        <div class="col-4 border-start border-end">
                            <h4 class="fw-bold mb-0">0</h4>
                            <small class="text-muted">Mantenimientos</small>
                        </div>
                        <div class="col-4">
                            <h4 class="fw-bold mb-0">100%</h4>
                            <small class="text-muted">Efectividad</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
