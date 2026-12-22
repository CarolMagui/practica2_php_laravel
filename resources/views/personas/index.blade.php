@extends('layouts.app')

@section('titulo', 'Personas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Personas</h3>
    <a href="{{ route('personas.create') }}" class="btn btn-primary">Nuevo</a>
</div>

<form action="{{ route('personas.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="buscar" value="{{ $buscar ?? '' }}"
               placeholder="Buscar por CI, nombres o apellidos..." class="form-control">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Buscar</button>
        @if(!empty($buscar))
            <a href="{{ route('personas.index') }}" class="btn btn-outline-dark">Limpiar</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>CI</th>
                    <th>Nombres y Apellidos</th>
                    <th>Email</th>
                    <th>Empresa</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($personas as $persona)
                    <tr>
                        <td>{{ $persona->ci }}</td>
                        <td>{{ $persona->nombres }} {{ $persona->apellidos }}</td>
                        <td>{{ $persona->email }}</td>
                        <td>{{ $persona->empresa->razon_social ?? 'Sin empresa' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('personas.show', $persona) }}" class="btn btn-info btn-sm text-white">Ver</a>
                                <a href="{{ route('personas.edit', $persona) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('personas.destroy', $persona) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar esta persona?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No hay personas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $personas->links() }}
</div>
@endsection