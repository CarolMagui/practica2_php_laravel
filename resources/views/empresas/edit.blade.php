@extends('layouts.app')

@section('titulo', 'Editar Empresa')

@section('contenido')
<div class="card shadow-sm">
    <div class="card-header">
        <h4 class="mb-0">Editar Empresa</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('empresas.update', $empresa) }}" method="POST">
            @csrf
            @method('PUT')
            @include('empresas._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('empresas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection