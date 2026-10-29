<!doctype html>
<html lang="es">
<head>
    <title>Nuevo mensaje para el agente inmobiliario {{ $index->agent->fullname }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
</head>
<body>
    <p><a href="{{ url('https://consultamisinmuebles.com/') }}"><img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" class="img-responsive" style="width:250px !important; height:auto !important;" alt="{{ config('app.name') }}" title="{{ config('app.name') }}" /></a></p>
    <p>Hola! Se ha enviado un nuevo mensaje de contacto al agente {{ $index->agent->fullname }}, a las {{ $index->created_at }}.</p>
    <p>Estos son los datos del usuario que ha realizado el mensaje:</p>
    <ul>
        <li>Nombre: {{ $index->name }}</li>
        <li>Teléfono: {{ $index->phone }}</li>
        <li>Email: {{ $index->email }}</li>
        <li>Asunto: {{ $index->subject }}</li>
        <li>Mensaje: {{ $index->message }}</li>
        <li>Direccion IP: {{ $index->address_ip }}</li>
    </ul>
</body>
</html>
