<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use App\Services\InventarioService;
use App\Services\VentaService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $inventarioService;
    protected $ventaService;

    public function __construct(InventarioService $inventarioService, VentaService $ventaService)
    {
        $this->inventarioService = $inventarioService;
        $this->ventaService = $ventaService;
    }

    public function index()
    {
        
        $ventasHoy = $this->ventaService->getVentasHoy();
        $totalVentasHoy = $ventasHoy->sum('total');
        $cantidadVentasHoy = $ventasHoy->count();
        
        
        $productosStockBajo = $this->inventarioService->getProductosStockBajo();
        
        
        $totalProductos = Producto::where('activo', true)->count();
        
        
        $productosMasVendidos = Producto::select('productos.*')
            ->join('detalle_ventas', 'productos.id', '=', 'detalle_ventas.producto_id')
            ->join('ventas', 'detalle_ventas.venta_id', '=', 'ventas.id')
            ->where('ventas.created_at', '>=', now()->subDays(30))
            ->where('ventas.estado', 'completada')
            ->groupBy('productos.id')
            ->selectRaw('productos.*, SUM(detalle_ventas.cantidad) as total_vendido')
            ->orderBy('total_vendido', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalVentasHoy',
            'cantidadVentasHoy',
            'productosStockBajo',
            'totalProductos',
            'productosMasVendidos',
            'ventasHoy'
        ));
    }
}