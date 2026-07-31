@extends('layouts.app')

@section('page_title', 'Editar Empleado')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-5">
                    <h1 class="h3 fw-bold mb-1">Actualizar Datos</h1>
                    <p class="text-muted mb-0">Modifique la información del empleado: {{ $empleado->nombre_completo }}.</p>
                </div>

                <form action="{{ route('empleados.update', $empleado) }}" method="POST">
                    @method('PUT')
                    @include('empleados._form', ['submitLabel' => 'Guardar Cambios'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
