@extends('layouts.app')

@section('titulo', 'Editar Persona')

@section('contenido')
<div class="card shadow-sm">
    <div class="card-header">
        <h4 class="mb-0">Editar Persona</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('personas.update', $persona) }}" method="POST">
            @csrf
            @method('PUT')
            @include('personas._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('personas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection