@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
            <p class="text-muted">Resumen general del sistema</p>
        </div>
    </div>

    <!-- KPIs -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Ventas Hoy</h6>
                            <h3 class="mb-0">${{ number_format($totalVentasHoy, 0, ',', '.') }}</h3>
                            <small class="text-muted">{{ $cantidadVentasHoy }} transacciones</small>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-cash-coin" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Productos</h6>
                            <h3 class="mb-0">{{ $totalProductos }}</h3>
                            <small class="text-muted">Productos activos</small>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-box-seam" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Stock Bajo</h6>
                            <h3 class="mb-0 text-warning">{{ $productosStockBajo->count() }}</h3>
                            <small class="text-muted">Requieren reposición</small>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-exclamation-triangle" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Usuario</h6>
                            <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                            <small class="text-muted">
                                @if(auth()->user()->role === 'admin') <span class="badge bg-danger">Administrador</span>
                                @elseif(auth()->user()->role === 'cajero') <span class="badge bg-primary">Cajero</span>
                                @else <span class="badge bg-success">Bodeguero</span>
                                @endif
                            </small>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-person-badge" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Alertas de Stock Bajo -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Productos con Stock Bajo</h5>
                </div>
                <div class="card-body">
                    @if($productosStockBajo->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th class="text-center">Stock</th>
                                    <th class="text-center">Mínimo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productosStockBajo as $producto)
                                <tr>
                                    <td>{{ $producto->nombre }}</td>
                                    <td><span class="badge bg-secondary">{{ $producto->categoria->nombre }}</span></td>
                                    <td class="text-center"><span class="badge bg-danger">{{ $producto->stock_actual }}</span></td>
                                    <td class="text-center">{{ $producto->stock_minimo }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-center text-muted my-3">
                        <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i><br>
                        Todos los productos tienen stock adecuado
                    </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Productos Más Vendidos -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Productos Más Vendidos (30 días)</h5>
                </div>
                <div class="card-body">
                    @if($productosMasVendidos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Unidades Vendidas</th>
                                    <th class="text-end">Stock Actual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productosMasVendidos as $producto)
                                <tr>
                                    <td>{{ $producto->nombre }}</td>
                                    <td class="text-center"><span class="badge bg-primary">{{ $producto->total_vendido }}</span></td>
                                    <td class="text-end">{{ $producto->stock_actual }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-center text-muted my-3">No hay datos de ventas recientes</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Últimas Ventas del Día -->
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Últimas Ventas del Día</h5>
                </div>
                <div class="card-body">
                    @if($ventasHoy->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Hora</th>
                                    <th>Cajero</th>
                                    <th>Items</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ventasHoy->take(10) as $venta)
                                <tr>
                                    <td>{{ $venta->id }}</td>
                                    <td>{{ $venta->created_at->format('H:i') }}</td>
                                    <td>{{ $venta->user->name }}</td>
                                    <td>{{ $venta->detalles->count() }} productos</td>
                                    <td class="text-end fw-bold">${{ number_format($venta->total, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-success">{{ $venta->estado }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-center text-muted my-3">No hay ventas registradas hoy</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection