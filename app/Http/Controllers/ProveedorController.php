<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $proveedores = Proveedor::with('empresa')
            ->when($buscar, function ($query, $buscar) {
                $query->where('codigo', 'like', "%{$buscar}%")
                      ->orWhere('nombre', 'like', "%{$buscar}%")
                      ->orWhere('contacto', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores', 'buscar'));
    }

    public function create()
    {
        $empresas = Empresa::orderBy('razon_social')->get();

        return view('proveedores.create', compact('empresas'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo'     => 'required|string|max:10|unique:proveedores,codigo',
            'nombre'     => 'required|string|max:150',
            'tipo'       => 'required|in:bienes,servicios',
            'contacto'   => 'required|string|max:100',
            'email'      => 'required|email|max:120',
            'telefono'   => 'required|string|max:20',
            'activo'     => 'nullable|boolean',
            'empresa_id' => 'required|exists:empresas,id',
        ], [
            'codigo.required'     => 'El código es obligatorio.',
            'codigo.max'          => 'El código no debe exceder 10 caracteres.',
            'codigo.unique'       => 'Este código ya está registrado.',
            'nombre.required'     => 'El nombre del proveedor es obligatorio.',
            'nombre.max'          => 'El nombre no debe exceder 150 caracteres.',
            'tipo.required'       => 'El tipo de proveedor es obligatorio.',
            'tipo.in'             => 'El tipo debe ser bienes o servicios.',
            'contacto.required'   => 'El contacto es obligatorio.',
            'contacto.max'        => 'El contacto no debe exceder 100 caracteres.',
            'email.required'      => 'El correo electrónico es obligatorio.',
            'email.email'         => 'Ingrese un correo electrónico válido.',
            'email.max'           => 'El correo no debe exceder 120 caracteres.',
            'telefono.required'   => 'El teléfono es obligatorio.',
            'telefono.max'        => 'El teléfono no debe exceder 20 caracteres.',
            'empresa_id.required' => 'Debe seleccionar una empresa.',
            'empresa_id.exists'   => 'La empresa seleccionada no es válida.',
        ]);

        $datos['activo'] = $request->boolean('activo');

        Proveedor::create($datos);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    public function show(Proveedor $proveedor)
    {
        $proveedor->load('empresa');

        return view('proveedores.show', compact('proveedor'));
    }

    public function edit(Proveedor $proveedor)
    {
        $empresas = Empresa::orderBy('razon_social')->get();

        return view('proveedores.edit', compact('proveedor', 'empresas'));
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $datos = $request->validate([
            'codigo'     => 'required|string|max:10|unique:proveedores,codigo,' . $proveedor->id,
            'nombre'     => 'required|string|max:150',
            'tipo'       => 'required|in:bienes,servicios',
            'contacto'   => 'required|string|max:100',
            'email'      => 'required|email|max:120',
            'telefono'   => 'required|string|max:20',
            'activo'     => 'nullable|boolean',
            'empresa_id' => 'required|exists:empresas,id',
        ], [
            'codigo.required'     => 'El código es obligatorio.',
            'codigo.max'          => 'El código no debe exceder 10 caracteres.',
            'codigo.unique'       => 'Este código ya está registrado.',
            'nombre.required'     => 'El nombre del proveedor es obligatorio.',
            'nombre.max'          => 'El nombre no debe exceder 150 caracteres.',
            'tipo.required'       => 'El tipo de proveedor es obligatorio.',
            'tipo.in'             => 'El tipo debe ser bienes o servicios.',
            'contacto.required'   => 'El contacto es obligatorio.',
            'contacto.max'        => 'El contacto no debe exceder 100 caracteres.',
            'email.required'      => 'El correo electrónico es obligatorio.',
            'email.email'         => 'Ingrese un correo electrónico válido.',
            'email.max'           => 'El correo no debe exceder 120 caracteres.',
            'telefono.required'   => 'El teléfono es obligatorio.',
            'telefono.max'        => 'El teléfono no debe exceder 20 caracteres.',
            'empresa_id.required' => 'Debe seleccionar una empresa.',
            'empresa_id.exists'   => 'La empresa seleccionada no es válida.',
        ]);

        $datos['activo'] = $request->boolean('activo');

        $proveedor->update($datos);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor eliminado correctamente.');
    }
}