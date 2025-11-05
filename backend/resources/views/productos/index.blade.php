@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-box-seam"></i> Gestión de Productos</h2>
            <p class="text-muted">Administra el catálogo de productos</p>
        </div>
        <div class="col-md-6 text-end">
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'bodeguero')
            <a href="{{ route('productos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Producto
            </a>
            @endif
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('productos.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Buscar</label>
                        <input type="text" name="buscar" class="form-control" 
                               placeholder="Nombre o código SKU..." 
                               value="{{ request('buscar') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Categoría</label>
                        <select name="categoria_id" class="form-select">
                            <option value="">Todas las categorías</option>
                            @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" 
                                    {{ request('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filtro</label>
                        <select name="stock_bajo" class="form-select">
                            <option value="">Todos</option>
                            <option value="1" {{ request('stock_bajo') == '1' ? 'selected' : '' }}>
                                Solo stock bajo
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Buscar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Productos -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th class="text-end">Precio Costo</th>
                            <th class="text-end">Precio Venta</th>
                            <th class="text-center">Stock</th>
                            <th class="text-center">Margen</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productos as $producto)
                        <tr class="{{ $producto->tieneStockBajo() ? 'table-warning' : '' }}">
                            <td><code>{{ $producto->sku }}</code></td>
                            <td>
                                {{ $producto->nombre }}
                                @if($producto->tieneStockBajo())
                                <i class="bi bi-exclamation-triangle text-warning" 
                                   title="Stock bajo"></i>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $producto->categoria->nombre }}
                                </span>
                            </td>
                            <td class="text-end">${{ number_format($producto->precio_costo, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">${{ number_format($producto->precio_venta, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $producto->tieneStockBajo() ? 'bg-danger' : 'bg-success' }}">
                                    {{ $producto->stock_actual }}
                                </span>
                                <small class="text-muted d-block">Min: {{ $producto->stock_minimo }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">
                                    {{ number_format($producto->margen, 1) }}%
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('productos.show', $producto) }}" 
                                       class="btn btn-outline-info" title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'bodeguero')
                                    <a href="{{ route('productos.edit', $producto) }}" 
                                       class="btn btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('productos.destroy', $producto) }}" 
                                          class="d-inline"
                                          onsubmit="return confirm('¿Está seguro de desactivar este producto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Desactivar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2">No se encontraron productos</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Mostrando {{ $productos->firstItem() ?? 0 }} a {{ $productos->lastItem() ?? 0 }} 
                    de {{ $productos->total() }} productos
                </div>
                <div>
                    {{ $productos->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection