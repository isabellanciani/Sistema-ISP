@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-soft border-0 fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-start mb-5 flex-wrap gap-3">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Detalle del Plan</h1>
                        <p class="text-secondary mb-0">Revisión técnica y comercial del servicio.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('planes-servicio.edit', $plan) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-pencil me-1"></i> Editar
                        </a>
                        <a href="{{ route('planes-servicio.index') }}" class="btn btn-isp">
                            Volver al listado
                        </a>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-7">
                        <div class="p-4 rounded-4 h-100" style="background: linear-gradient(135deg, var(--green-jujube) 0%, var(--delltone) 100%); color: white;">
                            <small class="text-white text-uppercase opacity-75 fw-bold" style="font-size: 0.7rem; letter-spacing: 0.1em;">Nombre del Plan</small>
                            <h2 class="display-6 fw-bold mb-4">{{ $plan->nombre_plan }}</h2>

                            <div class="row g-3 mt-auto">
                                <div class="col-6">
                                    <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.2);">
                                        <small class="d-block opacity-75 fw-semibold">Velocidad</small>
                                        <span class="fs-4 fw-bold">{{ $plan->velocidad_mbps }} Mbps</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.2);">
                                        <small class="d-block opacity-75 fw-semibold">Precio</small>
                                        <span class="fs-4 fw-bold">${{ number_format($plan->precio_mensual, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="p-4 rounded-4 card-tint-aqua h-100">
                            <h3 class="h6 fw-bold text-uppercase text-secondary mb-3" style="letter-spacing: 0.05em;">Descripción Completa</h3>
                            <p class="text-dark" style="line-height: 1.6;">
                                {{ $plan->descripcion ?? 'Este plan no cuenta con una descripción detallada en este momento.' }}
                            </p>

                            <div class="mt-4 pt-4 border-top border-white border-opacity-50">
                                <div class="d-flex align-items-center gap-2 text-secondary mb-2">
                                    <i class="bi bi-calendar-check text-isp"></i>
                                    <small>Creado el {{ $plan->created_at->format('d/m/Y') }}</small>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-secondary">
                                    <i class="bi bi-clock-history text-isp"></i>
                                    <small>Última actualización {{ $plan->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
