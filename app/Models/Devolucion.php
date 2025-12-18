<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devolucion extends Model
{
    use HasFactory;

    protected $table = 'devoluciones';

    protected $fillable = [
        'factura_id',
        'cliente_id',
        'user_id',
        'fecha_devolucion',
        'motivo',
        'total_devuelto',
        'estado'
    ];

    protected $casts = [
        'fecha_devolucion' => 'date',
        'total_devuelto' => 'decimal:2'
    ];

    // Relaciones
    public function factura()
    {
        return $this->belongsTo(Factura::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}