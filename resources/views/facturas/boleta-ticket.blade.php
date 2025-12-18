<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: auto;
            padding: 8px;
            text-align: center;
        }
        .linea { border-bottom: 1px dashed #000; margin: 6px 0; }
        .titulo { font-size: 16px; font-weight: bold; }
        table { width: 100%; font-size: 12px; }
        td { vertical-align: top; }
        .totales td { padding-top: 5px; font-weight: bold; }
    </style>
</head>

<body>

    <p class="titulo">LICORERÍA QUÉ PASÓ AYER?</p>
    <p>Av. Principal 123 - Arequipa<br>RUC 10345678901</p>

    <div class="linea"></div>

    <p><strong>BOLETA N°:</strong> {{ $factura->numero_factura }}</p>
    <p><strong>Fecha:</strong> {{ $factura->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Cliente:</strong> {{ $factura->cliente->nombre_completo }}</p>

    <div class="linea"></div>

    <table>
        @foreach ($factura->detalles as $item)
        <tr>
            <td>{{ $item->cantidad }} x {{ $item->articulo->nombre }}</td>
            <td style="text-align:right">S/ {{ number_format($item->total, 2) }}</td>
        </tr>
        @endforeach
    </table>

    <div class="linea"></div>

    <!-- TOTALES COMPLETOS -->
    <table class="totales">
        <tr>
            <td style="text-align:right;">SUBTOTAL:</td>
            <td style="text-align:right;">S/ {{ number_format($factura->subtotal, 2) }}</td>
        </tr>

        <tr>
            <td style="text-align:right;">IGV (18%):</td>
            <td style="text-align:right;">S/ {{ number_format($factura->igv, 2) }}</td>
        </tr>

        @if($factura->descuento > 0)
        <tr>
            <td style="text-align:right;">DESCUENTO:</td>
            <td style="text-align:right;">- S/ {{ number_format($factura->descuento, 2) }}</td>
        </tr>
        @endif

        <tr>
            <td style="text-align:right;">TOTAL:</td>
            <td style="text-align:right;">S/ {{ number_format($factura->total, 2) }}</td>
        </tr>
    </table>

    <div class="linea"></div>

    <p>¡Gracias por su compra!</p>
    <p>¡Vuelva pronto!</p>

</body>
</html>
