@extends('layouts.app')

@section('page_title', 'Editar Equipo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-5">
                    <h1 class="h3 fw-bold mb-1">Editar Equipo: {{ $equipo->codigo_mac }}</h1>
                    <p class="text-muted mb-0">Modifique la información o actualice el estado de asignación.</p>
                </div>

                <form action="{{ route('inventario-equipos.update', $equipo) }}" method="POST">
                    @method('PUT')
                    @include('inventario-equipos._form', ['submitLabel' => 'Actualizar Equipo'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
