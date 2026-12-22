<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $personas = Persona::with('empresa')
            ->when($buscar, function ($query, $buscar) {
                $query->where('ci', 'like', "%{$buscar}%")
                      ->orWhere('nombres', 'like', "%{$buscar}%")
                      ->orWhere('apellidos', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('personas.index', compact('personas', 'buscar'));
    }

    public function create()
    {
        $empresas = Empresa::orderBy('razon_social')->get();

        return view('personas.create', compact('empresas'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'ci'               => 'required|string|max:15|unique:personas,ci',
            'nombres'          => 'required|string|max:80',
            'apellidos'        => 'required|string|max:80',
            'fecha_nacimiento' => 'required|date|before:today',
            'email'            => 'required|email|max:120|unique:personas,email',
            'telefono'         => 'nullable|string|max:20',
            'direccion'        => 'nullable|string|max:200',
            'empresa_id'       => 'nullable|exists:empresas,id',
        ], [
            'ci.required'               => 'El CI es obligatorio.',
            'ci.max'                    => 'El CI no debe exceder 15 caracteres.',
            'ci.unique'                 => 'Este CI ya está registrado.',
            'nombres.required'          => 'Los nombres son obligatorios.',
            'nombres.max'               => 'Los nombres no deben exceder 80 caracteres.',
            'apellidos.required'        => 'Los apellidos son obligatorios.',
            'apellidos.max'             => 'Los apellidos no deben exceder 80 caracteres.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date'     => 'Ingrese una fecha válida.',
            'fecha_nacimiento.before'   => 'La fecha de nacimiento debe ser anterior a hoy.',
            'email.required'            => 'El correo electrónico es obligatorio.',
            'email.email'               => 'Ingrese un correo electrónico válido.',
            'email.max'                 => 'El correo no debe exceder 120 caracteres.',
            'email.unique'              => 'Este correo electrónico ya está registrado.',
            'telefono.max'              => 'El teléfono no debe exceder 20 caracteres.',
            'direccion.max'             => 'La dirección no debe exceder 200 caracteres.',
            'empresa_id.exists'         => 'La empresa seleccionada no es válida.',
        ]);

        Persona::create($datos);

        return redirect()->route('personas.index')
            ->with('success', 'Persona registrada correctamente.');
    }

    public function show(Persona $persona)
    {
        $persona->load('empresa');

        return view('personas.show', compact('persona'));
    }

    public function edit(Persona $persona)
    {
        $empresas = Empresa::orderBy('razon_social')->get();

        return view('personas.edit', compact('persona', 'empresas'));
    }

    public function update(Request $request, Persona $persona)
    {
        $datos = $request->validate([
            'ci'               => 'required|string|max:15|unique:personas,ci,' . $persona->id,
            'nombres'          => 'required|string|max:80',
            'apellidos'        => 'required|string|max:80',
            'fecha_nacimiento' => 'required|date|before:today',
            'email'            => 'required|email|max:120|unique:personas,email,' . $persona->id,
            'telefono'         => 'nullable|string|max:20',
            'direccion'        => 'nullable|string|max:200',
            'empresa_id'       => 'nullable|exists:empresas,id',
        ], [
            'ci.required'               => 'El CI es obligatorio.',
            'ci.max'                    => 'El CI no debe exceder 15 caracteres.',
            'ci.unique'                 => 'Este CI ya está registrado.',
            'nombres.required'          => 'Los nombres son obligatorios.',
            'nombres.max'               => 'Los nombres no deben exceder 80 caracteres.',
            'apellidos.required'        => 'Los apellidos son obligatorios.',
            'apellidos.max'             => 'Los apellidos no deben exceder 80 caracteres.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date'     => 'Ingrese una fecha válida.',
            'fecha_nacimiento.before'   => 'La fecha de nacimiento debe ser anterior a hoy.',
            'email.required'            => 'El correo electrónico es obligatorio.',
            'email.email'               => 'Ingrese un correo electrónico válido.',
            'email.max'                 => 'El correo no debe exceder 120 caracteres.',
            'email.unique'              => 'Este correo electrónico ya está registrado.',
            'telefono.max'              => 'El teléfono no debe exceder 20 caracteres.',
            'direccion.max'             => 'La dirección no debe exceder 200 caracteres.',
            'empresa_id.exists'         => 'La empresa seleccionada no es válida.',
        ]);

        $persona->update($datos);

        return redirect()->route('personas.index')
            ->with('success', 'Persona actualizada correctamente.');
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();

        return redirect()->route('personas.index')
            ->with('success', 'Persona eliminada correctamente.');
    }
}