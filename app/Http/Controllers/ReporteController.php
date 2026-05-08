<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use App\Models\Devolucion;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index');
    }

    public function ventas(Request $request)
    {
        $query = Venta::with(['user', 'detalles.producto']);

        if ($request->fecha_inicio) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        if ($request->fecha_fin) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }

        $ventas = $query->orderBy('created_at', 'desc')->get();
        $total_ventas = $ventas->sum('total');
        $total_ganancia = $ventas->sum('ganancia');

        return view('reportes.ventas', compact('ventas', 'total_ventas', 'total_ganancia'));
    }

    public function inventario()
    {
        $productos = Producto::with(['categoria', 'proveedor'])->get();
        $total_productos = $productos->count();
        $productos_stock_bajo = $productos->filter(function($p) {
            return $p->cantidad <= $p->stock_minimo;
        })->count();

        return view('reportes.inventario', compact('productos', 'total_productos', 'productos_stock_bajo'));
    }

    public function devoluciones(Request $request)
    {
        $query = Devolucion::with(['venta', 'producto', 'user']);

        if ($request->fecha_inicio) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        if ($request->fecha_fin) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }

        $devoluciones = $query->orderBy('created_at', 'desc')->get();
        $total_devoluciones = $devoluciones->count();

        return view('reportes.devoluciones', compact('devoluciones', 'total_devoluciones'));
    }
}