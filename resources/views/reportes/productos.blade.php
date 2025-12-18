@extends('layouts.app')
@section('title', 'Reporte de Productos Más Vendidos')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Productos Más Vendidos</h4>
</div>

<div class="card metric-card">
    <div class="card-body">

        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Total Vendido</th>
                </tr>
            </thead>

            <tbody>
                @foreach($productos as $p)
                <tr>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->categoria->nombre }}</td>
                    <td>{{ $p->total_vendido ?? 0 }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $productos->links() }}

    </div>
</div>
@endsection
