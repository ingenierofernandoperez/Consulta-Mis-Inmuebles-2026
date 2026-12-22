@extends('theme.frontoffice.layouts.flipbook-studio')

@php
    $agencyName = optional($cmi ?? null)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyLogo = !empty(optional($cmi ?? null)->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');
    $defaultImg = asset('properties/images/main_photo/image_default.png');

    $srvPhoto = function ($s) use ($defaultImg) {
        if (method_exists($s, 'imageUrl')) {
            return $s->imageUrl();
        }
        if (!empty($s->image)) {
            return asset('images/services/image/' . $s->image);
        }
        return $defaultImg;
    };

    $srvRawPrice = function ($s) {
        $raw = method_exists($s, 'getRawOriginal') ? $s->getRawOriginal('sale_price') : ($s->getAttributes()['sale_price'] ?? null);
        if ($raw !== null && $raw !== '' && is_numeric($raw) && (float) $raw > 0) {
            return '$' . number_format((float) $raw, 0, ',', '.');
        }
        return null;
    };

    $totalServices = $services->count();
    $typesCount = $services->map(function ($s) {
        return optional($s->type_service)->name;
    })->filter()->unique()->count();

    $collage = [];
    foreach ($services->take(3) as $s) {
        $collage[] = $srvPhoto($s);
    }
    while (count($collage) < 3) {
        $collage[] = $defaultImg;
    }

    $ogCover = $services->first() ? $srvPhoto($services->first()) : $agencyLogo;

    $tocPerPage = 10;
    $tocChunks = $totalServices > 0 ? $services->values()->chunk($tocPerPage) : collect();
    $srvsPerPage = $totalServices <= 10 ? 1 : 2;
    $srvChunks = $totalServices > 0 ? $services->values()->chunk($srvsPerPage) : collect();

    $firstSrvPage = 2 + $tocChunks->count();
    $contentPagesCount = max(1, $srvChunks->count());
    $pagesBeforeBack = 1 + $tocChunks->count() + $contentPagesCount;
    $needInstitutionalPage = (($pagesBeforeBack + 1) % 2) !== 0;
    $totalCatalogPages = $pagesBeforeBack + ($needInstitutionalPage ? 1 : 0) + 1;

    $meses = [1=>'Ene',2=>'Feb',3=>'Mar',4=>'Abr',5=>'May',6=>'Jun',7=>'Jul',8=>'Ago',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dic'];
    $edicionLabel = ($meses[(int) date('n')] ?? date('M')) . ' ' . date('Y');
    $waNumber = '573203052255';
    $waCatalogMsg = 'Hola ' . $agencyName . ', estoy viendo el Catálogo 3D de Servicios (' . $catalogUrl . ') y quisiera solicitar una cotización.';
    $pageCounter = 1;
@endphp

@section('fb_title', 'Catálogo de Servicios Inmobiliarios | Revista 3D — ' . $agencyName)
@section('fb_topbar_title', 'Catálogo de Servicios · Revista 3D')
@section('fb_subtitle', $totalServices . ' servicios profesionales · Actualizado ' . $edicionLabel)
@section('fb_meta_desc', 'Portafolio interactivo 3D de servicios inmobiliarios, avalúos certificados R.A.A. / A.N.A., administración de arriendos, corretaje y asesoría jurídica de ' . $agencyName)
@section('fb_og_image', $ogCover)
@section('fb_share_url', $catalogUrl)
@section('fb_share_text', 'Conoce nuestro Catálogo de Servicios Inmobiliarios en formato revista interactiva 3D: ')
@section('fb_primary_url', route('frontoffice.servicios.index'))
@section('fb_primary_label', 'Ver Servicios en Web')
@section('fb_primary_icon', 'fa-briefcase')
@section('fb_accent', 'gold')

@section('fb_extra_styles')
<style>
    .fb-inst-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin: 8px 0; }
    .fb-inst-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 11px; }
    .fb-inst-card h4 { margin: 0 0 4px; font-size: 11.5px; font-weight: 800; color: #1b5e20; display: flex; align-items: center; gap: 6px; }
    .fb-inst-card p { margin: 0; font-size: 10.3px; color: #475569; line-height: 1.45; }
    .fb-empty-box {
        flex: 1 1 auto; display: flex; flex-direction: column; align-items: center; justify-content: center;
        text-align: center; padding: 28px 18px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px;
    }
    .fb-empty-box i { font-size: 36px; color: #1b5e20; margin-bottom: 10px; }
</style>
@endsection

@section('fb_pages')
    {{-- ==================== PÁGINA 1: PORTADA DURA ==================== --}}
    <div class="fb-page fb-cover-front fb-cover-gold" data-density="hard" data-page-title="Portada · Catálogo de Servicios">
        <div class="fb-cover-inner">
            <div class="fb-cover-top">
                <div class="fb-cover-logo-box">
                    <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                        onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                </div>
                <span class="fb-cover-edition">PORTAFOLIO {{ strtoupper($edicionLabel) }}</span>
            </div>

            <div class="fb-cover-hero">
                <span class="fb-cover-badge"><i class="fa fa-briefcase"></i> PORTAFOLIO CORPORATIVO · SERVICIOS</span>
                <h1>Catálogo de Servicios Inmobiliarios</h1>
                <p class="fb-cover-lead">
                    Soluciones integrales en administración de arriendos, corretaje de ventas, avalúos certificados R.A.A. / A.N.A., consultoría jurídica y gestión patrimonial en Ibagué, el Tolima y Colombia.
                </p>
            </div>

            <div class="fb-cover-collage">
                <img src="{{ $collage[0] }}" alt="Servicio destacado 1" class="fb-cover-photo"
                    onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                <div class="fb-cover-collage-right">
                    <img src="{{ $collage[1] }}" alt="Servicio destacado 2" class="fb-cover-photo"
                        onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                    <img src="{{ $collage[2] }}" alt="Servicio destacado 3" class="fb-cover-photo"
                        onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                </div>
            </div>

            <div class="fb-cover-highlights">
                <div class="fb-cover-hl">
                    <strong>{{ $totalServices }}</strong>
                    <span>Servicios</span>
                </div>
                <div class="fb-cover-hl">
                    <strong>R.A.A.</strong>
                    <span>A.N.A. Certificados</span>
                </div>
                <div class="fb-cover-hl">
                    <strong>{{ $totalCatalogPages }}</strong>
                    <span>Páginas 3D</span>
                </div>
            </div>

            <div class="fb-cover-footer">
                <span class="fb-cover-url">consultamisinmuebles.com</span>
                <span class="fb-cover-cue">Explorar portafolio <i class="fa fa-arrow-right"></i></span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINAS DE ÍNDICE INTERACTIVO ==================== --}}
    @foreach($tocChunks as $tIdx => $tocItems)
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Índice de Servicios {{ $tocChunks->count() > 1 ? '(' . ($tIdx + 1) . '/' . $tocChunks->count() . ')' : '' }}">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-p-kicker">ÍNDICE DEL PORTAFOLIO {{ $tocChunks->count() > 1 ? '(' . ($tIdx + 1) . '/' . $tocChunks->count() . ')' : '' }}</span>
                    <span class="fb-p-brand">{{ $agencyName }}</span>
                </div>
                <h2 class="fb-p-title">Nuestros Servicios Especializados</h2>
                <p class="fb-p-intro">Pulsa cualquier servicio para ir a su página en este catálogo o abre su brochure 3D individual.</p>

                <div class="fb-toc-list">
                    @foreach($tocItems as $globalIdx => $srv)
                        @php
                            $targetPage = $firstSrvPage + (int) floor($globalIdx / $srvsPerPage);
                            $catName = optional($srv->type_service)->name ?: 'Servicio Inmobiliario';
                            $priceTxt = $srvRawPrice($srv);
                        @endphp
                        <button type="button" class="fb-toc-row" data-goto-page="{{ $targetPage }}">
                            <span style="min-width:0;overflow:hidden;">
                                <span style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ \Illuminate\Support\Str::limit($srv->name, 48) }}
                                </span>
                                <span class="toc-sub">
                                    {{ $catName }}@if($priceTxt) · Desde {{ $priceTxt }}@endif
                                </span>
                            </span>
                            <b>Pág. {{ $targetPage }}</b>
                        </button>
                    @endforeach
                </div>

                @if($loop->last)
                    <div class="fb-callout fb-callout-green">
                        <div class="fb-callout-title"><i class="fa fa-book"></i> Brochure 3D individual por servicio</div>
                        Cada servicio cuenta con su propio <strong>Brochure 3D compartible</strong> con descripción completa, proceso de solicitud y botón directo de cotización.
                    </div>
                @endif

                <div class="fb-p-foot">
                    <span>Catálogo de Servicios · {{ $edicionLabel }}</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                </div>
            </div>
        </div>
    @endforeach

    {{-- ==================== PÁGINAS DE SERVICIOS ==================== --}}
    @if($srvChunks->isEmpty())
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Portafolio de Servicios">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-sec-tag">SERVICIOS</span>
                    <span class="fb-p-brand">{{ $agencyName }}</span>
                </div>
                <div class="fb-empty-box">
                    <i class="fa fa-briefcase"></i>
                    <h3 style="margin:0 0 6px;font-size:16px;font-weight:800;color:#0f172a;">Portafolio en actualización</h3>
                    <p style="margin:0 0 12px;font-size:11.5px;color:#475569;max-width:340px;">Contáctanos directamente por WhatsApp para cotizar avalúos certificados, arriendos, ventas o asesoría jurídica inmobiliaria.</p>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waCatalogMsg) }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn wa" data-no-flip>
                        <i class="fa fa-whatsapp"></i> Cotizar por WhatsApp (+57 320 305 2255)
                    </a>
                </div>
                <div class="fb-p-foot">
                    <span>{{ $agencyName }}</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                </div>
            </div>
        </div>
    @else
        @foreach($srvChunks as $cIdx => $chunk)
            @php
                $pageCounter++;
                $isSolo = ($srvsPerPage === 1);
                $firstSrv = $chunk->first();
                $pageLabel = $isSolo
                    ? \Illuminate\Support\Str::limit($firstSrv->name, 38)
                    : ('Servicios ' . ($cIdx * $srvsPerPage + 1) . '–' . ($cIdx * $srvsPerPage + $chunk->count()));
            @endphp
            <div class="fb-page" data-page-title="{{ $pageLabel }}">
                <div class="fb-page-inner">
                    <div class="fb-p-head">
                        <span class="fb-sec-tag">SERVICIO PROFESIONAL</span>
                        <span class="fb-p-brand">{{ $agencyName }}</span>
                    </div>

                    <div class="fb-prop-stack">
                        @foreach($chunk as $srv)
                            @php
                                $photoUrl = $srvPhoto($srv);
                                $srvProfile = $srv->legalProfile();
                                $catName = $srvProfile['badge'] ?: (optional($srv->type_service)->name ?: 'Servicio Inmobiliario');
                                $periodName = optional($srv->type_period)->name ?: '';
                                $priceTxt = $srvRawPrice($srv);
                                $brochureLink = route('frontoffice.catalogo.servicio', $srv->slug ?: $srv->id) . '#page/1';
                                $webLink = url('detalle-de-servicio', $srv);
                                $excerpt = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) ($srvProfile['subtitle'] ?: $srvProfile['description'])))));
                                $lawsCount = count($srvProfile['legal_framework'] ?? []);
                                $srvCh = \App\Support\AppraisalContact::resolveChannels($srv);
                                $srvWaNum = $srvCh['whatsapp_e164'];
                                $waSrvMsg = 'Hola ' . ($srvCh['is_appraisal'] ? 'Avaluador Fernando Pérez' : $agencyName) . ', vi en el Catálogo 3D el servicio "' . $srv->name . '" (' . $webLink . ') y deseo solicitar información y cotización.';
                            @endphp
                            <article class="fb-prop-card {{ $isSolo ? 'is-solo' : '' }}">
                                <div class="fb-prop-media">
                                    <img src="{{ $photoUrl }}" alt="{{ $srv->name }}" loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                                    <span class="fb-prop-code">{{ $catName }}</span>
                                    @if($priceTxt)
                                        <span class="fb-prop-price">{{ $priceTxt }}{{ $periodName ? (' / ' . $periodName) : '' }}</span>
                                    @else
                                        <span class="fb-prop-price">Cotización a la medida</span>
                                    @endif
                                </div>

                                <div class="fb-prop-body">
                                    <h3 class="fb-prop-title">{{ $srv->name }}</h3>
                                    <div class="fb-prop-loc">
                                        <i class="fa fa-gavel"></i>
                                        <span>{{ $lawsCount }} normas vigentes en Colombia</span>
                                        @if(!empty($srvProfile['estimated_time']))
                                            <span>· {{ \Illuminate\Support\Str::limit($srvProfile['estimated_time'], 32) }}</span>
                                        @endif
                                    </div>

                                    @if($excerpt !== '')
                                        <p class="fb-prop-excerpt">{{ \Illuminate\Support\Str::limit($excerpt, $isSolo ? 420 : 125) }}</p>
                                    @else
                                        <p class="fb-prop-excerpt">Servicio especializado con acompañamiento técnico, jurídico y comercial adaptado a tus necesidades inmobiliarias.</p>
                                    @endif

                                    @if($srvCh['is_appraisal'])
                                        <div style="font-size:9.5px;color:#581c87;font-weight:700;margin-bottom:5px;">
                                            WhatsApp +57 310 867 7862 · avaluadorfernandoperez@gmail.com · www.avaluadorfernandoperez.com
                                        </div>
                                    @endif

                                    <div class="fb-prop-btns">
                                        <a href="{{ $brochureLink }}" class="fb-mini-btn primary" data-no-flip>
                                            <i class="fa fa-book"></i> Brochure 3D
                                        </a>
                                        <a href="{{ $webLink }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn outline" data-no-flip>
                                            <i class="fa fa-external-link"></i> Ver Detalle
                                        </a>
                                        <a href="https://wa.me/{{ $srvWaNum }}?text={{ rawurlencode($waSrvMsg) }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn wa" data-no-flip>
                                            <i class="fa fa-whatsapp"></i> {{ $srvCh['is_appraisal'] ? '310 867 7862' : 'Cotizar' }}
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="fb-p-foot">
                        <span>Catálogo de Servicios</span>
                        <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    {{-- ==================== PÁGINA INSTITUCIONAL DE PARIDAD (SI ES NECESARIA) ==================== --}}
    @if($needInstitutionalPage)
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Acreditación y Respaldo Profesional">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-p-kicker">RESPALDO Y ACREDITACIÓN</span>
                    <span class="fb-p-brand">{{ $agencyName }}</span>
                </div>
                <h2 class="fb-p-title">Garantía Técnica, Jurídica y Comercial</h2>
                <p class="fb-p-intro">Cada servicio se ejecuta bajo estándares legales vigentes, metodología transparente y atención personalizada.</p>

                <div class="fb-inst-grid">
                    <div class="fb-inst-card">
                        <h4><i class="fa fa-certificate"></i> Registro R.A.A. / A.N.A.</h4>
                        <p>Avalúos urbanos, rurales y comerciales elaborados por Técnico Avaluador de la Lonja Colombiana.</p>
                    </div>
                    <div class="fb-inst-card">
                        <h4><i class="fa fa-gavel"></i> Asesoría Legal</h4>
                        <p>Contratos de arrendamiento, promesas de compraventa, estudios de títulos y acompañamiento notarial.</p>
                    </div>
                    <div class="fb-inst-card">
                        <h4><i class="fa fa-line-chart"></i> Marketing Inmobiliario</h4>
                        <p>Difusión en portales, redes sociales, fotografía profesional y revistas 3D interactivas por inmueble.</p>
                    </div>
                    <div class="fb-inst-card">
                        <h4><i class="fa fa-clock-o"></i> Respuesta Oportuna</h4>
                        <p>Seguimiento permanente y atención inmediata por WhatsApp, correo corporativo y oficina en Ibagué.</p>
                    </div>
                </div>

                <div class="fb-callout fb-callout-green">
                    <div class="fb-callout-title"><i class="fa fa-book"></i> Conoce también nuestros catálogos de inmuebles</div>
                    Explora el
                    <a href="{{ route('frontoffice.catalogo.arriendos') }}#page/1" style="color:#15803d;font-weight:800;" data-no-flip>Catálogo 3D de Arriendos</a>
                    y el
                    <a href="{{ route('frontoffice.catalogo.ventas') }}#page/1" style="color:#15803d;font-weight:800;" data-no-flip>Catálogo 3D de Ventas</a>.
                </div>

                <div class="fb-p-foot">
                    <span>{{ $agencyName }} · NIT 901575056-8</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== CONTRAPORTADA DURA ==================== --}}
    @php $pageCounter++; @endphp
    <div class="fb-page fb-cover-back fb-cover-gold" data-density="hard" data-page-title="Contraportada y Cotizaciones">
        <div class="fb-back-inner">
            <div class="fb-cover-logo-box">
                <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                    onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
            </div>

            <div>
                <span class="fb-cover-badge"><i class="fa fa-star"></i> SOLUCIONES INMOBILIARIAS A TU MEDIDA</span>
                <h2 style="margin:6px 0;font-size:20px;font-weight:900;color:#fff;">¿Necesitas una cotización?</h2>
                <p style="margin:0;font-size:11.5px;color:rgba(255,255,255,0.86);line-height:1.5;max-width:340px;">
                    Escríbenos y recibe asesoría sin compromiso sobre cualquiera de nuestros servicios inmobiliarios o avalúos certificados.
                </p>
            </div>

            @if(!empty($qrSvg))
                <div class="fb-qr-box">
                    {!! $qrSvg !!}
                    <span>ESCANEA EL PORTAFOLIO 3D</span>
                </div>
            @endif

            <div class="fb-back-actions">
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waCatalogMsg) }}" target="_blank" rel="noopener noreferrer" class="fb-back-btn wa" data-no-flip>
                    <i class="fa fa-whatsapp"></i> Cotizar por WhatsApp (+57 320 305 2255)
                </a>
                <a href="{{ route('frontoffice.servicios.index') }}" class="fb-back-btn primary" data-no-flip>
                    <i class="fa fa-briefcase"></i> Ver Servicios en Sitio Web
                </a>
                <a href="{{ route('frontoffice.catalogo.arriendos') }}#page/1" class="fb-back-btn outline" data-no-flip>
                    <i class="fa fa-key"></i> Catálogo 3D de Arriendos
                </a>
                <a href="{{ route('frontoffice.catalogo.ventas') }}#page/1" class="fb-back-btn outline" data-no-flip>
                    <i class="fa fa-home"></i> Catálogo 3D de Ventas
                </a>
            </div>

            <button type="button" class="fb-back-replay" data-goto-page="1">
                <i class="fa fa-undo"></i> Volver a la portada
            </button>

            <div class="fb-back-meta">
                <strong>{{ $agencyName }}</strong> · NIT: 901575056-8<br>
                Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola · Ibagué, Tolima<br>
                info@consultamisinmuebles.com · www.consultamisinmuebles.com
            </div>
        </div>
    </div>
@endsection
