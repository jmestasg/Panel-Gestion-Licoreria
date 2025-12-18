<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Articulo;
use App\Models\Factura;
use App\Models\Inventario;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Métricas principales
        $totalClientes = Cliente::count();
        $totalArticulos = Articulo::count();
        $ventasHoy = Factura::whereDate('fecha_emision', today())
                           ->where('estado', 'pagada')
                           ->sum('total') ?? 0;
        $ventasMes = Factura::whereMonth('fecha_emision', now()->month)
                           ->where('estado', 'pagada')
                           ->sum('total') ?? 0;

        // Productos con stock bajo
        $stockBajo = Articulo::with(['inventario', 'categoria'])
                    ->whereHas('inventario', function($query) {
                        $query->whereRaw('stock_actual <= articulos.stock_minimo');
                    })
                    ->limit(5)
                    ->get();

        // Productos más vendidos (últimos 30 días)
        $masVendidos = DB::table('detalle_facturas')
                        ->join('articulos', 'detalle_facturas.articulo_id', '=', 'articulos.id')
                        ->join('facturas', 'detalle_facturas.factura_id', '=', 'facturas.id')
                        ->whereDate('facturas.fecha_emision', '>=', now()->subDays(30))
                        ->where('facturas.estado', 'pagada')
                        ->select('articulos.nombre', DB::raw('SUM(detalle_facturas.cantidad) as total_vendido'))
                        ->groupBy('articulos.id', 'articulos.nombre')
                        ->orderByDesc('total_vendido')
                        ->limit(5)
                        ->get();

        // Ventas de los últimos 7 días
        $ventasSemana = Factura::selectRaw('DATE(fecha_emision) as fecha, SUM(total) as total')
                              ->where('estado', 'pagada')
                              ->whereDate('fecha_emision', '>=', now()->subDays(7))
                              ->groupBy('fecha')
                              ->orderBy('fecha')
                              ->get();

        return view('dashboard', compact(
            'totalClientes',
            'totalArticulos', 
            'ventasHoy',
            'ventasMes',
            'stockBajo',
            'masVendidos',
            'ventasSemana'
        ));
    }
}