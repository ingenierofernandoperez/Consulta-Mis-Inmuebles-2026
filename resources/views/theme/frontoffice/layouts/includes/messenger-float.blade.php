@php
    $__msBrand = 'Consulta Mis Inmuebles';
    $__msPageUsername = 'consultamisinmuebles';
    $__msPageId = '576802862996299';

    $__msClean = function ($value, $limit = 80) {
        $t = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $t = trim(preg_replace('/\s+/u', ' ', $t));
        return $limit ? \Illuminate\Support\Str::limit($t, $limit, '...') : $t;
    };

    $__msRouteProp = request()->route('property');
    $__msProp = ($__msRouteProp instanceof \App\Models\Property)
        ? $__msRouteProp
        : ((isset($inmueble) && $inmueble instanceof \App\Models\Property) ? $inmueble : null);

    $__msCurrentUrl = preg_replace('/^http:\/\//i', 'https://', url()->current());
    $__msRef = 'web_general';
    $__msText = "Hola {$__msBrand}, quisiera recibir asesoría inmobiliaria. Página: {$__msCurrentUrl}";

    if ((request()->routeIs('frontoffice.detalle-de-inmueble.show') || request()->is('*detalle-de-inmueble/*')) && $__msProp) {
        $__msCode = $__msClean($__msProp->code ?? $__msProp->id, 25);
        $__msStatus = $__msClean(optional($__msProp->status)->name, 25);
        $__msCat = $__msClean(optional($__msProp->category)->name, 30);
        $__msCity = $__msClean(optional($__msProp->city)->city_name, 30);
        $__msMeta = implode(' · ', array_filter([trim($__msStatus . ' ' . $__msCat), $__msCity]));
        $__msRef = 'inmueble_' . preg_replace('/[^A-Za-z0-9_-]/', '', $__msCode);
        $__msText = "Hola {$__msBrand}, me interesa el inmueble Cód. {$__msCode}"
            . ($__msMeta !== '' ? " ({$__msMeta})" : '')
            . ". Enlace: {$__msCurrentUrl}";
    }

    $__msHref = 'https://m.me/' . $__msPageUsername . '?ref=' . rawurlencode($__msRef) . '&text=' . rawurlencode($__msText);
@endphp

@once
<style>
    /* ==================== BOTÓN FLOTANTE FACEBOOK MESSENGER (LADO IZQUIERDO) ==================== */
    .cmi-float-messenger {
        position: fixed !important;
        left: 28px !important;
        bottom: 28px !important;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00B2FF 0%, #006AFF 55%, #A033FF 100%) !important;
        color: #ffffff !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        box-shadow: 0 8px 24px rgba(0, 106, 255, 0.38), 0 0 0 0 rgba(0, 132, 255, 0.45);
        z-index: 9990 !important;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        animation: cmiMsPulse 2.8s infinite;
        -webkit-tap-highlight-color: transparent;
    }
    .cmi-float-messenger:hover,
    .cmi-float-messenger:focus {
        color: #ffffff !important;
        transform: translateY(-3px) scale(1.06);
        box-shadow: 0 12px 28px rgba(0, 106, 255, 0.48);
        text-decoration: none !important;
    }
    .cmi-float-messenger svg {
        width: 30px;
        height: 30px;
        display: block;
        color: #ffffff;
    }
    .cmi-ms-online-dot {
        position: absolute;
        top: 3px;
        right: 3px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #22c55e;
        border: 2px solid #ffffff;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
    }
    .cmi-ms-tooltip {
        position: absolute;
        left: 68px;
        top: 50%;
        transform: translateY(-50%) translateX(-6px);
        background: #0f172a;
        color: #ffffff;
        padding: 7px 13px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.24);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
    .cmi-ms-tooltip::before {
        content: "";
        position: absolute;
        left: -6px;
        top: 50%;
        transform: translateY(-50%);
        border-width: 6px 6px 6px 0;
        border-style: solid;
        border-color: transparent #0f172a transparent transparent;
    }
    .cmi-float-messenger:hover .cmi-ms-tooltip,
    .cmi-float-messenger:focus .cmi-ms-tooltip {
        opacity: 1;
        transform: translateY(-50%) translateX(0);
    }

    @keyframes cmiMsPulse {
        0% { box-shadow: 0 8px 24px rgba(0, 106, 255, 0.36), 0 0 0 0 rgba(0, 132, 255, 0.45); }
        70% { box-shadow: 0 8px 24px rgba(0, 106, 255, 0.36), 0 0 0 12px rgba(0, 132, 255, 0); }
        100% { box-shadow: 0 8px 24px rgba(0, 106, 255, 0.36), 0 0 0 0 rgba(0, 132, 255, 0); }
    }

    /* Responsivo en tablets y móviles (simétrico con WhatsApp a la derecha, sin obstruir contenido) */
    @media (max-width: 767px) {
        .cmi-float-messenger {
            left: 12px !important;
            bottom: calc(14px + env(safe-area-inset-bottom, 0px)) !important;
            width: 48px;
            height: 48px;
        }
        .cmi-float-messenger svg {
            width: 25px;
            height: 25px;
        }
        .cmi-ms-online-dot {
            width: 10px;
            height: 10px;
            top: 2px;
            right: 2px;
        }
        .cmi-ms-tooltip {
            display: none !important;
        }
    }
    @media (max-width: 380px) {
        .cmi-float-messenger {
            left: 10px !important;
            width: 44px;
            height: 44px;
        }
        .cmi-float-messenger svg {
            width: 22px;
            height: 22px;
        }
    }
    @media print {
        .cmi-float-messenger {
            display: none !important;
        }
    }
</style>
@endonce

<a id="float-messenger-btn"
   href="{{ $__msHref }}"
   class="cmi-float-messenger"
   target="_blank"
   rel="noopener noreferrer"
   data-fb-page-id="{{ $__msPageId }}"
   aria-label="Chatear por Facebook Messenger con Consulta Mis Inmuebles"
   title="Chatea por Messenger · Consulta Mis Inmuebles">
    <span class="cmi-ms-online-dot" aria-hidden="true"></span>
    <span class="cmi-ms-tooltip" aria-hidden="true">Messenger · Chatea con nosotros</span>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 36" aria-hidden="true" focusable="false">
        <path fill="currentColor" d="M18 2C9.163 2 2 8.634 2 16.814c0 4.66 2.323 8.817 5.955 11.533.31.232.498.594.508.98l.103 3.063a1.28 1.28 0 0 0 1.797 1.127l3.418-1.508a1.29 1.29 0 0 1 .86-.063c1.076.296 2.216.454 3.359.454 8.837 0 16-6.634 16-14.814S26.837 2 18 2zm9.61 11.425-4.7 7.454a2.4 2.4 0 0 1-3.473.639l-3.738-2.804a.96.96 0 0 0-1.155.002l-5.048 3.83c-.674.511-1.554-.295-1.106-1.011l4.7-7.454a2.4 2.4 0 0 1 3.473-.639l3.738 2.804a.96.96 0 0 0 1.155-.002l5.048-3.83c.674-.511 1.554.295 1.106 1.011z"/>
    </svg>
</a>

<script type="text/javascript">
    (function () {
        var msBtn = document.getElementById('float-messenger-btn');
        if (!msBtn) return;
        if (msBtn.parentNode && msBtn.parentNode !== document.body) {
            document.body.appendChild(msBtn);
        }
        msBtn.addEventListener('click', function () {
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'messenger_float_click', {
                    event_category: 'Contact',
                    event_label: window.location.pathname
                });
            }
        });
    })();
</script>
