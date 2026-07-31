@extends('layouts.app')

@section('page_title', 'Vista de Factura')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <div class="card border-0 shadow-lg fade-up overflow-hidden" style="border-radius: 2rem;">
            <!-- Decorative Header -->
            <div class="p-5 text-white" style="background: linear-gradient(135deg, var(--green-jujube) 0%, var(--delltone) 100%);">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="brand-logo bg-white text-dark" style="width: 50px; height: 50px;">
                        <i class="bi bi-router"></i>
                    </div>
                    <span class="badge rounded-pill bg-white text-dark fw-bold px-4 py-2 text-uppercase" style="letter-spacing: 0.1em;">
                        {{ $factura->estado }}
                    </span>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <small class="opacity-75 text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.1em;">Factura de Venta</small>
                        <h1 class="display-5 fw-bold mb-0">#{{ $factura->numero_factura }}</h1>
                    </div>
                    <div class="col-md-6 text-md-end mt-4 mt-md-0">
                        <small class="opacity-75 text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem;">Total a Pagar</small>
                        <h2 class="display-6 fw-bolder">${{ number_format($factura->monto, 2) }}</h2>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="card-body p-5 bg-white">
                <div class="row g-5 mb-5">
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.1em;">Información del Cliente</h6>
                        <h5 class="fw-bold mb-1">{{ $factura->cliente->nombres }} {{ $factura->cliente->apellidos }}</h5>
                        <p class="text-muted mb-0">
                            {{ $factura->cliente->documento_identidad }}<br>
                            {{ $factura->cliente->direccion }}<br>
                            {{ $factura->cliente->email }}
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.1em;">Fechas Clave</h6>
                        <div class="mb-2">
                            <span class="text-muted">Fecha Emisión:</span>
                            <span class="fw-bold ms-2">{{ $factura->fecha_emision->format('d/m/Y') }}</span>
                        </div>
                        <div>
                            <span class="text-muted">Vencimiento:</span>
                            <span class="fw-bold ms-2 text-danger">{{ $factura->fecha_vencimiento->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Item Table -->
                <div class="table-responsive mb-5">
                    <table class="table align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 px-4 py-3">Descripción del Servicio</th>
                                <th class="border-0 text-end px-4 py-3">Velocidad</th>
                                <th class="border-0 text-end px-4 py-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="px-4 py-4">
                                    <span class="fw-bold d-block">{{ $factura->plan->nombre_plan }}</span>
                                    <small class="text-muted">Servicio de Internet Mensual</small>
                                </td>
                                <td class="text-end px-4 py-4 fw-bold">{{ $factura->plan->velocidad_mbps }} Mbps</td>
                                <td class="text-end px-4 py-4 fw-bolder fs-5">${{ number_format($factura->monto, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-4 border-top">
                    <div class="text-muted small" style="max-width: 400px;">
                        <i class="bi bi-info-circle me-1"></i> Esta es una representación digital del comprobante de venta. Por favor, conserve este documento para cualquier reclamación.
                    </div>
                    <div class="d-flex gap-2">
                        <button onclick="window.print()" class="btn btn-light rounded-pill px-4 fw-bold border">
                            <i class="bi bi-printer me-2"></i>Imprimir
                        </button>
                        <a href="{{ route('facturacion.index') }}" class="btn btn-isp px-4">
                            Volver al Listado
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    #sidebar, .top-navbar, .btn, .text-muted.small {
        display: none !important;
    }
    #content {
        margin-left: 0 !important;
        width: 100% !important;
    }
    .card {
        box-shadow: none !important;
        border: none !important;
    }
}
</style>
@endsection
