<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto | La Esquina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-12 margin-tb">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Crear Nuevo Producto</h2>
                    <a class="btn btn-primary" href="{{ route('productos.index') }}"> Volver al Listado</a>
                </div>
                <hr>
            </div>
        </div>

        <form action="{{ route('productos.store') }}" method="POST">
            @csrf <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Bebida Cola 2L" required>
                    </div>
                    <div class="mb-3">
                        <label for="sku" class="form-label">SKU / Código de Barras:</label>
                        <input type="text" name="sku" class="form-control" placeholder="Ej: 780000012345" required>
                    </div>
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría:</label>
                        <select name="categoria_id" class="form-control" required>
                            <option value="">Seleccione una Categoría</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-6">
                    <div class="mb-3">
                        <label for="precio_costo" class="form-label">Precio de Costo ($):</label>
                        <input type="number" name="precio_costo" class="form-control" min="0" step="0.01" placeholder="Ej: 850" required>
                    </div>
                    <div class="mb-3">
                        <label for="precio_venta" class="form-label">Precio de Venta ($):</label>
                        <input type="number" name="precio_venta" class="form-control" min="0" step="0.01" placeholder="Ej: 1200" required>
                    </div>
                    <div class="mb-3">
                        <label for="stock_minimo" class="form-label">Stock Mínimo (Alerta):</label>
                        <input type="number" name="stock_minimo" class="form-control" min="1" value="5" required>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                    <button type="submit" class="btn btn-success btn-lg mt-3">Guardar Producto</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>