@extends('layouts.app')

@section('page_title', 'Editar Factura')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-5">
                    <h1 class="h3 fw-bold mb-1">Actualizar Factura: {{ $factura->numero_factura }}</h1>
                    <p class="text-muted">Modifique el estado del pago o los detalles de la facturación.</p>
                </div>

                <form action="{{ route('facturacion.update', $factura) }}" method="POST">
                    @method('PUT')
                    @include('facturacion._form', ['submitLabel' => 'Guardar Cambios'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
