@extends('layouts.app')
@section('title', 'Reporte de Ventas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Reporte de Ventas</h4>
</div>

<div class="card metric-card">
    <div class="card-body">

        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>N° Factura</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                @foreach($ventas as $v)
                <tr>
                    <td>{{ $v->fecha }}</td>
                    <td>{{ $v->numero_factura }}</td>
                    <td>{{ $v->cliente->nombre_completo }}</td>
                    <td>S/ {{ number_format($v->total, 2) }}</td>
                    <td>
                        <span class="badge bg-success">{{ ucfirst($v->estado) }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $ventas->links() }}

    </div>
</div>
@endsection
