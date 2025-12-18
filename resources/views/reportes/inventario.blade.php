@extends('layouts.app')
@section('title', 'Reporte de Inventario')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Reporte de Inventario</h4>
</div>

<div class="card metric-card">
    <div class="card-body">

        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Stock Actual</th>
                    <th>Stock Mínimo</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                @foreach($productos as $p)
                <tr>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->inventario->stock_actual ?? 0 }}</td>
                    <td>{{ $p->stock_minimo }}</td>
                    <td>
                        @if(($p->inventario->stock_actual ?? 0) <= $p->stock_minimo)
                            <span class="badge bg-danger">Bajo</span>
                        @else
                            <span class="badge bg-success">Normal</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $productos->links() }}

    </div>
</div>
@endsection
