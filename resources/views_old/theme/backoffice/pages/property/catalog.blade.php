@php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=31536000");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
@endphp
<!DOCTYPE html>
<html>
<head>
    <title>Inmueble de {{ ucfirst($property->agent->fullname) }}</title>
    <style>
        html {
            font-family: "ArialNarrow", Arial, sans-serif !important;
        }
        body {
            font-family: "ArialNarrow", Arial, sans-serif !important;
        }
        .title1 {
            font-size: 16px;
        }
        .info1 {
            font-size: 11px;
        }
        .price1 {
            font-size: 20px;
            color:green;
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
<body style="background-image:url('https://consultamisinmuebles.com/templates/Formato_Legal_Vertical_Marca_Agua.jpg');background-size:21.6cm 35.6cm; background-repeat:no-repeat;background-position:top -30px !important;background-color:#fff;">
    <header>
        <div class="info1" style="position:absolute; margin-top:10px; margin-left:500px;"><a href="https://consultamisinmuebles.com" target="_blank" rel="follow" style="color:black;">www.consultamisinmuebles.com</a></div>
        <div class="info1" style="position:absolute; margin-top:30px; margin-left:500px;"><a href="mailto:consultamisinmuebles.com" target="_blank" rel="follow" style="color:black;">info@consultamisinmuebles.com</a></div>
        <div class="info1" style="position:absolute; margin-top:50px; margin-left:500px;">Cra 3 #8-39 Edificio El Escorial Oficina T-6</div>
        <div class="info1" style="position:absolute; margin-top:70px; margin-left:500px;">Ibagué - Colombia / <a href="tel:573203052255" target="_blank" rel="follow" style="color:black;">+57 3203052255</a></div>

    </header>
    <main>
        <div class="title1" style="position:absolute; margin-top:115px; margin-left:225px;"><strong>Información Prinicipal del Inmueble</strong></div>
        {{-- ucfirst($property->title) --}}
        @if ($property->main_photo != NULL)
            <div style="position:absolute; margin-top:170px;"><img src="{{ url('properties/photos/'.$property->code.'/'.'main/'.$property->main_photo) }}" style="width:140px !important; height:140px !important; border: 1px solid black;" /></div>
        @endif
        <div class="info1" style="position:absolute; margin-top:170px; margin-left:150px;"><strong>Ciudad del Inmueble:</strong> {{ $property->city->city_name }}</div>
        <div class="info1" style="position:absolute; margin-top:190px; margin-left:150px;"><strong>Departamento del Inmueble:</strong> {{ $property->state->state_name }}</div>
        <div class="info1" style="position:absolute; margin-top:120px; margin-left:620px;">
            @if (!is_null($property->qrcode))
                <img src="{{ url('properties/codes/qrcodes/'.$property->qrcode) }}" style="width:60px !important; height:60px !important; text-align: center !important;" />
            @else
                <strong style="text-align:left !important;" class="data-forced">No se generó el código qr del inmueble</strong>
            @endif
        </div>
        <div class="price1" style="position:absolute; margin-top:190px; margin-left:580px;"><strong>{{ (($property->rental_price != 0)? '$'.$property->money_rental_price() : '$'.$property->money_sale_price()) }}</strong></div>
        <div class="info1" style="position:absolute; margin-top:210px; margin-left:150px;"><strong>País del Inmueble:</strong> {{ $property->country->country_name }}</div>
        <div class="info1" style="position:absolute; margin-top:230px; margin-left:150px;"><strong>Código del Inmueble:</strong> {{ $property->code }}</div>
        <div class="info1" style="position:absolute; margin-top:250px; margin-left:150px;"><strong>Agente del Inmueble:</strong> {{ $property->agent->fullname }}</div>
        <div class="info1" style="position:absolute; margin-top:270px; margin-left:150px;"><strong>Fecha de la Publicación:</strong> {{ ucfirst($property->createdData()) }}</div>
        <div class="info1" style="position:absolute; margin-top:290px; margin-left:150px;"><strong>Título de la Publicación:</strong> {{ $property->title }}</div>
        {{-- <div class="paging"></div> --}}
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
                                    <td>{{ $property->category->name }}</td>
                                    <td>{{ $property->status->name }}</td>
                                    <td>{{ $property->bedrooms }}</td>
                                    <td>{{ $property->bathrooms }}</td>
                                    <td>{{ $property->garages }}</td>
                                    <td>{{ $property->floors }}</td>
                                    <td>{{ number_format($property->area, 0, ',', '.').' '.$property->type_area->symbol }}</td>
                                    <td>{{ number_format($property->built_area, 0, ',', '.').' '.$property->type_area->symbol }}</td>
                                    <td>{{ number_format($property->total_area, 0, ',', '.').' '.$property->type_area->symbol }}</td>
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
                                    <td>{{ $property->zone->name }}</td>
                                    <td>{{ $property->stratum->name }}</td>
                                    <td>{{ $property->condition->name }}</td>
                                    <td>{{ 'Año '.$property->antiquity }}</td>
                                    <td>{{ $property->antiquity() }}</td>
                                    <td>{{ $property->negotiable }}</td>
                                    <td>{{ $property->furnished }}</td>
                                    <td>{{ $property->exclusive }}</td>
                                    <td>{{ $property->featured }}</td>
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
                                    <td>{{ $property->city->city_name.', '.$property->state->state_name.' - '.$property->country->country_name }}</td>
                                    <td><a href="{{ $property->map_link }}" target="_blank" rel="follow">Google Map</a></td>
                                    <td>{{ $property->latitude }}</td>
                                    <td>{{ $property->longitude }}</td>
                                    <td>{{ $property->address }}</td>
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
                @if (!is_null($property->photos) && file_exists(public_path('properties/photos/'.$property->code.'/others')))
                    <div style="position:relative; margin-top:90px; margin-left:3px;">
                        @php
                            $photos = glob(public_path('properties/photos/'.$property->code.'/others/*.jpg'));
                            $count = 1;
                        @endphp
                        <label class="backGroundGreen title1" style="position:absolute; margin-top:1px; margin-left:270px;">
                            <strong>Fotos del Inmueble</strong>
                        </label>
                        <table style="width:100%; border-collapse: collapse; position:absolute; margin-top:50px; margin-left:3px;">
                            <tr>
                            @foreach ($photos as $index => $photoPath)
                                @php
                                    $photoUrl = url('properties/photos/'.$property->code.'/others/'.$property->code.'-'.$count.'.jpg');
                                    $count++;
                                @endphp
                                <td style="padding: 5px; text-align: center;">
                                    <img src="{{ $photoUrl }}" alt="{{ $property->code.'('.$count.')' }}" title="{{ $property->code.'('.$count.')' }}"
                                        style="width:170px !important; height:150px !important; border: 1px solid black;" />
                                </td>
                                {{-- Cierre y nueva fila cada 4 imágenes --}}
                                @if (($index + 1) % 4 == 0)
                                    </tr><tr>
                                @endif
                                {{-- Salto de página cada 20 imágenes --}}
                                @if (($index + 1) % 20 == 0)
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
