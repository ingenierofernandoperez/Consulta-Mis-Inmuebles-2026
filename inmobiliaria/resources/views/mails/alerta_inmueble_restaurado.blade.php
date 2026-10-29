<!doctype html>
<html lang="es">
<head>
    <title>Alerta Inmueble Restaurado {{ $property->code }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
</head>
<body>
    <p><a href="{{ url('https://consultamisinmuebles.com/') }}"><img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" class="img-responsive" style="width:250px !important; height:auto !important;" alt="{{ config('app.name') }}" title="{{ config('app.name') }}" /></a></p>
    <p>Hola! Se ha eliminado un inmueble de la plataforma a las {{ $property->deleted_at }}.</p>
    <p>Estos son los datos del inmueble que se ha restaurado el mensaje:</p>
    <ul>
        <li><strong>Código:</strong> <span style="color:green;">{{ $property->code }}</span></li>
        <li><strong>Título:</strong> <span style="color:green;">{{ $property->title }}</span></li>
        <li><strong>Foto:</strong><br /><img src="{{ url('properties/photos/'.$property->code.'/'.'main/'.$property->main_photo) }}" alt="{{ $property->title.' | '.config('app.name') }}" class="image-popup image-responsive" style="width:400px !important; height:auto !important;" /></li>
        <li><strong>Agente:</strong> <span style="color:green;">{{ $property->agent->fullname }}</span></li>
    </ul>
</body>
</html>
