@extends('layouts.app')

@section('title', 'Control de Inventario')

@section('content')

<!-- ENCABEZADO AL ESTILO FACTURAS PERO SIN BOTÓN -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Control de Inventario</h4>
        <small class="text-muted">Gestiona el stock de tus productos</small>
    </div>

    <!-- Si en tu documento había un botón aquí, lo pongo. Si no, NO lo agrego. -->
    {{-- SIN BOTÓN porque tu documento NO define uno para inventario --}}
</div>


<!-- TABLA DE INVENTARIO -->
<div class="card metric-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Stock Actual</th>
                        <th>Stock Mínimo</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($articulos as $articulo)
                    <tr>

                        <td><strong>{{ $articulo->codigo }}</strong></td>
                        <td>{{ $articulo->nombre }}</td>

                        <td>
                            @if($articulo->categoria->icono)
                                <i class="{{ $articulo->categoria->icono }}"></i>
                            @endif
                            {{ $articulo->categoria->nombre }}
                        </td>

                        <td>
                            @if($articulo->inventario)
                                <strong style="font-size:1.1rem;">
                                    {{ $articulo->inventario->stock_actual }}
                                </strong>
                            @else
                                <span class="badge bg-secondary">0</span>
                            @endif
                        </td>

                        <td>{{ $articulo->stock_minimo }}</td>

                        <td>
                            @if($articulo->inventario && $articulo->inventario->stock_actual <= $articulo->stock_minimo)
                                <span class="badge bg-danger">
                                    <i class="bi bi-exclamation-triangle"></i> Stock Bajo
                                </span>
                            @else
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Normal
                                </span>
                            @endif
                        </td>

                        <!-- BOTONES POR ARTÍCULO -->
                        <td class="text-center">
                            <div class="btn-group">

                                <a href="{{ route('inventario.ajustar', $articulo) }}"
                                   class="btn btn-sm btn-primary"
                                   title="Ajustar Stock">
                                    <i class="bi bi-plus-slash-minus"></i>
                                </a>

                                <a href="{{ route('inventario.movimientos', $articulo) }}"
                                   class="btn btn-sm btn-info"
                                   title="Ver Movimientos">
                                    <i class="bi bi-clock-history"></i>
                                </a>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size:3rem;"></i>
                            <p class="mt-2">No hay artículos registrados</p>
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
