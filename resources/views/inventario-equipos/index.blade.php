@extends('layouts.app')

@section('page_title', 'Inventario de Equipos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 fade-up">
    <div>
        <p class="text-muted mb-0">Control de dispositivos (Routers, Antenas, ONUs) y sus asignaciones.</p>
    </div>
    <a href="{{ route('inventario-equipos.create') }}" class="btn btn-isp">
        <i class="bi bi-plus-lg me-2"></i>Registrar Equipo
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm fade-up mb-4" style="background: var(--peppermint); color: var(--text-main); border-radius: 1rem;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="card card-soft border-0 shadow-sm mb-4 fade-up">
    <div class="card-body p-3">
        <form action="{{ route('inventario-equipos.index') }}" method="GET" class="row g-2">
            <div class="col-12">
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-end-0" placeholder="Buscar por MAC, marca o modelo..." value="{{ request('search') }}">
                    <button type="submit" class="input-group-text bg-white border-start-0" style="cursor: pointer;">
                        <i class="bi bi-search text-muted"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card card-soft border-0 fade-up delay-1">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Código MAC</th>
                <th>Marca / Modelo</th>
                <th>Estado</th>
                <th>Asignado a</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($equipos as $equipo)
                <tr>
                    <td class="fw-bold text-gradient">{{ $equipo->codigo_mac }}</td>
                    <td>
                        <div class="fw-semibold text-main">{{ $equipo->marca }}</div>
                        <small class="text-muted">{{ $equipo->modelo }}</small>
                    </td>
                    <td>
                        @if($equipo->estado === 'disponible')
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5">
                                <i class="bi bi-box-seam me-1"></i>Disponible
                            </span>
                        @else
                            <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle px-3 py-1.5">
                                <i class="bi bi-person-check me-1"></i>Asignado
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($equipo->cliente)
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-person text-muted small"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold small">{{ $equipo->cliente->nombres }} {{ $equipo->cliente->apellidos }}</span>
                                    <small class="text-muted" style="font-size: 0.7rem;">{{ $equipo->cliente->documento_identidad }}</small>
                                </div>
                            </div>
                        @else
                            <span class="text-muted small">Sin asignar</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('inventario-equipos.show', $equipo) }}" class="btn btn-light btn-sm border-0" style="background: rgba(132, 191, 147, 0.1); color: var(--delltone);" title="Ver Detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('inventario-equipos.edit', $equipo) }}" class="btn btn-light btn-sm border-0" style="background: rgba(154, 191, 23, 0.1); color: var(--green-jujube);" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form class="d-inline delete-form" method="POST" action="{{ route('inventario-equipos.destroy', $equipo) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm border-0 text-danger" style="background: rgba(255, 0, 0, 0.05);" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-router fs-1 opacity-25 d-block mb-3"></i>
                        No hay equipos registrados en el inventario.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $equipos->links() }}
</div>
@endsection
