<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Verificación Oficial de Carnet · {{ $card['fullname'] }} | Consulta Mis Inmuebles S.A.S.</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: linear-gradient(155deg, #0d3b1e 0%, #14532d 48%, #2e7d32 100%);
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 14px;
        }
        .v-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.34);
        }
        .v-top {
            position: relative;
            background: linear-gradient(135deg, #14532d 0%, #1b5e20 55%, #6eb04f 100%);
            padding: 22px 20px 58px 20px;
            text-align: center;
            border-top: 5px solid #d4a62a;
        }
        .v-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        .v-brand img { width: 26px; height: 26px; background: #fff; border-radius: 50%; padding: 2px; }
        .v-brand span { color: #ffffff; font-size: 12px; font-weight: 800; letter-spacing: 0.3px; }
        .v-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.3px;
        }
        .v-status.is-ok { background: #dcfce7; color: #14532d; border: 1px solid #86efac; }
        .v-status.is-off { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .v-avatar-wrap {
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: #a3d95c;
            padding: 5px;
            margin: -56px auto 12px auto;
            position: relative;
            z-index: 2;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.2);
        }
        .v-avatar-in {
            width: 100%; height: 100%;
            border-radius: 50%;
            background: #ffffff;
            padding: 3px;
        }
        .v-avatar-in img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: block; }
        .v-body { padding: 0 22px 24px 22px; text-align: center; }
        .v-name { margin: 0; font-size: 21px; font-weight: 800; color: #0f172a; }
        .v-role { margin: 4px 0 14px 0; font-size: 13px; font-weight: 800; color: #1b5e20; text-transform: uppercase; letter-spacing: 0.5px; }
        .v-list {
            text-align: left;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px 15px;
            margin-bottom: 16px;
        }
        .v-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 7px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }
        .v-row:last-child { border-bottom: none; }
        .v-row span { color: #64748b; font-weight: 600; }
        .v-row strong { color: #0f172a; text-align: right; word-break: break-word; }
        .v-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 12px; }
        .v-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 11px 12px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            color: #ffffff;
        }
        .v-btn-wa { background: #16a34a; }
        .v-btn-mail { background: #1d4ed8; }
        .v-btn-web { grid-column: 1 / -1; background: #14532d; }
        .v-foot {
            font-size: 11px;
            color: #64748b;
            line-height: 1.5;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
        }
    </style>
</head>
<body>
    @php
        $waDigits = preg_replace('/\D+/', '', (string) $card['phone']);
        if (strlen($waDigits) === 10) { $waDigits = '57' . $waDigits; }
        $waUrl = 'https://wa.me/' . ($waDigits ?: '573203052255') . '?text=' . rawurlencode('Hola ' . $card['fullname'] . ', verifiqué tu carnet corporativo de Consulta Mis Inmuebles S.A.S. y quisiera más información.');
        $agentUrl = !empty($card['user']->slug) ? url('detalle-de-agente/' . $card['user']->slug) : url('/');
    @endphp
    <div class="v-card">
        <div class="v-top">
            <div class="v-brand">
                @if(!empty($card['assets']['logo_data_uri']))
                    <img src="{{ $card['assets']['logo_data_uri'] }}" alt="CMI">
                @endif
                <span>{{ $card['config']['company_name'] }}</span>
            </div>
            <div>
                @if($card['active'])
                    <span class="v-status is-ok">&#10004; CREDENCIAL ACTIVA Y VERIFICADA</span>
                @else
                    <span class="v-status is-off">&#10006; CREDENCIAL NO VIGENTE / INACTIVA</span>
                @endif
            </div>
        </div>

        <div class="v-avatar-wrap">
            <div class="v-avatar-in">
                <img src="{{ $card['photo_data_uri'] }}" alt="{{ $card['fullname'] }}">
            </div>
        </div>

        <div class="v-body">
            <h1 class="v-name">{{ $card['fullname'] }}</h1>
            <div class="v-role">{{ $card['primary_title'] }}</div>

            <div class="v-list">
                <div class="v-row"><span>Identificación</span><strong>{{ $card['doc_display'] }}</strong></div>
                <div class="v-row"><span>Código ID</span><strong>{{ $card['emp_code'] }}</strong></div>
                <div class="v-row"><span>Celular Corporativo</span><strong>{{ $card['phone'] }}</strong></div>
                <div class="v-row"><span>Correo Corporativo</span><strong>{{ $card['email'] }}</strong></div>
                <div class="v-row"><span>Sede</span><strong>{{ $card['location'] }}</strong></div>
                <div class="v-row"><span>Entidad</span><strong>{{ $card['config']['company_name'] }}</strong></div>
                <div class="v-row"><span>NIT</span><strong>{{ $card['config']['nit'] }}</strong></div>
            </div>

            <div class="v-actions">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="v-btn v-btn-wa">WhatsApp</a>
                <a href="mailto:{{ $card['email'] }}" class="v-btn v-btn-mail">Enviar Correo</a>
                @if($card['active'] && !empty($card['user']->slug))
                    <a href="{{ $agentUrl }}" class="v-btn v-btn-web">Ver Perfil y Propiedades · {{ $card['website'] }}</a>
                @else
                    <a href="{{ url('/') }}" class="v-btn v-btn-web">Ir a {{ $card['website'] }}</a>
                @endif
            </div>

            <div class="v-foot">
                {{ $card['config']['company_address'] }}<br>
                Línea Oficial: {{ $card['config']['company_phone'] }} · {{ $card['config']['company_email'] }}
            </div>
        </div>
    </div>
</body>
</html>
