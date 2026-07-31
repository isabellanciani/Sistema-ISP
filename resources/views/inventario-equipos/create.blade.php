@extends('layouts.app')

@section('page_title', 'Registrar Nuevo Equipo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-5">
                    <h1 class="h3 fw-bold mb-1">Nuevo Equipo</h1>
                    <p class="text-muted mb-0">Ingrese los datos técnicos del dispositivo para ingresarlo al stock.</p>
                </div>

                <form action="{{ route('inventario-equipos.store') }}" method="POST">
                    @include('inventario-equipos._form', ['submitLabel' => 'Registrar en Inventario'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
