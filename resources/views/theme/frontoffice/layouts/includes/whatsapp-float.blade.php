@php
    $__waBrand = 'Consulta Mis Inmuebles';
    $__waRawPhone = (isset($cmi) && is_object($cmi) && !empty($cmi->movil))
        ? $cmi->movil
        : '3203052255';
    $__waDigits = preg_replace('/\D+/', '', (string) $__waRawPhone);
    if (empty($__waDigits)) {
        $__waDigits = '3203052255';
    }
    $__waPhone = (substr($__waDigits, 0, 2) === '57' && strlen($__waDigits) >= 12)
        ? $__waDigits
        : '57' . $__waDigits;

    $__waCleanText = function ($value, $limit = 90) {
        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        return $limit ? \Illuminate\Support\Str::limit($text, $limit, '...') : $text;
    };

    // URL actual compacta (sin parámetros vacíos ni parámetros de rastreo)
    $__waRawUrl = request()->fullUrl();
    $__waUrlParts = parse_url($__waRawUrl);
    $__waCurrentUrl = $__waRawUrl;
    if (!empty($__waUrlParts['scheme']) && !empty($__waUrlParts['host'])) {
        $__waBaseUrl = $__waUrlParts['scheme'] . '://' . $__waUrlParts['host']
            . (!empty($__waUrlParts['port']) ? ':' . $__waUrlParts['port'] : '')
            . ($__waUrlParts['path'] ?? '/');
        $__waFilteredQuery = [];
        if (!empty($__waUrlParts['query'])) {
            parse_str($__waUrlParts['query'], $__waQueryParams);
            $__waStripParams = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'fbclid', 'gclid', 'mc_cid', 'mc_eid'];
            foreach ($__waQueryParams as $__waK => $__waV) {
                if (in_array(strtolower((string) $__waK), $__waStripParams, true)) {
                    continue;
                }
                if ($__waV === '' || $__waV === null || $__waV === []) {
                    continue;
                }
                $__waFilteredQuery[$__waK] = $__waV;
            }
        }
        $__waCurrentUrl = $__waBaseUrl . (!empty($__waFilteredQuery) ? '?' . http_build_query($__waFilteredQuery) : '');
    }

    $__waPath = trim(request()->path(), '/');
    $__waGreeting = "Hola {$__waBrand}, solicito información puntual desde esta página:";
    $__waDetails = [];
    $__waContextType = 'general';
    $__waNeedsClientTitle = false;

    $__waRouteProp = request()->route('property');
    $__waProperty = ($__waRouteProp instanceof \App\Models\Property)
        ? $__waRouteProp
        : ((isset($inmueble) && $inmueble instanceof \App\Models\Property) ? $inmueble : null);

    $__waRouteSvc = request()->route('service');
    $__waService = ($__waRouteSvc instanceof \App\Models\Service)
        ? $__waRouteSvc
        : ((isset($servicio) && $servicio instanceof \App\Models\Service) ? $servicio : null);

    $__waRouteProd = request()->route('product');
    $__waProduct = ($__waRouteProd instanceof \App\Models\Product)
        ? $__waRouteProd
        : ((isset($producto) && $producto instanceof \App\Models\Product) ? $producto : null);

    $__waRoutePost = request()->route('post');
    $__waPost = ($__waRoutePost instanceof \App\Models\Post)
        ? $__waRoutePost
        : ((isset($noticia) && $noticia instanceof \App\Models\Post) ? $noticia : null);

    if ((request()->routeIs('frontoffice.detalle-de-inmueble.show') || request()->is('*detalle-de-inmueble/*')) && $__waProperty) {
        $__waContextType = 'inmueble';
        $__waPropCode = !empty($__waProperty->code) ? $__waCleanText($__waProperty->code, 30) : '';
        $__waPropTitle = !empty($__waProperty->title) ? $__waCleanText($__waProperty->title, 70) : '';

        $__waOpCat = trim(implode(' - ', array_filter([
            $__waCleanText(optional($__waProperty->status)->name, 30),
            $__waCleanText(optional($__waProperty->category)->name, 40),
        ])));

        $__waLoc = implode(', ', array_filter([
            $__waCleanText(optional($__waProperty->neighborhood)->neighborhood_name, 40),
            $__waCleanText(optional($__waProperty->city)->city_name, 40),
        ]));

        $__waPrice = null;
        if (method_exists($__waProperty, 'formattedPriceSummary')) {
            $__waSummaryPrice = $__waProperty->formattedPriceSummary('auto');
            if ($__waSummaryPrice !== 'Consultar') {
                $__waPrice = $__waSummaryPrice;
            }
        } elseif (!empty($__waProperty->rental_price) && (float) $__waProperty->rental_price > 0) {
            $__waPrice = '$' . $__waProperty->money_rental_price() . '/mes';
        } elseif (!empty($__waProperty->sale_price) && (float) $__waProperty->sale_price > 0) {
            $__waPrice = '$' . $__waProperty->money_sale_price();
        }

        $__waMetaLeft = implode(', ', array_filter([$__waOpCat, $__waLoc]));
        $__waMeta = implode(' | ', array_filter([$__waMetaLeft, $__waPrice]));

        if ($__waPropCode !== '') {
            $__waGreeting = "Hola {$__waBrand}, solicito información del inmueble *Cód. {$__waPropCode}*"
                . ($__waMeta !== '' ? " ({$__waMeta})." : '.');
        } elseif ($__waPropTitle !== '') {
            $__waGreeting = "Hola {$__waBrand}, solicito información del inmueble *{$__waPropTitle}*"
                . ($__waMeta !== '' ? " ({$__waMeta})." : '.');
        } else {
            $__waGreeting = "Hola {$__waBrand}, solicito información sobre este inmueble"
                . ($__waMeta !== '' ? " ({$__waMeta})." : '.');
        }
    } elseif ((request()->routeIs('frontoffice.detalle-de-servicio.show') || request()->is('*detalle-de-servicio/*')) && $__waService) {
        $__waContextType = 'servicio';
        $__waIsAppraisal = \App\Support\AppraisalContact::isAppraisalService($__waService);
        if ($__waIsAppraisal) {
            $__waPhone = \App\Support\AppraisalContact::WHATSAPP_E164;
            $__waGreeting = 'Hola Avaluador Fernando Pérez, solicito asesoría y cotización de Avalúos Certificados R.A.A.:';
        } else {
            $__waGreeting = "Hola {$__waBrand}, solicito información sobre este servicio:";
        }
        $__waSvcLine = $__waCleanText($__waService->name, 80);
        $__waSvcType = $__waCleanText(optional($__waService->type_service)->name, 40);
        if ($__waSvcType !== '' && strcasecmp($__waSvcType, $__waSvcLine) !== 0) {
            $__waSvcLine .= ' (' . $__waSvcType . ')';
        }
        $__waSvcRawPrice = method_exists($__waService, 'getRawOriginal') ? $__waService->getRawOriginal('sale_price') : ($__waService->getAttributes()['sale_price'] ?? null);
        if (is_numeric($__waSvcRawPrice) && (float) $__waSvcRawPrice > 0) {
            $__waSvcLine .= ' | $' . number_format((float) $__waSvcRawPrice, 0, ',', '.');
        }
        if ($__waSvcLine !== '') {
            $__waDetails[] = '*Servicio:* ' . $__waSvcLine;
        }
        if ($__waIsAppraisal) {
            $__waDetails[] = '*Web Avalúos:* ' . \App\Support\AppraisalContact::WEBSITE_DISPLAY;
        }
    } elseif ((request()->routeIs('frontoffice.detalle-de-enser.show') || request()->is('*detalle-de-enser/*')) && $__waProduct) {
        $__waContextType = 'enser';
        $__waGreeting = "Hola {$__waBrand}, solicito información sobre este enser:";
        $__waProdLine = $__waCleanText($__waProduct->name, 75);
        if (!empty($__waProduct->code)) {
            $__waProdLine .= ' (Cód. ' . $__waCleanText($__waProduct->code, 25) . ')';
        }
        if (!empty($__waProduct->sale_price) && (float) $__waProduct->sale_price > 0) {
            $__waProdLine .= ' | $' . $__waProduct->money_sale_price();
        }
        if ($__waProdLine !== '') {
            $__waDetails[] = '*Enser:* ' . $__waProdLine;
        }
    } elseif ((request()->routeIs('frontoffice.detalle-de-noticia.show') || request()->is('*detalle-de-noticia/*')) && $__waPost) {
        $__waContextType = 'noticia';
        $__waGreeting = "Hola {$__waBrand}, solicito información sobre esta publicación:";
        $__waPostTitle = $__waCleanText($__waPost->title, 90);
        if ($__waPostTitle !== '') {
            $__waDetails[] = '*Noticia:* ' . $__waPostTitle;
        }
    } elseif (request()->routeIs('frontoffice.detalle-de-agente.show') || request()->is('*detalle-de-agente/*')) {
        $__waContextType = 'agente';
        $__waGreeting = "Hola {$__waBrand}, deseo asesoría con este agente:";
        $__waRouteAgent = request()->route('user') ?? request()->route('agent');
        $__waAgentObj = is_object($__waRouteAgent)
            ? $__waRouteAgent
            : ((isset($agente) && is_object($agente)) ? $agente : optional($inmueble ?? null)->agent);
        $__waAgentName = is_object($__waAgentObj)
            ? $__waCleanText(($__waAgentObj->fullname ?: ($__waAgentObj->name ?? '')), 70)
            : '';
        if ($__waAgentName !== '') {
            $__waDetails[] = '*Agente:* ' . $__waAgentName;
        }
    } elseif ((request()->routeIs('frontoffice.encuestas.show') || request()->is('*encuestas/*')) && isset($survey) && is_object($survey)) {
        $__waContextType = 'encuesta';
        $__waGreeting = "Hola {$__waBrand}, tengo una consulta sobre esta encuesta:";
        $__waSurveyName = $__waCleanText($survey->name ?? '', 80);
        if ($__waSurveyName !== '') {
            $__waDetails[] = '*Encuesta:* ' . $__waSurveyName;
        }
    } elseif (request()->is('consulta-de-inmuebles')) {
        $__waContextType = 'busqueda';
        $__waGreeting = "Hola {$__waBrand}, solicito asesoría con esta búsqueda de inmuebles:";
        $__waFilters = [];

        $__waFindLabel = function ($collection, $keyField, $keyVal, $labelField) use ($__waCleanText) {
            if (empty($keyVal) || !($collection instanceof \Illuminate\Support\Collection || is_iterable($collection))) {
                return null;
            }
            foreach ($collection as $__item) {
                if (is_object($__item) && (string) ($__item->{$keyField} ?? '') === (string) $keyVal) {
                    return $__waCleanText($__item->{$labelField} ?? '', 40);
                }
            }
            return null;
        };

        if (request()->filled('status_id') && isset($status)) {
            $__lbl = $__waFindLabel($status, 'id', request('status_id'), 'name');
            if ($__lbl) $__waFilters[] = $__lbl;
        }
        if (request()->filled('category_id') && isset($categories)) {
            $__lbl = $__waFindLabel($categories, 'id', request('category_id'), 'name');
            if ($__lbl) $__waFilters[] = $__lbl;
        }
        if (request()->filled('city_id') && isset($cities)) {
            $__lbl = $__waFindLabel($cities, 'city_code', request('city_id'), 'city_name');
            if ($__lbl) $__waFilters[] = $__lbl;
        } elseif (request()->filled('state_id') && isset($states)) {
            $__lbl = $__waFindLabel($states, 'state_code', request('state_id'), 'state_name');
            if ($__lbl) $__waFilters[] = $__lbl;
        }
        if (request()->filled('zone_id') && isset($zones)) {
            $__lbl = $__waFindLabel($zones, 'id', request('zone_id'), 'name');
            if ($__lbl) $__waFilters[] = $__lbl;
        }
        if (request()->filled('stratum_id') && isset($stratums)) {
            $__lbl = $__waFindLabel($stratums, 'id', request('stratum_id'), 'name');
            if ($__lbl) $__waFilters[] = 'Estrato ' . $__lbl;
        }
        if (request()->filled('condition_id') && isset($conditions)) {
            $__lbl = $__waFindLabel($conditions, 'id', request('condition_id'), 'name');
            if ($__lbl) $__waFilters[] = $__lbl;
        }
        if (request()->filled('search')) {
            $__waFilters[] = '"' . $__waCleanText(request('search'), 40) . '"';
        }

        if (!empty($__waFilters)) {
            $__waDetails[] = '*Filtros:* ' . implode(' · ', $__waFilters);
        } else {
            $__waDetails[] = '*Sección:* Consulta de Inmuebles';
        }
    } elseif ($__waPath === '') {
        $__waContextType = 'inicio';
        $__waGreeting = "Hola {$__waBrand}, solicito información y asesoría inmobiliaria.";
    } else {
        $__waSections = [
            'inmuebles' => 'Catálogo de Inmuebles',
            'inmuebles-en-venta' => 'Inmuebles en Venta',
            'inmuebles-en-arriendo' => 'Inmuebles en Arriendo',
            'inmuebles/destacados' => 'Inmuebles Destacados',
            'servicios' => 'Servicios Inmobiliarios',
            'noticias' => 'Noticias Inmobiliarias',
            'blog' => 'Blog Inmobiliario',
            'nosotros' => 'Nosotros',
            'contactanos' => 'Contáctanos',
            'pagos' => 'Pagos en Línea',
            'atencion-al-cliente' => 'Atención al Cliente (PQRSF)',
            'preguntas-frecuentes' => 'Preguntas Frecuentes',
            'glosario' => 'Glosario Inmobiliario',
            'encuestas' => 'Encuestas',
            'enseres' => 'Enseres',
            'enseres-nuevos' => 'Enseres Nuevos',
            'enseres-usados' => 'Enseres Usados',
            'simulador-credito-hipotecario' => 'Simulador de Crédito Hipotecario 2026',
            'simulador-leasing-habitacional' => 'Simulador de Leasing Habitacional 2026',
            'simulador-compra-cartera' => 'Simulador de Compra de Cartera',
            'simulador-gastos-notariales' => 'Simulador de Gastos Notariales y Timbre 2026',
            'simulador-capacidad-compra' => 'Simulador de Capacidad de Compra Vivienda 2026',
            'simulador-ganancia-ocasional' => 'Calculadora de Ganancia Ocasional y Venta Neta',
            'simulador-incremento-arriendo' => 'Calculadora de Incremento de Arriendo 2026 (Ley 820)',
            'simulador-canon-arriendo' => 'Calculadora de Canon, Prorrateo e Indemnización',
            'simulador-requisitos-arriendo' => 'Simulador de Requisitos y Póliza de Arriendo',
            'simulador-rentabilidad-inmobiliaria' => 'Calculadora de Rentabilidad (ROI) y Comprar vs Arrendar',
            'proteccion-de-datos' => 'Protección de Datos',
            'politicas-de-privacidad' => 'Políticas de Privacidad',
            'terminos-y-condiciones' => 'Términos y Condiciones',
            'iniciar-sesion' => 'Acceso a la Plataforma',
            'registro' => 'Registro de Usuario',
            'suscribirme' => 'Suscripción a Oportunidades Inmobiliarias',
            'contrasena/restablecer' => 'Recuperación de Contraseña',
        ];

        if (strpos($__waPath, 'simulador-') === 0) {
            $__waContextType = 'simulador';
            $__waGreeting = "Hola {$__waBrand}, solicito asesoría desde esta página:";
        } elseif ($__waPath === 'glosario') {
            $__waContextType = 'glosario';
        }

        if (isset($__waSections[$__waPath])) {
            $__waDetails[] = '*Sección:* ' . $__waSections[$__waPath];
        } else {
            $__waNeedsClientTitle = true;
            $__waFallbackSection = ucfirst(str_replace(['-', '_', '/'], ' ', $__waPath));
            if ($__waFallbackSection !== '') {
                $__waDetails[] = '*Sección:* ' . $__waCleanText($__waFallbackSection, 70);
            }
        }
    }

    $__waMessageLines = array_merge([$__waGreeting], $__waDetails, ['*URL:* ' . $__waCurrentUrl]);
    $__waInitialMessage = implode("\n", $__waMessageLines);
    $__waHref = 'https://wa.me/' . $__waPhone . '?text=' . rawurlencode($__waInitialMessage);

    $__waConfig = [
        'phone' => $__waPhone,
        'greeting' => $__waGreeting,
        'details' => $__waDetails,
        'contextType' => $__waContextType,
        'needsClientTitle' => $__waNeedsClientTitle,
    ];
@endphp

<a id="float-whatsapp-btn"
   href="{{ $__waHref }}"
   class="floatWapp"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Solicitar información por WhatsApp"
   title="Consultar por WhatsApp"
   data-wa-config="{{ base64_encode(json_encode($__waConfig, JSON_UNESCAPED_UNICODE)) }}">
    <span class="floatWapp-tooltip" aria-hidden="true">¿Necesitas ayuda? Escríbenos</span>
    <svg class="my-floatWapp" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32" height="32" aria-hidden="true" focusable="false">
        <path fill="currentColor" d="M16.004 2.667C8.64 2.667 2.667 8.64 2.667 16c0 2.347.614 4.64 1.773 6.653L2.667 29.333l6.853-1.746A13.28 13.28 0 0 0 16.004 29.333c7.36 0 13.333-5.973 13.333-13.333S23.364 2.667 16.004 2.667zm0 24.426a11.04 11.04 0 0 1-5.64-1.546l-.4-.24-4.067 1.04 1.08-3.96-.267-.413A11.036 11.036 0 0 1 4.92 16c0-6.12 4.974-11.093 11.084-11.093 2.96 0 5.747 1.16 7.84 3.253a11.01 11.01 0 0 1 3.24 7.84c0 6.12-4.973 11.093-11.08 11.093zm6.08-8.306c-.333-.174-1.973-.974-2.28-1.08-.307-.12-.533-.174-.747.16-.226.333-.866 1.093-1.066 1.32-.2.226-.387.253-.72.08-.333-.173-1.413-.52-2.693-1.667-.987-.88-1.667-1.973-1.853-2.306-.2-.334-.027-.507.146-.68.147-.147.334-.387.507-.587.16-.2.227-.333.333-.56.107-.226.054-.426-.026-.586-.08-.174-.747-1.814-1.027-2.48-.267-.654-.547-.56-.747-.574h-.64c-.226 0-.586.08-.893.427-.307.333-1.173 1.147-1.173 2.8s1.2 3.24 1.373 3.467c.16.226 2.36 3.6 5.72 5.053.8.347 1.427.547 1.907.707.8.253 1.533.213 2.107.133.64-.093 1.973-.8 2.253-1.587.28-.786.28-1.453.2-1.586-.093-.147-.32-.227-.653-.4z"/>
    </svg>
</a>

<script type="text/javascript">
    (function () {
        var btn = document.getElementById('float-whatsapp-btn');
        if (!btn) {
            return;
        }

        // Asegura que el botón sea hijo directo de <body> para evitar interferencias de contenedores (display: table / footer)
        if (btn.parentNode && btn.parentNode !== document.body) {
            document.body.appendChild(btn);
        }

        var config = null;
        try {
            var encoded = btn.getAttribute('data-wa-config') || '';
            var binary = atob(encoded);
            var bytes = new Uint8Array(binary.length);
            for (var i = 0; i < binary.length; i++) {
                bytes[i] = binary.charCodeAt(i);
            }
            var decoded = (typeof TextDecoder !== 'undefined')
                ? new TextDecoder('utf-8').decode(bytes)
                : decodeURIComponent(escape(binary));
            config = JSON.parse(decoded);
        } catch (e) {
            return;
        }

        function getCompactCurrentUrl() {
            var raw = window.location.href;
            try {
                var u = new URL(raw);
                var stripKeys = {
                    utm_source: 1, utm_medium: 1, utm_campaign: 1,
                    utm_term: 1, utm_content: 1, fbclid: 1,
                    gclid: 1, mc_cid: 1, mc_eid: 1
                };
                var cleanParams = new URLSearchParams();
                u.searchParams.forEach(function (val, key) {
                    if (!stripKeys[key.toLowerCase()] && val !== null && String(val).trim() !== '') {
                        cleanParams.append(key, val);
                    }
                });
                var query = cleanParams.toString();
                var hash = (u.hash && u.hash !== '#' && u.hash !== '#page-top') ? u.hash : '';
                return u.origin + u.pathname + (query ? '?' + query : '') + hash;
            } catch (err) {
                return raw;
            }
        }

        function readVisibleText(id) {
            var el = document.getElementById(id);
            return el ? String(el.textContent || el.innerText || '').trim() : '';
        }

        function readInputVal(id) {
            var el = document.getElementById(id);
            return el ? String(el.value || '').trim() : '';
        }

        function isVisible(id) {
            var el = document.getElementById(id);
            return !!(el && el.style && el.style.display !== 'none' && el.offsetParent !== null);
        }

        function formatCop(rawNum) {
            var n = parseFloat(rawNum);
            if (isNaN(n) || n <= 0) {
                return '';
            }
            return '$' + Math.round(n).toLocaleString('es-CO');
        }

        function getDynamicDetail() {
            if (config.contextType === 'simulador') {
                if (isVisible('resultado_hipotecario')) {
                    var vHip = formatCop(readInputVal('valor_inmueble'));
                    var fHip = readVisibleText('res_financiar');
                    var cHip = readVisibleText('res_cuota');
                    var pHip = readInputVal('plazo');
                    var partsHip = [];
                    if (vHip) partsHip.push('Inmueble ' + vHip);
                    if (fHip) partsHip.push('Financiar $' + fHip);
                    if (cHip) partsHip.push('Cuota ~$' + cHip + (pHip ? ' (' + pHip + ' años)' : ''));
                    if (partsHip.length) return '*Simulación:* ' + partsHip.join(' | ');
                }
                if (isVisible('resultado_leasing')) {
                    var vLea = formatCop(readInputVal('valor_inmueble'));
                    var cLea = readVisibleText('res_cuota');
                    var oLea = readVisibleText('res_opcion');
                    var pLea = readInputVal('plazo');
                    var partsLea = [];
                    if (vLea) partsLea.push('Inmueble ' + vLea);
                    if (cLea) partsLea.push('Canon ~$' + cLea + (pLea ? ' (' + pLea + ' años)' : ''));
                    if (oLea) partsLea.push('Opción compra $' + oLea);
                    if (partsLea.length) return '*Simulación:* ' + partsLea.join(' | ');
                }
                if (isVisible('resultado_cartera')) {
                    var sCar = formatCop(readInputVal('saldo_actual'));
                    var nCar = readVisibleText('res_cuota_nueva');
                    var aCar = readVisibleText('res_ahorro');
                    var partsCar = [];
                    if (sCar) partsCar.push('Saldo ' + sCar);
                    if (nCar) partsCar.push('Nueva cuota ~$' + nCar);
                    if (aCar) partsCar.push('Ahorro ~$' + aCar + '/mes');
                    if (partsCar.length) return '*Simulación:* ' + partsCar.join(' | ');
                }
                if (isVisible('resultado_gastos')) {
                    var vGas = formatCop(readInputVal('valor_venta'));
                    var tcGas = readVisibleText('res_total_comprador');
                    var tvGas = readVisibleText('res_total_vendedor');
                    var partsGas = [];
                    if (vGas) partsGas.push('Venta ' + vGas);
                    if (tcGas) partsGas.push('Comprador ~$' + tcGas);
                    if (tvGas) partsGas.push('Vendedor ~$' + tvGas);
                    if (partsGas.length) return '*Simulación:* ' + partsGas.join(' | ');
                }
                if (isVisible('resultado_capacidad')) {
                    var pCap = readVisibleText('cap_presupuesto_total');
                    var cCap = readVisibleText('cap_credito_max');
                    if (pCap) return '*Simulación:* Presupuesto ' + pCap + (cCap ? ' | Crédito ' + cCap : '');
                }
                if (isVisible('resultado_ganancia')) {
                    var vGan = formatCop(readInputVal('gan_precio_venta'));
                    var lGan = readVisibleText('gan_liquido_final');
                    if (lGan) return '*Simulación:* Venta ' + vGan + ' | Neto vendedor ' + lGan;
                }
                if (isVisible('resultado_incremento')) {
                    var cInc = formatCop(readInputVal('inc_canon'));
                    var nInc = readVisibleText('inc_nuevo_canon');
                    if (nInc) return '*Simulación:* Canon ' + cInc + ' → Nuevo canon ' + nInc;
                }
                if (isVisible('resultado_requisitos')) {
                    var rMin = readVisibleText('req_min_ingresos');
                    var rMax = readVisibleText('req_canon_max');
                    if (rMin) return '*Simulación:* Ingreso mín. ' + rMin + ' | Canon máx. ' + rMax;
                }
            }

            if (config.contextType === 'glosario') {
                var term = readInputVal('search-glossary');
                if (term) {
                    return '*Consulta:* ' + term.slice(0, 60);
                }
            }

            return '';
        }

        function buildWhatsAppHref() {
            var details = Array.isArray(config.details) ? config.details.slice() : [];

            if (config.needsClientTitle && document.title) {
                var cleanTitle = document.title
                    .replace(/\s*[\|\-]\s*Consulta Mis Inmuebles.*$/i, '')
                    .trim();
                if (cleanTitle) {
                    details = ['*Sección:* ' + cleanTitle.slice(0, 80)];
                }
            }

            var dynamicLine = getDynamicDetail();
            if (dynamicLine) {
                details.push(dynamicLine);
            }

            var currentUrl = getCompactCurrentUrl();
            var lines = [config.greeting].concat(details).concat(['*URL:* ' + currentUrl]);
            var message = lines.join('\n');

            return 'https://wa.me/' + config.phone + '?text=' + encodeURIComponent(message);
        }

        function syncHref() {
            btn.setAttribute('href', buildWhatsAppHref());
        }

        syncHref();
        btn.addEventListener('mouseenter', syncHref);
        btn.addEventListener('focus', syncHref);
        btn.addEventListener('touchstart', syncHref, { passive: true });
        btn.addEventListener('click', function () {
            syncHref();
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'whatsapp_float_click', {
                    event_category: 'Contact',
                    event_label: window.location.pathname
                });
            }
        });
    })();
</script>
