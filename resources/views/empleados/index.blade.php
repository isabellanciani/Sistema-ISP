@extends('layouts.app')

@section('page_title', 'Personal y Técnicos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 fade-up">
    <div>
        <p class="text-muted mb-0">Gestión de recursos humanos y personal técnico del ISP.</p>
    </div>
    <a href="{{ route('empleados.create') }}" class="btn btn-isp">
        <i class="bi bi-person-plus-fill me-2"></i>Añadir Empleado
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm fade-up mb-4" style="background: var(--peppermint); color: var(--text-main); border-radius: 1rem;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="card card-soft border-0 shadow-sm mb-4 fade-up">
    <div class="card-body p-3">
        <form action="{{ route('empleados.index') }}" method="GET" class="row g-2">
            <div class="col-12">
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-end-0" placeholder="Buscar por identificación, nombre o cargo..." value="{{ request('search') }}">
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
                <th>Identificación</th>
                <th>Nombre</th>
                <th>Cargo</th>
                <th>Zona</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($empleados as $empleado)
                <tr>
                    <td class="fw-bold text-gradient">{{ $empleado->identificacion }}</td>
                    <td class="fw-semibold">{{ $empleado->nombre_completo }}</td>
                    <td>
                        <span class="badge rounded-pill" style="background: rgba(154, 191, 23, 0.1); color: var(--green-jujube); border: 1px solid var(--green-jujube);">
                            {{ $empleado->cargo }}
                        </span>
                    </td>
                    <td>
                        <small class="text-muted fw-bold"><i class="bi bi-geo-alt me-1"></i>{{ $empleado->zona_cobertura }}</small>
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('empleados.show', $empleado) }}" class="btn btn-light btn-sm border-0" style="background: rgba(132, 191, 147, 0.1); color: var(--delltone);" title="Ver Perfil">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-light btn-sm border-0" style="background: rgba(154, 191, 23, 0.1); color: var(--green-jujube);" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form class="d-inline delete-form" method="POST" action="{{ route('empleados.destroy', $empleado) }}">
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
                        <i class="bi bi-person-vcard fs-1 opacity-25 d-block mb-3"></i>
                        No hay personal registrado.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $empleados->links() }}
</div>
@endsection
