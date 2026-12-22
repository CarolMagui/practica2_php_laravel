@extends('layouts.app')

@section('titulo', 'Nuevo Proveedor')

@section('contenido')
<div class="card shadow-sm">
    <div class="card-header">
        <h4 class="mb-0">Registrar Proveedor</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('proveedores.store') }}" method="POST">
            @csrf
            @include('proveedores._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection