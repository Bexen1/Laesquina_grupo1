@extends('layouts.app')

@section('title', 'Punto de Venta')

@push('styles')
<style>
    .producto-card {
        cursor: pointer;
        transition: all 0.3s;
    }
    .producto-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .carrito-item {
        border-bottom: 1px solid #dee2e6;
        padding: 10px 0;
    }
    .carrito-item:last-child {
        border-bottom: none;
    }
    #panel-carrito {
        position: sticky;
        top: 20px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col">
            <h2><i class="bi bi-cart-check"></i> Punto de Venta</h2>
        </div>
    </div>

    <div class="row">
        <!-- Panel de Productos -->
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" 
                               id="buscar-producto" 
                               class="form-control" 
                               placeholder="Buscar producto por nombre o código..."
                               autofocus>
                    </div>
                </div>
            </div>

            <div id="lista-productos" class="row g-3">
                @foreach($productos->take(12) as $producto)
                <div class="col-md-4 col-lg-3">
                    <div class="card producto-card h-100" 
                         onclick="agregarAlCarrito({{ $producto->id }}, '{{ $producto->nombre }}', {{ $producto->precio_venta }}, {{ $producto->stock_actual }})">
                        <div class="card-body text-center">
                            <div class="mb-2">
                                <i class="bi bi-box-seam text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <h6 class="card-title mb-1">{{ Str::limit($producto->nombre, 30) }}</h6>
                            <p class="card-text text-muted small mb-1">
                                <span class="badge bg-secondary">{{ $producto->categoria->nombre }}</span>
                            </p>
                            <p class="card-text">
                                <strong class="text-success">${{ number_format($producto->precio_venta, 0, ',', '.') }}</strong>
                            </p>
                            <p class="card-text small">
                                Stock: <span class="badge {{ $producto->stock_actual > 5 ? 'bg-success' : 'bg-warning' }}">
                                    {{ $producto->stock_actual }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Panel del Carrito -->
        <div class="col-md-4">
            <div id="panel-carrito">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-cart3"></i> Carrito de Compra</h5>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <div id="items-carrito">
                            <p class="text-center text-muted py-5">
                                <i class="bi bi-cart-x" style="font-size: 3rem;"></i><br>
                                El carrito está vacío
                            </p>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between mb-3">
                            <h5>Total:</h5>
                            <h5 class="text-primary" id="total-carrito">$0</h5>
                        </div>
                        <button class="btn btn-success btn-lg w-100" 
                                id="btn-procesar-venta" 
                                onclick="procesarVenta()"
                                disabled>
                            <i class="bi bi-check-circle"></i> Procesar Venta
                        </button>
                        <button class="btn btn-outline-danger w-100 mt-2" 
                                onclick="limpiarCarrito()">
                            <i class="bi bi-trash"></i> Limpiar Carrito
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación -->
<div class="modal fade" id="modalConfirmacion" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle"></i> Venta Procesada</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                <h4 class="mt-3">¡Venta realizada con éxito!</h4>
                <p class="text-muted">Venta #<span id="numero-venta"></span></p>
                <h3 class="text-success">Total: $<span id="total-venta"></span></h3>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="nuevaVenta()">
                    <i class="bi bi-plus-circle"></i> Nueva Venta
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let carrito = [];

// Búsqueda de productos
$('#buscar-producto').on('keyup', function() {
    let query = $(this).val();
    
    if (query.length >= 2) {
        $.ajax({
            url: '{{ route("productos.buscar") }}',
            method: 'GET',
            data: { q: query },
            success: function(productos) {
                mostrarProductos(productos);
            }
        });
    }
});

function mostrarProductos(productos) {
    let html = '';
    productos.forEach(producto => {
        html += `
            <div class="col-md-4 col-lg-3">
                <div class="card producto-card h-100" 
                     onclick="agregarAlCarrito(${producto.id}, '${producto.nombre}', ${producto.precio_venta}, ${producto.stock_actual})">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="bi bi-box-seam text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="card-title mb-1">${producto.nombre.substring(0, 30)}</h6>
                        <p class="card-text text-muted small mb-1">
                            <span class="badge bg-secondary">${producto.categoria.nombre}</span>
                        </p>
                        <p class="card-text">
                            <strong class="text-success">$${formatearNumero(producto.precio_venta)}</strong>
                        </p>
                        <p class="card-text small">
                            Stock: <span class="badge ${producto.stock_actual > 5 ? 'bg-success' : 'bg-warning'}">
                                ${producto.stock_actual}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        `;
    });
    $('#lista-productos').html(html);
}

function agregarAlCarrito(id, nombre, precio, stock) {
    // Verificar si el producto ya está en el carrito
    let itemExistente = carrito.find(item => item.producto_id === id);
    
    if (itemExistente) {
        if (itemExistente.cantidad < stock) {
            itemExistente.cantidad++;
        } else {
            alert('No hay suficiente stock disponible');
            return;
        }
    } else {
        if (stock > 0) {
            carrito.push({
                producto_id: id,
                nombre: nombre,
                precio_unitario: precio,
                cantidad: 1,
                stock: stock
            });
        } else {
            alert('Producto sin stock');
            return;
        }
    }
    
    actualizarCarrito();
}

function actualizarCarrito() {
    let html = '';
    let total = 0;
    
    if (carrito.length === 0) {
        html = `
            <p class="text-center text-muted py-5">
                <i class="bi bi-cart-x" style="font-size: 3rem;"></i><br>
                El carrito está vacío
            </p>
        `;
        $('#btn-procesar-venta').prop('disabled', true);
    } else {
        carrito.forEach((item, index) => {
            let subtotal = item.cantidad * item.precio_unitario;
            total += subtotal;
            
            html += `
                <div class="carrito-item">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="flex-grow-1">
                            <strong>${item.nombre}</strong><br>
                            <small class="text-muted">$${formatearNumero(item.precio_unitario)} c/u</small>
                        </div>
                        <button class="btn btn-sm btn-outline-danger" onclick="eliminarItem(${index})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-secondary" onclick="cambiarCantidad(${index}, -1)">
                                <i class="bi bi-dash"></i>
                            </button>
                            <button class="btn btn-outline-secondary" disabled>
                                ${item.cantidad}
                            </button>
                            <button class="btn btn-outline-secondary" onclick="cambiarCantidad(${index}, 1)">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                        <strong>$${formatearNumero(subtotal)}</strong>
                    </div>
                </div>
            `;
        });
        $('#btn-procesar-venta').prop('disabled', false);
    }
    
    $('#items-carrito').html(html);
    $('#total-carrito').text('$' + formatearNumero(total));
}

function cambiarCantidad(index, cambio) {
    let item = carrito[index];
    let nuevaCantidad = item.cantidad + cambio;
    
    if (nuevaCantidad <= 0) {
        eliminarItem(index);
    } else if (nuevaCantidad <= item.stock) {
        item.cantidad = nuevaCantidad;
        actualizarCarrito();
    } else {
        alert('No hay suficiente stock disponible');
    }
}

function eliminarItem(index) {
    carrito.splice(index, 1);
    actualizarCarrito();
}

function limpiarCarrito() {
    if (carrito.length > 0) {
        if (confirm('¿Está seguro de limpiar el carrito?')) {
            carrito = [];
            actualizarCarrito();
        }
    }
}

function procesarVenta() {
    if (carrito.length === 0) {
        alert('El carrito está vacío');
        return;
    }
    
    $('#btn-procesar-venta').prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Procesando...');
    
    $.ajax({
        url: '{{ route("ventas.store") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            items: carrito
        },
        success: function(response) {
            if (response.success) {
                $('#numero-venta').text(response.venta.id);
                $('#total-venta').text(formatearNumero(response.venta.total));
                
                let modal = new bootstrap.Modal(document.getElementById('modalConfirmacion'));
                modal.show();
                
                carrito = [];
                actualizarCarrito();
            }
        },
        error: function(xhr) {
            let mensaje = 'Error al procesar la venta';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                mensaje = xhr.responseJSON.message;
            }
            alert(mensaje);
        },
        complete: function() {
            $('#btn-procesar-venta').prop('disabled', false).html('<i class="bi bi-check-circle"></i> Procesar Venta');
        }
    });
}

function nuevaVenta() {
    $('#modalConfirmacion').modal('hide');
    $('#buscar-producto').val('').focus();
    location.reload();
}

function formatearNumero(numero) {
    return new Intl.NumberFormat('es-CL').format(numero);
}
</script>
@endpush
@endsection