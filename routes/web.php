<?php

use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('personas.index');
});

Route::resource('personas', PersonaController::class);
Route::resource('empresas', EmpresaController::class);
Route::resource('proveedores', ProveedorController::class)->parameters([
    'proveedores' => 'proveedor',
]);