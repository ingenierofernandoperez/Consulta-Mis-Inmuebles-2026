Hola! Se ha enviado un nuevo mensaje desde el {{ strtolower($index->type_form->name) }} con fecha {{ strtolower($index->createdData()) }}.

Estos son los datos del contacto que ha realizado el mensaje:

Nombres: {{ ucwords(strtolower($index->name)) }}
Celular: {{ $index->phone }}
Email: {{ $index->email }}
Inmueble: Código: {{ $index->property->code }}
Título: {{ $index->property->title }}

@if ($index->property->latitude && $index->property->longitude)
Ubicación:
Google Maps: https://www.google.com/maps/search/?api=1&query={{ $index->property->latitude }},{{ $index->property->longitude }}
Waze: https://waze.com/ul?ll={{ $index->property->latitude }},{{ $index->property->longitude }}&navigate=yes
@endif

Mensaje: {{ $index->message }}

@if(!is_null($index->date) || !is_null($index->time))
Fecha: {{ $index->date }}
Hora: {{ $index->time }}
@endif

Ip: {{ $index->address_ip }}

Nota importante: Cita sin confirmar 30 min o 1 hora antes no se atiende. Y esta cita debe ser agendada con 24 horas de anticipación.

Gracias por escribirme {{ ucwords(strtolower($index->name)) }}!, te responderé a la brevedad posible.

Cordialmente,
{{ $index->agent->fullname }}
Agente Inmobiliario
{{ config('app.name') }}
