@csrf

<div class="row g-4">
    <div class="col-md-6">
        <label for="documento_identidad" class="form-label">DNI / Cédula</label>
        <input type="text" class="form-control @error('documento_identidad') is-invalid @enderror" id="documento_identidad" name="documento_identidad" value="{{ old('documento_identidad', $cliente->documento_identidad ?? '') }}" placeholder="Ej. 12345678">
        @error('documento_identidad') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="nombres" class="form-label">Nombres</label>
        <input type="text" class="form-control @error('nombres') is-invalid @enderror" id="nombres" name="nombres" value="{{ old('nombres', $cliente->nombres ?? '') }}" placeholder="Solo letras">
        @error('nombres') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="apellidos" class="form-label">Apellidos</label>
        <input type="text" class="form-control @error('apellidos') is-invalid @enderror" id="apellidos" name="apellidos" value="{{ old('apellidos', $cliente->apellidos ?? '') }}" placeholder="Solo letras">
        @error('apellidos') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="text" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}" placeholder="Mín. 7 dígitos">
        @error('telefono') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="direccion" class="form-label">Dirección Completa</label>
        <input type="text" class="form-control @error('direccion') is-invalid @enderror" id="direccion" name="direccion" value="{{ old('direccion', $cliente->direccion ?? '') }}" placeholder="Calle, Ciudad, Zona">
        @error('direccion') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Correo Electrónico</label>
        <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $cliente->email ?? '') }}" placeholder="ejemplo@correo.com">
        @error('email') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="password" class="form-label text-primary fw-bold">Contraseña de Acceso</label>
        <div class="input-group">
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Mín. 6 caracteres">
            <span class="input-group-text bg-white" onclick="togglePasswordVisibility('password')">
                <i class="bi bi-eye" id="password_toggle_icon"></i>
            </span>
        </div>
        @error('password') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="plan_id" class="form-label text-success fw-bold">Plan de Servicio Inicial</label>
        <select id="plan_id" name="plan_id" class="form-select @error('plan_id') is-invalid @enderror" required>
            <option value="">Seleccione un plan para la factura...</option>
            @foreach($planes as $plan)
                <option value="{{ $plan->id }}" @selected(old('plan_id', $cliente->plan_id ?? '') == $plan->id)>
                    🚀 {{ $plan->nombre_plan }} (${{ number_format($plan->precio_mensual, 2) }})
                </option>
            @endforeach
        </select>
        @error('plan_id') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="estado" class="form-label">Estado de Cuenta</label>
        <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror">
            <option value="activo" @selected(old('estado', $cliente->estado ?? 'activo') === 'activo')>🟢 Activo</option>
            <option value="inactivo" @selected(old('estado', $cliente->estado ?? 'activo') === 'inactivo')>🔴 Inactivo</option>
        </select>
        @error('estado') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 mt-4">
        <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.1em;">Servicios Adicionales (Relación M:M)</h6>
        <div class="row g-3">
            @foreach($serviciosAdicionales as $servicio)
                <div class="col-md-6 col-xl-4">
                    <div class="p-3 rounded-4 shadow-sm h-100" style="background: rgba(255, 255, 255, 0.4); border: 1px solid rgba(132, 191, 147, 0.15);">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="servicios[]" value="{{ $servicio->id }}" id="servicio_{{ $servicio->id }}"
                                @checked(in_array($servicio->id, old('servicios', $cliente->serviciosAdicionales->pluck('id')->toArray() ?? [])))>
                            <label class="form-check-label fw-bold" for="servicio_{{ $servicio->id }}">
                                {{ $servicio->nombre }}
                            </label>
                            <small class="d-block text-muted">{{ $servicio->descripcion }}</small>
                            <span class="badge badge-isp-active mt-2">${{ number_format($servicio->precio, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="d-flex gap-2 mt-5 pt-3 border-top">
    <button type="submit" class="btn btn-isp px-4">
        <i class="bi bi-check-lg me-2"></i>{{ $submitLabel }}
    </button>
    <a href="{{ route('clientes.index') }}" class="btn btn-light px-4 border">
        Cancelar
    </a>
</div>

<script>
    function togglePasswordVisibility(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + '_toggle_icon');
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            field.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    }
</script>
