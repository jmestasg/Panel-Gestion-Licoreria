@extends('layouts.app')

@section('title', 'Editar Proveedor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card metric-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil text-warning"></i>
                        Editar Proveedor
                    </h5>
                    <a href="{{ route('proveedores.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>

                <form action="{{ route('proveedores.update', $proveedor) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ruc" class="form-label">RUC <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('ruc') is-invalid @enderror" 
                                   id="ruc" name="ruc" value="{{ old('ruc', $proveedor->ruc) }}" 
                                   maxlength="11" required>
                            @error('ruc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="nombre_empresa" class="form-label">Nombre Empresa <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nombre_empresa') is-invalid @enderror" 
                                   id="nombre_empresa" name="nombre_empresa" value="{{ old('nombre_empresa', $proveedor->nombre_empresa) }}" required>
                            @error('nombre_empresa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="contacto_nombre" class="form-label">Nombre Contacto <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('contacto_nombre') is-invalid @enderror" 
                                   id="contacto_nombre" name="contacto_nombre" value="{{ old('contacto_nombre', $proveedor->contacto_nombre) }}" required>
                            @error('contacto_nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                   id="telefono" name="telefono" value="{{ old('telefono', $proveedor->telefono) }}" 
                                   maxlength="15" required>
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $proveedor->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('direccion') is-invalid @enderror" 
                                  id="direccion" name="direccion" rows="2" required>{{ old('direccion', $proveedor->direccion) }}</textarea>
                        @error('direccion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-custom-primary">
                            <i class="bi bi-save me-2"></i>Actualizar Proveedor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection