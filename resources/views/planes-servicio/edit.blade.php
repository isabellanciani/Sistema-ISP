@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-soft border-0 fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-5">
                    <h1 class="h3 fw-bold mb-1">Editar Plan: {{ $plan->nombre_plan }}</h1>
                    <p class="text-secondary mb-0">Actualiza las condiciones o el precio del servicio.</p>
                </div>

                <form action="{{ route('planes-servicio.update', $plan) }}" method="POST">
                    @method('PUT')
                    @include('planes-servicio._form', ['submitLabel' => 'Actualizar Cambios'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
