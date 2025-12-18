<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Categoria;
use App\Models\Proveedor;
use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticuloController extends Controller
{
    public function index()
    {
        $articulos = Articulo::with(['categoria', 'proveedor', 'inventario'])
                             ->orderBy('created_at', 'desc')
                             ->paginate(10);
        return view('articulos.index', compact('articulos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $proveedores = Proveedor::where('estado', 1)->orderBy('nombre_empresa')->get();
        return view('articulos.create', compact('categorias', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'proveedor_id' => 'required|exists:proveedores,id',
            'codigo' => 'required|string|max:50|unique:articulos,codigo',
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'stock_inicial' => 'required|integer|min:0',
            'tiene_igv' => 'required|boolean',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'categoria_id.required' => 'Seleccione una categoría',
            'proveedor_id.required' => 'Seleccione un proveedor',
            'codigo.required' => 'El código es obligatorio',
            'codigo.unique' => 'Este código ya está registrado',
            'nombre.required' => 'El nombre es obligatorio',
            'precio_compra.required' => 'El precio de compra es obligatorio',
            'precio_venta.required' => 'El precio de venta es obligatorio',
            'stock_minimo.required' => 'El stock mínimo es obligatorio',
            'stock_inicial.required' => 'El stock inicial es obligatorio'
        ]);

        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('articulos', 'public');
        }

        $articulo = Articulo::create([
            'categoria_id' => $request->categoria_id,
            'proveedor_id' => $request->proveedor_id,
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio_compra' => $request->precio_compra,
            'precio_venta' => $request->precio_venta,
            'stock_minimo' => $request->stock_minimo,
            'tiene_igv' => $request->tiene_igv,
            'porcentaje_igv' => 18.00,
            'imagen' => $imagenPath,
            'estado' => 1
        ]);

        // Crear inventario inicial
        Inventario::create([
            'articulo_id' => $articulo->id,
            'stock_actual' => $request->stock_inicial,
            'ultima_actualizacion' => now()
        ]);

        return redirect()->route('articulos.index')->with('success', 'Artículo registrado exitosamente');
    }

    public function edit(Articulo $articulo)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $proveedores = Proveedor::where('estado', 1)->orderBy('nombre_empresa')->get();
        return view('articulos.edit', compact('articulo', 'categorias', 'proveedores'));
    }

    public function update(Request $request, Articulo $articulo)
    {
        $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'proveedor_id' => 'required|exists:proveedores,id',
            'codigo' => 'required|string|max:50|unique:articulos,codigo,'.$articulo->id,
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'tiene_igv' => 'required|boolean',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imagenPath = $articulo->imagen;
        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior
            if ($articulo->imagen) {
                Storage::disk('public')->delete($articulo->imagen);
            }
            $imagenPath = $request->file('imagen')->store('articulos', 'public');
        }

        $articulo->update([
            'categoria_id' => $request->categoria_id,
            'proveedor_id' => $request->proveedor_id,
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio_compra' => $request->precio_compra,
            'precio_venta' => $request->precio_venta,
            'stock_minimo' => $request->stock_minimo,
            'tiene_igv' => $request->tiene_igv,
            'imagen' => $imagenPath
        ]);

        return redirect()->route('articulos.index')->with('success', 'Artículo actualizado exitosamente');
    }

    public function destroy(Articulo $articulo)
    {
        $articulo->update(['estado' => 0]);
        return redirect()->route('articulos.index')->with('success', 'Artículo desactivado exitosamente');
    }
}