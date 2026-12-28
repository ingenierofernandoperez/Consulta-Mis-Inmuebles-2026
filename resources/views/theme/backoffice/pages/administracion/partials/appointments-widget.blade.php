@php
    $dashAppointments = collect();
    $dashTodayCount = 0;
    $__apptPrivate = !empty($roleDashboard['appointments_private']);
    $__apptUser = auth()->user();
    try {
        \App\Models\AgendaAppointment::ensureSchemaReady();
        $todayStr = \Carbon\Carbon::today()->format('Y-m-d');
        $apptQuery = \App\Models\AgendaAppointment::with(['property', 'service', 'agent'])
            ->whereDate('appointment_date', '>=', $todayStr)
            ->whereNotIn('status', ['cancelada', 'realizada']);

        if ($__apptPrivate && $__apptUser) {
            $apptQuery->visibleForUser($__apptUser);
        }

        $dashAppointments = $apptQuery
            ->orderBy('appointment_date', 'ASC')
            ->orderBy('start_time', 'ASC')
            ->limit(9)
            ->get();
        $dashTodayCount = $dashAppointments->filter(fn($a) => $a->dateString() === $todayStr)->count();
    } catch (\Throwable $e) {
        $dashAppointments = collect();
    }

    $gcalCfg = \App\Support\GoogleCalendarConfig::load();
    $gcalMode = $gcalCfg['default_mode'] ?? 'MONTH';
    $__userCalEmail = ($__apptPrivate && $__apptUser && !empty($__apptUser->email) && filter_var($__apptUser->email, FILTER_VALIDATE_EMAIL))
        ? trim((string) $__apptUser->email)
        : '';

    if ($__userCalEmail !== '') {
        $gcalUrls = [
            'all' => [
                'MONTH' => \App\Support\GoogleCalendarConfig::buildEmbedUrlForEmail($__userCalEmail, 'MONTH'),
                'WEEK' => \App\Support\GoogleCalendarConfig::buildEmbedUrlForEmail($__userCalEmail, 'WEEK'),
                'AGENDA' => \App\Support\GoogleCalendarConfig::buildEmbedUrlForEmail($__userCalEmail, 'AGENDA'),
            ],
            'agency' => [
                'MONTH' => \App\Support\GoogleCalendarConfig::buildEmbedUrlForEmail($__userCalEmail, 'MONTH'),
                'WEEK' => \App\Support\GoogleCalendarConfig::buildEmbedUrlForEmail($__userCalEmail, 'WEEK'),
                'AGENDA' => \App\Support\GoogleCalendarConfig::buildEmbedUrlForEmail($__userCalEmail, 'AGENDA'),
            ],
            'appraisal' => [
                'MONTH' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('MONTH', 'appraisal'),
                'WEEK' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('WEEK', 'appraisal'),
                'AGENDA' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('AGENDA', 'appraisal'),
            ],
        ];
    } else {
        $gcalUrls = [
            'all' => [
                'MONTH' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('MONTH', 'all'),
                'WEEK' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('WEEK', 'all'),
                'AGENDA' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('AGENDA', 'all'),
            ],
            'agency' => [
                'MONTH' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('MONTH', 'agency'),
                'WEEK' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('WEEK', 'agency'),
                'AGENDA' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('AGENDA', 'agency'),
            ],
            'appraisal' => [
                'MONTH' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('MONTH', 'appraisal'),
                'WEEK' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('WEEK', 'appraisal'),
                'AGENDA' => \App\Support\GoogleCalendarConfig::buildEmbedUrl('AGENDA', 'appraisal'),
            ],
        ];
    }
    $gcalInitialUrl = $gcalUrls['all'][$gcalMode] ?? $gcalUrls['all']['MONTH'];
    $hasIcsConnected = \App\Support\GoogleCalendarConfig::getIcsUrl() !== '';
    $canConfigGcal = auth()->check() && \App\Services\AccessMatrixService::canPerformAction(auth()->user(), 'agenda', 'manage');
    $quickGcalParams = [
        'action' => 'TEMPLATE',
        'text' => 'Visita / Cita — Consulta Mis Inmuebles S.A.S.',
        'ctz' => 'America/Bogota',
        'location' => \App\Models\AgendaAppointment::defaultOfficeAddress(),
        'details' => "Consulta Mis Inmuebles S.A.S.\nWhatsApp Inmobiliaria: +57 320 305 2255\nWhatsApp Avalúos R.A.A.: +57 310 867 7862 · www.avaluadorfernandoperez.com",
    ];
    if ($__userCalEmail !== '') {
        $quickGcalParams['add'] = $__userCalEmail;
    }
    $quickGcalEventUrl = 'https://calendar.google.com/calendar/render?' . http_build_query($quickGcalParams);
@endphp

<style>
    .cmi-gcal-hub {
        background: #ffffff;
        border: 1px solid #cce3d2;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        margin-bottom: 24px;
        overflow: hidden;
    }
    .cmi-gcal-head {
        background: linear-gradient(135deg, #0b2416 0%, #14532d 55%, #1b5e20 100%);
        color: #ffffff;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .cmi-gcal-head-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .cmi-gcal-ico {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #fde047;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .cmi-gcal-head h5 {
        margin: 0 !important;
        font-size: 16.5px;
        font-weight: 800;
        color: #ffffff !important;
        line-height: 1.25;
    }
    .cmi-gcal-head small {
        display: block;
        color: rgba(255, 255, 255, 0.84);
        font-size: 12px;
        margin-top: 2px;
    }
    .cmi-gcal-head-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }
    .cmi-gcal-hbtn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 12px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff !important;
        transition: all 0.16s ease;
    }
    .cmi-gcal-hbtn:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff !important;
    }
    .cmi-gcal-hbtn.is-gold {
        background: #fde047;
        border-color: #fde047;
        color: #0f172a !important;
    }
    .cmi-gcal-hbtn.is-gold:hover {
        background: #fef08a;
        color: #0f172a !important;
    }
    .cmi-gcal-hbtn.is-green {
        background: #22c55e;
        border-color: #16a34a;
        color: #ffffff !important;
    }
    .cmi-gcal-hbtn i { font-size: 16px; }

    .cmi-gcal-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 11px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .cmi-gcal-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .cmi-gcal-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 13px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b !important;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .cmi-gcal-tab:hover { border-color: #1b5e20; color: #1b5e20 !important; }
    .cmi-gcal-tab.is-active {
        background: #1b5e20 !important;
        border-color: #14532d !important;
        color: #ffffff !important;
        box-shadow: 0 3px 10px rgba(27, 94, 32, 0.24);
    }
    .cmi-gcal-tab i { font-size: 16px; }

    .cmi-gcal-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }
    .cmi-gcal-pill {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155 !important;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .cmi-gcal-pill.is-active {
        background: #0f172a !important;
        border-color: #0f172a !important;
        color: #ffffff !important;
    }
    .cmi-gcal-pill.is-app.is-active {
        background: #7e22ce !important;
        border-color: #6b21a8 !important;
    }

    .cmi-gcal-config-drawer {
        display: none;
        padding: 16px 20px;
        background: #f0fdf4;
        border-bottom: 1px solid #86efac;
    }
    .cmi-gcal-config-drawer.is-open { display: block; }
    .cmi-gcal-cfg-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    @media (max-width: 768px) { .cmi-gcal-cfg-grid { grid-template-columns: minmax(0, 1fr); } }
    .cmi-gcal-cfg-field label {
        display: block;
        font-size: 12px;
        font-weight: 800;
        color: #14532d;
        margin-bottom: 4px;
    }
    .cmi-gcal-cfg-input {
        width: 100%;
        box-sizing: border-box;
        height: 38px !important;
        padding: 6px 10px !important;
        border: 1px solid #86efac !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 13px !important;
        margin: 0 !important;
    }

    .cmi-gcal-pane { display: none; padding: 16px 18px; }
    .cmi-gcal-pane.is-active { display: block; }
    .cmi-gcal-frame-wrap {
        position: relative;
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        background: #f8fafc;
    }
    .cmi-gcal-iframe {
        width: 100%;
        height: 560px;
        border: 0;
        display: block;
    }
    @media (max-width: 767px) {
        .cmi-gcal-iframe { height: 440px; }
        .cmi-gcal-pane { padding: 12px; }
    }
    .cmi-gcal-note {
        margin-top: 10px;
        padding: 9px 13px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        font-size: 12px;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }
    .cmi-gcal-sync-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
    }
    .cmi-gcal-sync-badge.is-on { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
    .cmi-gcal-sync-badge.is-off { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

    #cmiDashFullCalendar .fc-toolbar { flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
    #cmiDashFullCalendar .fc-toolbar h2 { font-size: 17px; font-weight: 800; color: #14532d; text-transform: capitalize; }
    #cmiDashFullCalendar .fc-button-primary {
        background: #1b5e20 !important;
        border-color: #14532d !important;
        color: #ffffff !important;
        border-radius: 7px !important;
        font-weight: 700;
    }
</style>

<div class="cmi-gcal-hub" id="cmiDashboardGoogleCalendar">
    {{-- Encabezado --}}
    <div class="cmi-gcal-head">
        <div class="cmi-gcal-head-left">
            <span class="cmi-gcal-ico"><i class="material-icons" style="font-size:24px;">event</i></span>
            <div>
                <h5>
                    {{ $__apptPrivate ? 'Mi Agenda Privada de Visitas y Citas' : 'Google Calendar & Agenda de Visitas' }}
                    @if($__apptPrivate)
                        <span style="display:inline-block;margin-left:6px;padding:2px 8px;border-radius:999px;background:rgba(254,240,138,.2);border:1px solid rgba(254,240,138,.45);color:#fef08a;font-size:10.5px;font-weight:800;vertical-align:middle;">Privado · Solo tus citas</span>
                    @endif
                </h5>
                <small>
                    {{ $dashTodayCount }} {{ $dashTodayCount === 1 ? 'cita para hoy' : 'citas para hoy' }}
                    @if(!$__apptPrivate)
                        · Calendarios: <strong>{{ $gcalCfg['primary_calendar_id'] }}</strong>
                        @if(!empty($gcalCfg['include_appraisal_in_embed']) && !empty($gcalCfg['appraisal_calendar_id']))
                            + <strong>{{ $gcalCfg['appraisal_calendar_id'] }}</strong>
                        @endif
                    @else
                        · Mostrando exclusivamente las visitas y citas vinculadas a tu usuario
                    @endif
                </small>
            </div>
        </div>
        <div class="cmi-gcal-head-actions">
            <a href="{{ $quickGcalEventUrl }}" target="_blank" rel="noopener noreferrer" class="cmi-gcal-hbtn is-gold" title="Crear nuevo evento directo en Google Calendar">
                <i class="material-icons">add_circle</i><span>+ Evento Google</span>
            </a>
            <a href="https://calendar.google.com/calendar/u/0/r" target="_blank" rel="noopener noreferrer" class="cmi-gcal-hbtn" title="Abrir Google Calendar en nueva pestaña">
                <i class="material-icons">open_in_new</i><span>Google Calendar</span>
            </a>
            <a href="{{ route('backoffice.agenda.index') }}" class="cmi-gcal-hbtn is-green" title="Abrir gestor completo de Agenda CMI">
                <i class="material-icons">calendar_month</i><span>Gestionar Agenda</span>
            </a>
            @if($canConfigGcal)
                <button type="button" id="btnToggleGcalCfg" class="cmi-gcal-hbtn" title="Configurar calendarios o enlace ICS">
                    <i class="material-icons">settings</i><span>Configurar</span>
                </button>
            @endif
        </div>
    </div>

    {{-- Drawer de Configuración de Google Calendar (Admin / Secretario) --}}
    @if($canConfigGcal)
        <div class="cmi-gcal-config-drawer" id="cmiGcalConfigDrawer">
            <form method="POST" action="{{ route('backoffice.agenda.gcal_config') }}" style="margin:0;">
                @csrf
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
                    <strong style="color:#14532d;font-size:13.5px;"><i class="material-icons" style="font-size:17px;vertical-align:middle;">tune</i> Conectar Cuentas de Google Calendar y Sincronización Anti-Cruces (.ics)</strong>
                    <span class="cmi-gcal-sync-badge {{ $hasIcsConnected ? 'is-on' : 'is-off' }}">
                        <i class="material-icons" style="font-size:13px;">{{ $hasIcsConnected ? 'check_circle' : 'info' }}</i>
                        {{ $hasIcsConnected ? 'Feed ICS activo (valida eventos manuales de Google)' : 'Feed ICS opcional no configurado' }}
                    </span>
                </div>
                <div class="cmi-gcal-cfg-grid">
                    <div class="cmi-gcal-cfg-field">
                        <label for="gcal_primary_id">Correo / ID Google Calendar Inmobiliaria</label>
                        <input type="text" id="gcal_primary_id" name="primary_calendar_id" class="cmi-gcal-cfg-input browser-default"
                            value="{{ $gcalCfg['primary_calendar_id'] }}" placeholder="consultamisinmuebles@gmail.com" required>
                    </div>
                    <div class="cmi-gcal-cfg-field">
                        <label for="gcal_appraisal_id">Correo / ID Google Calendar Avalúos R.A.A.</label>
                        <input type="text" id="gcal_appraisal_id" name="appraisal_calendar_id" class="cmi-gcal-cfg-input browser-default"
                            value="{{ $gcalCfg['appraisal_calendar_id'] }}" placeholder="avaluadorfernandoperez@gmail.com">
                    </div>
                    <div class="cmi-gcal-cfg-field">
                        <label for="gcal_custom_embed">URL de Embed o código &lt;iframe&gt; personalizado (opcional)</label>
                        <input type="text" id="gcal_custom_embed" name="custom_embed_url" class="cmi-gcal-cfg-input browser-default"
                            value="{{ $gcalCfg['custom_embed_url'] }}" placeholder="https://calendar.google.com/calendar/embed?src=...">
                    </div>
                    <div class="cmi-gcal-cfg-field">
                        <label for="gcal_ics_url">Dirección secreta en formato iCal (.ics) para evitar cruces en web</label>
                        <input type="url" id="gcal_ics_url" name="ics_url" class="cmi-gcal-cfg-input browser-default"
                            value="{{ $gcalCfg['ics_url'] }}" placeholder="https://calendar.google.com/calendar/ical/.../basic.ics">
                    </div>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-top:12px;">
                    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:16px;">
                        <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;font-size:12.5px;font-weight:700;color:#14532d;margin:0;">
                            <input type="checkbox" name="include_appraisal_in_embed" value="1" {{ !empty($gcalCfg['include_appraisal_in_embed']) ? 'checked' : '' }}
                                style="position:static;opacity:1;pointer-events:auto;width:16px;height:16px;accent-color:#1b5e20;">
                            <span>Mostrar también calendario de Avalúos R.A.A.</span>
                        </label>
                        <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:#14532d;margin:0;">
                            <span>Vista inicial:</span>
                            <select name="default_mode" class="browser-default" style="height:32px;border:1px solid #86efac;border-radius:7px;padding:0 8px;background:#fff;color:#0f172a;font-weight:700;">
                                <option value="MONTH" {{ $gcalMode === 'MONTH' ? 'selected' : '' }}>Mes</option>
                                <option value="WEEK" {{ $gcalMode === 'WEEK' ? 'selected' : '' }}>Semana</option>
                                <option value="AGENDA" {{ $gcalMode === 'AGENDA' ? 'selected' : '' }}>Agenda</option>
                            </select>
                        </label>
                    </div>
                    <div style="display:flex;gap:8px;">
                        <button type="button" class="btn btn-small grey lighten-3 black-text" onclick="document.getElementById('cmiGcalConfigDrawer').classList.remove('is-open')">Cerrar</button>
                        <button type="submit" class="btn btn-small green darken-3 white-text" style="border-radius:8px;">Guardar Configuración</button>
                    </div>
                </div>
            </form>
        </div>
    @endif

    {{-- Barra de pestañas y controles de vista --}}
    <div class="cmi-gcal-bar">
        <div class="cmi-gcal-tabs" role="tablist">
            <button type="button" class="cmi-gcal-tab is-active" data-gcal-pane="paneGoogleCal">
                <i class="material-icons">event_available</i> Google Calendar
            </button>
            <button type="button" class="cmi-gcal-tab" data-gcal-pane="paneInternalCal">
                <i class="material-icons">calendar_month</i> Calendario Interno CMI
            </button>
            <button type="button" class="cmi-gcal-tab" data-gcal-pane="paneUpcomingList">
                <i class="material-icons">view_agenda</i> Próximas Citas ({{ $dashAppointments->count() }})
            </button>
        </div>

        <div class="cmi-gcal-controls" id="cmiGcalLiveControls">
            <button type="button" class="cmi-gcal-pill {{ $gcalMode === 'MONTH' ? 'is-active' : '' }}" data-gc-mode="MONTH">Mes</button>
            <button type="button" class="cmi-gcal-pill {{ $gcalMode === 'WEEK' ? 'is-active' : '' }}" data-gc-mode="WEEK">Semana</button>
            <button type="button" class="cmi-gcal-pill {{ $gcalMode === 'AGENDA' ? 'is-active' : '' }}" data-gc-mode="AGENDA">Agenda</button>
            <span style="width:1px;height:18px;background:#cbd5e1;margin:0 2px;"></span>
            <button type="button" class="cmi-gcal-pill is-active" data-gc-scope="all">Todos</button>
            <button type="button" class="cmi-gcal-pill" data-gc-scope="agency">Inmobiliaria</button>
            @if(!empty($gcalCfg['appraisal_calendar_id']))
                <button type="button" class="cmi-gcal-pill is-app" data-gc-scope="appraisal">Avalúos R.A.A.</button>
            @endif
        </div>
    </div>

    {{-- PANE 1: GOOGLE CALENDAR EMBEBIDO EN VIVO --}}
    <div class="cmi-gcal-pane is-active" id="paneGoogleCal">
        <div class="cmi-gcal-frame-wrap">
            <iframe id="cmiGoogleCalendarIframe"
                class="cmi-gcal-iframe"
                src="{{ $gcalInitialUrl }}"
                title="Google Calendar — Consulta Mis Inmuebles S.A.S."
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="cmi-gcal-note">
            <span>
                <i class="material-icons" style="font-size:15px;vertical-align:middle;color:#1b5e20;">info</i>
                Zona horaria: <strong>America/Bogota</strong>. Para visualizar eventos privados de tus cuentas Gmail aquí, mantén tu sesión de Google iniciada en el navegador o comparte el calendario con tu equipo.
            </span>
            <span class="cmi-gcal-sync-badge {{ $hasIcsConnected ? 'is-on' : 'is-off' }}">
                {{ $hasIcsConnected ? 'Anti-cruces ICS conectado' : 'Tip: agrega tu URL .ics en Configurar para validar cruces automáticos' }}
            </span>
        </div>
    </div>

    {{-- PANE 2: CALENDARIO INTERNO CMI (FULLCALENDAR DE CITAS Y VISITAS) --}}
    <div class="cmi-gcal-pane" id="paneInternalCal">
        <div id="cmiDashFullCalendar" style="min-height:480px;"></div>
    </div>

    {{-- PANE 3: TARJETAS DE PRÓXIMAS VISITAS Y CITAS --}}
    <div class="cmi-gcal-pane" id="paneUpcomingList">
        @if($dashAppointments->isEmpty())
            <div style="text-align:center;color:#64748b;font-size:13.5px;padding:24px 10px;">
                No hay visitas ni citas próximas registradas aún en el calendario interno.
                <a href="{{ route('backoffice.agenda.index') }}" style="color:#1b5e20;font-weight:800;">Agendar la primera cita ahora →</a>
            </div>
        @else
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,295px),1fr));gap:12px;">
                @foreach($dashAppointments as $dap)
                    @php
                        $dtm = $dap->typeMeta();
                        $dsm = $dap->statusMeta();
                        $dapGcal = $dap->googleCalendarUrl();
                        $dapWa = $dap->whatsappClientUrl();
                    @endphp
                    <div style="border:1px solid #e2e8f0;border-left:4px solid {{ $dtm['color'] }};border-radius:11px;padding:12px 14px;background:#ffffff;display:flex;flex-direction:column;justify-content:space-between;gap:7px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;flex-wrap:wrap;">
                            <span style="font-size:11px;font-weight:800;padding:2px 8px;border-radius:999px;background:{{ $dtm['bg'] }};color:{{ $dtm['color'] }};">{{ $dtm['label'] }}</span>
                            <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:999px;background:{{ $dsm['bg'] }};color:{{ $dsm['color'] }};">{{ $dsm['label'] }}</span>
                        </div>
                        <a href="{{ route('backoffice.agenda.show', $dap->id) }}" style="font-size:13.5px;font-weight:800;color:#0f172a;text-decoration:none;line-height:1.3;">
                            {{ \Illuminate\Support\Str::limit($dap->title, 58) }}
                        </a>
                        <div style="font-size:12px;color:#475569;line-height:1.5;">
                            <strong>{{ $dap->dateString() }} · {{ $dap->start_time }} – {{ $dap->resolvedEndTime() }}</strong><br>
                            Lugar: {{ \Illuminate\Support\Str::limit($dap->resolvedLocationAddress(), 42) }}<br>
                            Contacto: <strong>{{ $dap->resolvedClientDisplay() }}</strong>
                        </div>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:4px;">
                            <a href="{{ route('backoffice.agenda.show', $dap->id) }}" style="padding:4px 9px;border-radius:7px;background:#1b5e20;color:#fff !important;font-size:11.5px;font-weight:700;text-decoration:none;">Ver ficha</a>
                            @if($dapGcal)
                                <a href="{{ $dapGcal }}" target="_blank" rel="noopener" style="padding:4px 9px;border-radius:7px;background:#1d4ed8;color:#fff !important;font-size:11.5px;font-weight:700;text-decoration:none;">Google Calendar</a>
                            @endif
                            @if($dapWa)
                                <a href="{{ $dapWa }}" target="_blank" rel="noopener" style="padding:4px 9px;border-radius:7px;background:#16a34a;color:#fff !important;font-size:11.5px;font-weight:700;text-decoration:none;">WhatsApp</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<script>
(function () {
    var gcalUrls = @json($gcalUrls);
    var curMode = @json($gcalMode);
    var curScope = 'all';
    var dashCalLoaded = false;
    var dashCalInstance = null;

    var iframe = document.getElementById('cmiGoogleCalendarIframe');
    var liveControls = document.getElementById('cmiGcalLiveControls');
    var cfgBtn = document.getElementById('btnToggleGcalCfg');
    var cfgDrawer = document.getElementById('cmiGcalConfigDrawer');

    if (cfgBtn && cfgDrawer) {
        cfgBtn.addEventListener('click', function () {
            cfgDrawer.classList.toggle('is-open');
        });
    }

    function updateGoogleIframe() {
        if (!iframe || !gcalUrls[curScope] || !gcalUrls[curScope][curMode]) return;
        iframe.src = gcalUrls[curScope][curMode];
    }

    document.querySelectorAll('[data-gc-mode]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            curMode = this.getAttribute('data-gc-mode');
            document.querySelectorAll('[data-gc-mode]').forEach(function (b) { b.classList.remove('is-active'); });
            this.classList.add('is-active');
            updateGoogleIframe();
        });
    });

    document.querySelectorAll('[data-gc-scope]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            curScope = this.getAttribute('data-gc-scope');
            document.querySelectorAll('[data-gc-scope]').forEach(function (b) { b.classList.remove('is-active'); });
            this.classList.add('is-active');
            updateGoogleIframe();
        });
    });

    function loadScriptSequential(urls, done) {
        if (!urls.length) { done(); return; }
        var s = document.createElement('script');
        s.src = urls[0];
        s.onload = function () { loadScriptSequential(urls.slice(1), done); };
        s.onerror = function () { loadScriptSequential(urls.slice(1), done); };
        document.body.appendChild(s);
    }

    function loadCss(href) {
        if (document.querySelector('link[href="' + href + '"]')) return;
        var l = document.createElement('link');
        l.rel = 'stylesheet';
        l.href = href;
        document.head.appendChild(l);
    }

    function initDashFullCalendar() {
        var el = document.getElementById('cmiDashFullCalendar');
        if (!el) return;
        if (dashCalInstance) {
            dashCalInstance.updateSize();
            return;
        }
        if (dashCalLoaded) return;
        dashCalLoaded = true;

        loadCss(@json(asset('assets/backoffice/vendors/fullcalendar/css/fullcalendar.min.css')));
        loadCss(@json(asset('assets/backoffice/vendors/fullcalendar/daygrid/daygrid.min.css')));
        loadCss(@json(asset('assets/backoffice/vendors/fullcalendar/timegrid/timegrid.min.css')));

        var scripts = [
            @json(asset('assets/backoffice/vendors/fullcalendar/js/fullcalendar.min.js')),
            @json(asset('assets/backoffice/vendors/fullcalendar/daygrid/daygrid.min.js')),
            @json(asset('assets/backoffice/vendors/fullcalendar/timegrid/timegrid.min.js')),
            @json(asset('assets/backoffice/vendors/fullcalendar/locales/es.js'))
        ];

        loadScriptSequential(scripts, function () {
            if (typeof FullCalendar === 'undefined') return;
            dashCalInstance = new FullCalendar.Calendar(el, {
                plugins: ['dayGrid', 'timeGrid'],
                locale: 'es',
                defaultView: window.innerWidth < 768 ? 'timeGridDay' : 'dayGridMonth',
                header: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
                buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana', day: 'Día' },
                events: @json(route('backoffice.agenda.events')),
                eventClick: function (info) {
                    info.jsEvent.preventDefault();
                    var ep = info.event.extendedProps || {};
                    if (ep.show_url) window.location.href = ep.show_url;
                }
            });
            dashCalInstance.render();
        });
    }

    document.querySelectorAll('[data-gcal-pane]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = this.getAttribute('data-gcal-pane');
            document.querySelectorAll('[data-gcal-pane]').forEach(function (t) { t.classList.remove('is-active'); });
            this.classList.add('is-active');
            document.querySelectorAll('#cmiDashboardGoogleCalendar .cmi-gcal-pane').forEach(function (p) {
                p.classList.toggle('is-active', p.id === target);
            });
            if (liveControls) {
                liveControls.style.display = (target === 'paneGoogleCal') ? 'flex' : 'none';
            }
            if (target === 'paneInternalCal') {
                initDashFullCalendar();
            }
        });
    });
})();
</script>
