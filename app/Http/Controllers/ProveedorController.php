<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::all();
        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rfc' => 'nullable|string|unique:proveedors',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:15',
            'correo' => 'required|email|unique:proveedors',
            'contacto' => 'nullable|string',
            'estado' => 'required|in:activo,inactivo',
        ]);

        Proveedor::create($request->all());

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor creado correctamente');
    }

    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rfc' => 'nullable|string|unique:proveedors,rfc,'.$proveedor->id,
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:15',
            'correo' => 'required|email|unique:proveedors,correo,'.$proveedor->id,
            'contacto' => 'nullable|string',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $proveedor->update($request->all());

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->update(['estado' => 'inactivo']);
        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor desactivado correctamente');
    }
}