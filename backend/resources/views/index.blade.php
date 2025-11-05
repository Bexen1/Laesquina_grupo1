<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos | La Esquina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-12 margin-tb">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Módulo de Productos</h2>
                    <a class="btn btn-success" href="{{ route('productos.create') }}">
                        <i class="fas fa-plus"></i> Crear Nuevo Producto
                    </a>
                </div>
                <hr>
            </div>
        </div>

        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Stock</th>
                    <th>P. Venta (CLP)</th>
                    <th width="200px">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                <tr @if($producto->stock_actual <= $producto->stock_minimo) class="table-warning" @endif>
                    <td>{{ $producto->sku }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria->nombre ?? 'N/A' }}</td>
                    <td>
                        {{ $producto->stock_actual }}
                        @if($producto->stock_actual <= $producto->stock_minimo)
                            <span class="badge bg-danger">Bajo</span> @endif
                    </td>
                    <td>${{ number_format($producto->precio_venta, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('productos.destroy',$producto->id) }}" method="POST">
                            <a class="btn btn-info btn-sm" href="{{ route('productos.show',$producto->id) }}">Ver</a>
                            <a class="btn btn-primary btn-sm" href="{{ route('productos.edit',$producto->id) }}">Editar</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        </div>
</body>
</html>