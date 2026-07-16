@extends('layouts.app')

@section('content')
<div class="card card-soft border-0 fade-up">
    <div class="card-body p-4 p-lg-5">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Detalle de cliente</h1>
                <p class="text-secondary mb-0">Información completa del suscriptor.</p>
            </div>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>

        <div class="row g-3">
            <div class="col-md-6"><div class="p-3 rounded-3 bg-light"><small class="text-secondary d-block">DNI/Cédula</small><strong>{{ $cliente->documento_identidad }}</strong></div></div>
            <div class="col-md-6"><div class="p-3 rounded-3 bg-light"><small class="text-secondary d-block">Estado</small><strong>{{ ucfirst($cliente->estado) }}</strong></div></div>
            <div class="col-md-6"><div class="p-3 rounded-3 bg-light"><small class="text-secondary d-block">Nombres</small><strong>{{ $cliente->nombres }}</strong></div></div>
            <div class="col-md-6"><div class="p-3 rounded-3 bg-light"><small class="text-secondary d-block">Apellidos</small><strong>{{ $cliente->apellidos }}</strong></div></div>
            <div class="col-12"><div class="p-3 rounded-3 bg-light"><small class="text-secondary d-block">Dirección</small><strong>{{ $cliente->direccion }}</strong></div></div>
            <div class="col-md-6"><div class="p-3 rounded-3 bg-light"><small class="text-secondary d-block">Teléfono</small><strong>{{ $cliente->telefono }}</strong></div></div>
            <div class="col-md-6"><div class="p-3 rounded-3 bg-light"><small class="text-secondary d-block">Email</small><strong>{{ $cliente->email }}</strong></div></div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-isp">Editar</a>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection
