<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ ucfirst($pago->tipo_comprobante) }} {{ $pago->numero_comprobante }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .ticket { width: 250px; margin: auto; }
        h2, p { margin: 0; padding: 0; text-align: center; }
        .totales { margin-top: 10px; font-weight: bold; }
        hr { border: 0; border-top: 1px dashed #000; margin: 6px 0; }
    </style>
</head>
<body>
    <div class="ticket">
        <h2>Concretera Huancayo</h2>
        <p>RUC: 20123456789</p>
        <p>Pasaje Miraflores, 12003 – Huancayo</p>
        <hr>
        <p><strong>{{ ucfirst($pago->tipo_comprobante) }}:</strong> {{ $pago->numero_comprobante }}</p>
        <p><strong>Fecha:</strong> {{ $pago->fecha ?? $pago->created_at->format('d/m/Y') }}</p>
        <hr>
        <p><strong>Cliente:</strong> {{ $pago->cliente->nombre }}</p>
        <p><strong>Método:</strong> {{ $pago->metodo }}</p>
        <hr>
        <p>Monto Total: S/. {{ number_format($pago->monto_total, 2) }}</p>
        <p>Abono: S/. {{ number_format($pago->abono, 2) }}</p>
        <p>Saldo: S/. {{ number_format($pago->saldo_deuda, 2) }}</p>
        <hr>
        <p class="totales">Estado: {{ ucfirst($pago->estado) }}</p>
        <hr>
        <p>¡Gracias por su pago!</p>

        {{-- 🚀 QR eliminado --}}
    </div>
</body>
</html>
