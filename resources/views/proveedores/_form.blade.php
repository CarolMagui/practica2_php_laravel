<div class="row g-3">
    <div class="col-md-4">
        <label for="codigo" class="form-label">Código *</label>
        <input type="text" name="codigo" id="codigo"
               placeholder="PRV-001"
               value="{{ old('codigo', $proveedor->codigo ?? '') }}"
               class="form-control @error('codigo') is-invalid @enderror">
        @error('codigo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="nombre" class="form-label">Nombre *</label>
        <input type="text" name="nombre" id="nombre"
               value="{{ old('nombre', $proveedor->nombre ?? '') }}"
               class="form-control @error('nombre') is-invalid @enderror">
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="tipo" class="form-label">Tipo *</label>
        <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror">
            <option value="">-- Seleccione --</option>
            <option value="bienes" {{ old('tipo', $proveedor->tipo ?? '') === 'bienes' ? 'selected' : '' }}>Bienes</option>
            <option value="servicios" {{ old('tipo', $proveedor->tipo ?? '') === 'servicios' ? 'selected' : '' }}>Servicios</option>
        </select>
        @error('tipo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="contacto" class="form-label">Contacto *</label>
        <input type="text" name="contacto" id="contacto"
               value="{{ old('contacto', $proveedor->contacto ?? '') }}"
               class="form-control @error('contacto') is-invalid @enderror">
        @error('contacto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Correo electrónico *</label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $proveedor->email ?? '') }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="telefono" class="form-label">Teléfono *</label>
        <input type="text" name="telefono" id="telefono"
               value="{{ old('telefono', $proveedor->telefono ?? '') }}"
               class="form-control @error('telefono') is-invalid @enderror">
        @error('telefono')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="empresa_id" class="form-label">Empresa *</label>
        <select name="empresa_id" id="empresa_id"
                class="form-select @error('empresa_id') is-invalid @enderror">
            <option value="">-- Seleccione una empresa --</option>
            @foreach($empresas as $empresa)
                <option value="{{ $empresa->id }}"
                    {{ (string) old('empresa_id', $proveedor->empresa_id ?? '') === (string) $empresa->id ? 'selected' : '' }}>
                    {{ $empresa->razon_social }}
                </option>
            @endforeach
        </select>
        @error('empresa_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" name="activo" id="activo" value="1"
                   class="form-check-input"
                   {{ old('activo', $proveedor->activo ?? true) ? 'checked' : '' }}>
            <label for="activo" class="form-check-label">Activo</label>
        </div>
    </div>
</div>