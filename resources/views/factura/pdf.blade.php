<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #{{ $venta->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; font-size: 12px; }
        .titulo { text-align: center; color: #16a34a; margin-bottom: 10px; }
        .caja { border: 1px solid #333; padding: 12px; margin-bottom: 15px; }
        .caja p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #16a34a; color: white; }
        .total { text-align: right; font-size: 18px; margin-top: 15px; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; }
    </style>
</head>
<body>

<h1 class="titulo">FACTURA DE VENTA</h1>
<h2 style="text-align:center;color:#333;margin-bottom:15px;">Sistema de Facturación — Supermercado</h2>

<div class="caja">
    <p><strong>Nro. Factura:</strong> {{ str_pad($venta->id, 6, '0', STR_PAD_LEFT) }}</p>
    <p><strong>Fecha y hora:</strong> {{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y H:i:s') }}</p>
    <p><strong>Cliente:</strong> {{ $venta->cliente_nombre }}</p>
    <p><strong>CI / NIT:</strong> {{ $venta->cliente_ci }}</p>
    <p><strong>Método de pago:</strong> {{ $venta->metodo_pago }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>Código</th>
            <th>Producto</th>
            <th>Cant.</th>
            <th>Precio unit.</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($detalles as $d)
        <tr>
            <td>{{ $d->codigo }}</td>
            <td>{{ $d->nombre }}</td>
            <td>{{ $d->cantidad }}</td>
            <td>Bs {{ number_format($d->precio, 2) }}</td>
            <td>Bs {{ number_format($d->subtotal, 2) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Sin detalle de productos</td>
        </tr>
        @endforelse
    </tbody>
</table>

<p class="total">TOTAL A PAGAR: Bs {{ number_format($venta->total, 2) }}</p>

<div class="footer">
    Documento generado electrónicamente — {{ now()->format('d/m/Y H:i') }}<br>
    Gracias por su compra.
</div>

</body>
</html>
