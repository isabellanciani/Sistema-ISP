@extends('layouts.app')

@section('page_title', 'Catálogo de Planes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 fade-up">
    <div>
        <p class="text-muted mb-0">Configuración de velocidades y precios de los servicios de internet.</p>
    </div>
    <a href="{{ route('planes-servicio.create') }}" class="btn btn-isp">
        <i class="bi bi-speedometer2 me-2"></i>Nuevo Plan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm fade-up mb-4" style="background: var(--peppermint); color: var(--text-main); border-radius: 1rem;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="card card-soft border-0 shadow-sm mb-4 fade-up">
    <div class="card-body p-3">
        <form action="{{ route('planes-servicio.index') }}" method="GET" class="row g-2">
            <div class="col-12">
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-end-0" placeholder="Buscar por nombre del plan..." value="{{ request('search') }}">
                    <button type="submit" class="input-group-text bg-white border-start-0" style="cursor: pointer;">
                        <i class="bi bi-search text-muted"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row g-4 fade-up delay-1">
    @forelse($planes as $plan)
        <div class="col-md-6 col-lg-4">
            <div class="card card-soft h-100 card-interactive border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-box-icon" style="background: rgba(154, 191, 23, 0.15); color: var(--green-jujube);">
                            <i class="bi bi-lightning-charge-fill fs-4"></i>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm border-0 rounded-circle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2" style="border-radius: 1rem;">
                                <li><a class="dropdown-item rounded-3" href="{{ route('planes-servicio.show', $plan) }}"><i class="bi bi-eye me-2"></i>Detalles</a></li>
                                <li><a class="dropdown-item rounded-3" href="{{ route('planes-servicio.edit', $plan) }}"><i class="bi bi-pencil me-2"></i>Editar</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('planes-servicio.destroy', $plan) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item rounded-3 text-danger"><i class="bi bi-trash me-2"></i>Eliminar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="h5 fw-bold mb-1 text-gradient">{{ $plan->nombre_plan }}</h3>
                    <div class="d-flex align-items-baseline gap-2 mb-3">
                        <span class="display-6 fw-bold text-dark">{{ $plan->velocidad_mbps }}</span>
                        <span class="text-muted fw-bold">Mbps</span>
                    </div>
                    <p class="text-muted small mb-4" style="height: 3em; overflow: hidden;">{{ $plan->descripcion ?? 'Sin descripción adicional.' }}</p>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block fw-bold" style="font-size: 0.7rem;">COSTO MENSUAL</small>
                            <span class="h4 fw-bold text-dark">${{ number_format($plan->precio_mensual, 2) }}</span>
                        </div>
                        <a href="{{ route('planes-servicio.edit', $plan) }}" class="btn btn-light text-gradient rounded-pill px-3 fw-bold border-0">
                            Ajustar <i class="bi bi-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="p-5 rounded-4 bg-white shadow-sm border">
                <i class="bi bi-cloud-slash fs-1 text-muted opacity-25 d-block mb-3"></i>
                <h4 class="text-muted fw-bold">No hay planes configurados</h4>
                <a href="{{ route('planes-servicio.create') }}" class="btn btn-isp mt-3">Crear primer plan</a>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $planes->links() }}
</div>
@endsection
