@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-soft border-0 fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-5">
                    <h1 class="h3 fw-bold mb-1">Crear Nuevo Plan</h1>
                    <p class="text-secondary mb-0">Define las características de un nuevo servicio de internet.</p>
                </div>

                <form action="{{ route('planes-servicio.store') }}" method="POST">
                    @include('planes-servicio._form', ['submitLabel' => 'Guardar Plan'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
