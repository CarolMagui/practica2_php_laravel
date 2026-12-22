<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $empresas = Empresa::when($buscar, function ($query, $buscar) {
                $query->where('nit', 'like', "%{$buscar}%")
                      ->orWhere('razon_social', 'like', "%{$buscar}%")
                      ->orWhere('rubro', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('empresas.index', compact('empresas', 'buscar'));
    }

    public function create()
    {
        return view('empresas.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nit'          => 'required|numeric|digits_between:5,20|unique:empresas,nit',
            'razon_social' => 'required|string|max:150',
            'rubro'        => 'required|string|max:80',
            'email'        => 'required|email|max:120',
            'telefono'     => 'required|string|max:20',
            'direccion'    => 'required|string|max:200',
            'sitio_web'    => 'nullable|url|max:150',
        ], [
            'nit.required'          => 'El NIT es obligatorio.',
            'nit.numeric'           => 'El NIT debe ser numérico.',
            'nit.digits_between'    => 'El NIT debe tener entre 5 y 20 dígitos.',
            'nit.unique'            => 'Este NIT ya está registrado.',
            'razon_social.required' => 'La razón social es obligatoria.',
            'razon_social.max'      => 'La razón social no debe exceder 150 caracteres.',
            'rubro.required'        => 'El rubro es obligatorio.',
            'rubro.max'             => 'El rubro no debe exceder 80 caracteres.',
            'email.required'        => 'El correo electrónico es obligatorio.',
            'email.email'           => 'Ingrese un correo electrónico válido.',
            'email.max'             => 'El correo no debe exceder 120 caracteres.',
            'telefono.required'     => 'El teléfono es obligatorio.',
            'telefono.max'          => 'El teléfono no debe exceder 20 caracteres.',
            'direccion.required'    => 'La dirección es obligatoria.',
            'direccion.max'         => 'La dirección no debe exceder 200 caracteres.',
            'sitio_web.url'         => 'El sitio web debe tener formato URL válido (ej. https://ejemplo.com).',
            'sitio_web.max'         => 'El sitio web no debe exceder 150 caracteres.',
        ]);

        Empresa::create($datos);

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa registrada correctamente.');
    }

    public function show(Empresa $empresa)
    {
        $empresa->load(['personas', 'proveedores']);

        return view('empresas.show', compact('empresa'));
    }

    public function edit(Empresa $empresa)
    {
        return view('empresas.edit', compact('empresa'));
    }

    public function update(Request $request, Empresa $empresa)
    {
        $datos = $request->validate([
            'nit'          => 'required|numeric|digits_between:5,20|unique:empresas,nit,' . $empresa->id,
            'razon_social' => 'required|string|max:150',
            'rubro'        => 'required|string|max:80',
            'email'        => 'required|email|max:120',
            'telefono'     => 'required|string|max:20',
            'direccion'    => 'required|string|max:200',
            'sitio_web'    => 'nullable|url|max:150',
        ], [
            'nit.required'          => 'El NIT es obligatorio.',
            'nit.numeric'           => 'El NIT debe ser numérico.',
            'nit.digits_between'    => 'El NIT debe tener entre 5 y 20 dígitos.',
            'nit.unique'            => 'Este NIT ya está registrado.',
            'razon_social.required' => 'La razón social es obligatoria.',
            'razon_social.max'      => 'La razón social no debe exceder 150 caracteres.',
            'rubro.required'        => 'El rubro es obligatorio.',
            'rubro.max'             => 'El rubro no debe exceder 80 caracteres.',
            'email.required'        => 'El correo electrónico es obligatorio.',
            'email.email'           => 'Ingrese un correo electrónico válido.',
            'email.max'             => 'El correo no debe exceder 120 caracteres.',
            'telefono.required'     => 'El teléfono es obligatorio.',
            'telefono.max'          => 'El teléfono no debe exceder 20 caracteres.',
            'direccion.required'    => 'La dirección es obligatoria.',
            'direccion.max'         => 'La dirección no debe exceder 200 caracteres.',
            'sitio_web.url'         => 'El sitio web debe tener formato URL válido (ej. https://ejemplo.com).',
            'sitio_web.max'         => 'El sitio web no debe exceder 150 caracteres.',
        ]);

        $empresa->update($datos);

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa actualizada correctamente.');
    }

    public function destroy(Empresa $empresa)
    {
        if ($empresa->proveedores()->exists()) {
            return redirect()->route('empresas.index')
                ->with('error', 'No se puede eliminar la empresa porque tiene proveedores asociados.');
        }

        $empresa->delete();

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa eliminada correctamente.');
    }
}