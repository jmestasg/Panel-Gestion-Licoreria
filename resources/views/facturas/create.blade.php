@extends('layouts.app')

@section('title', 'Nueva Venta')

@section('content')
<div class="mb-4">
    <h4 class="mb-0">
        <i class="bi bi-cart-plus text-primary"></i>
        Punto de Venta
    </h4>
    <small class="text-muted">Registra una nueva venta</small>
</div>

<form action="{{ route('facturas.store') }}" method="POST" id="formVenta">
    @csrf

    <div class="row">
        <!-- Panel Izquierdo: Productos -->
        <div class="col-md-7">
            <div class="card metric-card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Buscar Productos</h6>
                    <input type="text" id="buscarProducto" class="form-control mb-3" placeholder="Buscar por nombre o código...">

                    <div id="listaProductos" style="max-height: 500px; overflow-y: auto;">
                        <div class="row g-2">
                            @foreach($articulos as $articulo)
                            <div class="col-md-6 producto-item">
                                <div class="card h-100" style="cursor: pointer;" onclick="agregarProducto({{ $articulo->id }}, '{{ $articulo->nombre }}', {{ $articulo->precio_venta }}, {{ $articulo->inventario->stock_actual }})">
                                    <div class="card-body p-2">
                                        <div class="d-flex">
                                            @if($articulo->imagen)
                                            <img src="{{ asset('storage/'.$articulo->imagen) }}" alt="{{ $articulo->nombre }}"
                                                style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" class="me-2">
                                            @else
                                            <div style="width: 50px; height: 50px; background: #e9ecef; border-radius: 5px;" class="me-2 d-flex align-items-center justify-content-center">
                                                <i class="bi bi-box text-muted"></i>
                                            </div>
                                            @endif
                                            <div class="flex-grow-1">
                                                <p class="mb-0 fw-bold" style="font-size: 0.9rem;">{{ $articulo->nombre }}</p>
                                                <small class="text-muted">{{ $articulo->codigo }}</small><br>
                                                <strong class="text-primary">S/ {{ number_format($articulo->precio_venta, 2) }}</strong>
                                                <span class="badge bg-info ms-1">Stock: {{ $articulo->inventario->stock_actual }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Derecho: Carrito -->
        <div class="col-md-5">
            <div class="card metric-card">
                <div class="card-body">
                    <h6 class="mb-3">Carrito de Compras</h6>

                    <!-- Cliente -->
                    <div class="mb-3">
                        <label for="cliente_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                        <select class="form-select @error('cliente_id') is-invalid @enderror" id="cliente_id" name="cliente_id" required>
                            <option value="">Seleccione un cliente</option>
                            @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}">{{ $cliente->nombre_completo }} - {{ $cliente->dni }}</option>
                            @endforeach
                        </select>
                        @error('cliente_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Productos Seleccionados -->
                    <div id="carritoProductos" style="max-height: 300px; overflow-y: auto;" class="mb-3">
                        <p class="text-muted text-center" id="carritoVacio">No hay productos agregados</p>
                    </div>

                    <hr>

                    <!-- Resumen -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong id="subtotal">S/ 0.00</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>IGV (18%):</span>
                            <strong id="igv">S/ 0.00</strong>
                        </div>
                        <div class="mb-2">
                            <label for="descuento" class="form-label">Descuento (S/):</label>
                            <input type="number" step="0.01" class="form-control" id="descuento" name="descuento" value="0" min="0" onchange="calcularTotal()">
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="h5">TOTAL:</span>
                            <strong class="h5 text-primary" id="total">S/ 0.00</strong>
                        </div>
                    </div>

                    <!-- Método de Pago -->
                    <div class="mb-3">
                        <label for="metodo_pago" class="form-label">Método de Pago <span class="text-danger">*</span></label>
                        <select class="form-select @error('metodo_pago') is-invalid @enderror" id="metodo_pago" name="metodo_pago" required>
                            <option value="">Seleccione...</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option value="yape">Yape</option>
                            <option value="plin">Plin</option>
                        </select>
                        @error('metodo_pago')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-custom-primary btn-lg" id="btnProcesar" disabled>
                            <i class="bi bi-cart-check me-2"></i>Procesar Venta
                        </button>
                        <a href="{{ route('facturas.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    let carrito = [];

    // Buscar productos
    document.getElementById('buscarProducto').addEventListener('input', function(e) {
        const busqueda = e.target.value.toLowerCase();
        const items = document.querySelectorAll('.producto-item');

        items.forEach(item => {
            const texto = item.textContent.toLowerCase();
            if (texto.includes(busqueda)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    function agregarProducto(id, nombre, precio, stockMax) {
        const existe = carrito.find(item => item.id === id);

        if (existe) {
            if (existe.cantidad < stockMax) {
                existe.cantidad++;
            } else {
                alert('Stock máximo alcanzado');
                return;
            }
        } else {
            carrito.push({
                id: id,
                nombre: nombre,
                precio: precio,
                cantidad: 1,
                stockMax: stockMax
            });
        }

        actualizarCarrito();
    }

    function quitarProducto(id) {
        carrito = carrito.filter(item => item.id !== id);
        actualizarCarrito();
    }

    function cambiarCantidad(id, cantidad) {
        const item = carrito.find(p => p.id === id);
        if (item) {
            if (cantidad > 0 && cantidad <= item.stockMax) {
                item.cantidad = parseInt(cantidad);
                actualizarCarrito();
            }
        }
    }

    function actualizarCarrito() {
        const container = document.getElementById('carritoProductos');
        const vacio = document.getElementById('carritoVacio');

        if (carrito.length === 0) {
            container.innerHTML = '<p class="text-muted text-center" id="carritoVacio">No hay productos agregados</p>';
            document.getElementById('btnProcesar').disabled = true;
        } else {
            let html = '';
            carrito.forEach(item => {
                const subtotal = item.precio * item.cantidad;
                html += `
                <div class="card mb-2">
                    <div class="card-body p-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <strong>${item.nombre}</strong><br>
                                <small>S/ ${item.precio.toFixed(2)} c/u</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <input type="number" class="form-control form-control-sm" style="width: 60px;" 
                                       value="${item.cantidad}" min="1" max="${item.stockMax}"
                                       onchange="cambiarCantidad(${item.id}, this.value)">
                                <button type="button" class="btn btn-sm btn-danger ms-2" onclick="quitarProducto(${item.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="text-end mt-1">
                            <strong>S/ ${subtotal.toFixed(2)}</strong>
                        </div>
                        <input type="hidden" name="articulos[${item.id}][id]" value="${item.id}">
                        <input type="hidden" name="articulos[${item.id}][cantidad]" value="${item.cantidad}">
                    </div>
                </div>
            `;
            });
            container.innerHTML = html;
            document.getElementById('btnProcesar').disabled = false;
        }

        calcularTotal();
    }

    function calcularTotal() {
        let subtotal = 0;
        let igv = 0;

        carrito.forEach(item => {
            const totalItem = item.precio * item.cantidad;
            // Separar IGV (asumiendo que todos los precios incluyen IGV)
            subtotal += totalItem / 1.18;
        });

        igv = subtotal * 0.18;
        const descuento = parseFloat(document.getElementById('descuento').value) || 0;
        const total = subtotal + igv - descuento;

        document.getElementById('subtotal').textContent = 'S/ ' + subtotal.toFixed(2);
        document.getElementById('igv').textContent = 'S/ ' + igv.toFixed(2);
        document.getElementById('total').textContent = 'S/ ' + total.toFixed(2);
    }
</script>
@endpush
@endsection