<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use App\Services\VentaService;
use Illuminate\Http\Request;
use Exception;

class VentaController extends Controller
{
    protected $ventaService;

    public function __construct(VentaService $ventaService)
    {
        $this->ventaService = $ventaService;
    }

    public function index()
    {
        $ventas = Venta::with('user', 'detalles.producto')
                      ->orderBy('created_at', 'desc')
                      ->paginate(20);

        return view('ventas.index', compact('ventas'));
    }

    
    public function pos()
    {
        $productos = Producto::where('activo', true)
                            ->where('stock_actual', '>', 0)
                            ->with('categoria')
                            ->get();

        return view('ventas.pos', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio_unitario' => 'required|numeric|min:0',
        ], [
            'items.required' => 'Debe agregar al menos un producto',
            'items.*.cantidad.min' => 'La cantidad debe ser mayor a 0',
        ]);

        try {
            $venta = $this->ventaService->procesarVenta(
                auth()->id(),
                $request->items
            );

            return response()->json([
                'success' => true,
                'message' => 'Venta procesada exitosamente',
                'venta' => $venta
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function show(Venta $venta)
    {
        $venta->load('user', 'detalles.producto');
        return view('ventas.show', compact('venta'));
    }
}