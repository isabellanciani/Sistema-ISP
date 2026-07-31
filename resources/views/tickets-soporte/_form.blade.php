@csrf

<div class="row g-4">
    <div class="col-md-6">
        <label for="numero_ticket" class="form-label">Número de Ticket</label>
        <input type="text" class="form-control @error('numero_ticket') is-invalid @enderror" id="numero_ticket" name="numero_ticket" value="{{ old('numero_ticket', $ticket->numero_ticket ?? 'TK-' . strtoupper(Str::random(6))) }}" placeholder="TK-XXXXXX" @if(auth()->user()->role === 'cliente') readonly @endif>
        @error('numero_ticket') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="fecha_reporte" class="form-label">Fecha de Reporte</label>
        <input type="datetime-local" class="form-control @error('fecha_reporte') is-invalid @enderror" id="fecha_reporte" name="fecha_reporte" value="{{ old('fecha_reporte', isset($ticket->fecha_reporte) ? $ticket->fecha_reporte->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" @if(auth()->user()->role === 'cliente') readonly @endif>
        @error('fecha_reporte') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    @if(auth()->user()->role !== 'cliente')
    <div class="col-md-6">
        <label for="cliente_id" class="form-label">Cliente</label>
        <select id="cliente_id" name="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror">
            <option value="">Seleccione un cliente...</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected(old('cliente_id', $ticket->cliente_id ?? '') == $cliente->id)>
                    {{ $cliente->nombres }} {{ $cliente->apellidos }} ({{ $cliente->documento_identidad }})
                </option>
            @endforeach
        </select>
        @error('cliente_id') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="tecnico_id" class="form-label">Técnico Asignado</label>
        <select id="tecnico_id" name="tecnico_id" class="form-select @error('tecnico_id') is-invalid @enderror">
            <option value="">Seleccione un técnico...</option>
            @foreach($tecnicos as $tecnico)
                <option value="{{ $tecnico->id }}" @selected(old('tecnico_id', $ticket->tecnico_id ?? '') == $tecnico->id)>
                    {{ $tecnico->nombre_completo }} ({{ $tecnico->cargo }})
                </option>
            @endforeach
        </select>
        @error('tecnico_id') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-12">
        <label class="form-label d-block">Estado del Ticket</label>
        <div class="d-flex gap-4 p-3 rounded-4 bg-light border">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="estado" id="estado_abierto" value="abierto" @checked(old('estado', $ticket->estado ?? 'abierto') === 'abierto')>
                <label class="form-check-label text-danger fw-bold" for="estado_abierto">Abierto</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="estado" id="estado_proceso" value="en_proceso" @checked(old('estado', $ticket->estado ?? '') === 'en_proceso')>
                <label class="form-check-label text-warning fw-bold" for="estado_proceso">En Proceso</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="estado" id="estado_resuelto" value="resuelto" @checked(old('estado', $ticket->estado ?? '') === 'resuelto')>
                <label class="form-check-label text-success fw-bold" for="estado_resuelto">Resuelto</label>
            </div>
        </div>
        @error('estado') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>
    @else
        <input type="hidden" name="estado" value="abierto">
    @endif

    <div class="col-12">
        <label for="descripcion_problema" class="form-label">Descripción del Problema</label>
        <textarea class="form-control @error('descripcion_problema') is-invalid @enderror" id="descripcion_problema" name="descripcion_problema" rows="5" placeholder="Detalle la avería reportada...">{{ old('descripcion_problema', $ticket->descripcion_problema ?? '') }}</textarea>
        @error('descripcion_problema') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-5 pt-3 border-top">
    <button type="submit" class="btn btn-isp px-4">
        <i class="bi bi-check-lg me-2"></i>{{ $submitLabel }}
    </button>
    <a href="{{ route('tickets-soporte.index') }}" class="btn btn-light px-4 border">
        Cancelar
    </a>
</div>
