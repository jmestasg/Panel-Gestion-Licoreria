@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <!-- Métrica: Total Clientes -->
    <div class="col-md-3">
        <div class="card metric-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Clientes</p>
                        <h3 class="mb-0">{{ $totalClientes }}</h3>
                    </div>
                    <div class="metric-icon bg-primary-custom text-white">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Métrica: Total Artículos -->
    <div class="col-md-3">
        <div class="card metric-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Artículos</p>
                        <h3 class="mb-0">{{ $totalArticulos }}</h3>
                    </div>
                    <div class="metric-icon bg-info-custom text-white">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Métrica: Ventas Hoy -->
    <div class="col-md-3">
        <div class="card metric-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Ventas Hoy</p>
                        <h3 class="mb-0">S/ {{ number_format($ventasHoy, 2) }}</h3>
                    </div>
                    <div class="metric-icon bg-success-custom text-white">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Métrica: Ventas del Mes -->
    <div class="col-md-3">
        <div class="card metric-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Ventas del Mes</p>
                        <h3 class="mb-0">S/ {{ number_format($ventasMes, 2) }}</h3>
                    </div>
                    <div class="metric-icon bg-warning-custom text-white">
                        <i class="bi bi-graph-up"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Gráfico de Ventas -->
    <div class="col-md-8">
        <div class="card metric-card">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-bar-chart text-primary"></i>
                    Ventas de los Últimos 7 Días
                </h5>
                @if($ventasSemana->count() > 0)
                    <canvas id="ventasChart" height="80"></canvas>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-graph-up" style="font-size: 3rem;"></i>
                        <p class="mt-3">No hay ventas registradas aún</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Productos Más Vendidos -->
    <div class="col-md-4">
        <div class="card metric-card">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-trophy text-warning"></i>
                    Más Vendidos (30 días)
                </h5>
                <div class="list-group list-group-flush">
                    @forelse($masVendidos as $producto)
                    <div class="list-group-item border-0 px-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0 fw-bold">{{ $producto->nombre }}</p>
                                <small class="text-muted">{{ $producto->total_vendido }} unidades</small>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ $producto->total_vendido }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                        <p class="mt-2">No hay datos disponibles</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Productos con Stock Bajo -->
    <div class="col-12">
        <div class="card metric-card">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-exclamation-triangle text-danger"></i>
                    Productos con Stock Bajo
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Stock Actual</th>
                                <th>Stock Mínimo</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockBajo as $articulo)
                            <tr>
                                <td><strong>{{ $articulo->codigo }}</strong></td>
                                <td>{{ $articulo->nombre }}</td>
                                <td>{{ $articulo->categoria->nombre ?? 'Sin categoría' }}</td>
                                <td>
                                    <span class="badge badge-stock-bajo">
                                        {{ $articulo->inventario->stock_actual ?? 0 }}
                                    </span>
                                </td>
                                <td>{{ $articulo->stock_minimo }}</td>
                                <td>
                                    <span class="badge bg-danger">
                                        <i class="bi bi-exclamation-circle"></i> Crítico
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                                    <p class="mt-2">No hay productos registrados aún</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if($ventasSemana->count() > 0)
@push('scripts')
<script>
    // Gráfico de Ventas
    const ctx = document.getElementById('ventasChart').getContext('2d');
    const ventasData = @json($ventasSemana);
    
    const labels = ventasData.map(v => {
        const fecha = new Date(v.fecha);
        return fecha.toLocaleDateString('es-PE', { weekday: 'short', day: 'numeric' });
    });
    
    const data = ventasData.map(v => parseFloat(v.total));

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Ventas (S/)',
                data: data,
                borderColor: '#8B2635',
                backgroundColor: 'rgba(139, 38, 53, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#8B2635',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'S/ ' + value.toFixed(2);
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endif
@endsection