@extends('layouts.app')

@section('title', 'Gestión de Compras')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-truck"></i> Gestión de Compras</h2>
            <p class="text-muted">Registro de compras a proveedores</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('compras.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Compra
            </a>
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
                            <th>Proveedor</th>
                            <th>Registrado por</th>
                            <th>Items</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($compras as $compra)
                        <tr>
                            <td><strong>#{{ $compra->id }}</strong></td>
                            <td>
                                {{ $compra->created_at->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $compra->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                <strong>{{ $compra->proveedor }}</strong>
                            </td>
                            <td>{{ $compra->user->name }}</td>
                            <td>
                                <span class="badge bg-info">{{ $compra->detalles->count() }} productos</span>
                            </td>
                            <td class="text-end">
                                <strong class="text-primary">${{ number_format($compra->total, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('compras.show', $compra) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Ver Detalle
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2">No hay compras registradas</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($compras->count() > 0)
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="5" class="text-end"><strong>Total en esta página:</strong></td>
                            <td class="text-end">
                                <strong class="text-primary">
                                    ${{ number_format($compras->sum('total'), 0, ',', '.') }}
                                </strong>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>

            @if($compras->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Mostrando {{ $compras->firstItem() }} a {{ $compras->lastItem() }} 
                    de {{ $compras->total() }} compras
                </div>
                <div>
                    {{ $compras->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection