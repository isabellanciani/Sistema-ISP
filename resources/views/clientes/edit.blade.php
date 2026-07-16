@extends('layouts.app')

@section('content')
<div class="card card-soft border-0 fade-up">
    <div class="card-body p-4 p-lg-5">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Editar cliente</h1>
                <p class="text-secondary mb-0">Actualiza la información del suscriptor.</p>
            </div>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>

        <form method="POST" action="{{ route('clientes.update', $cliente) }}">
            @csrf
            @method('PUT')
            @include('clientes._form', ['submitLabel' => 'Actualizar cliente'])
        </form>
    </div>
</div>
@endsection
