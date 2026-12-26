<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carnet Corporativo · {{ $card['fullname'] }}</title>
    @include('theme.backoffice.pages.user.partials.carnet-card-styles')
</head>
<body>
    <table class="pdf-doc-head">
        <tr>
            <td>
                <div class="pdf-doc-title">CARNET CORPORATIVO OFICIAL · {{ $card['config']['company_name'] }}</div>
                <div class="pdf-doc-sub">{{ $card['config']['nit'] }} · {{ $card['config']['company_address'] }} · Generado el {{ date('d/m/Y H:i') }}</div>
            </td>
            <td style="text-align:right;">
                <div class="pdf-doc-sub" style="font-weight:bold;color:#14532d;">Formato vertical 64 × 102 mm</div>
                <div class="pdf-doc-sub">Imprimir al 100 % (sin ajustar escala) y recortar por la línea punteada</div>
            </td>
        </tr>
    </table>

    @include('theme.backoffice.pages.user.partials.carnet-pair-pdf', ['card' => $card, 'showCaption' => true])

    <div style="margin-top:6mm;padding:3.5mm 4.5mm;border:0.35mm solid #bbf7d0;background:#f0fdf4;border-radius:2.5mm;font-size:7pt;color:#14532d;line-height:1.45;">
        <strong>Verificación digital QR:</strong> Al escanear el código QR del anverso se valida en tiempo real el estado activo de <strong>{{ $card['fullname'] }}</strong> en
        <span style="text-decoration:underline;">{{ $card['verify_url'] }}</span>.
        &nbsp;|&nbsp; <strong>Código de barras (Code 128):</strong> {{ $card['barcode_value'] }}.
    </div>
</body>
</html>
