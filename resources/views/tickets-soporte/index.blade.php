@extends('layouts.app')

@section('page_title', 'Gestión de Soporte Técnico')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 fade-up">
    <div>
        <p class="text-muted mb-0">Seguimiento de averías, reparaciones y atención al cliente.</p>
    </div>
    <a href="{{ route('tickets-soporte.create') }}" class="btn btn-isp">
        <i class="bi bi-plus-lg me-2"></i>Nuevo Ticket
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm fade-up mb-4" style="background: var(--peppermint); color: var(--text-main); border-radius: 1rem;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="card card-soft border-0 shadow-sm mb-4 fade-up">
    <div class="card-body p-3">
        <form action="{{ route('tickets-soporte.index') }}" method="GET" class="row g-2">
            <div class="col-12">
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-end-0" placeholder="Buscar por número de ticket o nombre del cliente..." value="{{ request('search') }}">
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
                <th>Ticket #</th>
                <th>Cliente</th>
                <th>Técnico Asignado</th>
                <th>Fecha Reporte</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($tickets as $ticket)
                <tr>
                    <td class="fw-bold text-gradient">{{ $ticket->numero_ticket }}</td>
                    <td>
                        <div class="fw-semibold">{{ $ticket->cliente->nombres ?? 'Cliente' }} {{ $ticket->cliente->apellidos ?? 'No Encontrado' }}</div>
                        <small class="text-muted">{{ $ticket->cliente->documento_identidad ?? 'N/A' }}</small>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-tools text-muted small"></i>
                            </div>
                            <span class="small fw-medium">{{ $ticket->tecnico->nombre_completo }}</span>
                        </div>
                    </td>
                    <td>
                        <small class="text-muted fw-bold">{{ $ticket->fecha_reporte->format('d/m/Y H:i') }}</small>
                    </td>
                    <td>
                        @php
                            $statusClasses = [
                                'abierto' => 'bg-danger-subtle text-danger border-danger-subtle',
                                'en_proceso' => 'bg-warning-subtle text-warning border-warning-subtle',
                                'resuelto' => 'bg-success-subtle text-success border-success-subtle'
                            ];
                        @endphp
                        <span class="badge rounded-pill border {{ $statusClasses[$ticket->estado] ?? '' }} px-3 py-1.5">
                            {{ ucfirst(str_replace('_', ' ', $ticket->estado)) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('tickets-soporte.show', $ticket) }}" class="btn btn-light btn-sm border-0" style="background: rgba(132, 191, 147, 0.1); color: var(--delltone);" title="Ver Detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('tickets-soporte.edit', $ticket) }}" class="btn btn-light btn-sm border-0" style="background: rgba(154, 191, 23, 0.1); color: var(--green-jujube);" title="Actualizar">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form class="d-inline delete-form" method="POST" action="{{ route('tickets-soporte.destroy', $ticket) }}">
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
                        <i class="bi bi-life-preserver fs-1 opacity-25 d-block mb-3"></i>
                        No hay tickets de soporte registrados.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $tickets->links() }}
</div>
@endsection
