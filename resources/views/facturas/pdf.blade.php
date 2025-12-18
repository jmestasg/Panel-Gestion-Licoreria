<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Factura {{ $factura->numero_factura }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .info { margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #8B2635; color: white; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totales { width: 40%; margin-left: auto; }
    </style>
</head>
<body>
    <div class="header">
        <h2>🍺 ¿QUÉ PASÓ AYER?</h2>
        <p>RUC: 20123456789<br>
        Av. Ejercito 456, Arequipa<br>
        Teléfono: (054) 123456</p>
    </div>

    <div class="info">
        <strong>FACTURA: {{ $factura->numero_factura }}</strong><br>
        <strong>Fecha:</strong> {{ $factura->fecha_emision->format('d/m/Y') }}<br>
        <strong>Cliente:</strong> {{ $factura->cliente->nombre_completo }}<br>
        <strong>DNI:</strong> {{ $factura->cliente->dni }}<br>
        <strong>Vendedor:</strong> {{ $factura->user->name }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Producto</th>
                <th class="text-center">Cant.</th>
                <th class="text-right">P. Unit.</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($factura->detalles as $detalle)
            <tr>
                <td>{{ $detalle->articulo->codigo }}</td>
                <td>{{ $detalle->articulo->nombre }}</td>
                <td class="text-center">{{ $detalle->cantidad }}</td>
                <td class="text-right">S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                <td class="text-right">S/ {{ number_format($detalle->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totales">
        <tr>
            <td>Subtotal:</td>
            <td class="text-right"><strong>S/ {{ number_format($factura->subtotal, 2) }}</strong></td>
        </tr>
        <tr>
            <td>IGV (18%):</td>
            <td class="text-right"><strong>S/ {{ number_format($factura->igv, 2) }}</strong></td>
        </tr>
        @if($factura->descuento > 0)
        <tr>
            <td>Descuento:</td>
            <td class="text-right"><strong>- S/ {{ number_format($factura->descuento, 2) }}</strong></td>
        </tr>
        @endif
        <tr style="background-color: #f0f0f0;">
            <td><strong>TOTAL:</strong></td>
            <td class="text-right"><strong>S/ {{ number_format($factura->total, 2) }}</strong></td>
        </tr>
    </table>

    <p class="text-center"><strong>Método de Pago: {{ strtoupper($factura->metodo_pago) }}</strong></p>
    <p class="text-center">¡Gracias por su compra!</p>
</body>
</html>