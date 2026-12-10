<!doctype html>
<html lang="es">
<head>
    <title>Alerta Inmueble Eliminado {{ $property->code }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="font-family: Arial, sans-serif; color: #1e293b; background: #f8fafc; padding: 20px;">
    <div style="max-width: 620px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
        <div style="background: #c62828; padding: 18px 24px; color: #ffffff;">
            <a href="{{ url('/') }}" style="display: inline-block; margin-bottom: 8px;">
                <img src="{{ asset('images/agencies/long_logo/901575056-8.png') }}" style="max-width: 220px; height: auto; background: #fff; padding: 6px 10px; border-radius: 6px;" alt="{{ config('app.name') }}" />
            </a>
            <h2 style="margin: 6px 0 0; font-size: 18px;">Alerta: Inmueble eliminado</h2>
        </div>
        <div style="padding: 22px 24px; line-height: 1.6;">
            <p>Se ha enviado a la papelera un inmueble de la plataforma el <strong>{{ optional($property->deleted_at)->format('d/m/Y h:i A') ?: now()->format('d/m/Y h:i A') }}</strong>.</p>
            <ul style="padding-left: 18px;">
                <li><strong>Código:</strong> <span style="color:#c62828;">{{ $property->code }}</span></li>
                <li><strong>Título:</strong> {{ $property->title }}</li>
                <li><strong>Agente asignado:</strong> {{ optional($property->agent)->fullname ?? 'Sin asignar' }}</li>
                @if(!empty($actor))
                    <li><strong>Eliminado por:</strong> {{ $actor->fullname ?? $actor->name }}</li>
                @elseif($property->deleter)
                    <li><strong>Eliminado por:</strong> {{ optional($property->deleter)->fullname }}</li>
                @endif
            </ul>
            @if(!empty($property->main_photo))
                <p style="margin-top: 16px;">
                    <img src="{{ url('properties/photos/' . $property->code . '/main/' . $property->main_photo) }}" alt="{{ $property->title }}" style="max-width: 100%; width: 420px; height: auto; border-radius: 8px; border: 1px solid #e2e8f0;" />
                </p>
            @endif
        </div>
    </div>
</body>
</html>
