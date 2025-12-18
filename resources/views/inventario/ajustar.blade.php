@extends('layouts.app')

@section('title', 'Ajustar Inventario')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card metric-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-slash-minus text-primary"></i>
                        Ajustar Inventario
                    </h5>
                    <a href="{{ route('inventario.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>

                <!-- Información del Producto -->
                <div class="alert alert-info">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Producto:</strong> {{ $articulo->nombre }}<br>
                            <strong>Código:</strong> {{ $articulo->codigo }}
                        </div>
                        <div class="col-md-6">
                            <strong>Stock Actual:</strong> 
                            <span class="badge bg-primary" style="font-size: 1.2rem;">
                                {{ $articulo->inventario->stock_actual ?? 0 }}
                            </span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('inventario.guardarAjuste', $articulo) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="tipo_movimiento" class="form-label">Tipo de Movimiento <span class="text-danger">*</span></label>
                        <select class="form-select @error('tipo_movimiento') is-invalid @enderror" 
                                id="tipo_movimiento" name="tipo_movimiento" required>
                            <option value="">Seleccione...</option>
                            <option value="entrada" {{ old('tipo_movimiento') == 'entrada' ? 'selected' : '' }}>
                                Entrada (Aumentar Stock)
                            </option>
                            <option value="salida" {{ old('tipo_movimiento') == 'salida' ? 'selected' : '' }}>
                                Salida (Disminuir Stock)
                            </option>
                            <option value="ajuste" {{ old('tipo_movimiento') == 'ajuste' ? 'selected' : '' }}>
                                Ajuste (Corrección)
                            </option>
                        </select>
                        @error('tipo_movimiento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('cantidad') is-invalid @enderror" 
                               id="cantidad" name="cantidad" value="{{ old('cantidad') }}" 
                               min="1" required>
                        @error('cantidad')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                  id="observaciones" name="observaciones" rows="3" 
                                  placeholder="Motivo del ajuste...">{{ old('observaciones') }}</textarea>
                        @error('observaciones')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-custom-primary">
                            <i class="bi bi-save me-2"></i>Guardar Ajuste
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
