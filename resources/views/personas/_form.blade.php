<div class="row g-3">
    <div class="col-md-4">
        <label for="ci" class="form-label">CI *</label>
        <input type="text" name="ci" id="ci"
               value="{{ old('ci', $persona->ci ?? '') }}"
               class="form-control @error('ci') is-invalid @enderror">
        @error('ci')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="nombres" class="form-label">Nombres *</label>
        <input type="text" name="nombres" id="nombres"
               value="{{ old('nombres', $persona->nombres ?? '') }}"
               class="form-control @error('nombres') is-invalid @enderror">
        @error('nombres')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="apellidos" class="form-label">Apellidos *</label>
        <input type="text" name="apellidos" id="apellidos"
               value="{{ old('apellidos', $persona->apellidos ?? '') }}"
               class="form-control @error('apellidos') is-invalid @enderror">
        @error('apellidos')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento *</label>
        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento"
               value="{{ old('fecha_nacimiento', isset($persona) && $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : '') }}"
               class="form-control @error('fecha_nacimiento') is-invalid @enderror">
        @error('fecha_nacimiento')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="email" class="form-label">Correo electrónico *</label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $persona->email ?? '') }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="text" name="telefono" id="telefono"
               value="{{ old('telefono', $persona->telefono ?? '') }}"
               class="form-control @error('telefono') is-invalid @enderror">
        @error('telefono')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="direccion" class="form-label">Dirección</label>
        <input type="text" name="direccion" id="direccion"
               value="{{ old('direccion', $persona->direccion ?? '') }}"
               class="form-control @error('direccion') is-invalid @enderror">
        @error('direccion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="empresa_id" class="form-label">Empresa (opcional)</label>
        <select name="empresa_id" id="empresa_id"
                class="form-select @error('empresa_id') is-invalid @enderror">
            <option value="">-- Sin empresa --</option>
            @foreach($empresas as $empresa)
                <option value="{{ $empresa->id }}"
                    {{ (string) old('empresa_id', $persona->empresa_id ?? '') === (string) $empresa->id ? 'selected' : '' }}>
                    {{ $empresa->razon_social }}
                </option>
            @endforeach
        </select>
        @error('empresa_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>