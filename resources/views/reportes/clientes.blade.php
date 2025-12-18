@extends('layouts.app')
@section('title', 'Reporte de Clientes')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Reporte de Clientes</h4>
</div>

<div class="card metric-card">
    <div class="card-body">

        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Facturas Emitidas</th>
                </tr>
            </thead>

            <tbody>
                @foreach($clientes as $c)
                <tr>
                    <td>{{ $c->nombre_completo }}</td>
                    <td>{{ $c->correo }}</td>
                    <td>{{ $c->telefono }}</td>
                    <td>{{ $c->facturas_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $clientes->links() }}

    </div>
</div>
@endsection
