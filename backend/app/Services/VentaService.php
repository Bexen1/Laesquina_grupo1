<?php

namespace App\Services;

use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Support\Facades\DB;
use Exception;

class VentaService
{
    protected $inventarioService;

    public function __construct(InventarioService $inventarioService)
    {
        $this->inventarioService = $inventarioService;
    }

    
    public function procesarVenta($userId, array $items)
    {
        
        $verificacion = $this->inventarioService->verificarDisponibilidad($items);
        if (!$verificacion['disponible']) {
            throw new Exception(implode(', ', $verificacion['errores']));
        }

        DB::beginTransaction();
        
        try {
            
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += $item['precio_unitario'] * $item['cantidad'];
            }

            
            $venta = Venta::create([
                'user_id' => $userId,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'estado' => 'completada'
            ]);

            
            foreach ($items as $item) {
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $item['precio_unitario'] * $item['cantidad']
                ]);

                $this->inventarioService->descontarStock(
                    $item['producto_id'], 
                    $item['cantidad']
                );
            }

            DB::commit();
            
            return $venta->load('detalles.producto');
            
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    
    public function getVentasHoy()
    {
        return Venta::whereDate('created_at', today())
            ->where('estado', 'completada')
            ->with('user', 'detalles.producto')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    
    public function getTotalVentas($fechaInicio = null, $fechaFin = null)
    {
        $query = Venta::where('estado', 'completada');
        
        if ($fechaInicio) {
            $query->whereDate('created_at', '>=', $fechaInicio);
        }
        
        if ($fechaFin) {
            $query->whereDate('created_at', '<=', $fechaFin);
        }
        
        return $query->sum('total');
    }
}