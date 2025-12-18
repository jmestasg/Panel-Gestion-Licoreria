@extends('layouts.app')

@section('title', 'Editar Artículo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card metric-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil text-warning"></i>
                        Editar Artículo
                    </h5>
                    <a href="{{ route('articulos.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>

                @if($articulo->imagen)
                <div class="text-center mb-3">
                    <img src="{{ asset('storage/'.$articulo->imagen) }}" alt="{{ $articulo->nombre }}" 
                         style="max-width: 200px; border-radius: 10px;">
                </div>
                @endif

                <form action="{{ route('articulos.update', $articulo) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="codigo" class="form-label">Código <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('codigo') is-invalid @enderror" 
                                   id="codigo" name="codigo" value="{{ old('codigo', $articulo->codigo) }}" required>
                            @error('codigo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" name="nombre" value="{{ old('nombre', $articulo->nombre) }}" required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="categoria_id" class="form-label">Categoría <span class="text-danger">*</span></label>
                            <select class="form-select @error('categoria_id') is-invalid @enderror" 
                                    id="categoria_id" name="categoria_id" required>
                                <option value="">Seleccione una categoría</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" 
                                            {{ old('categoria_id', $articulo->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categoria_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="proveedor_id" class="form-label">Proveedor <span class="text-danger">*</span></label>
                            <select class="form-select @error('proveedor_id') is-invalid @enderror" 
                                    id="proveedor_id" name="proveedor_id" required>
                                <option value="">Seleccione un proveedor</option>
                                @foreach($proveedores as $proveedor)
                                    <option value="{{ $proveedor->id }}" 
                                            {{ old('proveedor_id', $articulo->proveedor_id) == $proveedor->id ? 'selected' : '' }}>
                                        {{ $proveedor->nombre_empresa }}
                                    </option>
                                @endforeach
                            </select>
                            @error('proveedor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  id="descripcion" name="descripcion" rows="2">{{ old('descripcion', $articulo->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="precio_compra" class="form-label">Precio Compra (S/) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control @error('precio_compra') is-invalid @enderror" 
                                   id="precio_compra" name="precio_compra" value="{{ old('precio_compra', $articulo->precio_compra) }}" required>
                            @error('precio_compra')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="precio_venta" class="form-label">Precio Venta (S/) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control @error('precio_venta') is-invalid @enderror" 
                                   id="precio_venta" name="precio_venta" value="{{ old('precio_venta', $articulo->precio_venta) }}" required>
                            @error('precio_venta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="stock_minimo" class="form-label">Stock Mínimo <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stock_minimo') is-invalid @enderror" 
                                   id="stock_minimo" name="stock_minimo" value="{{ old('stock_minimo', $articulo->stock_minimo) }}" required>
                            @error('stock_minimo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tiene_igv" class="form-label">¿Incluye IGV? <span class="text-danger">*</span></label>
                            <select class="form-select @error('tiene_igv') is-invalid @enderror" 
                                    id="tiene_igv" name="tiene_igv" required>
                                <option value="1" {{ old('tiene_igv', $articulo->tiene_igv) == 1 ? 'selected' : '' }}>Sí (18%)</option>
                                <option value="0" {{ old('tiene_igv', $articulo->tiene_igv) == 0 ? 'selected' : '' }}>No</option>
                            </select>
                            @error('tiene_igv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="imagen" class="form-label">Cambiar Imagen</label>
                            <input type="file" class="form-control @error('imagen') is-invalid @enderror" 
                                   id="imagen" name="imagen" accept="image/*">
                            <small class="text-muted">Deja vacío si no deseas cambiar la imagen</small>
                            @error('imagen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-custom-primary">
                            <i class="bi bi-save me-2"></i>Actualizar Artículo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection