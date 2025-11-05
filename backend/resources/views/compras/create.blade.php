@extends('layouts.app')

@section('title', 'Nueva Compra')

@push('styles')
<style>
    .item-compra {
        border: 1px solid #dee2e6;
        border-radius: 5px;
        padding: 15px;
        margin-bottom: 10px;
        background-color: #f8f9fa;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-plus-circle"></i> Registrar Nueva Compra</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('compras.index') }}">Compras</a></li>
                    <li class="breadcrumb-item active">Nueva</li>
                </ol>
            </nav>
        </div>
    </div>

    <form method="POST" action="{{ route('compras.store') }}" id="form-compra">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Productos de la Compra</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Seleccionar Producto</label>
                            <div class="input-group">
                                <select id="select-producto" class="form-select">
                                    <option value="">Seleccione un producto...</option>
                                    @foreach($productos as $producto)
                                    <option value="{{ $producto->id }}" 
                                            data-nombre="{{ $producto->nombre }}"
                                            data-sku="{{ $producto->sku }}"
                                            data-precio="{{ $producto->precio_costo }}">
                                        {{ $producto->nombre }} ({{ $producto->sku }})
                                    </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-primary" onclick="agregarProducto()">
                                    <i class="bi bi-plus"></i> Agregar
                                </button>
                            </div>
                        </div>

                        <div id="lista-items">
                            <p class="text-center text-muted py-4">
                                <i class="bi bi-cart-x" style="font-size: 2rem;"></i><br>
                                No hay productos agregados
                            </p>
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
                        <div class="mb-3">
                            <label for="proveedor" class="form-label">
                                Proveedor <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('proveedor') is-invalid @enderror" 
                                   id="proveedor" 
                                   name="proveedor" 
                                   value="{{ old('proveedor') }}"
                                   required>
                            @error('proveedor')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control" 
                                      id="observaciones" 
                                      name="observaciones" 
                                      rows="3">{{ old('observaciones') }}</textarea>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <h6>Resumen</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Items:</span>
                                <strong id="total-items">0</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Total:</span>
                                <h5 class="text-primary mb-0" id="total-compra">$0</h5>
                            </div>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg" id="btn-guardar" disabled>
                                <i class="bi bi-save"></i> Guardar Compra
                            </button>
                            <a href="{{ route('compras.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
let items = [];
let itemIndex = 0;

function agregarProducto() {
    const select = document.getElementById('select-producto');
    const option = select.options[select.selectedIndex];
    
    if (!option.value) {
        alert('Debe seleccionar un producto');
        return;
    }
    
    const item = {
        index: itemIndex++,
        producto_id: option.value,
        nombre: option.dataset.nombre,
        sku: option.dataset.sku,
        precio_unitario: parseFloat(option.dataset.precio) || 0,
        cantidad: 1
    };
    
    items.push(item);
    renderizarItems();
    select.value = '';
}

function renderizarItems() {
    const container = document.getElementById('lista-items');
    
    if (items.length === 0) {
        container.innerHTML = `
            <p class="text-center text-muted py-4">
                <i class="bi bi-cart-x" style="font-size: 2rem;"></i><br>
                No hay productos agregados
            </p>
        `;
        document.getElementById('btn-guardar').disabled = true;
        actualizarTotales();
        return;
    }
    
    let html = '';
    items.forEach(item => {
        const subtotal = item.cantidad * item.precio_unitario;
        html += `
            <div class="item-compra">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <strong>${item.nombre}</strong><br>
                        <small class="text-muted">SKU: ${item.sku}</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarItem(${item.index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                
                <div class="row g-2">
                    <div class="col-4">
                        <label class="form-label small">Cantidad</label>
                        <input type="number" 
                               class="form-control form-control-sm" 
                               value="${item.cantidad}"
                               min="1"
                               onchange="actualizarCantidad(${item.index}, this.value)">
                    </div>
                    <div class="col-4">
                        <label class="form-label small">Precio Unit.</label>
                        <input type="number" 
                               class="form-control form-control-sm" 
                               value="${item.precio_unitario}"
                               min="0"
                               step="0.01"
                               onchange="actualizarPrecio(${item.index}, this.value)">
                    </div>
                    <div class="col-4">
                        <label class="form-label small">Subtotal</label>
                        <input type="text" 
                               class="form-control form-control-sm" 
                               value="$${formatearNumero(subtotal)}"
                               disabled>
                    </div>
                </div>
                
                <input type="hidden" name="items[${item.index}][producto_id]" value="${item.producto_id}">
                <input type="hidden" name="items[${item.index}][cantidad]" value="${item.cantidad}">
                <input type="hidden" name="items[${item.index}][precio_unitario]" value="${item.precio_unitario}">
            </div>
        `;
    });
    
    container.innerHTML = html;
    document.getElementById('btn-guardar').disabled = false;
    actualizarTotales();
}

function actualizarCantidad(index, cantidad) {
    const item = items.find(i => i.index === index);
    if (item) {
        item.cantidad = parseInt(cantidad) || 1;
        renderizarItems();
    }
}

function actualizarPrecio(index, precio) {
    const item = items.find(i => i.index === index);
    if (item) {
        item.precio_unitario = parseFloat(precio) || 0;
        renderizarItems();
    }
}

function eliminarItem(index) {
    items = items.filter(i => i.index !== index);
    renderizarItems();
}

function actualizarTotales() {
    let total = 0;
    items.forEach(item => {
        total += item.cantidad * item.precio_unitario;
    });
    
    document.getElementById('total-items').textContent = items.length;
    document.getElementById('total-compra').textContent = '$' + formatearNumero(total);
}

function formatearNumero(numero) {
    return new Intl.NumberFormat('es-CL').format(numero);
}

// Validación del formulario
document.getElementById('form-compra').addEventListener('submit', function(e) {
    if (items.length === 0) {
        e.preventDefault();
        alert('Debe agregar al menos un producto');
        return false;
    }
});
</script>
@endpush
@endsection
