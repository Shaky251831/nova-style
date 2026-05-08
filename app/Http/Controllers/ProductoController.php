<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
   public function index()
{
    $productos = Producto::with(['categoria', 'proveedor'])->get();
    $categorias = Categoria::where('estado', 'activa')->get();
    $proveedores = Proveedor::where('estado', 'activo')->get();
    return view('productos.index', compact('productos', 'categorias', 'proveedores'));
}

    public function create()
    {
        $categorias = Categoria::where('estado', 'activa')->get();
        $proveedores = Proveedor::where('estado', 'activo')->get();
        return view('productos.create', compact('categorias', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'sku' => 'required|string|unique:productos',
            'categoria_id' => 'required|exists:categorias,id',
            'proveedor_id' => 'required|exists:proveedors,id',
            'precio_costo' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|gt:precio_costo',
            'cantidad' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'estado' => 'required|in:activo,inactivo,discontinuado',
        ]);

        Producto::create($request->all());

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('estado', 'activa')->get();
        $proveedores = Proveedor::where('estado', 'activo')->get();
        return view('productos.edit', compact('producto', 'categorias', 'proveedores'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'proveedor_id' => 'required|exists:proveedors,id',
            'precio_costo' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|gt:precio_costo',
            'cantidad' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'estado' => 'required|in:activo,inactivo,discontinuado',
        ]);

        $producto->update($request->all());

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente');
    }

    public function destroy(Producto $producto)
    {
        $producto->update(['estado' => 'inactivo']);
        return redirect()->route('productos.index')
            ->with('success', 'Producto desactivado correctamente');
    }
}