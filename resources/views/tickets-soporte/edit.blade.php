@extends('layouts.app')

@section('page_title', 'Actualizar Ticket')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-5">
                    <h1 class="h3 fw-bold mb-1">Editar Ticket: {{ $ticket->numero_ticket }}</h1>
                    <p class="text-muted mb-0">Actualice el estado del ticket o cambie el técnico responsable.</p>
                </div>

                <form action="{{ route('tickets-soporte.update', $ticket) }}" method="POST">
                    @method('PUT')
                    @include('tickets-soporte._form', ['submitLabel' => 'Actualizar Ticket'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
