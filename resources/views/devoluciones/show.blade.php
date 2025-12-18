@extends('layouts.app')
@section('title', 'Detalle de Devolución')

@section('content')
<div class="card metric-card">
    <div class="card-body">

        <h4 class="mb-3">
            <i class="bi bi-receipt-cutoff text-danger"></i>
            Detalle de Devolución #{{ $devolucion->id }}
        </h4>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Factura:</strong><br>
                {{ $devolucion->factura->numero_factura }}
            </div>
            <div class="col-md-4">
                <strong>Cliente:</strong><br>
                {{ $devolucion->cliente->nombre_completo }}
            </div>
            <div class="col-md-4">
                <strong>Procesado por:</strong><br>
                {{ $devolucion->user->name }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Fecha:</strong><br>
                {{ $devolucion->fecha_devolucion->format('d/m/Y') }}
            </div>
            <div class="col-md-4">
                <strong>Total Devuelto:</strong><br>
                S/ {{ number_format($devolucion->total_devuelto, 2) }}
            </div>
            <div class="col-md-4">
                <strong>Estado:</strong><br>
                <span class="badge bg-success">{{ ucfirst($devolucion->estado) }}</span>
            </div>
        </div>

        <hr>

        <h5><i class="bi bi-box-seam"></i> Productos Devueltos</h5>

        <table class="table table-hover mt-3">
            <thead>
                <tr>
                    <th>Artículo</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($devolucion->factura->detalles as $item)
                <tr>
                    <td>{{ $item->articulo->nombre }}</td>
                    <td>{{ $item->cantidad }}</td>
                    <td>S/ {{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('devoluciones.index') }}" class="btn btn-secondary mt-3">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
        <a href="{{ route('devoluciones.pdf', $devolucion->id) }}"
            class="btn btn-secondary">
            <i class="bi bi-file-earmark-pdf"></i> Imprimir PDF
        </a>

    </div>
</div>
@endsection