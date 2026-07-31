@extends('layouts.app')

@section('page_title', 'Facturación y Pagos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 fade-up">
    <div>
        <p class="text-muted mb-0">Control de cobranza, emisión de facturas y estados de pago.</p>
    </div>
    <a href="{{ route('facturacion.create') }}" class="btn btn-isp">
        <i class="bi bi-receipt me-2"></i>Emitir Factura
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm fade-up mb-4" style="background: var(--peppermint); color: var(--text-main); border-radius: 1rem;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="card card-soft border-0 shadow-sm mb-4 fade-up">
    <div class="card-body p-3">
        <form action="{{ route('facturacion.index') }}" method="GET" class="row g-2">
            <div class="col-12">
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-end-0" placeholder="Buscar por número de factura o nombre de cliente..." value="{{ request('search') }}">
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
                <th>Factura #</th>
                <th>Cliente</th>
                <th>Plan / Monto</th>
                <th>Vencimiento</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($facturas as $factura)
                <tr>
                    <td class="fw-bold text-gradient">{{ $factura->numero_factura }}</td>
                    <td>
                        <div class="fw-semibold">{{ $factura->cliente->nombres ?? 'Cliente' }} {{ $factura->cliente->apellidos ?? 'No Encontrado' }}</div>
                        <small class="text-muted">{{ $factura->cliente->documento_identidad ?? 'N/A' }}</small>
                    </td>
                    <td>
                        <div class="fw-bold text-main">${{ number_format($factura->monto, 2) }}</div>
                        <small class="text-muted">{{ $factura->plan->nombre_plan }}</small>
                    </td>
                    <td>
                        <small class="fw-bold {{ $factura->fecha_vencimiento->isPast() && $factura->estado === 'pendiente' ? 'text-danger' : 'text-muted' }}">
                            {{ $factura->fecha_vencimiento->format('d/m/Y') }}
                        </small>
                    </td>
                    <td>
                        @if($factura->estado === 'pagado')
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5">
                                <i class="bi bi-check2-circle me-1"></i>Pagado
                            </span>
                        @else
                            <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-3 py-1.5">
                                <i class="bi bi-clock-history me-1"></i>Pendiente
                            </span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('facturacion.show', $factura) }}" class="btn btn-light btn-sm border-0" style="background: rgba(132, 191, 147, 0.1); color: var(--delltone);" title="Ver Factura">
                                <i class="bi bi-file-earmark-text"></i>
                            </a>
                            <a href="{{ route('facturacion.edit', $factura) }}" class="btn btn-light btn-sm border-0" style="background: rgba(154, 191, 23, 0.1); color: var(--green-jujube);" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form class="d-inline delete-form" method="POST" action="{{ route('facturacion.destroy', $factura) }}">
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
                        <i class="bi bi-receipt fs-1 opacity-25 d-block mb-3"></i>
                        No hay facturas registradas.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $facturas->links() }}
</div>
@endsection
