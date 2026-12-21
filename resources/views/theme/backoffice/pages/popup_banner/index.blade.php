@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Banner Ventana Emergente (Popup)')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .pb-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px; }
        @media (max-width: 992px) { .pb-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 600px) { .pb-kpi-grid { grid-template-columns: 1fr; } }
        .pb-kpi {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }
        .pb-kpi strong { display: block; font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .pb-kpi span { display: block; font-size: 12px; font-weight: 600; color: #64748b; margin-top: 4px; }
        .pb-kpi-ico {
            width: 46px; height: 46px; border-radius: 12px; display: inline-flex;
            align-items: center; justify-content: center;
        }
        .pb-kpi-ico i { font-size: 24px; }

        .pb-live-banner {
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5); border: 1px solid #86efac;
            border-radius: 13px; padding: 14px 18px; margin-bottom: 18px;
            display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;
        }
        .pb-live-dot {
            width: 10px; height: 10px; border-radius: 50%; background: #16a34a; display: inline-block;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.22); margin-right: 8px;
        }
        .pb-table { width: 100%; border-collapse: collapse; }
        .pb-table tbody td {
            padding: 13px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #1e293b !important; font-size: 13px;
        }
        .pb-table tbody tr:hover { background: #f8fafc; }
        .pb-pill {
            display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px;
            border-radius: 999px; font-size: 11.5px; font-weight: 700; white-space: nowrap;
        }
        .pb-swatch {
            width: 16px; height: 16px; border-radius: 50%; display: inline-block; vertical-align: middle;
            border: 2px solid #fff; box-shadow: 0 0 0 1px #cbd5e1; margin-right: 5px;
        }
        .pb-actions { display: inline-flex; align-items: center; gap: 5px; flex-wrap: nowrap; }
        .pb-act {
            width: 32px; height: 32px; border-radius: 8px; border: none; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important;
            transition: transform 0.15s ease;
        }
        .pb-act:hover { transform: translateY(-1px); }
        .pb-act i { font-size: 17px; }

        /* Preview Modal Overlay inside Backoffice */
        .pb-prev-mask {
            position: fixed; inset: 0; background: rgba(2, 6, 23, 0.72); backdrop-filter: blur(5px);
            z-index: 99999; display: none; align-items: center; justify-content: center; padding: 20px;
        }
        .pb-prev-mask.open { display: flex; }
        .pb-prev-box {
            max-width: 780px; width: 100%; border-radius: 18px; overflow: hidden;
            box-shadow: 0 28px 80px rgba(0, 0, 0, 0.55); position: relative; background: #fff;
        }
        .pb-prev-close {
            position: absolute; top: 12px; right: 12px; width: 36px; height: 36px; border-radius: 50%;
            border: none; background: rgba(15, 23, 42, 0.78); color: #fff; font-size: 20px;
            cursor: pointer; z-index: 10; display: flex; align-items: center; justify-content: center;
        }
        .pb-prev-split { display: grid; grid-template-columns: 1fr 1.15fr; }
        @media (max-width: 700px) { .pb-prev-split { grid-template-columns: 1fr; } }
        .pb-prev-media { min-height: 300px; background: #0f172a; position: relative; }
        .pb-prev-media img { width: 100%; height: 100%; object-fit: cover; display: block; max-height: 440px; }
        .pb-prev-content { padding: 26px 26px 22px; display: flex; flex-direction: column; justify-content: center; gap: 10px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Banner Ventana Emergente</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    <div class="cmi-bo-hero">
        <div class="cmi-bo-hero-left">
            <div class="cmi-bo-hero-icon"><i class="material-icons">announcement</i></div>
            <div>
                <h5>Banner Ventana Emergente (Página Inicial)</h5>
                <p>Configura el popup elegante de inicio: elige inmueble en venta/arriendo, servicio, noticia, encuesta, catálogo 3D o evento con periodicidad y botones de participación.</p>
            </div>
        </div>
        <div class="cmi-bo-actions">
            <a href="{{ url('/') }}" target="_blank" class="cmi-bo-btn"><i class="material-icons">open_in_new</i> Ver Inicio</a>
            <a href="{{ route('backoffice.popup_banner.create') }}" class="cmi-bo-btn cmi-bo-btn-primary">
                <i class="material-icons">add_circle</i> Nuevo Banner Emergente
            </a>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="pb-kpi-grid">
        <div class="pb-kpi">
            <div>
                <strong>{{ $stats['total'] }}</strong>
                <span>Campañas Configuradas</span>
            </div>
            <div class="pb-kpi-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="material-icons">web_asset</i></div>
        </div>
        <div class="pb-kpi">
            <div>
                <strong>{{ $stats['active_now'] }}</strong>
                <span>Vigentes Ahora</span>
            </div>
            <div class="pb-kpi-ico" style="background:#f0fdf4;color:#15803d;"><i class="material-icons">check_circle</i></div>
        </div>
        <div class="pb-kpi">
            <div>
                <strong>{{ number_format($stats['views'], 0, ',', '.') }}</strong>
                <span>Impresiones Totales</span>
            </div>
            <div class="pb-kpi-ico" style="background:#fefce8;color:#a16207;"><i class="material-icons">visibility</i></div>
        </div>
        <div class="pb-kpi">
            <div>
                <strong>{{ $stats['ctr'] }}%</strong>
                <span>Participación ({{ number_format($stats['clicks'], 0, ',', '.') }} clics)</span>
            </div>
            <div class="pb-kpi-ico" style="background:#fdf2f8;color:#be185d;"><i class="material-icons">touch_app</i></div>
        </div>
    </div>

    {{-- Estado en vivo --}}
    @if($activeCurrent)
        <div class="pb-live-banner">
            <div>
                <div style="font-size:13.5px;font-weight:800;color:#14532d;">
                    <span class="pb-live-dot"></span> Mostrándose ahora en la página inicial: <u>{{ $activeCurrent->name }}</u>
                </div>
                <div style="font-size:12px;color:#166534;margin-top:3px;">
                    Módulo: <strong>{{ $moduleOptions[$activeCurrent->module_type]['label'] ?? $activeCurrent->module_type }}</strong> ·
                    Periodicidad: <strong>{{ $frequencyOptions[$activeCurrent->frequency] ?? $activeCurrent->frequency }}</strong> ·
                    Retardo: <strong>{{ $activeCurrent->delay_seconds }}s</strong> · Prioridad: <strong>{{ $activeCurrent->priority }}</strong>
                </div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="btn btn-small green darken-3 white-text pb-open-preview" data-id="{{ $activeCurrent->id }}" style="border-radius:8px;font-weight:700;">
                    <i class="material-icons left" style="margin-right:4px;">visibility</i> Vista Previa
                </button>
                <a href="{{ route('backoffice.popup_banner.edit', $activeCurrent->id) }}" class="btn btn-small blue-grey darken-3 white-text" style="border-radius:8px;font-weight:700;">
                    <i class="material-icons left" style="margin-right:4px;">edit</i> Configurar
                </a>
            </div>
        </div>
    @else
        <div class="pb-live-banner" style="background:#fffbeb;border-color:#fde68a;">
            <div style="font-size:13px;font-weight:700;color:#92400e;">
                <i class="material-icons tiny" style="vertical-align:middle;">info</i>
                No hay un Banner Emergente personalizado activo en este momento. La página inicial muestra el respaldo elegante de Glosario ("¿Sabías Qué?") + Suscripción (1 vez cada 24h).
            </div>
            <a href="{{ route('backoffice.popup_banner.create') }}" class="btn btn-small green darken-3 white-text" style="border-radius:8px;font-weight:700;">
                Crear Primer Banner
            </a>
        </div>
    @endif

    {{-- Tabla principal --}}
    <div class="card">
        <div class="card-content" style="padding:18px 20px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
                <h6 style="margin:0;font-weight:800;color:#0f172a;">Listado de Campañas y Ventanas Emergentes</h6>
                <span style="font-size:12px;color:#64748b;">Si hay varias campañas activas vigentes, se muestra automáticamente la de mayor <strong>Prioridad</strong>.</span>
            </div>

            @if($popups->isEmpty())
                <div style="text-align:center;padding:42px 20px;color:#64748b;">
                    <i class="material-icons" style="font-size:50px;color:#94a3b8;">web_asset</i>
                    <h6 style="color:#0f172a;font-weight:800;margin:8px 0 6px;">Aún no has creado ventanas emergentes</h6>
                    <p style="margin:0 0 16px;font-size:13px;">Crea tu primera campaña eligiendo un inmueble en venta, arriendo, servicio, noticia, encuesta o evento especial.</p>
                    <a href="{{ route('backoffice.popup_banner.create') }}" class="btn green darken-3 white-text" style="border-radius:10px;font-weight:700;">
                        <i class="material-icons left">add_circle</i> Crear Banner Emergente
                    </a>
                </div>
            @else
                <div style="overflow-x:auto;">
                    <table id="popupBannersTable" class="pb-table display" style="width:100%">
                        <thead>
                            <tr>
                                <th>Prioridad</th>
                                <th>Campaña & Contenido</th>
                                <th>Módulo / Evento</th>
                                <th>Periodicidad y Vigencia</th>
                                <th>Estilo</th>
                                <th>Métricas</th>
                                <th>Estado</th>
                                <th style="text-align:right;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($popups as $pb)
                                @php
                                    $mod = $moduleOptions[$pb->module_type] ?? ['label' => $pb->module_type, 'icon' => 'announcement'];
                                    $thm = $themeOptions[$pb->theme_style] ?? ['label' => $pb->theme_style, 'swatch' => '#1b5e20'];
                                    $isLive = $activeCurrent && $activeCurrent->id === $pb->id;
                                    $isScheduled = $pb->isCurrentlyScheduled();
                                @endphp
                                <tr>
                                    <td>
                                        <span class="pb-pill" style="background:{{ $isLive ? '#dcfce7' : '#f1f5f9' }};color:{{ $isLive ? '#15803d' : '#334155' }};">
                                            #{{ $pb->priority }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-weight:800;color:#0f172a;">
                                            {{ $pb->name }}
                                            @if($isLive)
                                                <span class="pb-pill" style="background:#16a34a;color:#fff;font-size:10px;padding:2px 7px;margin-left:5px;">EN VIVO</span>
                                            @endif
                                        </div>
                                        <div style="font-size:11.5px;color:#64748b;margin-top:2px;">
                                            {{ $previewPayloads[$pb->id]['title'] ?? '' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="pb-pill" style="background:#eff6ff;color:#1e40af;">
                                            <i class="material-icons" style="font-size:14px;">{{ $mod['icon'] }}</i> {{ $mod['label'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-weight:700;font-size:12px;">{{ $frequencyOptions[$pb->frequency] ?? $pb->frequency }}</div>
                                        <div style="font-size:11px;color:#64748b;margin-top:2px;">
                                            Retardo: {{ $pb->delay_seconds }}s
                                            @if($pb->starts_at || $pb->ends_at)
                                                · {{ $pb->starts_at ? $pb->starts_at->format('d/m/y') : '∞' }} → {{ $pb->ends_at ? $pb->ends_at->format('d/m/y') : '∞' }}
                                            @else
                                                · Siempre vigente
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="pb-swatch" style="background:{{ $thm['swatch'] }};"></span>
                                        <span style="font-size:12px;font-weight:600;">{{ ucfirst($pb->theme_style) }}</span>
                                        <div style="font-size:11px;color:#64748b;">{{ $pb->layout_style }}</div>
                                    </td>
                                    <td>
                                        <div style="font-size:12px;font-weight:700;">{{ number_format($pb->views_count, 0, ',', '.') }} vistas</div>
                                        <div style="font-size:11.5px;color:#15803d;font-weight:700;">{{ number_format($pb->clicks_count, 0, ',', '.') }} clics ({{ $pb->ctrPercent() }}%)</div>
                                    </td>
                                    <td>
                                        <form action="{{ route('backoffice.popup_banner.toggle', $pb->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="pb-pill" style="border:none;cursor:pointer;background:{{ $isScheduled ? '#dcfce7' : ($pb->active === 'Si' ? '#fef3c7' : '#f1f5f9') }};color:{{ $isScheduled ? '#15803d' : ($pb->active === 'Si' ? '#92400e' : '#64748b') }};">
                                                {{ $isScheduled ? 'Activo' : ($pb->active === 'Si' ? 'Programado' : 'Inactivo') }}
                                            </button>
                                        </form>
                                    </td>
                                    <td style="text-align:right;">
                                        <div class="pb-actions">
                                            <button type="button" class="pb-act pb-open-preview" data-id="{{ $pb->id }}" style="background:#ecfdf5;color:#15803d;" title="Vista Previa">
                                                <i class="material-icons">visibility</i>
                                            </button>
                                            <a href="{{ route('backoffice.popup_banner.edit', $pb->id) }}" class="pb-act" style="background:#fff7ed;color:#c2410c;" title="Editar">
                                                <i class="material-icons">edit</i>
                                            </a>
                                            <form action="{{ route('backoffice.popup_banner.duplicate', $pb->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="pb-act" style="background:#eff6ff;color:#1d4ed8;" title="Duplicar">
                                                    <i class="material-icons">content_copy</i>
                                                </button>
                                            </form>
                                            <form action="{{ route('backoffice.popup_banner.destroy', $pb->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Mover esta ventana emergente a la papelera?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="pb-act" style="background:#fef2f2;color:#dc2626;" title="Eliminar">
                                                    <i class="material-icons">delete</i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Papelera restaurable --}}
    @if($trashed->isNotEmpty())
        <div class="card" style="margin-top:16px;">
            <div class="card-content" style="padding:16px 20px;">
                <h6 style="margin:0 0 12px;font-weight:800;color:#64748b;"><i class="material-icons tiny" style="vertical-align:middle;">delete</i> Papelera ({{ $trashed->count() }})</h6>
                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                    @foreach($trashed as $tr)
                        <div style="display:flex;align-items:center;gap:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:8px 12px;">
                            <span style="font-size:12.5px;font-weight:700;color:#334155;">{{ $tr->name }}</span>
                            <form action="{{ route('backoffice.popup_banner.restore', $tr->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-flat btn-small green-text" style="font-weight:800;padding:0 8px;">Restaurar</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Modal de Vista Previa rápida en Backoffice --}}
<div class="pb-prev-mask" id="pbPreviewMask">
    <div class="pb-prev-box" id="pbPreviewBox">
        <button type="button" class="pb-prev-close" id="pbPreviewClose">&times;</button>
        <div id="pbPreviewContent"></div>
    </div>
</div>
@endsection

@section('foot')
<script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
<script>
$(function() {
    if ($('#popupBannersTable').length) {
        $('#popupBannersTable').DataTable({
            responsive: true,
            pageLength: 15,
            order: [[0, 'desc']],
            buttons: [
                {
                    text: 'Nuevo Banner Emergente',
                    action: function () { window.location = "{{ route('backoffice.popup_banner.create') }}"; }
                }
            ],
            columnDefs: [{ orderable: false, targets: [7] }]
        });
    }
});
(function() {
    var payloads = @json($previewPayloads);
    var mask = document.getElementById('pbPreviewMask');
    var container = document.getElementById('pbPreviewContent');
    var closeBtn = document.getElementById('pbPreviewClose');

    var themes = {
        emerald: { bg: 'linear-gradient(145deg,#0b192c,#113a23,#1b5e20)', text: '#ffffff', sub: '#bbf7d0', desc: 'rgba(255,255,255,0.88)', badgeBg: 'rgba(110,176,79,0.28)', badgeColor: '#dcfce7' },
        midnight: { bg: 'linear-gradient(145deg,#090d16,#1e293b)', text: '#ffffff', sub: '#fde047', desc: 'rgba(255,255,255,0.84)', badgeBg: 'rgba(253,224,71,0.18)', badgeColor: '#fde047' },
        sapphire: { bg: 'linear-gradient(145deg,#091829,#0e3a52,#1d4ed8)', text: '#ffffff', sub: '#bae6fd', desc: 'rgba(255,255,255,0.88)', badgeBg: 'rgba(56,189,248,0.22)', badgeColor: '#e0f2fe' },
        gold: { bg: 'linear-gradient(145deg,#1c1917,#451a03,#854d0e)', text: '#ffffff', sub: '#fef08a', desc: 'rgba(255,255,255,0.88)', badgeBg: 'rgba(253,224,71,0.22)', badgeColor: '#fef08a' },
        light: { bg: '#ffffff', text: '#0f172a', sub: '#1b5e20', desc: '#475569', badgeBg: '#ecfdf5', badgeColor: '#166534' }
    };

    function esc(str) {
        return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function openPreview(id) {
        var d = payloads[id];
        if (!d) return;
        var t = themes[d.theme_style] || themes.emerald;
        var pillsHtml = (d.meta_pills || []).map(function(p) {
            return '<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:700;background:rgba(128,128,128,0.16);color:' + t.text + ';">' + esc(p.text) + '</span>';
        }).join('');
        var btnsHtml = '';
        if (d.primary_btn_url) {
            btnsHtml += '<a href="' + esc(d.primary_btn_url) + '" target="_blank" style="padding:10px 16px;border-radius:10px;background:#6eb04f;color:#fff;font-weight:800;font-size:12.5px;text-decoration:none;">' + esc(d.primary_btn_text || 'Ver Más') + '</a>';
        }
        if (d.secondary_btn_url) {
            btnsHtml += '<a href="' + esc(d.secondary_btn_url) + '" target="_blank" style="padding:10px 14px;border-radius:10px;background:rgba(255,255,255,0.16);border:1px solid rgba(148,163,184,0.45);color:' + t.text + ';font-weight:800;font-size:12.5px;text-decoration:none;">' + esc(d.secondary_btn_text || 'Revista 3D') + '</a>';
        }
        if (d.show_whatsapp_btn && d.whatsapp_url) {
            btnsHtml += '<a href="' + esc(d.whatsapp_url) + '" target="_blank" style="padding:10px 14px;border-radius:10px;background:#25d366;color:#fff;font-weight:800;font-size:12.5px;text-decoration:none;">WhatsApp</a>';
        }

        container.innerHTML =
            '<div class="pb-prev-split" style="background:' + t.bg + ';color:' + t.text + ';">' +
                '<div class="pb-prev-media">' +
                    '<img src="' + esc(d.image) + '" alt="Vista previa">' +
                    (d.price_display ? '<div style="position:absolute;bottom:14px;left:14px;background:#fde047;color:#0f172a;padding:6px 13px;border-radius:10px;font-weight:900;font-size:16px;">' + esc(d.price_display) + '</div>' : '') +
                '</div>' +
                '<div class="pb-prev-content">' +
                    '<span style="display:inline-block;align-self:flex-start;padding:4px 11px;border-radius:999px;font-size:10.5px;font-weight:800;background:' + t.badgeBg + ';color:' + t.badgeColor + ';">' + esc(d.badge) + '</span>' +
                    '<h4 style="margin:0;font-size:21px;font-weight:900;line-height:1.2;color:' + t.text + ';">' + esc(d.title) + '</h4>' +
                    (d.subtitle ? '<div style="font-size:12.5px;font-weight:700;color:' + t.sub + ';">' + esc(d.subtitle) + '</div>' : '') +
                    (pillsHtml ? '<div style="display:flex;flex-wrap:wrap;gap:6px;">' + pillsHtml + '</div>' : '') +
                    (d.description ? '<p style="margin:4px 0 0;font-size:13px;line-height:1.55;color:' + t.desc + ';">' + esc(d.description) + '</p>' : '') +
                    '<div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:8px;">' + btnsHtml + '</div>' +
                '</div>' +
            '</div>';
        mask.classList.add('open');
    }

    document.addEventListener('click', function(e) {
        var btn = e.target.closest ? e.target.closest('.pb-open-preview') : null;
        if (btn) openPreview(btn.getAttribute('data-id'));
    });
    if (closeBtn) closeBtn.addEventListener('click', function() { mask.classList.remove('open'); });
    if (mask) mask.addEventListener('click', function(e) { if (e.target === mask) mask.classList.remove('open'); });
})();
</script>
@endsection
