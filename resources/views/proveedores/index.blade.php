@extends('layouts.app')

@section('title', 'Gestión de Proveedores')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Lista de Proveedores</h4>
        <small class="text-muted">Administra los proveedores registrados</small>
    </div>
    <a href="{{ route('proveedores.create') }}" class="btn btn-custom-primary">
        <i class="bi bi-plus-circle me-2"></i>Nuevo Proveedor
    </a>
</div>

<div class="card metric-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>RUC</th>
                        <th>Empresa</th>
                        <th>Contacto</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proveedores as $proveedor)
                    <tr>
                        <td><strong>{{ $proveedor->ruc }}</strong></td>
                        <td>{{ $proveedor->nombre_empresa }}</td>
                        <td>{{ $proveedor->contacto_nombre }}</td>
                        <td>{{ $proveedor->telefono }}</td>
                        <td>{{ $proveedor->email ?? '-' }}</td>
                        <td>
                            @if($proveedor->estado)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($proveedor->estado)
                                <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Desactivar este proveedor?')">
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
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">No hay proveedores registrados</p>
                            <a href="{{ route('proveedores.create') }}" class="btn btn-custom-primary">
                                <i class="bi bi-plus-circle me-2"></i>Registrar Primer Proveedor
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($proveedores->hasPages())
        <div class="mt-3">
            {{ $proveedores->links() }}
        </div>
        @endif
    </div>
</div>
@endsection