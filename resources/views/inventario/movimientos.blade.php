@extends('layouts.app')

@section('title', 'Historial de Movimientos')

@section('content')
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0">Historial de Movimientos</h4>
            <small class="text-muted">{{ $articulo->nombre }} ({{ $articulo->codigo }})</small>
        </div>
        <a href="{{ route('inventario.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="card metric-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Stock Anterior</th>
                        <th>Stock Nuevo</th>
                        <th>Usuario</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $movimiento)
                    <tr>
                        <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($movimiento->tipo_movimiento == 'entrada')
                                <span class="badge bg-success">Entrada</span>
                            @elseif($movimiento->tipo_movimiento == 'salida')
                                <span class="badge bg-danger">Salida</span>
                            @elseif($movimiento->tipo_movimiento == 'ajuste')
                                <span class="badge bg-warning">Ajuste</span>
                            @else
                                <span class="badge bg-info">Devolución</span>
                            @endif
                        </td>
                        <td><strong>{{ $movimiento->cantidad }}</strong></td>
                        <td>{{ $movimiento->stock_anterior }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $movimiento->stock_nuevo }}</span>
                        </td>
                        <td>{{ $movimiento->user->name }}</td>
                        <td>{{ $movimiento->observaciones ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">No hay movimientos registrados</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movimientos->hasPages())
        <div class="mt-3">
            {{ $movimientos->links() }}
        </div>
        @endif
    </div>
</div>
@endsection