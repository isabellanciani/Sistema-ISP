@csrf

<div class="row g-4">
    <div class="col-md-8">
        <label for="nombre_plan" class="form-label">Nombre del Plan</label>
        <input type="text" class="form-control @error('nombre_plan') is-invalid @enderror" id="nombre_plan" name="nombre_plan" value="{{ old('nombre_plan', $plan->nombre_plan ?? '') }}" placeholder="Ej: Plan Ultra Fibra 500">
        @error('nombre_plan') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="velocidad_mbps" class="form-label">Velocidad (Mbps)</label>
        <div class="input-group has-validation">
            <input type="text" class="form-control @error('velocidad_mbps') is-invalid @enderror" id="velocidad_mbps" name="velocidad_mbps" value="{{ old('velocidad_mbps', $plan->velocidad_mbps ?? '') }}" placeholder="500">
            <span class="input-group-text bg-light">Mbps</span>
            @error('velocidad_mbps') <div class="invalid-feedback-isp w-100">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-md-4">
        <label for="precio_mensual" class="form-label">Precio Mensual ($)</label>
        <div class="input-group has-validation">
            <span class="input-group-text bg-light">$</span>
            <input type="text" class="form-control @error('precio_mensual') is-invalid @enderror" id="precio_mensual" name="precio_mensual" value="{{ old('precio_mensual', $plan->precio_mensual ?? '') }}" placeholder="29.99">
            @error('precio_mensual') <div class="invalid-feedback-isp w-100">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-12">
        <label for="descripcion" class="form-label">Descripción del Plan</label>
        <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="4" placeholder="Describe los beneficios del plan...">{{ old('descripcion', $plan->descripcion ?? '') }}</textarea>
        @error('descripcion') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-5 pt-3 border-top">
    <button type="submit" class="btn btn-isp px-4">
        <i class="bi bi-check-lg me-2"></i>{{ $submitLabel }}
    </button>
    <a href="{{ route('planes-servicio.index') }}" class="btn btn-light px-4 border">
        Cancelar
    </a>
</div>
