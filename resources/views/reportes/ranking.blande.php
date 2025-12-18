@extends('layouts.app')
@section('title', 'Ranking de Ventas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Ranking de Ventas por Día</h4>
</div>

<div class="card metric-card">
    <div class="card-body">

        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Ventas Realizadas</th>
                    <th>Ingresos</th>
                </tr>
            </thead>

            <tbody>
                @foreach($ranking as $r)
                <tr>
                    <td>{{ $r->dia }}</td>
                    <td>{{ $r->ventas_realizadas }}</td>
                    <td>S/ {{ number_format($r->ingresos, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $ranking->links() }}

    </div>
</div>
@endsection
