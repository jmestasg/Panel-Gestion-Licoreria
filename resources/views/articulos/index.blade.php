@extends('layouts.app')

@section('title', 'Gestión de Artículos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Lista de Artículos</h4>
        <small class="text-muted">Administra el catálogo de productos</small>
    </div>
    <a href="{{ route('articulos.create') }}" class="btn btn-custom-primary">
        <i class="bi bi-plus-circle me-2"></i>Nuevo Artículo
    </a>
</div>

<div class="card metric-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Imagen</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio Venta</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articulos as $articulo)
                    <tr>
                        <td>
                            @if($articulo->imagen)
                                <img src="{{ asset('storage/'.$articulo->imagen) }}" alt="{{ $articulo->nombre }}" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                            @else
                                <div style="width: 50px; height: 50px; background: #e9ecef; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td><strong>{{ $articulo->codigo }}</strong></td>
                        <td>{{ $articulo->nombre }}</td>
                        <td>
                            @if($articulo->categoria->icono)
                                <i class="{{ $articulo->categoria->icono }}"></i>
                            @endif
                            {{ $articulo->categoria->nombre }}
                        </td>
                        <td><strong>S/ {{ number_format($articulo->precio_venta, 2) }}</strong></td>
                        <td>
                            @if($articulo->inventario)
                                @if($articulo->inventario->stock_actual <= $articulo->stock_minimo)
                                    <span class="badge bg-danger">{{ $articulo->inventario->stock_actual }}</span>
                                @else
                                    <span class="badge bg-success">{{ $articulo->inventario->stock_actual }}</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">0</span>
                            @endif
                        </td>
                        <td>
                            @if($articulo->estado)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($articulo->estado)
                                <form action="{{ route('articulos.destroy', $articulo) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Desactivar este artículo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">No hay artículos registrados</p>
                            <a href="{{ route('articulos.create') }}" class="btn btn-custom-primary">
                                <i class="bi bi-plus-circle me-2"></i>Registrar Primer Artículo
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articulos->hasPages())
        <div class="mt-3">
            {{ $articulos->links() }}
        </div>
        @endif
    </div>
</div>
@endsection