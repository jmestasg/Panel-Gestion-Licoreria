<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::orderBy('created_at', 'desc')->paginate(10);
        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ruc' => 'required|digits:11|unique:proveedores,ruc',
            'nombre_empresa' => 'required|string|max:150',
            'contacto_nombre' => 'required|string|max:100',
            'telefono' => 'required|string|max:15',
            'email' => 'nullable|email|max:100',
            'direccion' => 'required|string|max:255'
        ], [
            'ruc.required' => 'El RUC es obligatorio',
            'ruc.digits' => 'El RUC debe tener 11 dígitos',
            'ruc.unique' => 'Este RUC ya está registrado',
            'nombre_empresa.required' => 'El nombre de la empresa es obligatorio',
            'contacto_nombre.required' => 'El nombre del contacto es obligatorio',
            'telefono.required' => 'El teléfono es obligatorio',
            'direccion.required' => 'La dirección es obligatoria'
        ]);

        Proveedor::create([
            'ruc' => $request->ruc,
            'nombre_empresa' => $request->nombre_empresa,
            'contacto_nombre' => $request->contacto_nombre,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'direccion' => $request->direccion,
            'estado' => 1
        ]);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado exitosamente');
    }

    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $request->validate([
            'ruc' => 'required|digits:11|unique:proveedores,ruc,'.$proveedor->id,
            'nombre_empresa' => 'required|string|max:150',
            'contacto_nombre' => 'required|string|max:100',
            'telefono' => 'required|string|max:15',
            'email' => 'nullable|email|max:100',
            'direccion' => 'required|string|max:255'
        ], [
            'ruc.required' => 'El RUC es obligatorio',
            'ruc.digits' => 'El RUC debe tener 11 dígitos',
            'ruc.unique' => 'Este RUC ya está registrado',
            'nombre_empresa.required' => 'El nombre de la empresa es obligatorio',
            'contacto_nombre.required' => 'El nombre del contacto es obligatorio',
            'telefono.required' => 'El teléfono es obligatorio',
            'direccion.required' => 'La dirección es obligatoria'
        ]);

        $proveedor->update([
            'ruc' => $request->ruc,
            'nombre_empresa' => $request->nombre_empresa,
            'contacto_nombre' => $request->contacto_nombre,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'direccion' => $request->direccion
        ]);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado exitosamente');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->update(['estado' => 0]);
        return redirect()->route('proveedores.index')->with('success', 'Proveedor desactivado exitosamente');
    }
}