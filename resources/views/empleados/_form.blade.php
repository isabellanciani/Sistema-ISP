@csrf

<div class="row g-4">
    <div class="col-md-6">
        <label for="identificacion" class="form-label">Identificación</label>
        <input type="text" class="form-control @error('identificacion') is-invalid @enderror" id="identificacion" name="identificacion" value="{{ old('identificacion', $empleado->identificacion ?? '') }}" placeholder="DNI o Cédula">
        @error('identificacion') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="nombre_completo" class="form-label">Nombre Completo</label>
        <input type="text" class="form-control @error('nombre_completo') is-invalid @enderror" id="nombre_completo" name="nombre_completo" value="{{ old('nombre_completo', $empleado->nombre_completo ?? '') }}" placeholder="Solo letras">
        @error('nombre_completo') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="cargo" class="form-label">Cargo</label>
        <input type="text" class="form-control @error('cargo') is-invalid @enderror" id="cargo" name="cargo" value="{{ old('cargo', $empleado->cargo ?? '') }}" placeholder="Ej: Técnico, Soporte">
        @error('cargo') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="text" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono', $empleado->telefono ?? '') }}" placeholder="0987654321">
        @error('telefono') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-12">
        <label for="zona_cobertura" class="form-label">Zona de Cobertura</label>
        <input type="text" class="form-control @error('zona_cobertura') is-invalid @enderror" id="zona_cobertura" name="zona_cobertura" value="{{ old('zona_cobertura', $empleado->zona_cobertura ?? '') }}" placeholder="Ej: Sector Norte">
        @error('zona_cobertura') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    @if(!isset($empleado->id))
    <div class="col-md-6">
        <label for="email" class="form-label text-primary fw-bold">Correo de Acceso</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="tecnico@empresa.com">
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
    @endif
</div>

<div class="d-flex gap-2 mt-5 pt-3 border-top">
    <button type="submit" class="btn btn-isp px-4">
        <i class="bi bi-check-lg me-2"></i>{{ $submitLabel }}
    </button>
    <a href="{{ route('empleados.index') }}" class="btn btn-light px-4 border">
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
