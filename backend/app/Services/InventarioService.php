<?php

namespace App\Services;

use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Exception;

class InventarioService
{
    
    public function descontarStock($productoId, $cantidad)
    {
        $producto = Producto::findOrFail($productoId);
        
        if ($producto->stock_actual < $cantidad) {
            throw new Exception("Stock insuficiente para {$producto->nombre}. Disponible: {$producto->stock_actual}");
        }
        
        $producto->stock_actual -= $cantidad;
        $producto->save();
        
        return $producto;
    }

    
    public function agregarStock($productoId, $cantidad)
    {
        $producto = Producto::findOrFail($productoId);
        $producto->stock_actual += $cantidad;
        $producto->save();
        
        return $producto;
    }

    
    public function getProductosStockBajo()
    {
        return Producto::whereColumn('stock_actual', '<=', 'stock_minimo')
            ->where('activo', true)
            ->with('categoria')
            ->get();
    }

    
    public function verificarDisponibilidad(array $items)
    {
        $errores = [];
        
        foreach ($items as $item) {
            $producto = Producto::find($item['producto_id']);
            
            if (!$producto) {
                $errores[] = "Producto ID {$item['producto_id']} no encontrado";
                continue;
            }
            
            if ($producto->stock_actual < $item['cantidad']) {
                $errores[] = "{$producto->nombre}: stock insuficiente (disponible: {$producto->stock_actual})";
            }
        }
        
        return [
            'disponible' => empty($errores),
            'errores' => $errores
        ];
    }
}