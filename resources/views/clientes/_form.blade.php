@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label for="documento_identidad" class="form-label">DNI / Cédula</label>
        <input type="text" class="form-control" id="documento_identidad" name="documento_identidad" value="{{ old('documento_identidad', $cliente->documento_identidad ?? '') }}" required maxlength="20">
        @error('documento_identidad') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="nombres" class="form-label">Nombres</label>
        <input type="text" class="form-control" id="nombres" name="nombres" value="{{ old('nombres', $cliente->nombres ?? '') }}" required maxlength="100">
        @error('nombres') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="apellidos" class="form-label">Apellidos</label>
        <input type="text" class="form-control" id="apellidos" name="apellidos" value="{{ old('apellidos', $cliente->apellidos ?? '') }}" required maxlength="100">
        @error('apellidos') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}" required maxlength="20">
        @error('telefono') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="direccion" class="form-label">Dirección</label>
        <input type="text" class="form-control" id="direccion" name="direccion" value="{{ old('direccion', $cliente->direccion ?? '') }}" required maxlength="255">
        @error('direccion') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $cliente->email ?? '') }}" required maxlength="150">
        @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="estado" class="form-label">Estado</label>
        <select id="estado" name="estado" class="form-select" required>
            <option value="activo" @selected(old('estado', $cliente->estado ?? 'activo') === 'activo')>Activo</option>
            <option value="inactivo" @selected(old('estado', $cliente->estado ?? 'activo') === 'inactivo')>Inactivo</option>
        </select>
        @error('estado') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-isp">{{ $submitLabel }}</button>
    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
