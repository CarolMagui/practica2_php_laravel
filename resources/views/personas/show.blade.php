@extends('layouts.app')

@section('titulo', 'Detalle de Persona')

@section('contenido')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Detalle de Persona</h4>
        <a href="{{ route('personas.index') }}" class="btn btn-secondary btn-sm">Volver</a>
    </div>
    <div class="card-body">
        <p><strong>CI:</strong> {{ $persona->ci }}</p>
        <p><strong>Nombres:</strong> {{ $persona->nombres }}</p>
        <p><strong>Apellidos:</strong> {{ $persona->apellidos }}</p>
        <p><strong>Fecha de nacimiento:</strong> {{ $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('d/m/Y') : '' }}</p>
        <p><strong>Correo electrónico:</strong> {{ $persona->email }}</p>
        <p><strong>Teléfono:</strong> {{ $persona->telefono ?? 'No registrado' }}</p>
        <p><strong>Dirección:</strong> {{ $persona->direccion ?? 'No registrada' }}</p>
        <p><strong>Empresa:</strong> {{ $persona->empresa->razon_social ?? 'Sin empresa' }}</p>
    </div>
</div>
@endsection