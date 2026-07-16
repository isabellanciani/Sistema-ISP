@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 fade-up">
    <div>
        <h1 class="h3 fw-bold mb-1">Módulo de Clientes</h1>
        <p class="text-secondary mb-0">Administración de suscriptores del sistema ISP.</p>
    </div>
    <a href="{{ route('clientes.create') }}" class="btn btn-isp">
        <i class="bi bi-plus-circle me-2"></i>Nuevo cliente
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm fade-up">{{ session('success') }}</div>
@endif

<div class="card card-soft border-0 fade-up delay-1">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>DNI/Cédula</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($clientes as $cliente)
                <tr>
                    <td class="fw-semibold">{{ $cliente->documento_identidad }}</td>
                    <td>{{ $cliente->nombres }}</td>
                    <td>{{ $cliente->apellidos }}</td>
                    <td>{{ $cliente->telefono }}</td>
                    <td>{{ $cliente->email }}</td>
                    <td>
                        <span class="badge {{ $cliente->estado === 'activo' ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ ucfirst($cliente->estado) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline-secondary">Ver</a>
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-outline-primary">Editar</a>
                            <form class="d-inline" method="POST" action="{{ route('clientes.destroy', $cliente) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('¿Eliminar cliente?')">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-secondary">No hay clientes registrados.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $clientes->links() }}
</div>
@endsection
