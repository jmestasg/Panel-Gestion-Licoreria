<?php

namespace App\Http\Controllers;

use App\Models\Devolucion;
use App\Models\Factura;
use App\Models\DetalleFactura;
use App\Models\MovimientoInventario;
use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DevolucionController extends Controller
{
    public function index()
    {
        $devoluciones = Devolucion::with('cliente', 'factura', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create()
    {
        $facturas = Factura::where('estado', 'pagada')->get();
        return view('devoluciones.create', compact('facturas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'factura_id' => 'required|exists:facturas,id',
            'motivo' => 'required|string',
        ]);

        $factura = Factura::with('detalles', 'cliente')->find($request->factura_id);

        // Calcular total devuelto (devuelve todo por defecto)
        $totalDevuelto = $factura->total;

        // Crear devolución
        $devolucion = Devolucion::create([
            'factura_id' => $factura->id,
            'cliente_id' => $factura->cliente_id,
            'user_id' => Auth::id(),
            'fecha_devolucion' => now(),
            'motivo' => $request->motivo,
            'total_devuelto' => $totalDevuelto,
            'estado' => 'procesada'
        ]);

        // Revertir stock
        foreach ($factura->detalles as $detalle) {

            $inventario = Inventario::where('articulo_id', $detalle->articulo_id)->first();

            $stockAnterior = $inventario->stock_actual;
            $nuevoStock = $stockAnterior + $detalle->cantidad;

            $inventario->update([
                'stock_actual' => $nuevoStock,
                'ultima_actualizacion' => now()
            ]);

            // Registrar movimiento
            MovimientoInventario::create([
                'articulo_id' => $detalle->articulo_id,
                'tipo_movimiento' => 'devolucion',
                'cantidad' => $detalle->cantidad,
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $nuevoStock,
                'referencia' => 'DEVO-' . $devolucion->id,
                'user_id' => Auth::id(),
                'observaciones' => 'Devolución de factura ' . $factura->numero_factura
            ]);
        }

        return redirect()->route('devoluciones.index')
            ->with('success', 'Devolución registrada correctamente');
    }
    public function show(Devolucion $devolucion)
    {
        $devolucion->load('factura.detalles.articulo', 'cliente', 'user');
        return view('devoluciones.show', compact('devolucion'));
    }

    public function pdf($id)
    {
        $devolucion = Devolucion::with('factura.detalles.articulo', 'cliente', 'user')
            ->findOrFail($id);

        $pdf = Pdf::loadView('devoluciones.pdf', compact('devolucion'))
            ->setPaper('A4');

        return $pdf->stream('Devolucion-' . $devolucion->id . '.pdf');
    }

    public function destroy(Devolucion $devolucion)
    {
        return redirect()->back()->with('error', 'Las devoluciones procesadas no se pueden eliminar.');
    }
}
