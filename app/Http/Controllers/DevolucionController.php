<?php

namespace App\Http\Controllers;

use App\Models\Devolucion;
use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Http\Request;

class DevolucionController extends Controller
{
    public function index()
    {
        $devoluciones = Devolucion::with(['venta', 'producto', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create()
    {
        $ventas = Venta::with('detalles.producto')
            ->where('estado', 'completada')
            ->get();
        return view('devoluciones.create', compact('ventas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venta_id' => 'required|exists:ventas,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|in:defecto,error_venta,insatisfaccion',
        ]);

        $venta = Venta::with('detalles')->findOrFail($request->venta_id);
        $detalle = $venta->detalles
            ->where('producto_id', $request->producto_id)
            ->first();

        if (!$detalle) {
            return back()->withErrors(['producto_id' => 'El producto no pertenece a esta venta']);
        }

        if ($request->cantidad > $detalle->cantidad) {
            return back()->withErrors(['cantidad' => 'La cantidad no puede ser mayor a la vendida']);
        }

        Devolucion::create([
            'venta_id' => $request->venta_id,
            'producto_id' => $request->producto_id,
            'user_id' => auth()->id(),
            'cantidad' => $request->cantidad,
            'motivo' => $request->motivo,
            'estado' => 'aprobada',
        ]);

        $producto = Producto::findOrFail($request->producto_id);
        $producto->increment('cantidad', $request->cantidad);

        return redirect()->route('devoluciones.index')
            ->with('success', 'Devolución registrada correctamente');
    }
}