@php
    header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=31536000');
    header('Cache-Control: post-check=0, pre-check=0', false);
    header('Pragma: no-cache');
@endphp
<!DOCTYPE html>
<html>

<head>
    <title>Inmueble de {{ ucfirst($property->agent->fullname) }}</title>
    <style>
        html {
            font-family: "Arial", "sans-serif" !important;
        }

        body {
            font-family: "Arial", "sans-serif" !important;
        }

        .title1 {
            font-size: 16px;
        }

        .info1 {
            font-size: 11px;
        }

        .price1 {
            font-size: 20px;
            color: green;
        }

        .paging {
            page-break-before: always;
        }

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
            padding: 8px;
            text-align: center;
        }

        .thead {
            background-color: green !important;
            color: white !important;
            font-weight: bold;
        }

        .lista-ul ul {
            list-style-type: none !important;
        }

        .lista-chulo li {
            content: "✔&#x2714; ";
            color: #6EB04F !important;
            font-weight: bold !important;
        }
    </style>
</head>

<body
    style="background-image:url('{{ public_path('templates/Formato_Legal_Vertical_Marca_Agua.jpg') }}');background-size:21.6cm 35.6cm; background-repeat:no-repeat;background-position:top -30px !important;background-color:#fff;">
    <header>
        <div class="info1" style="position:absolute; margin-top:10px; margin-left:500px;"><a
                href="https://consultamisinmuebles.com" target="_blank" rel="follow"
                style="color:black;">www.consultamisinmuebles.com</a></div>
        <div class="info1" style="position:absolute; margin-top:30px; margin-left:500px;"><a
                href="mailto:info@consultamisinmuebles.com" target="_blank" rel="follow"
                style="color:black;">info@consultamisinmuebles.com</a></div>
        <div class="info1" style="position:absolute; margin-top:50px; margin-left:500px;">Cra 3 #8-39 Edificio El
            Escorial Oficina T-6</div>
        <div class="info1" style="position:absolute; margin-top:70px; margin-left:500px;">Ibagué - Colombia / <a
                href="tel:573203052255" target="_blank" rel="follow" style="color:black;">+57 3203052255</a></div>
    </header>
    <main>
        <div class="title1" style="position:absolute; margin-top:115px; margin-left:225px;"><strong>Información
                Prinicipal del Inmueble</strong></div>

        @php
            $mainPhotoPath = public_path('properties/photos/' . $property->code . '/main/' . $property->main_photo);
            $mainPhotoBase64 = '';
            if (file_exists($mainPhotoPath) && !is_dir($mainPhotoPath)) {
                $type = pathinfo($mainPhotoPath, PATHINFO_EXTENSION);
                $data = file_get_contents($mainPhotoPath);
                $mainPhotoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
        @endphp

        @if ($property->main_photo != null && $mainPhotoBase64 != '')
            <div style="position:absolute; margin-top:170px;">
                <img src="{{ $mainPhotoBase64 }}"
                    style="width:140px !important; height:140px !important; border: 1px solid black;" />
            </div>
        @endif

        <div class="info1" style="position:absolute; margin-top:170px; margin-left:150px;"><strong>Ciudad del
                Inmueble:</strong> {{ $property->city->city_name }}</div>
        <div class="info1" style="position:absolute; margin-top:190px; margin-left:150px;"><strong>Departamento del
                Inmueble:</strong> {{ $property->state->state_name }}</div>

        <div class="info1" style="position:absolute; margin-top:120px; margin-left:620px;">
            @php
                $qrBase64 = '';
                $errorMsg = '';
                try {
                    $propertyUrl = url('detalle-de-inmueble', $property->slug);
                    $qrImage = \QrCode::size(200)->format('png')->margin(1)->generate($propertyUrl);
                    $qrBase64 = 'data:image/png;base64,' . base64_encode($qrImage);
                } catch (\Exception $e) {
                    $errorMsg = $e->getMessage();
                }
            @endphp

            @if ($qrBase64 != '')
                <img src="{{ $qrBase64 }}"
                    style="width:60px !important; height:60px !important; text-align: center !important;" />
            @else
                <strong style="text-align:left !important; font-size:10px;" class="data-forced">Error QR: {{ $errorMsg }}</strong>
            @endif
        </div>


        @php
            $pdfIsDual = method_exists($property, 'isDualOperation') && $property->isDualOperation();
            $pdfHasSale = is_numeric($property->sale_price) && (float) $property->sale_price > 0;
            $pdfHasRental = is_numeric($property->rental_price) && (float) $property->rental_price > 0;
        @endphp
        <div class="price1" style="position:absolute; margin-top:{{ ($pdfIsDual && $pdfHasSale && $pdfHasRental) ? '176px' : '190px' }}; margin-left:555px; text-align:right;">
            @if($pdfIsDual && $pdfHasSale && $pdfHasRental)
                <div style="font-size:13px; line-height:1.25;"><strong>Venta: ${{ $property->money_sale_price() }}</strong></div>
                <div style="font-size:13px; line-height:1.25;"><strong>Arriendo: ${{ $property->money_rental_price() }}/mes</strong></div>
            @elseif($pdfHasRental && (method_exists($property, 'isRentalOperation') ? $property->isRentalOperation() : true))
                <strong>${{ $property->money_rental_price() }}/mes</strong>
            @elseif($pdfHasSale)
                <strong>${{ $property->money_sale_price() }}</strong>
            @else
                <strong>Consultar</strong>
            @endif
        </div>
        <div class="info1" style="position:absolute; margin-top:210px; margin-left:150px;"><strong>País del
                Inmueble:</strong> {{ $property->country->country_name }}</div>
        <div class="info1" style="position:absolute; margin-top:230px; margin-left:150px;"><strong>Código del
                Inmueble:</strong> {{ $property->code }}</div>
        <div class="info1" style="position:absolute; margin-top:250px; margin-left:150px;"><strong>Agente del
                Inmueble:</strong> {{ $property->agent->fullname }}</div>
        <div class="info1" style="position:absolute; margin-top:270px; margin-left:150px;"><strong>Fecha de la
                Publicación:</strong> {{ ucfirst($property->createdData()) }}</div>
        <div class="info1" style="position:absolute; margin-top:290px; margin-left:150px;"><strong>Título de la
                Publicación:</strong> {{ $property->title }}</div>

        <div class="card">
            <div class="card-body">
                <div class="row" style="position:absolute; margin-top:50px; text-align:justify; width:100%;">
                    <label class="backGroundGreen title1"
                        style="position:absolute; margin-top:290px; margin-left:270px;"><strong>Descripción&nbsp;del&nbsp;Inmueble</strong></label>
                    <span class="info1"
                        style="position:absolute; margin-top:320px; margin-left:10px;">{!! str_replace(['?', '??', ''], '-', $property->description) !!}</span>
                </div>
                <div class="paging"></div>
                <div class="row" style="position:absolute; margin-top:70px; text-align:justify; width:100%;">
                    <label class="backGroundGreen title1"
                        style="position:absolute; margin-top:10px; margin-left:270px;"><strong>Características&nbsp;del&nbsp;Inmueble</strong></label>
                    <span class="info1" style="position:absolute; margin-top:50px; margin-left:10px;">
                        <table>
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
                                    <td>{{ $property->category->name }}</td>
                                    <td>{{ $property->status->name }}</td>
                                    <td>{{ $property->bedrooms }}</td>
                                    <td>{{ $property->bathrooms }}</td>
                                    <td>{{ $property->garages }}</td>
                                    <td>{{ $property->floors }}</td>
                                    <td>{{ number_format($property->area, 0, ',', '.') . ' ' . $property->type_area->symbol }}
                                    </td>
                                    <td>{{ number_format($property->built_area, 0, ',', '.') . ' ' . $property->type_area->symbol }}
                                    </td>
                                    <td>{{ number_format($property->total_area, 0, ',', '.') . ' ' . $property->type_area->symbol }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <br />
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
                                    <td>{{ $property->zone->name }}</td>
                                    <td>{{ $property->stratum->name }}</td>
                                    <td>{{ $property->condition->name }}</td>
                                    @php $rawAntiquityFrontPdf = $property->getAttributes()['antiquity'] ?? null; @endphp
                                    <td>{{ !empty($rawAntiquityFrontPdf) ? ('Año ' . $rawAntiquityFrontPdf) : '-' }}</td>
                                    <td>{{ $property->antiquity() }}</td>
                                    <td>{{ $property->negotiable }}</td>
                                    <td>{{ $property->furnished }}</td>
                                    <td>{{ $property->exclusive }}</td>
                                    <td>{{ $property->featured }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <br />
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
                                    <td>{{ $property->city->city_name . ', ' . $property->state->state_name . ' - ' . $property->country->country_name }}
                                    </td>
                                    <td><a href="{{ $property->map_link }}" target="_blank" rel="follow">Google
                                            Map</a></td>
                                    <td>{{ $property->latitude }}</td>
                                    <td>{{ $property->longitude }}</td>
                                    <td>{{ $property->address }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div style="margin-top:20px; text-align:justify; width:100%;">
                            {{-- ===== Internas ===== --}}
                            @if (is_array($property->internal_attributes) && count($property->internal_attributes) > 0)
                                <h3 class="ArialNarrow" style="color:black;">Internas</h3>
                                @php
                                    $internalItems = [];
                                    foreach ($internal_attributes as $attr) {
                                        if (in_array($attr->id, $property->internal_attributes)) {
                                            $internalItems[] = $attr->name;
                                        }
                                    }
                                    $internalChunks = array_chunk($internalItems, max(1, (int) ceil(count($internalItems) / 4)));
                                @endphp
                                <table width="100%" cellspacing="0" cellpadding="0"
                                    style="margin-top: -5px; margin-bottom: 5px; border:none;">
                                    <tr valign="top">
                                        @foreach ($internalChunks as $chunk)
                                            <td width="25%" style="border:none;">
                                                <ul
                                                    style="list-style-type: disc; margin-top: -8px; padding-left: 10px;">
                                                    @foreach ($chunk as $name)
                                                        <li style="text-align: left; color:green;"><span
                                                                style="color:black;">{{ $name }}</span></li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                        @endforeach
                                    </tr>
                                </table>
                            @else
                                <p>No se seleccionaron características internas.</p>
                            @endif

                            {{-- ===== Externas ===== --}}
                            @if (is_array($property->external_attributes) && count($property->external_attributes) > 0)
                                <h3 style="color:black;">Externas</h3>
                                @php
                                    $externalItems = [];
                                    foreach ($external_attributes as $attr) {
                                        if (in_array($attr->id, $property->external_attributes)) {
                                            $externalItems[] = $attr->name;
                                        }
                                    }
                                    $externalChunks = array_chunk($externalItems, max(1, (int) ceil(count($externalItems) / 4)));
                                @endphp
                                <table width="100%" cellspacing="0" cellpadding="0"
                                    style="margin-top: -5px; margin-bottom: 5px; border:none;">
                                    <tr valign="top">
                                        @foreach ($externalChunks as $chunk)
                                            <td width="25%" style="border:none;">
                                                <ul
                                                    style="list-style-type: disc; margin-top: -8px; padding-left: 10px;">
                                                    @foreach ($chunk as $name)
                                                        <li style="text-align: left; color:green;"><span
                                                                style="color:black;">{{ $name }}</span></li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                        @endforeach
                                    </tr>
                                </table>
                            @else
                                <p>No se seleccionaron características externas.</p>
                            @endif

                            {{-- ===== Sector ===== --}}
                            @if (is_array($property->industry_attributes) && count($property->industry_attributes) > 0)
                                <h3 style="color:black;">Sector</h3>
                                @php
                                    $industryItems = [];
                                    foreach ($industry_attributes as $attr) {
                                        if (in_array($attr->id, $property->industry_attributes)) {
                                            $industryItems[] = $attr->name;
                                        }
                                    }
                                    $industryChunks = array_chunk($industryItems, max(1, (int) ceil(count($industryItems) / 4)));
                                @endphp
                                <table width="100%" cellspacing="0" cellpadding="0"
                                    style="margin-top: -5px; margin-bottom: 5px; border:none;">
                                    <tr valign="top">
                                        @foreach ($industryChunks as $chunk)
                                            <td width="25%" style="border:none;">
                                                <ul
                                                    style="list-style-type: disc; margin-top: -8px; padding-left: 10px;">
                                                    @foreach ($chunk as $name)
                                                        <li style="text-align: left; color:green;"><span
                                                                style="color:black;">{{ $name }}</span></li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                        @endforeach
                                    </tr>
                                </table>
                            @else
                                <p>No se seleccionaron características del sector.</p>
                            @endif

                            {{-- ===== Entidades ===== --}}
                            @if (is_array($property->entities) && count($property->entities) > 0)
                                <h3 style="color:black;">Entidades</h3>
                                @php
                                    $entityItems = [];
                                    foreach ($entities as $entity) {
                                        if (in_array($entity->id, $property->entities)) {
                                            $entityItems[] = $entity->name;
                                        }
                                    }
                                    $entityChunks = array_chunk($entityItems, max(1, (int) ceil(count($entityItems) / 4)));
                                @endphp
                                <table width="100%" cellspacing="0" cellpadding="0"
                                    style="margin-top: -5px; margin-bottom: 5px; border:none;">
                                    <tr valign="top">
                                        @foreach ($entityChunks as $chunk)
                                            <td width="25%" style="border:none;">
                                                <ul
                                                    style="list-style-type: disc; margin-top: -8px; padding-left: 10px;">
                                                    @foreach ($chunk as $name)
                                                        <li style="text-align: left; color:green;"><span
                                                                style="color:black;">{{ $name }}</span></li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                        @endforeach
                                    </tr>
                                </table>
                            @else
                                <p>No se seleccionaron entidades cercanas.</p>
                            @endif
                        </div>
                    </span>
                </div>
            </div>

            <div class="paging"></div>

            <div class="row">
                @php
                    // Validamos si Laravel ya lo convirtió a array automáticamente
                    $rawPhotos = is_array($property->photos) ? $property->photos : json_decode($property->photos, true);
                    $renderedCount = 0;
                @endphp

                @if (!empty($rawPhotos) && is_array($rawPhotos))
                    <div style="position:relative; margin-top:90px; margin-left:3px;">
                        <label class="backGroundGreen title1"
                            style="position:absolute; margin-top:1px; margin-left:270px;">
                            <strong>Fotos del Inmueble</strong>
                        </label>

                        <table
                            style="width:100%; border-collapse: collapse; position:absolute; margin-top:50px; margin-left:3px; border:none;">
                            <tr>
                                @foreach ($rawPhotos as $photoName)
                                    @php
                                        // Limpieza: quitamos ? y ?? y convertimos a -
                                        $cleanName = str_replace(['?', '??'], '-', $photoName);
                                        $fullPath = public_path(
                                            'properties/photos/' . $property->code . '/others/' . $cleanName,
                                        );
                                        $photoBase64 = '';

                                        // Convertir a base64 para evitar errores en el PDF
                                        if (file_exists($fullPath) && !is_dir($fullPath)) {
                                            $type = pathinfo($fullPath, PATHINFO_EXTENSION);
                                            $data = file_get_contents($fullPath);
                                            $photoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                                        }
                                    @endphp

                                    @if ($photoBase64 != '')
                                        <td style="padding: 5px; text-align: center; border:none;">
                                            <img src="{{ $photoBase64 }}" alt="{{ $property->code }}"
                                                style="width:170px !important; height:150px !important; border: 1px solid black;" />
                                        </td>

                                        @php $renderedCount++; @endphp

                                        {{-- Cierre y nueva fila cada 4 imágenes reales renderizadas --}}
                                        @if ($renderedCount % 4 == 0)
                            </tr>
                            <tr>
                @endif

                {{-- Salto de página cada 16 imágenes (si hay más por procesar) --}}
                @if ($renderedCount % 16 == 0 && $loop->iteration != count($rawPhotos))
                    </tr>
                    </table>

                    <div style="page-break-after: always;"></div>

                    <label class="backGroundGreen title1"
                        style="position:absolute; margin-top:80px; margin-left:270px;">
                        <strong>Fotos del Inmueble</strong>
                    </label>

                    <table
                        style="width:100%; border-collapse: collapse; position:absolute; margin-top:140px; margin-left:3px; border:none;">
                        <tr>
                @endif
                @endif
                @endforeach
                </tr>
                </table>
            </div>
        @else
            <p style="text-align:center; color:red; margin-top:90px;">No hay fotos adicionales disponibles o no se han
                adjuntado correctamente.</p>
            @endif
        </div>
        <div class="paging"></div>
        <div style="text-align:justify; width:100%; padding-top: 80px !important;">
            <h3 class="ArialNarrow" style="color:black; margin-bottom: 15px;">Inventario del Inmueble (Muebles, Enseres y Electrodomésticos)</h3>
            <div class="info1" style="margin-left:10px; line-height: 1.5; text-align: left;">
                @php
                    // Limpiamos atributos (style, class, lang) que inserta Word y rompen dompdf
                    $cleanInventory = preg_replace('/<([a-zA-Z][a-zA-Z0-9]*)\b[^>]*>/', '<$1>', $property->inventory);

                    // Separamos el texto por cierres de bloque y saltos de línea sin perderlos
                    $parts = preg_split('/(<\/p>|<br>|<br\/>|<br \/>|<\/li>)/i', $cleanInventory, -1, PREG_SPLIT_DELIM_CAPTURE);
                    $linesCount = 0;
                    $paginatedInventory = '';

                    foreach ($parts as $part) {
                        $paginatedInventory .= $part;

                        // Si es un salto o cierre de bloque, suma 1 renglón
                        if (preg_match('/(<\/p>|<br>|<br\/>|<br \/>|<\/li>)/i', $part)) {
                            $linesCount += 1;
                        } else {
                            // Calculamos renglones aproximados basados en la longitud del texto (aprox 90 letras por línea)
                            $textLen = strlen(trim(strip_tags($part)));
                            if ($textLen > 0) {
                                $linesCount += ceil($textLen / 90);
                            }
                        }

                        // Si llegamos a los 55 renglones, inyectamos el salto de página y el espacio para el logo
                        if ($linesCount >= 55) {
                            $paginatedInventory .= '<div class="paging"></div><div style="height: 100px; width: 100%; display: block; clear: both;"></div>';
                            $linesCount = 0; // Reiniciar contador para la siguiente página
                        }
                    }
                @endphp
                {!! $paginatedInventory !!}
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
