<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Producto;
use App\Services\InventarioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class CompraController extends Controller
{
    protected $inventarioService;

    public function __construct(InventarioService $inventarioService)
    {
        $this->inventarioService = $inventarioService;
    }

    public function index()
    {
        $compras = Compra::with('user', 'detalles.producto')
                        ->orderBy('created_at', 'desc')
                        ->paginate(20);

        return view('compras.index', compact('compras'));
    }

    public function create()
    {
        $productos = Producto::where('activo', true)
                            ->with('categoria')
                            ->orderBy('nombre')
                            ->get();

        return view('compras.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proveedor' => 'required|max:200',
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio_unitario' => 'required|numeric|min:0',
        ], [
            'proveedor.required' => 'El nombre del proveedor es obligatorio',
            'items.required' => 'Debe agregar al menos un producto',
        ]);

        DB::beginTransaction();

        try {
            
            $total = 0;
            foreach ($request->items as $item) {
                $total += $item['cantidad'] * $item['precio_unitario'];
            }

            
            $compra = Compra::create([
                'proveedor' => $request->proveedor,
                'user_id' => auth()->id(),
                'total' => $total,
                'observaciones' => $request->observaciones
            ]);

            
            foreach ($request->items as $item) {
                DetalleCompra::create([
                    'compra_id' => $compra->id,
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $item['cantidad'] * $item['precio_unitario']
                ]);

                
                $this->inventarioService->agregarStock(
                    $item['producto_id'],
                    $item['cantidad']
                );
            }

            DB::commit();

            return redirect()->route('compras.index')
                           ->with('success', 'Compra registrada exitosamente');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->withInput()
                        ->withErrors(['error' => 'Error al procesar la compra: ' . $e->getMessage()]);
        }
    }

    public function show(Compra $compra)
    {
        $compra->load('user', 'detalles.producto');
        return view('compras.show', compact('compra'));
    }
}