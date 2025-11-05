@extends('layouts.app')

@section('title', 'Historial de Ventas')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-receipt"></i> Historial de Ventas</h2>
            <p class="text-muted">Registro completo de transacciones</p>
        </div>
        <div class="col-md-6 text-end">
            @if(auth()->user()->role === 'cajero' || auth()->user()->role === 'admin')
            <a href="{{ route('ventas.pos') }}" class="btn btn-primary">
                <i class="bi bi-cart-check"></i> Ir al Punto de Venta
            </a>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Fecha/Hora</th>
                            <th>Cajero</th>
                            <th>Items</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ventas as $venta)
                        <tr>
                            <td><strong>#{{ $venta->id }}</strong></td>
                            <td>
                                {{ $venta->created_at->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $venta->created_at->format('H:i') }}</small>
                            </td>
                            <td>{{ $venta->user->name }}</td>
                            <td>
                                <span class="badge bg-info">{{ $venta->detalles->count() }} productos</span>
                            </td>
                            <td class="text-end">${{ number_format($venta->subtotal, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <strong class="text-success">${{ number_format($venta->total, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-center">
                                @if($venta->estado === 'completada')
                                <span class="badge bg-success">Completada</span>
                                @else
                                <span class="badge bg-danger">Cancelada</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('ventas.show', $venta) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Ver Detalle
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2">No hay ventas registradas</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($ventas->count() > 0)
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="5" class="text-end"><strong>Total en esta página:</strong></td>
                            <td class="text-end">
                                <strong class="text-success">
                                    ${{ number_format($ventas->sum('total'), 0, ',', '.') }}
                                </strong>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>

            @if($ventas->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Mostrando {{ $ventas->firstItem() }} a {{ $ventas->lastItem() }} 
                    de {{ $ventas->total() }} ventas
                </div>
                <div>
                    {{ $ventas->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection