@extends('layouts.app')

@section('page_title', 'Registrar Empleado')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-5">
                    <h1 class="h3 fw-bold mb-1">Nuevo Colaborador</h1>
                    <p class="text-muted mb-0">Complete la información para dar de alta a un nuevo miembro del equipo.</p>
                </div>

                <form action="{{ route('empleados.store') }}" method="POST">
                    @include('empleados._form', ['submitLabel' => 'Registrar Empleado'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
