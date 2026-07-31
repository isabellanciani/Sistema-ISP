@csrf

<div class="row g-4">
    <div class="col-md-6">
        <label for="codigo_mac" class="form-label">Dirección MAC</label>
        <input type="text" class="form-control @error('codigo_mac') is-invalid @enderror" id="codigo_mac" name="codigo_mac" value="{{ old('codigo_mac', $equipo->codigo_mac ?? '') }}" placeholder="00:1A:2B:3C:4D:5E">
        @error('codigo_mac') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="marca" class="form-label">Marca</label>
        <input type="text" class="form-control @error('marca') is-invalid @enderror" id="marca" name="marca" value="{{ old('marca', $equipo->marca ?? '') }}" placeholder="Ej: MikroTik, TP-Link">
        @error('marca') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="modelo" class="form-label">Modelo</label>
        <input type="text" class="form-control @error('modelo') is-invalid @enderror" id="modelo" name="modelo" value="{{ old('modelo', $equipo->modelo ?? '') }}" placeholder="Ej: Archer C6">
        @error('modelo') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="estado" class="form-label">Estado</label>
        <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror" onchange="toggleClienteSelect()">
            <option value="disponible" @selected(old('estado', $equipo->estado ?? 'disponible') === 'disponible')>🔵 Disponible</option>
            <option value="asignado" @selected(old('estado', $equipo->estado ?? 'disponible') === 'asignado')>🟢 Asignado</option>
        </select>
        @error('estado') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>

    <div class="col-12" id="cliente_select_container" style="display: {{ old('estado', $equipo->estado ?? 'disponible') === 'asignado' ? 'block' : 'none' }}">
        <label for="cliente_id" class="form-label">Cliente Asociado</label>
        <select id="cliente_id" name="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror">
            <option value="">Seleccione un cliente...</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected(old('cliente_id', $equipo->cliente_id ?? '') == $cliente->id)>
                    {{ $cliente->nombres }} {{ $cliente->apellidos }} ({{ $cliente->documento_identidad }})
                </option>
            @endforeach
        </select>
        @error('cliente_id') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-5 pt-3 border-top">
    <button type="submit" class="btn btn-isp px-4">
        <i class="bi bi-check-lg me-2"></i>{{ $submitLabel }}
    </button>
    <a href="{{ route('inventario-equipos.index') }}" class="btn btn-light px-4 border">
        Cancelar
    </a>
</div>

@push('scripts')
<script>
    function toggleClienteSelect() {
        const estado = document.getElementById('estado').value;
        const container = document.getElementById('cliente_select_container');
        if (estado === 'asignado') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
        }
    }
</script>
@endpush
