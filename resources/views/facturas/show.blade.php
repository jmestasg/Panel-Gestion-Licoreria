@extends('layouts.app')

@section('title', 'Detalle de Factura')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card metric-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Detalle de Factura</h5>
                    <div>
                        <a href="{{ route('facturas.boleta.a4', $factura) }}" class="btn btn-danger btn-sm me-2">
                            <i class="bi bi-file-earmark-pdf"></i> Boleta A4
                        </a>
                        <a href="{{ route('facturas.boleta.ticket', $factura) }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-receipt"></i> Ticket 80mm
                        </a>

                    </div>
                </div>

                <!-- Encabezado -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h3 class="text-primary">🍺 ¿Qué Pasó Ayer?</h3>
                        <p class="mb-0"><strong>RUC:</strong> 20123456789</p>
                        <p class="mb-0">Av. Ejercito 456, Arequipa</p>
                        <p class="mb-0">Teléfono: (054) 123456</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h4>{{ $factura->numero_factura }}</h4>
                        <p class="mb-0"><strong>Fecha:</strong> {{ $factura->fecha_emision->format('d/m/Y') }}</p>
                        <p class="mb-0"><strong>Vendedor:</strong> {{ $factura->user->name }}</p>
                        <span class="badge {{ $factura->estado == 'pagada' ? 'bg-success' : 'bg-danger' }}">
                            {{ strtoupper($factura->estado) }}
                        </span>
                    </div>
                </div>

                <hr>

                <!-- Datos del Cliente -->
                <div class="mb-4">
                    <h6 class="text-muted">DATOS DEL CLIENTE</h6>
                    <p class="mb-0"><strong>Nombre:</strong> {{ $factura->cliente->nombre_completo }}</p>
                    <p class="mb-0"><strong>DNI:</strong> {{ $factura->cliente->dni }}</p>
                    <p class="mb-0"><strong>Dirección:</strong> {{ $factura->cliente->direccion ?? '-' }}</p>
                </div>

                <!-- Productos -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">P. Unitario</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-end">IGV</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($factura->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->articulo->codigo }}</td>
                                <td>{{ $detalle->articulo->nombre }}</td>
                                <td class="text-center">{{ $detalle->cantidad }}</td>
                                <td class="text-end">S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                                <td class="text-end">S/ {{ number_format($detalle->subtotal, 2) }}</td>
                                <td class="text-end">S/ {{ number_format($detalle->igv, 2) }}</td>
                                <td class="text-end"><strong>S/ {{ number_format($detalle->total, 2) }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totales -->
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Método de Pago:</strong> 
                            <span class="badge bg-primary">{{ strtoupper($factura->metodo_pago) }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td class="text-end">Subtotal:</td>
                                <td class="text-end"><strong>S/ {{ number_format($factura->subtotal, 2) }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-end">IGV (18%):</td>
                                <td class="text-end"><strong>S/ {{ number_format($factura->igv, 2) }}</strong></td>
                            </tr>
                            @if($factura->descuento > 0)
                            <tr>
                                <td class="text-en">Descuento:</td>
<td class="text-end text-danger"><strong>- S/ {{ number_format($factura->descuento, 2) }}</strong></td>
</tr>
@endif
<tr class="table-active">
<td class="text-end"><h5>TOTAL:</h5></td>
<td class="text-end"><h5 class="text-primary">S/ {{ number_format($factura->total, 2) }}</h5></td>
</tr>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
@endsection