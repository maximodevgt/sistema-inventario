<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'categoria',
        'nombre',
        'modelo',
        'color',
        'precio',
        'stock',
        'estado',
        'descripcion',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
    ];

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function getPrecioFormateadoAttribute()
    {
        return 'Q ' . number_format($this->precio, 2);
    }
}