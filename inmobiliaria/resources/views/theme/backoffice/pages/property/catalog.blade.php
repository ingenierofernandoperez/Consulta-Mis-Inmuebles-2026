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
        body {
            font-family: "Arial Narrow", Arial, sans-serif;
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
    </style>
</head>
<body style="background-image:url('https://consultamisinmuebles.com/templates/Formato_Legal_Vertical_Marca_Agua.jpg');background-size:21.6cm 35.6cm; background-repeat:no-repeat;background-position:top 1px;background-color:#fff;">
    <div class="info1" style="position:absolute; margin-top:25px; margin-left:500px;"><a href="https://consultamisinmuebles.com" target="_blank" rel="follow" style="color:black;">www.consultamisinmuebles.com</a></div>
    <div class="info1" style="position:absolute; margin-top:45px; margin-left:500px;"><a href="mailto:consultamisinmuebles.com" target="_blank" rel="follow" style="color:black;">info@consultamisinmuebles.com</a></div>
    <div class="info1" style="position:absolute; margin-top:65px; margin-left:500px;">Cra 3 #8-39 Edificio El Escorial Oficina T-6</div>
    <div class="info1" style="position:absolute; margin-top:85px; margin-left:500px;">Ibagué - Colombia / <a href="tel:573203052255" target="_blank" rel="follow" style="color:black;">+57 3203052255</a></div>
    <div class="title1" style="position:absolute; margin-top:135px; margin-left:225px;"><strong>Información Prinicipal del Inmueble</strong></div>
    {{-- ucfirst($property->title) --}}
@if ($property->main_photo != NULL)
    <div style="position:absolute; margin-top:175px;"><img src="{{ url('properties/photos/'.$property->code.'/'.'main/'.$property->main_photo) }}" class="thumbnail zoom" style="width:100px !important; height:120px !important;" /></div>
@endif
    <div class="info1" style="position:absolute; margin-top:170px; margin-left:110px;"><strong>Ciudad del Inmueble:</strong> {{ $property->city->city_name }}</div>
    <div class="info1" style="position:absolute; margin-top:190px; margin-left:110px;"><strong>Departamento del Inmueble:</strong> {{ $property->state->state_name }}</div>
    <div class="price1" style="position:absolute; margin-top:190px; margin-left:600px;"><strong>{{ (($property->rental_price != 0)? '$'.$property->money_rental_price() : '$'.$property->money_sale_price()) }}</strong></div>
    <div class="info1" style="position:absolute; margin-top:210px; margin-left:110px;"><strong>País del Inmueble:</strong> {{ $property->country->country_name }}</div>
    <div class="info1" style="position:absolute; margin-top:230px; margin-left:110px;"><strong>Código del Inmueble:</strong> {{ $property->code }}</div>
    <div class="info1" style="position:absolute; margin-top:250px; margin-left:110px;"><strong>Agente del Inmueble:</strong> {{ $property->agent->fullname }}</div>
    <div class="info1" style="position:absolute; margin-top:270px; margin-left:110px;"><strong>Fecha de la Publicación:</strong> {{ ucfirst($property->createdData()) }}</div>
    <div class="info1" style="position:absolute; margin-top:290px; margin-left:110px;"><strong>Título de la Publicación:</strong> {{ $property->title }}</div>
    <div class="card">
        <div class="card-body">
            <div class="row" style="position:absolute; margin-top:320px; text-align:justify; width:100%;">
                <label class="backGroundGreen title1" style="position:absolute; margin-top:30px; margin-left:270px;"><strong>Descripción&nbsp;del&nbsp;Inmueble</strong></label>
                <span class="info1" style="position:absolute;">{{ $property->description }}</span>
            </div>
            <div class="row" style="position:absolute; margin-top:370px; text-align:justify; width:100%;">
                <label class="backGroundGreen title1" style="position:absolute;"><strong>Características&nbsp;del&nbsp;Inmueble</strong></label>
                <span class="info1" style="position:absolute;">{{ $property->description }}</span>
            </div>
        </div>
    </div>
</body>
</html>
