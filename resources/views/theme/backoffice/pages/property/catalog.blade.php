@php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=31536000");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$agentFullname = optional($property->agent)->fullname ?? 'Sin Asignar';
$cityName = optional($property->city)->city_name ?? '-';
$stateName = optional($property->state)->state_name ?? '-';
$countryName = optional($property->country)->country_name ?? '-';
$categoryName = optional($property->category)->name ?? '-';
$statusName = optional($property->status)->name ?? '-';
$zoneName = optional($property->zone)->name ?? '-';
$stratumName = optional($property->stratum)->name ?? '-';
$conditionName = optional($property->condition)->name ?? '-';
$areaSymbol = optional($property->type_area)->symbol ?? 'm²';
$photosList = $property->photoList();
$catalogWatermarkUri = \App\Support\ImageUploadHelper::toDomPdfDataUri(public_path('templates/Formato_Legal_Vertical_Marca_Agua.jpg'), 1400, 78);
$catalogMainUri = !empty($property->main_photo)
    ? \App\Support\ImageUploadHelper::toDomPdfDataUri(public_path('properties/photos/'.$property->code.'/main/'.$property->main_photo), 600, 82)
    : null;
$catalogQrUri = !empty($property->qrcode)
    ? \App\Support\ImageUploadHelper::toDomPdfDataUri(public_path('properties/codes/qrcodes/'.$property->qrcode), 300, 90)
    : null;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inmueble {{ $property->code }} - {{ ucfirst($agentFullname) }}</title>
    <style>
        html, body {
            font-family: "ArialNarrow", Arial, sans-serif !important;
        }
        .title1 { font-size: 16px; }
        .info1 { font-size: 11px; }
        .price1 { font-size: 20px; color: green; }
        .paging { page-break-before: always; }
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid black;
        }
        th {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        td {
            border: 1px solid white;
            padding: 8px;
            text-align: center;
        }
        .thead {
            background-color: green !important;
            color: white !important;
            font-weight: bold;
        }
    </style>
</head>
<body style="@if($catalogWatermarkUri) background-image:url('{{ $catalogWatermarkUri }}');background-size:21.6cm 35.6cm; background-repeat:no-repeat;background-position:top -30px !important;@endif background-color:#fff;">
    <header>
        <div class="info1" style="position:absolute; margin-top:10px; margin-left:500px;"><a href="https://consultamisinmuebles.com" target="_blank" style="color:black;">www.consultamisinmuebles.com</a></div>
        <div class="info1" style="position:absolute; margin-top:30px; margin-left:500px;"><a href="mailto:info@consultamisinmuebles.com" target="_blank" style="color:black;">info@consultamisinmuebles.com</a></div>
        <div class="info1" style="position:absolute; margin-top:50px; margin-left:500px;">Cra 3 #8-39 Edificio El Escorial Oficina T-6</div>
        <div class="info1" style="position:absolute; margin-top:70px; margin-left:500px;">Ibagué - Colombia / <a href="tel:573203052255" style="color:black;">+57 3203052255</a></div>
    </header>
    <main>
        <div class="title1" style="position:absolute; margin-top:115px; margin-left:225px;"><strong>Información Principal del Inmueble</strong></div>
        @if ($catalogMainUri)
            <div style="position:absolute; margin-top:170px;"><img src="{{ $catalogMainUri }}" style="width:140px !important; height:140px !important; border: 1px solid black;" /></div>
        @endif
        <div class="info1" style="position:absolute; margin-top:170px; margin-left:150px;"><strong>Ciudad del Inmueble:</strong> {{ $cityName }}</div>
        <div class="info1" style="position:absolute; margin-top:190px; margin-left:150px;"><strong>Departamento del Inmueble:</strong> {{ $stateName }}</div>
        <div class="info1" style="position:absolute; margin-top:120px; margin-left:620px;">
            @if ($catalogQrUri)
                <img src="{{ $catalogQrUri }}" style="width:60px !important; height:60px !important; text-align: center !important;" />
            @endif
        </div>
        @php
            $pdfHasSale = $property->isSaleOperation() && is_numeric($property->sale_price) && (float) $property->sale_price > 0;
            $pdfHasRent = $property->isRentalOperation() && is_numeric($property->rental_price) && (float) $property->rental_price > 0;
        @endphp
        <div class="price1" style="position:absolute; margin-top:185px; margin-left:525px; text-align:right; width:205px;">
            @if($pdfHasSale && $pdfHasRent)
                <div style="font-size:14px; line-height:1.25;"><strong>Venta: ${{ $property->money_sale_price() }}</strong></div>
                <div style="font-size:14px; line-height:1.25;"><strong>Arriendo: ${{ $property->money_rental_price() }}/mes</strong></div>
            @elseif($pdfHasRent)
                <strong>${{ $property->money_rental_price() }}/mes</strong>
            @elseif($pdfHasSale)
                <strong>${{ $property->money_sale_price() }}</strong>
            @else
                <strong>{{ (!empty($property->rental_price) ? '$'.$property->money_rental_price() : '$'.$property->money_sale_price()) }}</strong>
            @endif
        </div>
        <div class="info1" style="position:absolute; margin-top:210px; margin-left:150px;"><strong>País del Inmueble:</strong> {{ $countryName }}</div>
        <div class="info1" style="position:absolute; margin-top:230px; margin-left:150px;"><strong>Código del Inmueble:</strong> {{ $property->code }}</div>
        <div class="info1" style="position:absolute; margin-top:250px; margin-left:150px;"><strong>Agente del Inmueble:</strong> {{ $agentFullname }}</div>
        <div class="info1" style="position:absolute; margin-top:270px; margin-left:150px;"><strong>Fecha de la Publicación:</strong> {{ ucfirst($property->createdData()) }}</div>
        <div class="info1" style="position:absolute; margin-top:290px; margin-left:150px;"><strong>Título de la Publicación:</strong> {{ $property->title }}</div>

        <div class="card">
            <div class="card-body">
                <div class="row" style="position:absolute; margin-top:320px; text-align:justify; width:100%;">
                    <label class="backGroundGreen title1" style="position:absolute; margin-top:10px; margin-left:270px;"><strong>Características&nbsp;del&nbsp;Inmueble</strong></label>
                    <span class="info1" style="position:absolute; margin-top:50px; margin-left:10px;">
                        <table border="1" style="border-color: black; width:100% !important;">
                            <thead>
                                <tr class="thead">
                                    <td>Código</td>
                                    <td>Categoría</td>
                                    <td>Estado</td>
                                    <td>Alcobas</td>
                                    <td>Baños</td>
                                    <td>Garajes</td>
                                    <td>Piso(s)</td>
                                    <td>Área Terreno</td>
                                    <td>Área Construcción</td>
                                    <td>Área Total</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $property->code }}</td>
                                    <td>{{ $categoryName }}</td>
                                    <td>{{ $statusName }}</td>
                                    <td>{{ $property->bedrooms ?? 0 }}</td>
                                    <td>{{ $property->bathrooms ?? 0 }}</td>
                                    <td>{{ $property->garages ?? 0 }}</td>
                                    <td>{{ $property->floors ?? 0 }}</td>
                                    <td>{{ is_numeric($property->area) ? number_format((float)$property->area, 0, ',', '.').' '.$areaSymbol : '-' }}</td>
                                    <td>{{ is_numeric($property->built_area) ? number_format((float)$property->built_area, 0, ',', '.').' '.$areaSymbol : '-' }}</td>
                                    <td>{{ is_numeric($property->total_area) ? number_format((float)$property->total_area, 0, ',', '.').' '.$areaSymbol : '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <hr />
                        <table>
                            <thead>
                                <tr class="thead">
                                    <td>Zona</td>
                                    <td>Estrato</td>
                                    <td>Condición</td>
                                    <td>Construido</td>
                                    <td>Antigüedad</td>
                                    <td>Negociable</td>
                                    <td>Amoblado</td>
                                    <td>Exclusivo</td>
                                    <td>Destacado</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $zoneName }}</td>
                                    <td>{{ $stratumName }}</td>
                                    <td>{{ $conditionName }}</td>
                                    @php $rawAntiquityPdf = $property->getAttributes()['antiquity'] ?? null; @endphp
                                    <td>{{ !empty($rawAntiquityPdf) ? 'Año ' . $rawAntiquityPdf : '-' }}</td>
                                    <td>{{ $property->antiquity() }}</td>
                                    <td>{{ $property->negotiable ?? 'No' }}</td>
                                    <td>{{ $property->furnished ?? 'No' }}</td>
                                    <td>{{ $property->exclusive ?? 'No' }}</td>
                                    <td>{{ $property->featured ?? 'No' }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <hr />
                        <table>
                            <thead>
                                <tr class="thead">
                                    <td>Ubicación</td>
                                    <td>Mapa</td>
                                    <td>Latitud</td>
                                    <td>Longitud</td>
                                    <td>Dirección</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $cityName.', '.$stateName.' - '.$countryName }}</td>
                                    <td>
                                        @if(!empty($property->map_link))
                                            <a href="{{ $property->map_link }}" target="_blank">Google Map</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $property->latitude ?: '-' }}</td>
                                    <td>{{ $property->longitude ?: '-' }}</td>
                                    <td>{{ $property->address ?: '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </span>
                    <div class="row">
                        <label class="backGroundGreen title1" style="position:absolute; margin-top:290px; margin-left:270px;"><strong>Descripción&nbsp;del&nbsp;Inmueble</strong></label>
                        <span class="info1" style="position:absolute; margin-top:320px; margin-left:10px;">{!! $property->description !!}</span>
                    </div>
                </div>
            </div>
            <div class="paging"></div>
            <div class="row">
                @php
                    $validPhotos = [];
                    foreach ($photosList as $p) {
                        $uri = \App\Support\ImageUploadHelper::toDomPdfDataUri(public_path('properties/photos/' . $property->code . '/others/' . $p), 700, 78);
                        if ($uri) $validPhotos[] = $uri;
                    }
                @endphp
                @if (!empty($validPhotos))
                    <div style="position:relative; margin-top:90px; margin-left:3px;">
                        <label class="backGroundGreen title1" style="position:absolute; margin-top:1px; margin-left:270px;">
                            <strong>Fotos del Inmueble</strong>
                        </label>
                        <table style="width:100%; border-collapse: collapse; position:absolute; margin-top:50px; margin-left:3px;">
                            <tr>
                            @foreach ($validPhotos as $index => $photoDataUri)
                                <td style="padding: 5px; text-align: center;">
                                    <img src="{{ $photoDataUri }}" alt="{{ $property->code }}"
                                        style="width:170px !important; height:150px !important; border: 1px solid black;" />
                                </td>
                                @if (($index + 1) % 4 == 0)
                                    </tr><tr>
                                @endif
                                @if (($index + 1) % 20 == 0 && ($index + 1) < count($validPhotos))
                                    </tr>
                                    </table>
                                    <div style="page-break-after: always;"></div>
                                    <label class="backGroundGreen title1" style="position:absolute; margin-top:80px; margin-left:270px;">
                                        <strong>Fotos del Inmueble</strong>
                                    </label>
                                    <table style="width:100%; border-collapse: collapse; position:absolute; margin-top:140px; margin-left:3px;">
                                    <tr>
                                @endif
                            @endforeach
                            </tr>
                        </table>
                    </div>
                @else
                    <div style="position:absolute; margin-top:120px; margin-left:170px;">
                        <strong style="text-align:center !important; color:red;">
                            No se adjuntaron fotos del inmueble.
                        </strong>
                    </div>
                    <hr />
                @endif
            </div>
        </div>
    </main>
    <footer>
        <script type="text/php">
            if (isset($pdf)) {
                $font = $fontMetrics->get_font("arialnarrow", "R");
                $pdf->page_text(270, 755, "Página {PAGE_NUM} de {PAGE_COUNT}", $font, 8, array(0,0,0));
            }
        </script>
    </footer>
</body>
</html>
