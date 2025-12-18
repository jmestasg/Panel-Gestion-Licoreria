@extends('layouts.app')

@section('title', 'Gestión de Categorías')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Lista de Categorías</h4>
        <small class="text-muted">Administra las categorías de productos</small>
    </div>
    <a href="{{ route('categorias.create') }}" class="btn btn-custom-primary">
        <i class="bi bi-plus-circle me-2"></i>Nueva Categoría
    </a>
</div>

<div class="card metric-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Icono</th>
                        <th>Artículos</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categorias as $categoria)
                    <tr>
                        <td><strong>{{ $categoria->nombre }}</strong></td>
                        <td>{{ $categoria->descripcion ?? '-' }}</td>
                        <td>
                            @if($categoria->icono)
                                <i class="{{ $categoria->icono }}" style="font-size: 1.5rem;"></i>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $categoria->articulos_count }} productos</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta categoría?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">No hay categorías registradas</p>
                            <a href="{{ route('categorias.create') }}" class="btn btn-custom-primary">
                                <i class="bi bi-plus-circle me-2"></i>Registrar Primera Categoría
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categorias->hasPages())
        <div class="mt-3">
            {{ $categorias->links() }}
        </div>
        @endif
    </div>
</div>
@endsection