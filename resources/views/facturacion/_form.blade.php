@csrf

<div class="row g-4">
    <div class="col-md-6">
        <label for="numero_factura" class="form-label">Número de Factura</label>
        <input type="text" class="form-control @error('numero_factura') is-invalid @enderror" id="numero_factura" name="numero_factura" value="{{ old('numero_factura', $factura->numero_factura ?? 'FAC-' . date('Y') . '-' . strtoupper(Str::random(5))) }}" placeholder="FAC-202X-XXXXX">
        @error('numero_factura') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="cliente_id" class="form-label">Cliente</label>
        <select id="cliente_id" name="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror">
            <option value="">Seleccione un cliente...</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected(old('cliente_id', $factura->cliente_id ?? '') == $cliente->id)>
                    {{ $cliente->nombres }} {{ $cliente->apellidos }} ({{ $cliente->documento_identidad }})
                </option>
            @endforeach
        </select>
        @error('cliente_id') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="plan_id" class="form-label">Plan Asociado</label>
        <select id="plan_id" name="plan_id" class="form-select @error('plan_id') is-invalid @enderror" onchange="updateMonto()">
            <option value="">Seleccione un plan...</option>
            @foreach($planes as $plan)
                <option value="{{ $plan->id }}" data-precio="{{ $plan->precio_mensual }}" @selected(old('plan_id', $factura->plan_id ?? '') == $plan->id)>
                    {{ $plan->nombre_plan }} (${{ number_format($plan->precio_mensual, 2) }})
                </option>
            @endforeach
        </select>
        @error('plan_id') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="monto" class="form-label">Monto ($)</label>
        <input type="text" class="form-control @error('monto') is-invalid @enderror" id="monto" name="monto" value="{{ old('monto', $factura->monto ?? '') }}" placeholder="0.00">
        @error('monto') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="fecha_emision" class="form-label">Fecha de Emisión</label>
        <input type="date" class="form-control @error('fecha_emision') is-invalid @enderror" id="fecha_emision" name="fecha_emision" value="{{ old('fecha_emision', isset($factura->fecha_emision) ? $factura->fecha_emision->format('Y-m-d') : now()->format('Y-m-d')) }}">
        @error('fecha_emision') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="fecha_vencimiento" class="form-label">Fecha de Vencimiento</label>
        <input type="date" class="form-control @error('fecha_vencimiento') is-invalid @enderror" id="fecha_vencimiento" name="fecha_vencimiento" value="{{ old('fecha_vencimiento', isset($factura->fecha_vencimiento) ? $factura->fecha_vencimiento->format('Y-m-d') : now()->addDays(15)->format('Y-m-d')) }}">
        @error('fecha_vencimiento') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label d-block">Estado del Pago</label>
        <div class="d-flex gap-4 p-3 rounded-4 bg-light border">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="estado" id="estado_pendiente" value="pendiente" @checked(old('estado', $factura->estado ?? 'pendiente') === 'pendiente')>
                <label class="form-check-label text-warning fw-bold" for="estado_pendiente">Pendiente</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="estado" id="estado_pagado" value="pagado" @checked(old('estado', $factura->estado ?? '') === 'pagado')>
                <label class="form-check-label text-success fw-bold" for="estado_pagado">Pagado</label>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mt-5 pt-3 border-top">
    <button type="submit" class="btn btn-isp px-4">
        <i class="bi bi-check-lg me-2"></i>{{ $submitLabel }}
    </button>
    <a href="{{ route('facturacion.index') }}" class="btn btn-light px-4 border">
        Cancelar
    </a>
</div>

@push('scripts')
<script>
    function updateMonto() {
        const planSelect = document.getElementById('plan_id');
        const selectedOption = planSelect.options[planSelect.selectedIndex];
        const montoInput = document.getElementById('monto');
        if (selectedOption && selectedOption.dataset.precio) {
            montoInput.value = selectedOption.dataset.precio;
        }
    }
</script>
@endpush
