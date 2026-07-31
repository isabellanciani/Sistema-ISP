@extends('layouts.app')

@section('page_title', 'Emitir Nueva Factura')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-5 text-center">
                    <div class="stat-box-icon mx-auto mb-3" style="background: rgba(154, 191, 23, 0.1); color: var(--green-jujube); width: 60px; height: 60px;">
                        <i class="bi bi-receipt fs-2"></i>
                    </div>
                    <h1 class="h3 fw-bold mb-1">Generar Factura de Servicio</h1>
                    <p class="text-muted">Cree un nuevo registro de cobranza para un cliente específico.</p>
                </div>

                <form action="{{ route('facturacion.store') }}" method="POST">
                    @include('facturacion._form', ['submitLabel' => 'Confirmar y Emitir'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
