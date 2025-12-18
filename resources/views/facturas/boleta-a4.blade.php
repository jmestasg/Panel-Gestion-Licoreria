<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            margin: 40px;
        }

        .titulo {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
        }

        .subtitulo {
            text-align: center;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .linea {
            border-bottom: 1px solid #000;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        th,
        td {
            border-bottom: 1px solid #ccc;
            padding: 6px;
            font-size: 13px;
        }

        th {
            background: #f0f0f0;
            font-weight: bold;
        }

        .totales td {
            border: none;
            font-size: 14px;
            padding: 4px;
        }

        .right {
            text-align: right;
        }
    </style>
</head>

<body>

    <!-- ENCABEZADO -->
    <p class="titulo">LICORERÍA ¿QUÉ PASÓ AYER?</p>
    <p class="subtitulo">Av. Principal 123 - Lima — RUC: 12345678901</p>

    <div class="linea"></div>

    <h3 style="text-align:center; margin:5px 0;">BOLETA DE VENTA</h3>

    <p><strong>N°:</strong> {{ $factura->numero_factura }}</p>
    <p><strong>Fecha:</strong> {{ $factura->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Cliente:</strong> {{ $factura->cliente->nombre_completo }}</p>

    <div class="linea"></div>

    <!-- DETALLE DE PRODUCTOS -->
    <table>
        <thead>
            <tr>
                <th>Cant.</th>
                <th>Descripción</th>
                <th class="right">P. Unit.</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($factura->detalles as $item)
                <tr>
                    <td>{{ $item->cantidad }}</td>
                    <td>{{ $item->articulo->nombre }}</td>
                    <td class="right">S/ {{ number_format($item->precio_unitario, 2) }}</td>
                    <td class="right">S/ {{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    <!-- TOTALES -->
    <table class="totales">
        <tr>
            <td class="right"><strong>Subtotal:</strong></td>
            <td class="right">S/ {{ number_format($factura->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td class="right"><strong>IGV:</strong></td>
            <td class="right">S/ {{ number_format($factura->igv, 2) }}</td>
        </tr>
        @if($factura->descuento > 0)
            <tr>
                <td class="right"><strong>Descuento:</strong></td>
                <td class="right">S/ {{ number_format($factura->descuento, 2) }}</td>
            </tr>
        @endif
        <tr>
            <td class="right" style="font-size:18px;"><strong>TOTAL:</strong></td>
            <td class="right" style="font-size:18px;"><strong>S/ {{ number_format($factura->total, 2) }}</strong></td>
        </tr>
    </table>

    <div class="linea"></div>

    <p style="text-align:center; margin-top:20px;">Gracias por su compra</p>

</body>

</html>
