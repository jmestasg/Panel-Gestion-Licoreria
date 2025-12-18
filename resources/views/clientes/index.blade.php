@extends('layouts.app')

@section('title', 'Gestión de Clientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Lista de Clientes</h4>
        <small class="text-muted">Administra los clientes registrados</small>
    </div>
    <a href="{{ route('clientes.create') }}" class="btn btn-custom-primary">
        <i class="bi bi-plus-circle me-2"></i>Nuevo Cliente
    </a>
</div>

<div class="card metric-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>DNI</th>
                        <th>Nombre Completo</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                    <tr>
                        <td><strong>{{ $cliente->dni }}</strong></td>
                        <td>{{ $cliente->nombre_completo }}</td>
                        <td>{{ $cliente->telefono ?? '-' }}</td>
                        <td>{{ $cliente->email ?? '-' }}</td>
                        <td>
                            @if($cliente->estado)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($cliente->estado)
                                <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Desactivar este cliente?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">No hay clientes registrados</p>
                            <a href="{{ route('clientes.create') }}" class="btn btn-custom-primary">
                                <i class="bi bi-plus-circle me-2"></i>Registrar Primer Cliente
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($clientes->hasPages())
        <div class="mt-3">
            {{ $clientes->links() }}
        </div>
        @endif
    </div>
</div>
@endsection