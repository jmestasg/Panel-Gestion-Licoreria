<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Inventario;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    public function index()
    {
        $articulos = Articulo::with(['categoria', 'inventario'])
                             ->where('estado', 1)
                             ->orderBy('nombre')
                             ->paginate(15);
        return view('inventario.index', compact('articulos'));
    }

    public function ajustar(Articulo $articulo)
    {
        return view('inventario.ajustar', compact('articulo'));
    }

    public function guardarAjuste(Request $request, Articulo $articulo)
    {
        $request->validate([
            'tipo_movimiento' => 'required|in:entrada,salida,ajuste',
            'cantidad' => 'required|integer|min:1',
            'observaciones' => 'nullable|string|max:500'
        ]);

        // Aplicar ajuste
    $articulo->stock += $request->cantidad;
    $articulo->save();

    return redirect()->route('inventario.index')
        ->with('success', 'Ajuste registrado correctamente.');


        DB::transaction(function() use ($request, $articulo) {
            $inventario = $articulo->inventario;
            $stockAnterior = $inventario->stock_actual;

            if ($request->tipo_movimiento == 'entrada' || $request->tipo_movimiento == 'ajuste') {
                $stockNuevo = $stockAnterior + $request->cantidad;
            } else { // salida
                if ($stockAnterior < $request->cantidad) {
                    throw new \Exception('Stock insuficiente');
                }
            $stockNuevo = $stockAnterior - $request->cantidad;
            }
        // Actualizar inventario
        $inventario->update([
            'stock_actual' => $stockNuevo,
            'ultima_actualizacion' => now()
        ]);

        // Registrar movimiento
        MovimientoInventario::create([
            'articulo_id' => $articulo->id,
            'tipo_movimiento' => $request->tipo_movimiento,
            'cantidad' => $request->cantidad,
            'stock_anterior' => $stockAnterior,
            'stock_nuevo' => $stockNuevo,
            'user_id' => Auth::id(),
            'observaciones' => $request->observaciones
        ]);
    });

    return redirect()->route('inventario.index')->with('success', 'Inventario actualizado exitosamente');
}

public function movimientos(Articulo $articulo)
{
    // Cargar movimientos relacionados
    $movimientos = $articulo->movimientos()
        ->orderBy('created_at', 'desc')
        ->get();

    return view('inventario.movimientos', compact('articulo', 'movimientos'));
}

}