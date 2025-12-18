<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\DetalleFactura;
use App\Models\Cliente;
use App\Models\Articulo;
use App\Models\Inventario;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class FacturaController extends Controller
{
    public function index()
    {
        $facturas = Factura::with(['cliente', 'user'])
                           ->orderBy('created_at', 'desc')
                           ->paginate(15);
        return view('facturas.index', compact('facturas'));
    }

    /* =======================================================
     *  BOLETA A4 — 
     * ======================================================= */
    public function boletaA4(Factura $factura)
    {
        $factura->load(['cliente', 'user', 'detalles.articulo']);

        $pdf = Pdf::loadView('facturas.boleta-a4', [
            'factura' => $factura
        ])->setPaper('A4', 'portrait');

        return $pdf->stream("boleta-A4-{$factura->numero_factura}.pdf");
    }

    /* =======================================================
     *  BOLETA TICKET 80mm 
     * ======================================================= */
    public function boletaTicket(Factura $factura)
    {
        $factura->load(['cliente', 'user', 'detalles.articulo']);

        // GENERAR PDF SIN NINGUNA FUNCIÓN GD
        $pdf = Pdf::loadView('facturas.boleta-ticket', [
            'factura' => $factura
        ])->setPaper([0, 0, 226.77, 800], 'portrait'); // 80mm

        return $pdf->stream("boleta-ticket-{$factura->numero_factura}.pdf");
    }

    /* =======================================================
     *  CREAR FACTURA
     * ======================================================= */
    public function create()
    {
        $clientes = Cliente::where('estado', 1)->orderBy('nombres')->get();
        $articulos = Articulo::with(['inventario', 'categoria'])
                            ->where('estado', 1)
                            ->whereHas('inventario', function($q){
                                $q->where('stock_actual', '>', 0);
                            })
                            ->orderBy('nombre')
                            ->get();

        return view('facturas.create', compact('clientes', 'articulos'));
    }

    /* =======================================================
     *  GUARDAR FACTURA
     * ======================================================= */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'metodo_pago' => 'required|in:efectivo,tarjeta,yape,plin',
            'descuento' => 'nullable|numeric|min:0',
            'articulos' => 'required|array|min:1',
            'articulos.*.id' => 'required|exists:articulos,id',
            'articulos.*.cantidad' => 'required|integer|min:1'
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->articulos as $item) {
                $articulo = Articulo::with('inventario')->find($item['id']);
                if ($articulo->inventario->stock_actual < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente para: {$articulo->nombre}");
                }
            }

            $subtotal = 0;
            $igvTotal = 0;

            foreach ($request->articulos as $item) {
                $articulo = Articulo::find($item['id']);
                $cantidad = $item['cantidad'];
                $precio = $articulo->precio_venta;

                if ($articulo->tiene_igv) {
                    $sub = ($precio * $cantidad) / 1.18;
                    $igv = ($precio * $cantidad) - $sub;
                } else {
                    $sub = $precio * $cantidad;
                    $igv = 0;
                }

                $subtotal += $sub;
                $igvTotal += $igv;
            }

            $descuento = $request->descuento ?? 0;
            $total = $subtotal + $igvTotal - $descuento;

            $factura = Factura::create([
                'numero_factura' => Factura::generarNumeroFactura(),
                'cliente_id' => $request->cliente_id,
                'user_id' => Auth::id(),
                'fecha_emision' => now(),
                'subtotal' => $subtotal,
                'igv' => $igvTotal,
                'descuento' => $descuento,
                'total' => $total,
                'metodo_pago' => $request->metodo_pago,
                'estado' => 'pagada'
            ]);

            foreach ($request->articulos as $item) {
                $articulo = Articulo::find($item['id']);
                $cantidad = $item['cantidad'];
                $precio = $articulo->precio_venta;

                if ($articulo->tiene_igv) {
                    $sub = ($precio * $cantidad) / 1.18;
                    $igv = ($precio * $cantidad) - $sub;
                } else {
                    $sub = $precio * $cantidad;
                    $igv = 0;
                }

                $totalItem = $sub + $igv;

                DetalleFactura::create([
                    'factura_id' => $factura->id,
                    'articulo_id' => $articulo->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal' => $sub,
                    'igv' => $igv,
                    'total' => $totalItem
                ]);

                // ACTUALIZAR STOCK
                $inventario = $articulo->inventario;
                $stockAnterior = $inventario->stock_actual;
                $stockNuevo = $stockAnterior - $cantidad;

                $inventario->update([
                    'stock_actual' => $stockNuevo,
                    'ultima_actualizacion' => now()
                ]);

                MovimientoInventario::create([
                    'articulo_id' => $articulo->id,
                    'tipo_movimiento' => 'salida',
                    'cantidad' => $cantidad,
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'referencia' => $factura->numero_factura,
                    'user_id' => Auth::id(),
                    'observaciones' => "Venta - Factura {$factura->numero_factura}"
                ]);
            }

            DB::commit();
            return redirect()->route('facturas.show', $factura);
        }

        catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /* =======================================================
     * MOSTRAR FACTURA
     * ======================================================= */
    public function show(Factura $factura)
    {
        $factura->load(['cliente', 'user', 'detalles.articulo']);
        return view('facturas.show', compact('factura'));
    }

    /* =======================================================
     * PDF TRADICIONAL
     * ======================================================= */
    public function pdf(Factura $factura)
    {
        $factura->load(['cliente', 'user', 'detalles.articulo']);
        $pdf = Pdf::loadView('facturas.pdf', compact('factura'));
        return $pdf->download("factura-{$factura->numero_factura}.pdf");
    }

    /* =======================================================
     * ANULAR FACTURA
     * ======================================================= */
    public function anular(Factura $factura)
    {
        if ($factura->estado === 'anulada') {
            return back()->with('error', 'Esta factura ya está anulada');
        }

        try {
            DB::beginTransaction();

            foreach ($factura->detalles as $detalle) {
                $inventario = $detalle->articulo->inventario;

                $stockAnterior = $inventario->stock_actual;
                $stockNuevo = $stockAnterior + $detalle->cantidad;

                $inventario->update([
                    'stock_actual' => $stockNuevo,
                    'ultima_actualizacion' => now()
                ]);

                MovimientoInventario::create([
                    'articulo_id' => $detalle->articulo_id,
                    'tipo_movimiento' => 'devolucion',
                    'cantidad' => $detalle->cantidad,
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'referencia' => $factura->numero_factura,
                    'user_id' => Auth::id(),
                    'observaciones' => "Anulación de factura {$factura->numero_factura}"
                ]);
            }

            $factura->update(['estado' => 'anulada']);

            DB::commit();
            return redirect()->route('facturas.index')->with('success', 'Factura anulada exitosamente');
        }

        catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al anular: ' . $e->getMessage());
        }
    }
}
