<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { border: 1px solid #444; padding: 7px; font-size: 13px; }
        .table th { background: #eee; }
        .totales { margin-top: 15px; width: 100%; }
        .totales td { padding: 5px; font-size: 14px; }
        .qr { margin-top: 20px; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h2><strong>BOLETA DE VENTA ELECTRÓNICA</strong></h2>
        <h4>Boleta Nº {{ $factura->numero_factura }}</h4>
        <p>
            <strong>Negocio:</strong> ¿Qué Pasó Ayer?<br>
            <strong>Dirección:</strong> Calle Ficticia 123, Perú<br>
            <strong>Fecha:</strong> {{ $factura->created_at->format('d/m/Y') }}
        </p>
    </div>

    <h4><strong>DATOS DEL CLIENTE</strong></h4>
    <p>
        <strong>Cliente:</strong> {{ $factura->cliente->nombre_completo }} <br>
        <strong>DNI:</strong> {{ $factura->cliente->documento ?? '---' }} <br>
        <strong>Atendido por:</strong> {{ $factura->user->name }}
    </p>

    <h4><strong>DETALLE DE PRODUCTOS</strong></h4>

    <table class="table">
        <thead>
            <tr>
                <th>Cant.</th>
                <th>Descripción</th>
                <th>P.Unit</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($factura->detalles as $det)
            <tr>
                <td>{{ $det->cantidad }}</td>
                <td>{{ $det->articulo->nombre }}</td>
                <td>S/ {{ number_format($det->precio_unitario, 2) }}</td>
                <td>S/ {{ number_format($det->cantidad * $det->precio_unitario, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totales">
        <tr>
            <td style="text-align: right;"><strong>Subtotal:</strong></td>
            <td style="width: 120px;">S/ {{ number_format($factura->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td style="text-align: right;"><strong>IGV (18%):</strong></td>
            <td>S/ {{ number_format($factura->igv, 2) }}</td>
        </tr>
        <tr>
            <td style="text-align: right;"><strong>Total:</strong></td>
            <td><strong>S/ {{ number_format($factura->total, 2) }}</strong></td>
        </tr>
    </table>

    <div class="qr">
        <p><strong>QR generado automáticamente</strong></p>
        <img src="{{ $qrImage }}" width="150">
    </div>

</body>
</html>
