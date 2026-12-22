@extends('layouts.app')

@section('titulo', 'Detalle de Proveedor')

@section('contenido')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Detalle de Proveedor</h4>
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary btn-sm">Volver</a>
    </div>
    <div class="card-body">
        <p><strong>Código:</strong> {{ $proveedor->codigo }}</p>
        <p><strong>Nombre:</strong> {{ $proveedor->nombre }}</p>
        <p><strong>Tipo:</strong> {{ ucfirst($proveedor->tipo) }}</p>
        <p><strong>Contacto:</strong> {{ $proveedor->contacto }}</p>
        <p><strong>Correo electrónico:</strong> {{ $proveedor->email }}</p>
        <p><strong>Teléfono:</strong> {{ $proveedor->telefono }}</p>
        <p><strong>Estado:</strong> {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}</p>
        <p><strong>Empresa:</strong> {{ $proveedor->empresa->razon_social ?? 'No asignada' }}</p>
    </div>
</div>
@endsection