@extends('layouts.app')

@section('titulo', 'Nueva Persona')

@section('contenido')
<div class="card shadow-sm">
    <div class="card-header">
        <h4 class="mb-0">Registrar Persona</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('personas.store') }}" method="POST">
            @csrf
            @include('personas._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('personas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection