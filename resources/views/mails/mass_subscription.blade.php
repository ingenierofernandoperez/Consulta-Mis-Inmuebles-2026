<!doctype html>
<html lang="es">
<head>
    <title>Noticias Inmobiliarias</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <p><a href="{{ url('https://consultamisinmuebles.com') }}"><img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" class="img-responsive" style="width:250px !important; height:auto !important;" alt="{{ config('app.name') }}" title="{{ config('app.name') }}" /></a></p>
    
    <div>&nbsp;</div>
    
    <div>Hola <span style="color:#6EB04F !important; font-weight:bold !important;">{{ $subscriberName }}</span>, te traemos noticias inmobiliarias:</div>
    
    <div>&nbsp;</div>
    
    <div style="background-color: #f9f9f9; padding: 15px; border-left: 4px solid #6EB04F; margin-bottom: 20px;">
        @if($type === 'glossary' && is_object($contentData))
            <h3 style="color: #333;">¿Sabías Qué {{ $contentData->name }}?</h3>
            <p style="line-height: 1.6;">{!! $contentData->description !!}</p>
        @elseif($type === 'faq' && is_object($contentData))
            <h3 style="color: #333;">{{ $contentData->question }}</h3>
            <p style="line-height: 1.6;">{!! $contentData->answer !!}</p>
        @elseif($type === 'property' && is_object($contentData))
            <h3 style="color: #333;">Nuevo Inmueble Disponible: {{ $contentData->code }}</h3>
            <p><strong>Tipo:</strong> {{ $contentData->propertyType->name ?? 'No especificado' }}</p>
            <p><strong>Ciudad:</strong> {{ $contentData->city->city_name ?? 'No especificada' }}</p>
            <p style="line-height: 1.6;">Adjunto a este correo encontrarás la <strong>Ficha Técnica en PDF</strong> con todos los detalles e imágenes de esta propiedad. ¡No dudes en contactarnos si te interesa!</p>
            <div style="text-align:center; margin-top:15px;">
                <a href="{{ url('detalle-de-inmueble', $contentData->slug) }}" style="background-color: #6EB04F; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">Ver en la Web</a>
            </div>
        @elseif($type === 'post' && is_object($contentData))
            <h3 style="color: #333;">{{ $contentData->name }}</h3>
            @if($contentData->image)
                <div style="text-align: center; margin-bottom:15px;">
                    <img src="{{ url('images/posts/'.$contentData->image) }}" alt="{{ $contentData->name }}" style="max-width: 100%; height: auto; border-radius: 4px;" />
                </div>
            @endif
            <p style="line-height: 1.6;">{!! \Illuminate\Support\Str::limit(strip_tags($contentData->description), 300) !!}</p>
            <div style="text-align:center; margin-top:15px;">
                <a href="{{ url('noticia', $contentData->slug) }}" style="background-color: #6EB04F; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">Leer Más</a>
            </div>
        @elseif($type === 'service' && is_object($contentData))
            <h3 style="color: #333;">{{ $contentData->name }}</h3>
            <p style="line-height: 1.6;">{!! $contentData->description !!}</p>
        @elseif($type === 'custom' && is_array($contentData))
            @if(!empty($contentData['title']))
                <h3 style="color: #333;">{{ $contentData['title'] }}</h3>
            @endif
            <div style="line-height: 1.6;">{!! $contentData['message'] !!}</div>
        @endif
    </div>
    
    <div>&nbsp;</div>
    <div>Cordialmente,</div>
    <div>&nbsp;</div>
    <div><img src="https://consultamisinmuebles.com/images/users/photos/93415194.jpg" style="width:auto; height:120px;" alt="{{ config('app.name') }}" title="{{ config('app.name') }}" />
    <br />__________________</div>
    <div><strong>Fernando P&eacute;rez</strong></div>
    <div>Gerente General y Representante Legal</div>
    <div>T&eacute;cnico Avaluador de la Lonja Colombiana</div>
    <div>&nbsp;</div>
    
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

    <div>&nbsp;</div>
    <div style="text-align: center; font-size: 11px; color: #999;">
        Estás recibiendo este correo porque te suscribiste a las noticias de Consulta Mis Inmuebles S.A.S.<br>
        <a href="{{ route('frontoffice.subscription.unsubscribe', ['id' => $subscriberId, 'email' => $subscriberEmail]) }}" style="color: #6EB04F;">Haz clic aquí para darte de baja</a> de forma permanente.
    </div>

</body>
</html>
