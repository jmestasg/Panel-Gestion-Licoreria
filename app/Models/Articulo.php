<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'proveedor_id',
        'codigo',
        'nombre',
        'descripcion',
        'precio_compra',
        'precio_venta',
        'stock_minimo',
        'tiene_igv',
        'porcentaje_igv',
        'imagen',
        'estado'
    ];

    protected $casts = [
        'precio_compra' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'porcentaje_igv' => 'decimal:2',
        'tiene_igv' => 'boolean',
        'estado' => 'boolean'
    ];

    // Relaciones
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function inventario()
    {
        return $this->hasOne(Inventario::class);
    }

    public function detalleFacturas()
    {
        return $this->hasMany(DetalleFactura::class);
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class);
    }


    // Método para obtener stock actual
    public function getStockAttribute()
    {
        return $this->inventario ? $this->inventario->stock_actual : 0;
    }

    // Verificar si está en stock bajo
    public function isStockBajo()
    {
        return $this->stock <= $this->stock_minimo;
    }
}