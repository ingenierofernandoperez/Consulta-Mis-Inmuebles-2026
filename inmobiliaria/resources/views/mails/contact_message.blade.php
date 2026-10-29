<!doctype html>
<html lang="es">
<head>
    <title>Nuevo mensaje para la agencia inmobiliaria {{ $contact->agency->name }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
</head>
<body>
    <p><a href="{{ url('https://consultamisinmuebles.com/') }}"><img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" class="img-responsive" style="width:250px !important; height:auto !important;" alt="{{ config('app.name') }}" title="{{ config('app.name') }}" /></a></p>
    <p>Hola {{ $contact->agency->name }}! Se ha enviado un nuevo mensaje desde el formulario de contactanos por {{ $contact->name }}, a las {{ $contact->created_at }}.</p>
    <p>Estos son los datos del contacto que ha realizado el mensaje:</p>
    <ul>
        <li>Nombre: {{ $contact->name }}</li>
        <li>Teléfono: {{ $contact->phone }}</li>
        <li>Email: {{ $contact->email }}</li>
        <li>Asunto: {{ $contact->subject }}</li>
        <li>Mensaje: {{ $contact->message }}</li>
        <li>Direccion IP: {{ $contact->address_ip }}</li>
    </ul>
</body>
</html>
