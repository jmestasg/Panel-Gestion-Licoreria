<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        h2, h3 { margin-bottom: 0; }
    </style>
</head>
<body>

    <h2>Devolución #{{ $devolucion->id }}</h2>
    <h3>Factura: {{ $devolucion->factura->numero_factura }}</h3>
    <p><strong>Cliente:</strong> {{ $devolucion->cliente->nombre_completo }}</p>
    <p><strong>Fecha:</strong> {{ $devolucion->fecha_devolucion->format('d/m/Y') }}</p>
    <p><strong>Procesado por:</strong> {{ $devolucion->user->name }}</p>
    <p><strong>Motivo:</strong> {{ $devolucion->motivo }}</p>
    <p><strong>Total Devuelto:</strong> S/ {{ number_format($devolucion->total_devuelto, 2) }}</p>

    <h3>Productos devueltos</h3>

    <table>
        <thead>
            <tr>
                <th>Artículo</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($devolucion->factura->detalles as $d)
            <tr>
                <td>{{ $d->articulo->nombre }}</td>
                <td>{{ $d->cantidad }}</td>
                <td>S/ {{ number_format($d->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
