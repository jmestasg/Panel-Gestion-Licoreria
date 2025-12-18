<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_factura',
        'cliente_id',
        'user_id',
        'fecha_emision',
        'subtotal',
        'igv',
        'descuento',
        'total',
        'metodo_pago',
        'estado'
    ];

    protected $casts = [
        'fecha_emision' => 'date',
        'subtotal' => 'decimal:2',
        'igv' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetalleFactura::class);
    }

    public function devoluciones()
    {
        return $this->hasMany(Devolucion::class);
    }

    // Generar número de factura automático
    public static function generarNumeroFactura()
    {
        $ultima = self::latest()->first();
        $numero = $ultima ? intval(substr($ultima->numero_factura, 4)) + 1 : 1;
        return 'FAC-' . str_pad($numero, 6, '0', STR_PAD_LEFT);
    }
}