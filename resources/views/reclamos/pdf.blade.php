<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hoja de Reclamación {{ str_pad($reclamo->id, 9, '0', STR_PAD_LEFT) }}-{{ date('Y') }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 0.8cm; line-height: 1.4; }
        table { width: 100%; border-collapse: collapse; border: 2px solid black; }
        td { border: 1px solid black; padding: 8px; vertical-align: top; }
        .header { background-color: #d9d9d9; font-weight: bold; text-align: center; font-size: 12px; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .small { font-size: 9px; }
        h2, h3 { margin: 8px 0; text-align: center; font-weight: bold; }
        .checkbox { width: 18px; height: 18px; border: 2px solid black; display: inline-block; margin: 0 10px; vertical-align: middle; }
        .checked { background: black; }
        .firma-container { height: 120px; text-align: center; padding-top: 10px; }
        .firma-img { max-width: 350px; max-height: 90px; object-fit: contain; }
    </style>
</head>
<body>

    <h2>LIBRO DE RECLAMACIONES</h2>
    <h3>HOJA DE RECLAMACIÓN</h3>
    <h3>N° {{ str_pad($reclamo->id, 9, '0', STR_PAD_LEFT) }}-{{ date('Y') }}</h3>

    <table>
        <tr>
            <td class="header" colspan="5">
                CONCRETERA HUANCAYO S.A.C. / RUC: 20123456789
            </td>
        </tr>
        <tr>
            <td class="header" colspan="5">
                Jr. Huancavelica 123, Huancayo - Junín / CÓDIGO DE IDENTIFICACIÓN: CH2025
            </td>
        </tr>

        <tr>
            <td class="header" colspan="5">1. IDENTIFICACIÓN DEL CONSUMIDOR RECLAMANTE</td>
        </tr>
        <tr>
            <td>NOMBRE:</td>
            <td colspan="4"><strong>{{ $reclamo->nombre }}</strong></td>
        </tr>
        <tr>
            <td>DOMICILIO:</td>
            <td colspan="4">{{ $reclamo->domicilio }}</td>
        </tr>
        <tr>
            <td>DNI / CE:</td>
            <td>{{ $reclamo->dni }}</td>
            <td>TELÉFONO:</td>
            <td colspan="2">{{ $reclamo->telefono }}</td>
        </tr>
        <tr>
            <td>E-MAIL:</td>
            <td colspan="4">{{ $reclamo->email }}</td>
        </tr>

        <tr>
            <td class="header" colspan="5">2. IDENTIFICACIÓN DEL BIEN CONTRATADO</td>
        </tr>
        <tr>
            <td>PRODUCTO</td>
            <td>
                <span class="checkbox {{ $reclamo->tipo_bien == 'producto' ? 'checked' : '' }}"></span>
            </td>
            <td colspan="2"></td>
            <td>SERVICIO <span class="checkbox {{ $reclamo->tipo_bien == 'servicio' ? 'checked' : '' }}"></span></td>
        </tr>
        <tr>
            <td colspan="5">
                DESCRIPCIÓN: Servicio de concreto / atención al cliente
            </td>
        </tr>

        <tr>
            <td class="header" colspan="5">3. DETALLE DE LA RECLAMACIÓN Y PEDIDO DEL CONSUMIDOR</td>
        </tr>
        <tr>
            <td colspan="3">
                RECLAMO <span class="checkbox {{ $reclamo->tipo_reclamo == 'reclamo' ? 'checked' : '' }}"></span>
            </td>
            <td colspan="2">
                QUEJA <span class="checkbox {{ $reclamo->tipo_reclamo == 'queja' ? 'checked' : '' }}"></span>
            </td>
        </tr>
        <tr>
            <td colspan="5" style="height: 200px;">
                <strong>DETALLE:</strong><br><br>
                {{ nl2br(e($reclamo->mensaje)) }}
            </td>
        </tr>
        <tr>
            <td colspan="5" class="firma-container">
                @if($reclamo->firma)
                    <img src="{{ $reclamo->firma }}" class="firma-img" alt="Firma del consumidor">
                @endif
                <div style="margin-top: 10px;">
                    ________________________________________<br>
                    <strong>FIRMA DEL CONSUMIDOR</strong>
                </div>
            </td>
        </tr>
    </table>

    <div style="margin-top: 30px; font-size: 11px; text-align: right;">
        <strong>Fecha del reclamo:</strong> {{ $reclamo->created_at->format('d \d\e F \d\e Y') }}
    </div>

</body>
</html>