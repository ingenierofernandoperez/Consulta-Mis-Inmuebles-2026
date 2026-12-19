@extends('theme.frontoffice.layouts.template')

@section('title', 'Servicios Inmobiliarios y Avalúos Certificados | ' . config('app.name'))
@section('meta_description', 'Descubre nuestros servicios inmobiliarios en Ibagué y el Tolima: administración de arriendos, corretaje de ventas, avalúos certificados R.A.A. / A.N.A. y asesoría jurídica inmobiliaria.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
@endsection

@section('content')
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Servicios</span>
                    </nav>
                    <h1>Nuestros Servicios Inmobiliarios</h1>
                    <p class="cmi-mod-hero-sub">Soluciones integrales en venta, administración de arriendos, avalúos certificados R.A.A. / A.N.A. y asesoría legal inmobiliaria.</p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="{{ route('frontoffice.catalogo.servicios') }}#page/1" target="_blank" rel="noopener" class="cmi-hero-chip cmi-hero-chip-gold" style="background:#fde047;color:#0f172a !important;border-color:#fde047;font-weight:800;">
                        <i class="fa fa-book"></i> Catálogo 3D (Flipbook)
                    </a>
                    <a href="{{ url('/contactanos') }}" class="cmi-hero-chip"><i class="fa fa-envelope-o"></i> Solicitar Cotización</a>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, deseo información sobre sus servicios inmobiliarios.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> WhatsApp Directo
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    @if(isset($services) && count($services) > 0)
                        <div class="cmi-ed-grid">
                            @foreach ($services as $service)
                                @php
                                    $srvImg = !empty($service->image)
                                        ? asset('images/services/image/' . $service->image)
                                        : url('properties/images/main_photo/image_default.png');
                                    $srvDesc = \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode((string) $service->description))), 170);
                                @endphp
                                <article class="cmi-ed-card">
                                    <a href="{{ url('detalle-de-servicio/' . $service->slug) }}" class="cmi-ed-media">
                                        <img src="{{ $srvImg }}" loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ url('properties/images/main_photo/image_default.png') }}';"
                                            alt="{{ $service->name }}">
                                        @if(optional($service->type_service)->name)
                                            <span class="cmi-ed-cat-pill">{{ $service->type_service->name }}</span>
                                        @endif
                                    </a>
                                    <div class="cmi-ed-body">
                                        <h2 class="cmi-ed-title">
                                            <a href="{{ url('detalle-de-servicio/' . $service->slug) }}">{{ $service->name }}</a>
                                        </h2>
                                        <p class="cmi-ed-excerpt">{{ $srvDesc ?: 'Conoce los alcances, requisitos y beneficios de este servicio especializado.' }}</p>
                                        <div class="cmi-ed-actions">
                                            <a href="{{ url('detalle-de-servicio/' . $service->slug) }}" class="cmi-btn-emerald">
                                                Ver detalle <i class="fa fa-arrow-right"></i>
                                            </a>
                                            <a href="{{ route('frontoffice.catalogo.servicio', $service->slug ?: $service->id) }}#page/1" target="_blank" rel="noopener" class="cmi-btn-wa-soft"
                                                style="background:#fefce8;border-color:#fde047;color:#854d0e !important;">
                                                <i class="fa fa-book"></i> Brochure 3D
                                            </a>
                                            <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, me interesa el servicio: ' . $service->name . ' (' . url('detalle-de-servicio/' . $service->slug) . ')') }}"
                                                target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft">
                                                <i class="fa fa-whatsapp"></i> Cotizar
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="cmi-mod-pagination">
                            {!! $services->links('pagination::bootstrap-4') !!}
                        </div>
                    @else
                        <div class="cmi-empty-state">
                            <i class="fa fa-briefcase"></i>
                            <h4>Próximamente nuevos servicios</h4>
                            <p>Escríbenos por WhatsApp para recibir asesoría personalizada.</p>
                        </div>
                    @endif
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => true,
                    'waText' => 'Hola Consulta Mis Inmuebles, estoy viendo la sección de Servicios y quiero asesoría.',
                ])
            </div>
        </div>
    </section>
</div>
@endsection

@section('foot')
<script>
    (function() {
        function restoreSelects() {
            if (!window.jQuery || !jQuery.fn.selectpicker) return;
            jQuery('.cmi-native-select').each(function() {
                var $el = jQuery(this);
                if ($el.data('selectpicker')) { try { $el.selectpicker('destroy'); } catch (e) {} }
            });
        }
        document.addEventListener('DOMContentLoaded', function() { setTimeout(restoreSelects, 60); });
        if (window.jQuery) jQuery(window).on('load', restoreSelects);
    })();
</script>
@endsection
