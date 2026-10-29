<!doctype html>
<html lang="es">
<head>
    <title>Nuevo usuario registrado {{ $user->name }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
</head>
<body>
    <p><a href="{{ url('https://consultamisinmuebles.com/') }}"><img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" class="img-responsive" style="width:250px !important; height:auto !important;" alt="{{ config('app.name') }}" title="{{ config('app.name') }}" /></a></p>
    <p>Hola! Se ha registrador un nuevo usuario en la plataforma {{ $user->name.' '.$user->last_name }}, a las {{ $user->created_at }}.</p>
    <p>Estos son los datos del usuario que ha realizado el mensaje:</p>
    <ul>
        <li>Nombres: {{ $user->name }}</li>
        <li>Apellidos: {{ $user->last_name }}</li>
        <li>Email: {{ $user->email }}</li>
        <li>Teléfono: {{ $user->phone }}</li>
    </ul>
</body>
</html>
