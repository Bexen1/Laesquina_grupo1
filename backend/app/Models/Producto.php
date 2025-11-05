<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'nombre',
        'categoria_id',
        'precio_costo',
        'precio_venta',
        'stock_actual',
        'stock_minimo',
        'descripcion',
        'activo'
    ];

    protected $casts = [
        'precio_costo' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'stock_actual' => 'integer',
        'stock_minimo' => 'integer',
        'activo' => 'boolean'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function detalleCompras()
    {
        return $this->hasMany(DetalleCompra::class);
    }

    
    public function tieneStockBajo()
    {
        return $this->stock_actual <= $this->stock_minimo;
    }

    
    public function getMargenAttribute()
    {
        if ($this->precio_costo > 0) {
            return (($this->precio_venta - $this->precio_costo) / $this->precio_costo) * 100;
        }
        return 0;
    }
}