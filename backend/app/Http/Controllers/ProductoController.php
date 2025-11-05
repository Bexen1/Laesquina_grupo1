<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with('categoria');
        
    
        if ($request->has('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('sku', 'like', "%{$buscar}%");
            });
        }
        
        
        if ($request->has('categoria_id') && $request->categoria_id != '') {
            $query->where('categoria_id', $request->categoria_id);
        }
        
        
        if ($request->has('stock_bajo') && $request->stock_bajo == '1') {
            $query->whereColumn('stock_actual', '<=', 'stock_minimo');
        }
        
        $productos = $query->where('activo', true)
                          ->orderBy('nombre')
                          ->paginate(20);
        
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        
        return view('productos.index', compact('productos', 'categorias'));
    }

    public function create()
    {
         $categorias = Categoria::all();
        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|unique:productos|max:50',
            'nombre' => 'required|max:200',
            'categoria_id' => 'required|exists:categorias,id',
            'precio_costo' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
        ], [
            'sku.required' => 'El código SKU es obligatorio',
            'sku.unique' => 'Este código SKU ya existe',
            'nombre.required' => 'El nombre del producto es obligatorio',
            'categoria_id.required' => 'Debe seleccionar una categoría',
            'precio_costo.required' => 'El precio de costo es obligatorio',
            'precio_venta.required' => 'El precio de venta es obligatorio',
        ]);

        Producto::create($request->all());

        return redirect()->route('productos.index')
                        ->with('success', 'Producto creado exitosamente');
    }

    public function show(Producto $producto)
    {
        $producto->load('categoria');
        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'sku' => 'required|max:50|unique:productos,sku,' . $producto->id,
            'nombre' => 'required|max:200',
            'categoria_id' => 'required|exists:categorias,id',
            'precio_costo' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
        ]);

        $producto->update($request->all());

        return redirect()->route('productos.index')
                        ->with('success', 'Producto actualizado exitosamente');
    }

    public function destroy(Producto $producto)
    {
        
        $producto->update(['activo' => false]);

        return redirect()->route('productos.index')
                        ->with('success', 'Producto desactivado exitosamente');
    }

    
    public function buscar(Request $request)
    {
        $termino = $request->get('q', '');
        
        $productos = Producto::where('activo', true)
            ->where(function($query) use ($termino) {
                $query->where('nombre', 'like', "%{$termino}%")
                      ->orWhere('sku', 'like', "%{$termino}%");
            })
            ->with('categoria')
            ->limit(10)
            ->get();

        return response()->json($productos);
    }
}