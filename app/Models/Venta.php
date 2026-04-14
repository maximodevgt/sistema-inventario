<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $fillable = [
        'cliente',
        'total',
    ];

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }
}