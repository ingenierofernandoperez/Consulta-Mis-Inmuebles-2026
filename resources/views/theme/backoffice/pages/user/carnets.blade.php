<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carnets Corporativos · Consulta Mis Inmuebles S.A.S.</title>
    @include('theme.backoffice.pages.user.partials.carnet-card-styles')
</head>
<body>
    @foreach($cards->chunk(2) as $pageIndex => $pageCards)
        <table class="pdf-doc-head">
            <tr>
                <td>
                    <div class="pdf-doc-title">CARNETS CORPORATIVOS · {{ $config['company_name'] }}</div>
                    <div class="pdf-doc-sub">{{ $config['nit'] }} · {{ $config['company_address'] }} · Emisión: {{ date('d/m/Y H:i') }}</div>
                </td>
                <td style="text-align:right;">
                    <div class="pdf-doc-sub" style="font-weight:bold;color:#14532d;">Total lote: {{ $cards->count() }} carnets · Hoja {{ $pageIndex + 1 }}</div>
                    <div class="pdf-doc-sub">Imprimir al 100 % · Recortar por línea punteada</div>
                </td>
            </tr>
        </table>

        @foreach($pageCards as $card)
            @include('theme.backoffice.pages.user.partials.carnet-pair-pdf', ['card' => $card, 'showCaption' => true])
        @endforeach

        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html>
