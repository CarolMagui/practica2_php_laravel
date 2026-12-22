@extends('layouts.app')

@section('titulo', 'Empresas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Empresas</h3>
    <a href="{{ route('empresas.create') }}" class="btn btn-primary">Nuevo</a>
</div>

<form action="{{ route('empresas.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="buscar" value="{{ $buscar ?? '' }}"
               placeholder="Buscar por NIT, razón social o rubro..." class="form-control">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Buscar</button>
        @if(!empty($buscar))
            <a href="{{ route('empresas.index') }}" class="btn btn-outline-dark">Limpiar</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>NIT</th>
                    <th>Razón social</th>
                    <th>Rubro</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($empresas as $empresa)
                    <tr>
                        <td>{{ $empresa->nit }}</td>
                        <td>{{ $empresa->razon_social }}</td>
                        <td>{{ $empresa->rubro }}</td>
                        <td>{{ $empresa->telefono }}</td>
                        <td>{{ $empresa->email }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('empresas.show', $empresa) }}" class="btn btn-info btn-sm text-white">Ver</a>
                                <a href="{{ route('empresas.edit', $empresa) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('empresas.destroy', $empresa) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar esta empresa?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No hay empresas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $empresas->links() }}
</div>
@endsection