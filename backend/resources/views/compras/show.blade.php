@extends('layouts.app')

@section('title', 'Detalle de Compra')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-file-earmark-text"></i> Detalle de Compra #{{ $compra->id }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('compras.index') }}">Compras</a></li>
                    <li class="breadcrumb-item active">Detalle</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Productos Comprados</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-end">Precio Unit.</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($compra->detalles as $detalle)
                                <tr>
                                    <td>
                                        <strong>{{ $detalle->producto->nombre }}</strong><br>
                                        <small class="text-muted">SKU: {{ $detalle->producto->sku }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ $detalle->cantidad }}</span>
                                    </td>
                                    <td class="text-end">${{ number_format($detalle->precio_unitario, 0, ',', '.') }}</td>
                                    <td class="text-end">
                                        <strong>${{ number_format($detalle->subtotal, 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>TOTAL:</strong></td>
                                    <td class="text-end">
                                        <h4 class="text-primary mb-0">${{ number_format($compra->total, 0, ',', '.') }}</h4>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Compra #:</dt>
                        <dd class="col-sm-7"><strong>{{ $compra->id }}</strong></dd>

                        <dt class="col-sm-5">Fecha:</dt>
                        <dd class="col-sm-7">{{ $compra->created_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-5">Proveedor:</dt>
                        <dd class="col-sm-7"><strong>{{ $compra->proveedor }}</strong></dd>

                        <dt class="col-sm-5">Registrado por:</dt>
                        <dd class="col-sm-7">{{ $compra->user->name }}</dd>

                        <dt class="col-sm-5">Items:</dt>
                        <dd class="col-sm-7">{{ $compra->detalles->count() }} productos</dd>

                        <dt class="col-sm-5">Total:</dt>
                        <dd class="col-sm-7">
                            <h5 class="text-primary mb-0">${{ number_format($compra->total, 0, ',', '.') }}</h5>
                        </dd>

                        @if($compra->observaciones)
                        <dt class="col-12 mt-3">Observaciones:</dt>
                        <dd class="col-12">
                            <div class="alert alert-secondary mb-0">
                                {{ $compra->observaciones }}
                            </div>
                        </dd>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('compras.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver al Listado
                </a>
                <button onclick="window.print()" class="btn btn-outline-primary">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
</div>
@endsection