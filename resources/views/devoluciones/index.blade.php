@extends('layouts.app')
@section('title', 'Devoluciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Gestión de Devoluciones</h4>
    <a href="{{ route('devoluciones.create') }}" class="btn btn-custom-primary">
        <i class="bi bi-plus-circle"></i> Nueva Devolución
    </a>
</div>

<div class="card metric-card">
    <div class="card-body">

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Factura</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total Devuelto</th>
                    <th>Procesado por</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                @foreach($devoluciones as $dev)
                <tr>
                    <td>{{ $dev->id }}</td>
                    <td>{{ $dev->factura->numero_factura }}</td>
                    <td>{{ $dev->cliente->nombre_completo }}</td>
                    <td>{{ $dev->fecha_devolucion->format('d/m/Y') }}</td>
                    <td>S/ {{ number_format($dev->total_devuelto, 2) }}</td>
                    <td>{{ $dev->user->name }}</td>
                    <td>
                        <span class="badge bg-success">Procesada</span>
                    </td>
                    <td>
                        <a href="{{ route('devoluciones.pdf', $dev->id) }}"
                            class="btn btn-sm btn-secondary"
                            title="Imprimir PDF">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $devoluciones->links() }}

    </div>
</div>
@endsection