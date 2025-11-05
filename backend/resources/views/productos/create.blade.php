@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-plus-circle"></i> Nuevo Producto</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('productos.index') }}">Productos</a></li>
                    <li class="breadcrumb-item active">Nuevo</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('productos.store') }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="sku" class="form-label">Código SKU <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('sku') is-invalid @enderror" 
                                       id="sku" 
                                       name="sku" 
                                       value="{{ old('sku') }}"
                                       required>
                                @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="categoria_id" class="form-label">Categoría <span class="text-danger">*</span></label>
                                <select class="form-select @error('categoria_id') is-invalid @enderror" 
                                        id="categoria_id" 
                                        name="categoria_id" 
                                        required>
                                    <option value="">Seleccione una categoría</option>
                                    @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" 
                                            {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="nombre" class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('nombre') is-invalid @enderror" 
                                       id="nombre" 
                                       name="nombre" 
                                       value="{{ old('nombre') }}"
                                       required>
                                @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="precio_costo" class="form-label">Precio de Costo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" 
                                           class="form-control @error('precio_costo') is-invalid @enderror" 
                                           id="precio_costo" 
                                           name="precio_costo" 
                                           value="{{ old('precio_costo') }}"
                                           step="0.01"
                                           min="0"
                                           required>
                                    @error('precio_costo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="precio_venta" class="form-label">Precio de Venta <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" 
                                           class="form-control @error('precio_venta') is-invalid @enderror" 
                                           id="precio_venta" 
                                           name="precio_venta" 
                                           value="{{ old('precio_venta') }}"
                                           step="0.01"
                                           min="0"
                                           required>
                                    @error('precio_venta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted" id="margen-info"></small>
                            </div>

                            <div class="col-md-6">
                                <label for="stock_actual" class="form-label">Stock Actual <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('stock_actual') is-invalid @enderror" 
                                       id="stock_actual" 
                                       name="stock_actual" 
                                       value="{{ old('stock_actual', 0) }}"
                                       min="0"
                                       required>
                                @error('stock_actual')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="stock_minimo" class="form-label">Stock Mínimo <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('stock_minimo') is-invalid @enderror" 
                                       id="stock_minimo" 
                                       name="stock_minimo" 
                                       value="{{ old('stock_minimo', 5) }}"
                                       min="0"
                                       required>
                                @error('stock_minimo')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Cantidad mínima antes de alertar</small>
                            </div>

                            <div class="col-12">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                          id="descripcion" 
                                          name="descripcion" 
                                          rows="3">{{ old('descripcion') }}</textarea>
                                @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Guardar Producto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Calcular margen automáticamente
document.getElementById('precio_costo').addEventListener('input', calcularMargen);
document.getElementById('precio_venta').addEventListener('input', calcularMargen);

function calcularMargen() {
    const costo = parseFloat(document.getElementById('precio_costo').value) || 0;
    const venta = parseFloat(document.getElementById('precio_venta').value) || 0;
    
    if (costo > 0 && venta > 0) {
        const margen = ((venta - costo) / costo * 100).toFixed(1);
        const ganancia = venta - costo;
        document.getElementById('margen-info').innerHTML = 
            `Margen: <strong>${margen}%</strong> | Ganancia: <strong>$${ganancia.toFixed(0)}</strong>`;
    } else {
        document.getElementById('margen-info').innerHTML = '';
    }
}
</script>
@endpush
@endsection