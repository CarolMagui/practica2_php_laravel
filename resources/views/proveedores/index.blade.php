@extends('layouts.app')

@section('titulo', 'Proveedores')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Proveedores</h3>
    <a href="{{ route('proveedores.create') }}" class="btn btn-primary">Nuevo</a>
</div>

<form action="{{ route('proveedores.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="buscar" value="{{ $buscar ?? '' }}"
               placeholder="Buscar por código, nombre o contacto..." class="form-control">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Buscar</button>
        @if(!empty($buscar))
            <a href="{{ route('proveedores.index') }}" class="btn btn-outline-dark">Limpiar</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Empresa</th>
                    <th>Activo</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proveedores as $proveedor)
                    <tr>
                        <td>{{ $proveedor->codigo }}</td>
                        <td>{{ $proveedor->nombre }}</td>
                        <td>{{ ucfirst($proveedor->tipo) }}</td>
                        <td>{{ $proveedor->empresa->razon_social ?? 'No asignada' }}</td>
                        <td>{{ $proveedor->activo ? 'Sí' : 'No' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('proveedores.show', $proveedor) }}" class="btn btn-info btn-sm text-white">Ver</a>
                                <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar este proveedor?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No hay proveedores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $proveedores->links() }}
</div>
@endsection