<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Cliente;
use App\Models\Articulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function ventas()
    {
        $ventas = Factura::with('cliente')
            ->orderBy('fecha_emision', 'desc')
            ->paginate(10);

        return view('reportes.ventas', compact('ventas'));
    }

    public function inventario()
    {
        $productos = Articulo::with('inventario')
            ->orderBy('nombre')
            ->paginate(10);

        return view('reportes.inventario', compact('productos'));
    }

    public function clientes()
    {
        $clientes = Cliente::withCount('facturas')
            ->orderBy('nombre_completo')
            ->paginate(10);

        return view('reportes.clientes', compact('clientes'));
    }

    public function productos()
    {
        $productos = Articulo::with('categoria')
            ->withSum('detallesFactura as total_vendido', 'cantidad')
            ->orderBy('total_vendido', 'desc')
            ->paginate(10);

        return view('reportes.productos', compact('productos'));
    }

    public function ranking()
    {
        $ranking = Factura::select(
                DB::raw('DATE(fecha) as dia'),
                DB::raw('COUNT(*) as ventas_realizadas'),
                DB::raw('SUM(total) as ingresos')
            )
            ->groupBy('dia')
            ->orderByDesc('dia')
            ->paginate(10);

        return view('reportes.ranking', compact('ranking'));
    }
}
