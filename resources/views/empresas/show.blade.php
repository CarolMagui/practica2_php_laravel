@extends('layouts.app')

@section('titulo', 'Detalle de Empresa')

@section('contenido')
<div class="card shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Detalle de Empresa</h4>
        <a href="{{ route('empresas.index') }}" class="btn btn-secondary btn-sm">Volver</a>
    </div>
    <div class="card-body">
        <p><strong>NIT:</strong> {{ $empresa->nit }}</p>
        <p><strong>Razón social:</strong> {{ $empresa->razon_social }}</p>
        <p><strong>Rubro:</strong> {{ $empresa->rubro }}</p>
        <p><strong>Correo electrónico:</strong> {{ $empresa->email }}</p>
        <p><strong>Teléfono:</strong> {{ $empresa->telefono }}</p>
        <p><strong>Dirección:</strong> {{ $empresa->direccion }}</p>
        <p><strong>Sitio web:</strong> {{ $empresa->sitio_web ?? 'No registrado' }}</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header">
        <h5 class="mb-0">Personas asociadas ({{ $empresa->personas->count() }})</h5>
    </div>
    <div class="card-body">
        @if($empresa->personas->isEmpty())
            <p class="text-muted mb-0">No hay personas registradas en esta empresa.</p>
        @else
            <ul class="list-group list-group-flush">
                @foreach($empresa->personas as $persona)
                    <li class="list-group-item">
                        <a href="{{ route('personas.show', $persona) }}">
                            {{ $persona->ci }} - {{ $persona->nombres }} {{ $persona->apellidos }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Proveedores asociados ({{ $empresa->proveedores->count() }})</h5>
    </div>
    <div class="card-body">
        @if($empresa->proveedores->isEmpty())
            <p class="text-muted mb-0">No hay proveedores asociados a esta empresa.</p>
        @else
            <ul class="list-group list-group-flush">
                @foreach($empresa->proveedores as $proveedor)
                    <li class="list-group-item">
                        <a href="{{ route('proveedores.show', $proveedor) }}">
                            {{ $proveedor->codigo }} - {{ $proveedor->nombre }} ({{ ucfirst($proveedor->tipo) }})
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection