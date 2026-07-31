@extends('layouts.app')

@section('page_title', 'Papelera de Reciclaje')

@section('content')
<div class="card card-soft border-0 shadow-sm mb-4 fade-up">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4"><i class="bi bi-trash-fill text-danger me-2"></i>Elementos Eliminados (Soft Deletes)</h5>

        <ul class="nav nav-pills mb-4 gap-2" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4 fw-bold" id="pills-clientes-tab" data-bs-toggle="pill" data-bs-target="#pills-clientes" type="button" role="tab">Clientes ({{ $clientes->count() }})</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 fw-bold" id="pills-facturas-tab" data-bs-toggle="pill" data-bs-target="#pills-facturas" type="button" role="tab">Facturas ({{ $facturas->count() }})</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 fw-bold" id="pills-tickets-tab" data-bs-toggle="pill" data-bs-target="#pills-tickets" type="button" role="tab">Tickets ({{ $tickets->count() }})</button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <!-- Clientes Eliminados -->
            <div class="tab-pane fade show active" id="pills-clientes" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr><th>Nombre</th><th>Email</th><th class="text-end">Acción</th></tr>
                        </thead>
                        <tbody>
                            @forelse($clientes as $c)
                                <tr>
                                    <td>{{ $c->nombres }} {{ $c->apellidos }}</td>
                                    <td>{{ $c->email }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('papelera.clientes.restaurar', $c->id) }}" method="POST" class="restore-form">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-isp"><i class="bi bi-arrow-counterclockwise me-1"></i>Restaurar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No hay clientes eliminados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Facturas Eliminadas -->
            <div class="tab-pane fade" id="pills-facturas" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr><th>Factura #</th><th>Monto</th><th class="text-end">Acción</th></tr>
                        </thead>
                        <tbody>
                            @forelse($facturas as $f)
                                <tr>
                                    <td>{{ $f->numero_factura }}</td>
                                    <td>${{ number_format($f->monto, 2) }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('papelera.facturas.restaurar', $f->id) }}" method="POST" class="restore-form">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-isp"><i class="bi bi-arrow-counterclockwise me-1"></i>Restaurar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No hay facturas eliminadas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tickets Eliminados -->
            <div class="tab-pane fade" id="pills-tickets" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr><th>Ticket #</th><th>Descripción</th><th class="text-end">Acción</th></tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $t)
                                <tr>
                                    <td>{{ $t->numero_ticket }}</td>
                                    <td class="text-truncate" style="max-width: 250px;">{{ $t->descripcion_problema }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('papelera.tickets.restaurar', $t->id) }}" method="POST" class="restore-form">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-isp"><i class="bi bi-arrow-counterclockwise me-1"></i>Restaurar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No hay tickets eliminados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
