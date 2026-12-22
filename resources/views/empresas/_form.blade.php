<div class="row g-3">
    <div class="col-md-4">
        <label for="nit" class="form-label">NIT *</label>
        <input type="text" name="nit" id="nit"
               value="{{ old('nit', $empresa->nit ?? '') }}"
               class="form-control @error('nit') is-invalid @enderror">
        @error('nit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="razon_social" class="form-label">Razón social *</label>
        <input type="text" name="razon_social" id="razon_social"
               value="{{ old('razon_social', $empresa->razon_social ?? '') }}"
               class="form-control @error('razon_social') is-invalid @enderror">
        @error('razon_social')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="rubro" class="form-label">Rubro *</label>
        <input type="text" name="rubro" id="rubro"
               value="{{ old('rubro', $empresa->rubro ?? '') }}"
               class="form-control @error('rubro') is-invalid @enderror">
        @error('rubro')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Correo electrónico *</label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $empresa->email ?? '') }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="telefono" class="form-label">Teléfono *</label>
        <input type="text" name="telefono" id="telefono"
               value="{{ old('telefono', $empresa->telefono ?? '') }}"
               class="form-control @error('telefono') is-invalid @enderror">
        @error('telefono')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="direccion" class="form-label">Dirección *</label>
        <input type="text" name="direccion" id="direccion"
               value="{{ old('direccion', $empresa->direccion ?? '') }}"
               class="form-control @error('direccion') is-invalid @enderror">
        @error('direccion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label for="sitio_web" class="form-label">Sitio web</label>
        <input type="url" name="sitio_web" id="sitio_web"
               placeholder="https://ejemplo.com"
               value="{{ old('sitio_web', $empresa->sitio_web ?? '') }}"
               class="form-control @error('sitio_web') is-invalid @enderror">
        @error('sitio_web')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>