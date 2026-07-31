@extends('layouts.app')

@section('page_title', 'Administración de Clientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 fade-up">
    <div>
        <p class="text-muted mb-0">Listado completo de suscriptores y su estado de servicio.</p>
    </div>
    <a href="{{ route('clientes.create') }}" class="btn btn-isp">
        <i class="bi bi-person-plus-fill me-2"></i>Nuevo Cliente
    </a>
</div>

<div class="card card-soft border-0 shadow-sm mb-4 fade-up">
    <div class="card-body p-3">
        <form action="{{ route('clientes.index') }}" method="GET" class="row g-2">
            <div class="col-12">
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-end-0" placeholder="Buscar por DNI, nombre o email..." value="{{ request('search') }}">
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
                <th>Documento</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Contacto</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($clientes as $cliente)
                <tr>
                    <td class="fw-bold text-gradient">{{ $cliente->documento_identidad }}</td>
                    <td class="fw-semibold">{{ $cliente->nombres }}</td>
                    <td class="fw-semibold">{{ $cliente->apellidos }}</td>
                    <td>
                        <div class="d-flex flex-column">
                            <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $cliente->telefono }}</small>
                            <small class="text-muted"><i class="bi bi-envelope me-1"></i>{{ $cliente->email }}</small>
                        </div>
                    </td>
                    <td>
                        <span class="badge rounded-pill {{ $cliente->estado === 'activo' ? 'badge-isp-active' : 'badge-isp-inactive' }}">
                            {{ ucfirst($cliente->estado) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2 text-end">
                            <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-light btn-sm border-0" style="background: rgba(132, 191, 147, 0.1); color: var(--delltone);" title="Ver Detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-light btn-sm border-0" style="background: rgba(154, 191, 23, 0.1); color: var(--green-jujube);" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form class="d-inline delete-form" method="POST" action="{{ route('clientes.destroy', $cliente) }}">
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
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 opacity-25 d-block mb-3"></i>
                        No hay clientes registrados.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $clientes->links() }}
</div>
@endsection
