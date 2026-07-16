@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 fade-up">
        <div class="card card-soft border-0">
            <div class="card-body p-5 text-center">
                <div class="display-6 text-primary mb-3">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <h1 class="h3 fw-bold">{{ $titulo }}</h1>
                <p class="text-secondary mb-4">{{ $descripcion }}</p>
                <a href="{{ route('inicio') }}" class="btn btn-isp">
                    Volver al inicio
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
