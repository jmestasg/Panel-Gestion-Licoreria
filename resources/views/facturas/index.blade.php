@extends('layouts.app')
@section('title', 'Facturas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Facturas</h4>
        <small class="text-muted">Historial de ventas realizadas</small>
    </div>
    <a href="{{ route('facturas.create') }}" class="btn btn-custom-primary">
        <i class="bi bi-plus-circle me-2"></i>Nueva Venta
    </a>
</div>

<div class="card metric-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>N° Factura</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Método Pago</th>
                        <th>Estado</th>
                        <th>Vendedor</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($facturas as $factura)
                    <tr>
                        <td><strong>{{ $factura->numero_factura }}</strong></td>
                        <td>{{ $factura->fecha_emision->format('d/m/Y') }}</td>
                        <td>{{ $factura->cliente->nombre_completo }}</td>
                        <td><strong>S/ {{ number_format($factura->total, 2) }}</strong></td>
                        <td>
                            @if($factura->metodo_pago == 'efectivo')
                                <span class="badge bg-success">Efectivo</span>
                            @elseif($factura->metodo_pago == 'tarjeta')
                                <span class="badge bg-primary">Tarjeta</span>
                            @elseif($factura->metodo_pago == 'yape')
                                <span class="badge bg-info">Yape</span>
                            @else
                                <span class="badge bg-warning">Plin</span>
                            @endif
                        </td>
                        <td>
                            @if($factura->estado == 'pagada')
                                <span class="badge bg-success">Pagada</span>
                            @else
                                <span class="badge bg-danger">Anulada</span>
                            @endif
                        </td>
                        <td>{{ $factura->user->name }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('facturas.show', $factura) }}" class="btn btn-sm btn-info" title="Ver Detalle">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('facturas.pdf', $factura) }}" class="btn btn-sm btn-danger" title="Descargar PDF">
                                    <i class="bi bi-file-pdf"></i>
                                </a>
                                @if($factura->estado == 'pagada')
                                <form action="{{ route('facturas.anular', $factura) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('¿Anular esta factura? Se devolverá el stock.')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-warning" title="Anular">
                                        <i class="bi bi-x-circle"></i>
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
                            <p class="mt-2">No hay facturas registradas</p>
                            <a href="{{ route('facturas.create') }}" class="btn btn-custom-primary">
                                <i class="bi bi-plus-circle me-2"></i>Realizar Primera Venta
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($facturas->hasPages())
        <div class="mt-3">
            {{ $facturas->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
