@php
    $srvPlainDesc = \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode((string) $servicio->description))), 160);
    $srvTypeName = optional($servicio->type_service)->name ?: 'Servicio Inmobiliario';
    $ceoFullname = optional(optional($cmi)->ceo)->fullname ?: config('app.name');
    $srvAuthorFirst = explode(' ', trim($ceoFullname))[0] ?: 'Equipo';
    $srvImg = !empty($servicio->image)
        ? asset('images/services/image/' . $servicio->image)
        : url('properties/images/main_photo/image_default.png');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $servicio->name . ' | ' . config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $srvPlainDesc }}"/>
    <meta name="keywords" content="{{ $srvTypeName }}"/>
    <meta name="subject" content="{{ $servicio->name }}"/>
    <meta name="author" content="{{ $ceoFullname }}"/>
    <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="language" content="es"/>
    <meta name="geo.placename" content="{{ optional(optional($cmi)->city)->city_name ?: 'Ibagué' }}"/>
    <meta property="fb:app_id" content="131647651863800"/>
    <meta property="og:locale" content="es_ES"/>
    <meta property="og:type" content="article"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="{{ $servicio->name }}"/>
    <meta property="og:description" content="{{ $srvPlainDesc }}"/>
    <meta property="og:url" content="{{ url('detalle-de-servicio', $servicio) }}"/>
    <meta property="og:image" content="{{ $srvImg }}"/>
    <meta name="theme-color" content="#1b5e20"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:title" content="{{ $servicio->name }}"/>
    <meta name="twitter:description" content="{{ $srvPlainDesc }}"/>
    <meta name="twitter:image" content="{{ $srvImg }}"/>
    <link rel="canonical" href="{{ preg_replace('/^http:\/\//i', 'https://', url('detalle-de-servicio', $servicio)) }}"/>
    <meta name="google-adsense-account" content="ca-pub-2525109382075091"/>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin/>
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com"/>
    <link rel="dns-prefetch" href="//www.googletagmanager.com"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091" crossorigin="anonymous"></script>
    @php
        $srvCanonical = preg_replace('/^http:\/\//i', 'https://', url('detalle-de-servicio', $servicio));
        $srvSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Service',
                    'name' => (string) $servicio->name,
                    'serviceType' => (string) $srvTypeName,
                    'description' => (string) $srvPlainDesc,
                    'image' => $srvImg,
                    'url' => $srvCanonical,
                    'areaServed' => [
                        '@type' => 'AdministrativeArea',
                        'name' => 'Ibagué, Tolima, Colombia',
                    ],
                    'provider' => [
                        '@type' => 'RealEstateAgent',
                        'name' => 'Consulta Mis Inmuebles S.A.S.',
                        'url' => 'https://consultamisinmuebles.com/',
                        'telephone' => '+573203052255',
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => 'https://consultamisinmuebles.com/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Servicios', 'item' => 'https://consultamisinmuebles.com/servicios'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => (string) $servicio->name, 'item' => $srvCanonical],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($srvSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @include('theme.frontoffice.layouts.includes.head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
</head>
<body class="page-sub-page page-service-detail cmi-fullwidth-page" id="page-top">
<div class="wrapper">
    <div class="navigation">
        <div class="secondary-navigation" style="background-color: #000000;">
            <div class="container">
                <div class="contact">
                    @include('theme.frontoffice.layouts.includes.contact')
                </div>
                <div class="user-area">
                    @include('theme.frontoffice.layouts.includes.actions')
                    @include('theme.frontoffice.layouts.includes.language-bar')
                </div>
            </div>
        </div>
        <div class="container">
            @include('theme.frontoffice.layouts.includes.header')
        </div>
    </div>

    <div id="page-content">
        <div class="cmi-mod-page">
            <section class="cmi-mod-hero">
                <div class="cmi-fluid">
                    <div class="cmi-mod-hero-inner">
                        <div>
                            <nav class="cmi-mod-crumb">
                                <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                                <span>/</span>
                                <a href="{{ route('frontoffice.servicios.index') }}">Servicios</a>
                                <span>/</span>
                                <span>{{ $srvTypeName }}</span>
                            </nav>
                            <h1>{{ $servicio->name }}</h1>
                            <div style="display:flex;flex-wrap:wrap;gap:14px;margin-top:10px;font-size:13px;color:rgba(255,255,255,0.88);font-weight:600;">
                                <span><i class="fa fa-tag" style="color:#86efac;"></i> {{ $srvTypeName }}</span>
                                <span><i class="fa fa-user" style="color:#86efac;"></i> {{ $srvAuthorFirst }}</span>
                                <span><i class="fa fa-calendar" style="color:#86efac;"></i> {{ method_exists($servicio, 'createdData') ? $servicio->createdData() : '' }}</span>
                                <span><i class="fa fa-eye" style="color:#86efac;"></i> {{ $servicio->views ?? 0 }} Vistas</span>
                            </div>
                        </div>
                        <div class="cmi-mod-hero-pills">
                            <a href="{{ route('frontoffice.catalogo.servicio', $servicio->slug ?: $servicio->id) }}#page/1" target="_blank" rel="noopener" class="cmi-hero-chip cmi-hero-chip-gold" style="background:#fde047;color:#0f172a !important;border-color:#fde047;font-weight:800;">
                                <i class="fa fa-book"></i> Brochure 3D
                            </a>
                            <a href="#solicitar-servicio" class="cmi-hero-chip"><i class="fa fa-paper-plane"></i> Solicitar Servicio</a>
                            <a href="javascript:void(0)" onclick="display()" class="cmi-hero-chip"><i class="fa fa-print"></i> Imprimir</a>
                            <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, deseo solicitar el servicio: ' . $servicio->name . ' (' . url('detalle-de-servicio', $servicio) . ')') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                                <i class="fa fa-whatsapp"></i> Cotizar por WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="cmi-mod-body">
                <div class="cmi-fluid">
                    <div class="cmi-mod-layout">
                        <div>
                            {{-- Imagen y Descripción del Servicio --}}
                            <article class="cmi-surface">
                                <div style="border-radius:12px;overflow:hidden;margin-bottom:22px;background:#0f172a;">
                                    <img src="{{ $srvImg }}" alt="{{ $servicio->name }}"
                                        fetchpriority="high" decoding="async"
                                        onerror="this.onerror=null;this.src='{{ url('properties/images/main_photo/image_default.png') }}';"
                                        style="width:100%;max-height:460px;object-fit:cover;display:block;">
                                </div>
                                <div class="cmi-surface-head">
                                    <h2><i class="fa fa-briefcase"></i> Detalle del Servicio: {{ $srvTypeName }}</h2>
                                    <a href="https://api.whatsapp.com/send?text={{ urlencode('Te comparto este servicio de Consulta Mis Inmuebles: ' . $servicio->name . ' - ' . url('detalle-de-servicio', $servicio)) }}" target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft">
                                        <i class="fa fa-share-alt"></i> Compartir
                                    </a>
                                </div>
                                <div class="cmi-richtext">
                                    {!! $servicio->description !!}
                                </div>

                                @if(!is_null($servicio->audio))
                                    <div style="margin-top:22px;padding-top:18px;border-top:1px solid #e2e8f0;">
                                        <h3 style="margin:0 0 10px;font-size:16px;font-weight:800;color:#1b5e20;"><i class="fa fa-headphones"></i> Audio o Podcast</h3>
                                        <iframe width="100%" height="166" scrolling="no" frameborder="no" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/71654970&amp;color=ff5500&amp;auto_play=false&amp;hide_related=false&amp;show_artwork=true&amp;show_comments=true&amp;show_user=true&amp;show_reposts=false"></iframe>
                                    </div>
                                @endif
                            </article>

                            {{-- Formulario de Solicitud Blindado --}}
                            <section class="cmi-surface" id="solicitar-servicio">
                                <div class="cmi-surface-head">
                                    <h3><i class="fa fa-envelope-o"></i> Solicitar Servicio: {{ $servicio->name }}</h3>
                                </div>
                                <form id="form-contact-service" action="{{ route('frontoffice.detalle-de-servicio.store_service', $servicio) }}" method="POST" class="cmi-form-modern clearfix">
                                    @csrf
                                    @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'service'])
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">Tu Nombre Completo <em style="color:#dc2626;">*</em></label>
                                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Ej: Carlos Rodríguez" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="phone">Tu Celular / WhatsApp <em style="color:#dc2626;">*</em></label>
                                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Ej: 3203052255" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="email">Correo Electrónico <em style="color:#dc2626;">*</em></label>
                                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="correo@ejemplo.com" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="message">Cuéntanos qué necesitas <em style="color:#dc2626;">*</em></label>
                                        <textarea class="form-control" id="message" rows="5" name="message" placeholder="Describe tu solicitud respecto al servicio {{ $servicio->name }}..." required>{{ old('message') }}</textarea>
                                    </div>
                                    <div class="form-group form-check">
                                        <label class="form-check-label" for="accepted" style="font-weight:normal;cursor:pointer;">
                                            <input type="checkbox" class="form-check-input" id="accepted" name="accepted" required>
                                            <em style="color:#dc2626;">*</em>
                                            <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" style="font-weight:700;color:#1b5e20;">
                                                Acepto políticas de protección de datos personales (PDF)
                                            </a>
                                        </label>
                                    </div>
                                    <div style="display:flex;justify-content:flex-end;">
                                        <input type="hidden" id="type_form_id" name="type_form_id" value="13"/>
                                        <input type="hidden" id="agency_id" name="agency_id" value="{{ optional($cmi)->id ?? 1 }}"/>
                                        <input type="hidden" id="ceo_id" name="ceo_id" value="1"/>
                                        <input type="hidden" id="service_id" name="service_id" value="{{ $servicio->id }}"/>
                                        <input type="hidden" id="address_ip" name="address_ip" value="{{ Request::ip() }}"/>
                                        <input type="hidden" id="subject" name="subject" value="{{ $servicio->name }}"/>
                                        <button type="submit" class="g-recaptcha cmi-btn-emerald" id="submitButton"
                                            data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-callback="onSubmit" data-action="submit"
                                            style="padding:12px 24px;font-size:14px;">
                                            <i class="fa fa-paper-plane"></i> Solicitar Servicio
                                        </button>
                                    </div>
                                </form>
                            </section>

                            {{-- Comentarios Facebook --}}
                            <section class="cmi-surface">
                                <div class="cmi-surface-head">
                                    <h3><i class="fa fa-comments-o"></i> Comentar Servicio</h3>
                                </div>
                                <div class="fb-comments" data-href="{{ url('detalle-de-servicio', $servicio) }}" data-width="100%" data-numposts="5"></div>
                            </section>
                        </div>

                        <aside>
                            <div class="cmi-side-wa">
                                <div style="width:46px;height:46px;border-radius:50%;background:#25d366;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:22px;">
                                    <i class="fa fa-whatsapp"></i>
                                </div>
                                <h4>Atención Inmediata</h4>
                                <p>¿Prefieres hablar ahora mismo sobre <strong>{{ $servicio->name }}</strong>?</p>
                                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, deseo asesoría sobre: ' . $servicio->name) }}" target="_blank" rel="noopener noreferrer">
                                    <i class="fa fa-whatsapp"></i> +57 320 305 2255
                                </a>
                            </div>

                            <div class="cmi-side-box">
                                <h3><i class="fa fa-compass"></i> Accesos Rápidos</h3>
                                <div style="display:flex;flex-direction:column;gap:9px;">
                                    <a href="{{ route('frontoffice.catalogo.servicios') }}#page/1" target="_blank" rel="noopener" class="cmi-btn-wa-soft" style="border-color:#fde047;color:#854d0e !important;background:#fefce8;justify-content:space-between;">
                                        <span><i class="fa fa-book" style="color:#ca8a04;"></i> Catálogo 3D de Servicios</span>
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                    <a href="{{ route('frontoffice.servicios.index') }}" class="cmi-btn-wa-soft" style="border-color:#cbd5e1;color:#0f172a !important;background:#f8fafc;justify-content:space-between;">
                                        <span><i class="fa fa-briefcase" style="color:#1b5e20;"></i> Todos los Servicios</span>
                                        <i class="fa fa-angle-right"></i>
                                    </a>
                                    <a href="{{ url('/contactanos') }}" class="cmi-btn-wa-soft" style="border-color:#cbd5e1;color:#0f172a !important;background:#f8fafc;justify-content:space-between;">
                                        <span><i class="fa fa-envelope-o" style="color:#1b5e20;"></i> Contáctanos</span>
                                        <i class="fa fa-angle-right"></i>
                                    </a>
                                    <a href="https://g.page/r/CVA-AcfBy6w3EB0/review" target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft" style="border-color:#fde047;color:#854d0e !important;background:#fefce8;justify-content:space-between;">
                                        <span><i class="fa fa-star" style="color:#eab308;"></i> Califícanos en Google</span>
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                </div>
                            </div>

                            @if(isset($categoriesservices) && count($categoriesservices) > 0)
                                <div class="cmi-side-box">
                                    <h3><i class="fa fa-folder-open-o"></i> Categorías de Servicios</h3>
                                    <div class="cmi-ed-tags" style="margin:0;">
                                        @foreach ($categoriesservices as $categoriesservice)
                                            <span class="cmi-ed-tag" style="padding:5px 11px;font-size:12px;">{{ $categoriesservice->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="cmi-side-box">
                                <h3><i class="fa fa-facebook-official"></i> Nuestra FanPage</h3>
                                <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/" data-tabs="timeline" data-width="" data-height="360" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                                    <blockquote cite="https://www.facebook.com/consultamisinmuebles/" class="fb-xfbml-parse-ignore">
                                        <a href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles S.A.S.</a>
                                    </blockquote>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('theme.frontoffice.layouts.includes.page-footer')
</div>
@include('theme.frontoffice.layouts.includes.foot')
<script src="https://www.google.com/recaptcha/api.js"></script>
<script type="text/javascript">
    function onSubmit(token) {
        var form = document.getElementById("form-contact-service");
        if (!form) return;
        if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
            return;
        }
        if (token) {
            var input = form.querySelector('input[name="g-recaptcha-response"]');
            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'g-recaptcha-response';
                form.appendChild(input);
            }
            input.value = token;
        }
        form.submit();
    }
    function display() {
        window.print();
    }
</script>
</body>
</html>
