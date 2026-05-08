<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('user')->orderBy('created_at', 'desc')->get();
        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $productos = Producto::where('estado', 'activo')
            ->where('cantidad', '>', 0)
            ->get();
        return view('ventas.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'productos' => 'required|array|min:1',
            'metodo_pago' => 'required|in:efectivo,tarjeta,transferencia',
        ]);

        DB::transaction(function () use ($request) {
            $subtotal = 0;
            $ganancia_total = 0;
            $detalles = [];

            foreach ($request->productos as $item) {
                $producto = Producto::findOrFail($item['id']);
                $cantidad = $item['cantidad'];
                $subtotal_item = $producto->precio_venta * $cantidad;
                $ganancia_item = ($producto->precio_venta - $producto->precio_costo) * $cantidad;

                $subtotal += $subtotal_item;
                $ganancia_total += $ganancia_item;

                $detalles[] = [
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio_venta,
                    'subtotal' => $subtotal_item,
                    'ganancia' => $ganancia_item,
                ];

                $producto->decrement('cantidad', $cantidad);
            }

            $impuestos = $subtotal * 0.16;
            $total = $subtotal + $impuestos;

            $venta = Venta::create([
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'impuestos' => $impuestos,
                'total' => $total,
                'ganancia' => $ganancia_total,
                'metodo_pago' => $request->metodo_pago,
            ]);

            foreach ($detalles as $detalle) {
                $detalle['venta_id'] = $venta->id;
                DetalleVenta::create($detalle);
            }
        });

        return redirect()->route('ventas.index')
            ->with('success', 'Venta registrada correctamente');
    }

    public function show(Venta $venta)
    {
        $venta->load('detalles.producto', 'user');
        return view('ventas.show', compact('venta'));
    }
}