<!doctype html>
<html lang="es">
<head>
    <title>Nuevo mensaje para {{ (($index->agent->gender_id == 1)? 'el':'la') }} agente inmobiliari{{ (($index->agent->gender_id == 1)? 'o':'a').' '.$index->agent->fullname.' de '.config('app.name') }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
</head>
<body>
    <p><a href="{{ url('https://consultamisinmuebles.com') }}"><img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" class="img-responsive" style="width:250px !important; height:auto !important;" alt="{{ config('app.name') }}" title="{{ config('app.name') }}" /></a></p>
    <p>Hola! Se ha enviado un nuevo mensaje desde el {{ strtolower($index->type_form->name) }} con fecha {{ strtolower($index->createdData()) }}.</p>
    <p>Estos son los datos del contacto que ha realizado el mensaje:</p>
    <ul style="list-style: none;">
        <li><span style="color:#6EB04F !important; font-weight:bold !important;">Nombres:</span> <span style="color:black !important;">{{ ucwords(strtolower($index->name)) }}</span><br /></li>
        <li><span style="color:#6EB04F !important; font-weight:bold !important;">Celular:</span> <span style="color:black !important;">{{ $index->phone }}</span><br /></li>
        <li><span style="color:#6EB04F !important; font-weight:bold !important;">Email:</span> <span style="color:black !important;"><a href="mailto:{{ $index->email }}" target="_blank">{{ $index->email }}</a></span><br /></li>
        <li><span style="color:#6EB04F !important; font-weight:bold !important;">Inmueble:</span> <span style="color:black !important;"><a href="https://consultamisinmuebles.com/detalle-de-inmueble/{{ $index->property->slug }}" target="_blank" rel="follow">{{ 'Código: '.$index->property->code }}</a></span><br /></li>
        <li><span style="color:#6EB04F !important; font-weight:bold !important;">Título:</span> <span style="color:black !important;">{{ $index->property->title }}</span><br /></li>
        <li><span style="color:#6EB04F !important; font-weight:bold !important;">Mensaje:</span> <span style="color:black !important;">{{ $index->message }}</span><br /><br /></li>
        @if(!is_null($index->date) || !is_null($index->time))
        <li><span style="color:#6EB04F !important; font-weight:bold !important;">Fecha:</span> <span style="color:black !important;">{{ $index->date }}</span><br /><br /></li>
        <li><span style="color:#6EB04F !important; font-weight:bold !important;">Hora:</span> <span style="color:black !important;">{{ $index->time }}</span><br /><br /></li>
        @endif
        <li><span style="color:#6EB04F !important; font-weight:bold !important;">Ip:</span> <span style="color:black !important;"><a href="https://{{ $index->address_ip }}" target="_blank" rel="nofollow">{{ $index->address_ip }}</a></span><br /><br /></li>
        @if($index->attachments != 'b:1;' || $index->attachments != 'Array')
            <li><span style="color:#6EB04F !important; font-weight:bold !important;">Adjunto(s):</span> <span style="color:black !important;">
                @php $count = 1; @endphp
                    @foreach (glob('archives/contact_form/attachments/'.$index->attachments.'/*') as $attachment)
                        <iframe  src="{{ url('archives/contact_form/attachments/'.$index->attachments.'/'.$index->attachment) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                    @php $count = $count + 1; @endphp
                @endforeach
            </span></li>
        @endif
    </ul>
<div>&nbsp;</div>
<div>&nbsp;</div>
<div>&nbsp;</div>
<div>Gracias por escribirme {{ ucwords(strtolower($index->name)) }}!, te responderé a la brevedad posible.</div>
<div>Cordialmente,</div>
<div>&nbsp;</div>
<div>
    @if ($index->agent->photo != NULL)
        <img src="{{ url('images/users/photos/'.$index->agent->photo) }}" data-caption="{{ $index->agent->fullname.' de '.config('app.name') }}" alt="{{ $index->agent->fullname.' de '.config('app.name') }}" title="{{ $index->agent->fullname.' de '.config('app.name') }}" style="width:auto; height:120px;" />
    @else
        <img src="{{ url('images/users/photos/photo_default.jpg') }}" data-caption="{{ $index->agent->fullname.' de '.config('app.name') }}" alt="{{ $index->agent->fullname.' de '.config('app.name') }}" title="{{ $index->agent->fullname.' de '.config('app.name') }}" style="width:auto; height:120px;" />
    @endif
<br />__________________</div>
<div><strong>{{ $index->agent->fullname }}</strong></div>
<div>Agente Inmobiliario</div>
<div style="color:#6EB04F !important; font-weight:bold !important;">{{ config('app.name') }}</div>
<div>CC. {{ $index->agent->document }} de {{ $index->agent->city->city_name }}</div>
<div>&nbsp;</div>
<div>
<div>&nbsp;</div>
</div>
<div>
<hr />
<table style="width: 100%; height: 160px;" border="0">
<tbody>
<tr>
<td>
<div style="text-align: center;"><span style="font-size: 10pt;"><strong>Consulta Mis Inmuebles S.A.S.</strong></span></div>
<div style="text-align: center;"><span style="font-size: 10pt;"><strong>Nit:</strong>&nbsp;901575056-8</span></div>
<div style="text-align: center;"><span style="font-size: 10pt;"><strong>Sitio&nbsp;Web:</strong>&nbsp;<a href="https://www.consultamisimuebles.com/" rel="noopener noreferrer" style="color:#6EB04F !important; font-weight:bold !important;">www.consultamisimuebles.com</a></span></div>
<div style="text-align: center;"><span style="font-size: 10pt;"><strong>Email:&nbsp;</strong><a href="mailto:info@consultamisimuebles.com" rel="noreferrer" style="color:#6EB04F !important; font-weight:bold !important;">info@consultamisimuebles.com</a></span></div>
</td>
<td style="text-align: center;">
<p><span style="font-size: 8pt;"><img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" alt="Consulta Mis Inmuebles S.A.S. | Tu nuevo comienzo empieza hoy!" width="237" height="83" /></span></p>
<p><span style="font-size: 10pt;"><em>"Tu nuevo comienzo empieza hoy!"</em></span></p>
</td>
<td>
<div style="text-align: center;"><span style="font-size: 10pt;"><strong>WhatsApp:&nbsp;</strong><a href="https://wa.me/573203052255" target="_blank" rel="follow" title="Escríbenos por WhatsApp" style="color:#6EB04F !important; font-weight:bold !important;">+57&nbsp;3203052255</a></span></div>
<div style="text-align: center;"><span style="font-size: 10pt;"><strong>Direcci&oacute;n:&nbsp;</strong>Cra 3 # 8-39 Edificio El Escorial Of. T6,</span></div>
<div style="text-align: center;"><span style="font-size: 10pt;">Barrio La Pola de Ibagu&eacute;, Colombia</span></div>
</td>
</tr>
</tbody>
</table>
</div>
</body>
</html>
