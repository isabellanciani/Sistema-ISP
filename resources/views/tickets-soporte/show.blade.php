@extends('layouts.app')

@section('page_title', 'Detalle del Ticket')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-start mb-5 flex-wrap gap-3">
                    <div>
                        <span class="badge rounded-pill mb-2 {{ $ticket->estado === 'abierto' ? 'bg-danger' : ($ticket->estado === 'en_proceso' ? 'bg-warning text-dark' : 'bg-success') }} px-3 py-1.5 fw-bold text-uppercase" style="letter-spacing: 0.1em;">
                            {{ str_replace('_', ' ', $ticket->estado) }}
                        </span>
                        <h1 class="h3 fw-bold mb-1">Ticket #{{ $ticket->numero_ticket }}</h1>
                        <p class="text-muted mb-0">Registrado el {{ $ticket->fecha_reporte->format('d/m/Y \a \l\a\s H:i') }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('tickets-soporte.edit', $ticket) }}" class="btn btn-outline-secondary py-2 px-4 rounded-3 fw-bold">
                            <i class="bi bi-pencil-square me-1"></i> Actualizar
                        </a>
                        <a href="{{ route('tickets-soporte.index') }}" class="btn btn-isp px-4">
                            Regresar
                        </a>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Technical Assignment -->
                    <div class="col-md-12">
                        <div class="p-4 rounded-4" style="background: linear-gradient(135deg, var(--green-jujube) 0%, var(--delltone) 100%); color: white;">
                            <div class="row align-items-center">
                                <div class="col-md-6 border-end border-white border-opacity-25">
                                    <small class="text-white text-uppercase opacity-75 fw-bold d-block mb-3" style="font-size: 0.7rem; letter-spacing: 0.1em;">Técnico Responsable</small>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-dark" style="width: 45px; height: 45px;">
                                            <i class="bi bi-tools"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold mb-0">{{ $ticket->tecnico->nombre_completo }}</h5>
                                            <small class="opacity-75">{{ $ticket->tecnico->cargo }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 ps-md-4">
                                    <small class="text-white text-uppercase opacity-75 fw-bold d-block mb-3" style="font-size: 0.7rem; letter-spacing: 0.1em;">Cliente / Contacto</small>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-dark" style="width: 45px; height: 45px;">
                                            <i class="bi bi-person"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold mb-0">{{ $ticket->cliente->nombres }} {{ $ticket->cliente->apellidos }}</h5>
                                            <small class="opacity-75">{{ $ticket->cliente->telefono }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Problem Description -->
                    <div class="col-md-12">
                        <div class="p-4 rounded-4 bg-light border border-light-subtle h-100">
                            <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.1em;">Descripción del Problema</h6>
                            <div class="bg-white p-4 rounded-4 shadow-sm border border-light-subtle" style="min-height: 150px; line-height: 1.6;">
                                {{ $ticket->descripcion_problema }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-top">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i> Recuerde cerrar el ticket una vez que la incidencia haya sido resuelta satisfactoriamente.
                        </div>
                        @if($ticket->estado !== 'resuelto')
                            <form action="{{ route('tickets-soporte.update', $ticket) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="numero_ticket" value="{{ $ticket->numero_ticket }}">
                                <input type="hidden" name="fecha_reporte" value="{{ $ticket->fecha_reporte }}">
                                <input type="hidden" name="cliente_id" value="{{ $ticket->cliente_id }}">
                                <input type="hidden" name="tecnico_id" value="{{ $ticket->tecnico_id }}">
                                <input type="hidden" name="descripcion_problema" value="{{ $ticket->descripcion_problema }}">
                                <input type="hidden" name="estado" value="resuelto">
                                <button type="submit" class="btn btn-success fw-bold px-4 rounded-pill">
                                    <i class="bi bi-check2-all me-1"></i> Marcar como Resuelto
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
