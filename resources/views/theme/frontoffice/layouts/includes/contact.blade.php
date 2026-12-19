@php
    $topCmi = (isset($navCmi) && is_object($navCmi)) ? $navCmi : ((isset($cmi) && is_object($cmi)) ? $cmi : null);
    $topRawPhone = optional($topCmi)->movil ?: '3203052255';
    $topDigits = preg_replace('/\D+/', '', (string) $topRawPhone) ?: '3203052255';
    if (strlen($topDigits) === 10) {
        $topWaNum = '57' . $topDigits;
        $topPhoneLabel = '+57 ' . substr($topDigits, 0, 3) . ' ' . substr($topDigits, 3, 3) . ' ' . substr($topDigits, 6);
    } else {
        $topWaNum = $topDigits;
        $topPhoneLabel = '+' . $topDigits;
    }
    $topEmail = optional($topCmi)->email ?: 'info@consultamisinmuebles.com';
    $topBrand = optional($topCmi)->name ?: 'Consulta Mis Inmuebles S.A.S.';
@endphp
<figure>
    <a href="https://wa.me/{{ $topWaNum }}?text={{ rawurlencode('Hola ' . $topBrand . ', solicito información inmobiliaria.') }}"
       target="_blank" rel="noopener noreferrer" class="cmi-top-contact-pill is-wa" title="Escríbenos por WhatsApp">
        <span class="cmi-top-live-dot" aria-hidden="true"></span>
        <i class="fa fa-whatsapp" aria-hidden="true"></i>
        <span>{{ $topPhoneLabel }}</span>
    </a>
</figure>
<figure>
    <a href="mailto:{{ $topEmail }}" class="cmi-top-contact-pill is-mail" title="Enviar correo electrónico">
        <i class="fa fa-envelope-o" aria-hidden="true"></i>
        <span>{{ $topEmail }}</span>
    </a>
</figure>
<span class="cmi-top-loc-tag">
    <i class="fa fa-map-marker" aria-hidden="true"></i> Ibagué · Tolima · Colombia
</span>
@yield('contact')
