@php
    $code = (int) ($errorCode ?? 500);
    $report = \App\Services\AdminErrorNotifier::currentReport($exception ?? null, $code);
    $isAdmin = \App\Services\AdminErrorNotifier::isCurrentUserAdmin();
    $isBackoffice = ($report['context'] ?? 'frontoffice') === 'backoffice';
    $tone = $errorTone ?? ($code >= 500 ? 'danger' : ($code === 404 ? 'emerald' : ($code === 401 ? 'blue' : 'amber')));

    $toneStyles = [
        'danger'  => ['accent' => '#dc2626', 'soft' => '#fef2f2', 'border' => '#fecaca', 'badgeText' => '#991b1b', 'grad' => 'linear-gradient(135deg, #991b1b 0%, #dc2626 100%)'],
        'amber'   => ['accent' => '#d97706', 'soft' => '#fffbeb', 'border' => '#fde68a', 'badgeText' => '#92400e', 'grad' => 'linear-gradient(135deg, #92400e 0%, #d97706 100%)'],
        'emerald' => ['accent' => '#15803d', 'soft' => '#f0fdf4', 'border' => '#bbf7d0', 'badgeText' => '#14532d', 'grad' => 'linear-gradient(135deg, #0f3d1e 0%, #15803d 100%)'],
        'blue'    => ['accent' => '#1d4ed8', 'soft' => '#eff6ff', 'border' => '#bfdbfe', 'badgeText' => '#1e40af', 'grad' => 'linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%)'],
    ];
    $st = $toneStyles[$tone] ?? $toneStyles['emerald'];
    $logoUrl = url('assets/frontoffice/img/logo.png');

    $copyText = "REPORTE DE ERROR - CONSULTA MIS INMUEBLES S.A.S.\n"
        . "Tipo: " . ($report['type_label'] ?? ('HTTP ' . $code)) . "\n"
        . "URL: " . ($report['method'] ?? 'GET') . ' ' . ($report['url'] ?? '') . "\n"
        . "Ruta / Contexto: " . ($report['route_name'] ?? 'N/A') . ' (' . strtoupper($report['context'] ?? 'frontoffice') . ")\n"
        . "Archivo: " . ($report['location'] ?? 'N/A') . "\n"
        . "Usuario / IP: " . ($report['user_label'] ?? 'N/A') . ' | IP ' . ($report['ip'] ?? 'N/A') . "\n"
        . "Fecha: " . ($report['occurred_at'] ?? date('d/m/Y H:i:s')) . "\n"
        . "Detalle: " . ($report['message'] ?? '') . "\n"
        . "Solución sugerida: " . ($report['suggestion'] ?? '');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Error {{ $code }} - {{ $errorTitle ?? 'Incidencia' }} | Consulta Mis Inmuebles S.A.S.</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; }

        /* Barra superior corporativa */
        .cmi-err-topbar {
            background: linear-gradient(135deg, #0b2c17 0%, #14532d 55%, #166534 100%);
            color: #ffffff;
            border-bottom: 3px solid #eab308;
            padding: 12px 24px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .12);
        }
        .cmi-err-topbar-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .cmi-err-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
        }
        .cmi-err-brand-logo {
            height: 40px;
            width: auto;
            background: #ffffff;
            padding: 4px 10px;
            border-radius: 10px;
            display: block;
        }
        .cmi-err-brand-text strong {
            display: block;
            font-size: 0.96rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #ffffff;
        }
        .cmi-err-brand-text small {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #fde047;
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .cmi-err-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .cmi-err-nav a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 9px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #ffffff;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            transition: background .16s ease, transform .16s ease;
        }
        .cmi-err-nav a:hover {
            background: rgba(255, 255, 255, .24);
            transform: translateY(-1px);
        }
        .cmi-err-nav a.is-gold {
            background: #eab308;
            border-color: #facc15;
            color: #0f172a;
        }

        /* Contenedor principal */
        .cmi-err-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 18px 44px;
            background:
                radial-gradient(circle at 12% 18%, rgba(21, 128, 61, .08) 0%, transparent 45%),
                radial-gradient(circle at 88% 82%, rgba(234, 179, 8, .09) 0%, transparent 45%),
                #f1f5f9;
        }
        .cmi-err-wrap {
            width: 100%;
            max-width: 860px;
        }

        /* Tarjeta principal */
        .cmi-err-card {
            background: #ffffff;
            border-radius: 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 50px rgba(15, 23, 42, .08);
            overflow: hidden;
        }
        .cmi-err-hero {
            padding: 36px 34px 28px;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
            position: relative;
        }
        .cmi-err-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 6px;
            background: {{ $st['grad'] }};
        }
        .cmi-err-icon-wrap {
            width: 78px;
            height: 78px;
            border-radius: 22px;
            margin: 0 auto 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: {{ $st['soft'] }};
            border: 1px solid {{ $st['border'] }};
            color: {{ $st['accent'] }};
            box-shadow: 0 10px 24px rgba(15, 23, 42, .06);
        }
        .cmi-err-code-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
            background: {{ $st['soft'] }};
            color: {{ $st['badgeText'] }};
            border: 1px solid {{ $st['border'] }};
            margin-bottom: 12px;
        }
        .cmi-err-code-big {
            font-size: clamp(2.8rem, 7vw, 4.4rem);
            font-weight: 900;
            line-height: 1;
            margin: 0 0 10px;
            letter-spacing: -0.04em;
            background: {{ $st['grad'] }};
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .cmi-err-title {
            margin: 0 0 10px;
            font-size: clamp(1.25rem, 3vw, 1.65rem);
            font-weight: 800;
            color: #0f172a;
            line-height: 1.25;
        }
        .cmi-err-desc {
            margin: 0 auto;
            max-width: 600px;
            font-size: 0.96rem;
            line-height: 1.65;
            color: #475569;
        }

        /* Botones de acción principales */
        .cmi-err-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 11px;
            margin-top: 24px;
        }
        .cmi-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: transform .16s ease, box-shadow .16s ease, opacity .16s ease;
            line-height: 1.2;
        }
        .cmi-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, .12);
        }
        .cmi-btn-primary {
            background: linear-gradient(135deg, #14532d 0%, #15803d 100%);
            color: #ffffff;
        }
        .cmi-btn-dark {
            background: #0f172a;
            color: #ffffff;
        }
        .cmi-btn-blue {
            background: #1d4ed8;
            color: #ffffff;
        }
        .cmi-btn-outline {
            background: #ffffff;
            color: #1e293b;
            border-color: #cbd5e1;
        }
        .cmi-btn-outline:hover {
            border-color: #15803d;
            color: #14532d;
            background: #f0fdf4;
        }
        .cmi-btn-wa {
            background: #16a34a;
            color: #ffffff;
        }

        /* Accesos rápidos contextuales */
        .cmi-err-shortcuts {
            padding: 20px 30px;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
        }
        .cmi-err-shortcuts-lbl {
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #64748b;
            text-align: center;
            margin: 0 0 12px;
        }
        .cmi-err-shortcuts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 10px;
        }
        .cmi-err-shortcut {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            font-size: 0.82rem;
            font-weight: 700;
            transition: border-color .15s ease, color .15s ease, background .15s ease;
        }
        .cmi-err-shortcut:hover {
            border-color: #15803d;
            color: #14532d;
            background: #f0fdf4;
        }

        /* Panel exclusivo de Diagnóstico para Administradores */
        .cmi-admin-panel {
            margin-top: 20px;
            background: #ffffff;
            border-radius: 18px;
            border: 1.5px solid #fecaca;
            box-shadow: 0 14px 36px rgba(153, 27, 27, .08);
            overflow: hidden;
        }
        .cmi-admin-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 22px;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
        }
        .cmi-admin-head-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.92rem;
            font-weight: 800;
        }
        .cmi-admin-notif-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            background: rgba(34, 197, 94, .2);
            border: 1px solid rgba(134, 239, 172, .4);
            color: #bbf7d0;
        }
        .cmi-admin-body {
            padding: 20px 22px;
        }
        .cmi-admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }
        .cmi-admin-kv {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 13px;
        }
        .cmi-admin-kv span {
            display: block;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #64748b;
            margin-bottom: 4px;
        }
        .cmi-admin-kv strong, .cmi-admin-kv code {
            display: block;
            font-size: 0.83rem;
            color: #0f172a;
            word-break: break-all;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        .cmi-admin-kv strong {
            font-family: inherit;
        }
        .cmi-admin-msg {
            padding: 12px 14px;
            border-radius: 10px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 0.84rem;
            line-height: 1.55;
            margin-bottom: 12px;
            word-break: break-word;
        }
        .cmi-admin-fix {
            padding: 12px 14px;
            border-radius: 10px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #14532d;
            font-size: 0.85rem;
            line-height: 1.55;
            margin-bottom: 16px;
        }
        .cmi-admin-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .cmi-admin-actions .cmi-btn {
            padding: 8px 14px;
            font-size: 0.8rem;
            border-radius: 9px;
        }

        /* Pie de página */
        .cmi-err-footer {
            text-align: center;
            padding: 18px 20px;
            font-size: 0.8rem;
            color: #64748b;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
        }
        .cmi-err-footer strong { color: #14532d; }

        @media (max-width: 640px) {
            .cmi-err-topbar { padding: 10px 14px; }
            .cmi-err-hero { padding: 26px 18px 22px; }
            .cmi-err-shortcuts { padding: 16px; }
            .cmi-admin-body { padding: 14px; }
            .cmi-btn { width: 100%; }
            .cmi-admin-actions .cmi-btn { width: auto; flex: 1 1 auto; }
        }
    </style>
</head>
<body>
    <header class="cmi-err-topbar">
        <div class="cmi-err-topbar-inner">
            <a href="{{ $isBackoffice ? url('/administracion') : url('/') }}" class="cmi-err-brand">
                <img src="{{ $logoUrl }}" alt="Consulta Mis Inmuebles" class="cmi-err-brand-logo" onerror="this.style.display='none'">
                <span class="cmi-err-brand-text">
                    <strong>Consulta Mis Inmuebles S.A.S.</strong>
                    <small>{{ $isBackoffice ? 'Panel Administrativo (Backoffice)' : 'Portal Inmobiliario · Colombia' }}</small>
                </span>
            </a>

            <nav class="cmi-err-nav" aria-label="Navegación rápida">
                @if($isBackoffice)
                    <a href="{{ url('/administracion') }}">Dashboard</a>
                    <a href="{{ url('/property') }}">Inmuebles</a>
                    <a href="{{ url('/notification/inbox') }}">Notificaciones</a>
                    <a href="{{ url('/') }}" class="is-gold">Sitio Web</a>
                @else
                    <a href="{{ url('/') }}">Inicio</a>
                    <a href="{{ url('/inmuebles') }}">Inmuebles</a>
                    <a href="{{ url('/servicios') }}">Servicios</a>
                    <a href="{{ url('/contactanos') }}">Contáctanos</a>
                    <a href="{{ url('/pagos') }}" class="is-gold">Pagos</a>
                @endif
            </nav>
        </div>
    </header>

    <main class="cmi-err-main">
        <div class="cmi-err-wrap">
            <section class="cmi-err-card" aria-labelledby="cmi-err-heading">
                <div class="cmi-err-hero">
                    <div class="cmi-err-icon-wrap" aria-hidden="true">
                        @yield('error_svg')
                    </div>
                    <div>
                        <span class="cmi-err-code-pill">
                            {{ $isBackoffice ? 'Backoffice · ' : '' }}Código HTTP {{ $code }}
                        </span>
                    </div>
                    <div class="cmi-err-code-big">{{ $code }}</div>
                    <h1 id="cmi-err-heading" class="cmi-err-title">{{ $errorTitle ?? 'Ha ocurrido un inconveniente' }}</h1>
                    <p class="cmi-err-desc">{{ $errorDescription ?? 'No pudimos completar tu solicitud en este momento. Nuestro equipo ya fue informado para revisarlo.' }}</p>
                    @yield('error_extra')

                    <div class="cmi-err-actions">
                        @if($isBackoffice)
                            <a href="{{ url('/administracion') }}" class="cmi-btn cmi-btn-primary">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                Volver al Dashboard
                            </a>
                        @else
                            <a href="{{ url('/') }}" class="cmi-btn cmi-btn-primary">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                Ir a la Página Principal
                            </a>
                        @endif

                        @if($code === 419 || $code === 500 || $code === 503)
                            <button type="button" onclick="window.location.reload()" class="cmi-btn cmi-btn-dark">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                                Reintentar / Recargar
                            </button>
                        @endif

                        @if($code === 401)
                            <a href="{{ url('/iniciar-sesion') }}" class="cmi-btn cmi-btn-blue">
                                Iniciar Sesión
                            </a>
                        @endif

                        <button type="button" onclick="if(history.length > 1){history.back();}else{window.location.href='{{ $isBackoffice ? url('/administracion') : url('/') }}';}" class="cmi-btn cmi-btn-outline">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                            Página Anterior
                        </button>

                        @if(!$isBackoffice)
                            <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, encontré un error ' . $code . ' en ' . ($report['url'] ?? '')) }}" target="_blank" rel="noopener" class="cmi-btn cmi-btn-wa">
                                Soporte WhatsApp
                            </a>
                        @endif
                    </div>
                </div>

                <div class="cmi-err-shortcuts">
                    <p class="cmi-err-shortcuts-lbl">{{ $isBackoffice ? 'Accesos Rápidos del Panel Administrativo' : 'Explora Consulta Mis Inmuebles' }}</p>
                    <div class="cmi-err-shortcuts-grid">
                        @if($isBackoffice)
                            <a href="{{ url('/property') }}" class="cmi-err-shortcut">Portafolio de Inmuebles</a>
                            <a href="{{ url('/user') }}" class="cmi-err-shortcut">Gestión de Usuarios</a>
                            <a href="{{ url('/juridica/contrataciones') }}" class="cmi-err-shortcut">Jurídica y Contratos</a>
                            <a href="{{ url('/agenda') }}" class="cmi-err-shortcut">Agenda de Visitas</a>
                        @else
                            <a href="{{ url('/inmuebles-en-arriendo') }}" class="cmi-err-shortcut">Inmuebles en Arriendo</a>
                            <a href="{{ url('/inmuebles-en-venta') }}" class="cmi-err-shortcut">Inmuebles en Venta</a>
                            <a href="{{ url('/servicios') }}" class="cmi-err-shortcut">Avalúos y Servicios</a>
                            <a href="{{ url('/entidades') }}" class="cmi-err-shortcut">Directorio de Entidades</a>
                        @endif
                    </div>
                </div>
            </section>

            {{-- PANEL EXCLUSIVO PARA ADMINISTRADORES (Tipo de error, URL exacta, ubicación y solución) --}}
            @if($isAdmin)
                <aside class="cmi-admin-panel" aria-label="Diagnóstico técnico para administradores">
                    <div class="cmi-admin-head">
                        <div class="cmi-admin-head-title">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            <span>Diagnóstico Exclusivo para Administradores</span>
                        </div>
                        <span class="cmi-admin-notif-badge">
                            @if(($report['notified_admins'] ?? 0) > 0)
                                ✓ Notificado a {{ $report['notified_admins'] }} administrador(es)
                            @elseif(!empty($report['notified_recently']))
                                ✓ Alerta ya enviada a administradores
                            @else
                                Registro técnico activo
                            @endif
                        </span>
                    </div>

                    <div class="cmi-admin-body">
                        <div class="cmi-admin-grid">
                            <div class="cmi-admin-kv">
                                <span>Tipo de Error</span>
                                <strong>{{ $report['type_label'] ?? ('Error HTTP ' . $code) }}</strong>
                            </div>
                            <div class="cmi-admin-kv">
                                <span>URL del Error ({{ $report['method'] ?? 'GET' }})</span>
                                <code>{{ $report['url'] ?? 'No disponible' }}</code>
                            </div>
                            <div class="cmi-admin-kv">
                                <span>Ruta / Entorno</span>
                                <code>{{ $report['route_name'] ?? 'Sin ruta' }} · {{ strtoupper($report['context'] ?? 'frontoffice') }}</code>
                            </div>
                            <div class="cmi-admin-kv">
                                <span>Archivo y Línea</span>
                                <code>{{ $report['location'] ?? 'No disponible' }}</code>
                            </div>
                            <div class="cmi-admin-kv">
                                <span>Usuario y Dirección IP</span>
                                <strong>{{ $report['user_label'] ?? 'Visitante' }} · {{ $report['ip'] ?? '—' }}</strong>
                            </div>
                            <div class="cmi-admin-kv">
                                <span>Fecha y Hora</span>
                                <strong>{{ $report['occurred_at'] ?? date('d/m/Y H:i:s') }}</strong>
                            </div>
                        </div>

                        <div class="cmi-admin-msg">
                            <strong>Detalle técnico:</strong> {{ $report['message'] ?? 'Sin mensaje adicional.' }}
                        </div>

                        <div class="cmi-admin-fix">
                            <strong>Solución / Acción sugerida:</strong> {{ $report['suggestion'] ?? 'Revisar logs del servidor.' }}
                        </div>

                        <textarea id="cmiErrCopyPayload" style="position:absolute;left:-9999px;top:-9999px;" readonly>{{ $copyText }}</textarea>

                        <div class="cmi-admin-actions">
                            <button type="button" id="cmiErrCopyBtn" class="cmi-btn cmi-btn-dark" onclick="cmiCopyErrorReport()">
                                Copiar Diagnóstico Completo
                            </button>
                            <a href="{{ url('/notification/inbox') }}" class="cmi-btn cmi-btn-blue">
                                Ver Bandeja de Notificaciones
                            </a>
                            @if($code >= 500 || $code === 419)
                                <a href="{{ url('/depurar') }}" class="cmi-btn cmi-btn-primary">
                                    Limpiar Caché (/depurar)
                                </a>
                            @endif
                            <button type="button" onclick="window.location.reload()" class="cmi-btn cmi-btn-outline">
                                Reintentar esta URL
                            </button>
                        </div>
                    </div>
                </aside>
            @endif
        </div>
    </main>

    <footer class="cmi-err-footer">
        <strong>Consulta Mis Inmuebles S.A.S.</strong> · NIT 901.575.056-8 · Ibagué, Tolima, Colombia · WhatsApp +57 320 305 2255
    </footer>

    @if($isAdmin)
    <script>
        function cmiCopyErrorReport() {
            var ta = document.getElementById('cmiErrCopyPayload');
            var btn = document.getElementById('cmiErrCopyBtn');
            if (!ta) return;
            var text = ta.value;
            var done = function() {
                if (btn) {
                    var orig = btn.textContent;
                    btn.textContent = '✓ Diagnóstico copiado';
                    setTimeout(function() { btn.textContent = orig; }, 2200);
                }
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(done).catch(function() {
                    ta.select(); document.execCommand('copy'); done();
                });
            } else {
                ta.select(); document.execCommand('copy'); done();
            }
        }
    </script>
    @endif
</body>
</html>
