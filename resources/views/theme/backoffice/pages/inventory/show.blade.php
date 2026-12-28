@extends('theme.backoffice.layouts.admin')

@section('title', 'Expediente Inventario · ' . ($inventory->code ?: ('INV-' . $inventory->id)))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .inv-pipe { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:14px 18px; margin-bottom:18px; display:flex; flex-wrap:wrap; gap:8px; align-items:center; justify-content:space-between; }
        .inv-step-btn { border:1px solid #cbd5e1; background:#f8fafc; color:#334155; padding:7px 13px; border-radius:999px; font-size:12px; font-weight:800; cursor:pointer; display:inline-flex; align-items:center; gap:5px; transition:all .15s; }
        .inv-step-btn:hover { border-color:#15803d; color:#15803d; }
        .inv-step-btn.current { background:#14532d; border-color:#14532d; color:#fff; box-shadow:0 4px 12px rgba(20,83,45,.24); }
        .inv-exp-grid { display:grid; grid-template-columns: 360px minmax(0, 1fr); gap:18px; align-items:start; }
        @media (max-width: 1080px) { .inv-exp-grid { grid-template-columns: 1fr; } }
        .inv-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; margin-bottom:15px; box-shadow:0 4px 12px rgba(15,23,42,.03); }
        .inv-card h6 { margin:0 0 10px; font-size:13.8px; font-weight:800; color:#0f291e; display:flex; align-items:center; gap:6px; padding-bottom:8px; border-bottom:1px solid #f1f5f9; }
        .inv-kv { display:flex; justify-content:space-between; gap:8px; font-size:12.5px; padding:5px 0; border-bottom:1px dashed #f1f5f9; }
        .inv-kv span:first-child { color:#64748b; font-weight:600; }
        .inv-kv span:last-child { color:#0f172a; font-weight:800; text-align:right; }
        .inv-alert-det { background:#fef2f2; border:1px solid #fecaca; border-left:4px solid #dc2626; border-radius:12px; padding:14px 16px; margin-bottom:16px; }
        .inv-space-summary-table { width:100%; border-collapse:collapse; font-size:12.2px; }
        .inv-space-summary-table th { background:#f0fdf4; color:#14532d; font-weight:800; padding:7px 8px; border:1px solid #d1fae5; text-align:left; }
        .inv-space-summary-table td { padding:6px 8px; border:1px solid #e2e8f0; color:#1e293b; }
        .inv-photo-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap:10px; margin-top:10px; }
        .inv-photo-tile { border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; background:#f8fafc; text-decoration:none; display:block; }
        .inv-photo-tile img { width:100%; height:92px; object-fit:cover; display:block; }
        .inv-photo-tile span { display:block; padding:5px 6px; font-size:10.5px; color:#334155; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.inventory.index') }}" style="color:black;">Inventarios</a></li>
    <li class="breadcrumb-item active">{{ $inventory->code ?: ('INV-' . $inventory->id) }}</li>
@endsection

@section('content')
@php
    $parties = $inventory->partiesArray();
    $spaces = $inventory->spacesArray();
    $utilities = $inventory->utilitiesArray();
    $keys = $inventory->keysArray();
    $evidences = $inventory->evidencesArray();
    $photos = $evidences['photos'] ?? [];
    $deteriorations = $summary['deteriorations'] ?? [];
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'assignment_turned_in',
        'title' => ($inventory->code ?: ('INV-' . $inventory->id)) . ' · ' . ($inventory->name ?: $inventory->property_name),
        'subtitle' => ($inventory->property_address ?: 'Dirección por definir') . ($inventory->property_code ? (' · Inmueble ' . $inventory->property_code) : ''),
        'actions' => [
            ['label' => 'Imprimir / PDF Oficial', 'url' => route('backoffice.inventory.print_item', $inventory->id), 'icon' => 'print', 'primary' => true, 'blank' => true],
            ['label' => 'Solicitar Firmas Electrónicas', 'url' => route('backoffice.juridica.firmas.create', ['source' => 'inventario', 'id' => $inventory->id]), 'icon' => 'border_color'],
            ['label' => 'Editar / Diligenciar', 'url' => route('backoffice.inventory.edit', $inventory->id), 'icon' => 'edit'],
            ['label' => 'Volver', 'url' => route('backoffice.inventory.index'), 'icon' => 'arrow_back'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    {{-- PIPELINE DE ESTADOS --}}
    <div class="inv-pipe">
        <div style="font-size:12.5px;font-weight:800;color:#0f291e;display:flex;align-items:center;gap:6px;">
            <i class="material-icons green-text text-darken-3" style="font-size:18px;">timeline</i> Estado del Acta:
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:6px;" id="invStatusPipeline">
            @foreach($statusMeta as $stKey => $st)
                <button type="button" class="inv-step-btn {{ $inventory->status === $stKey ? 'current' : '' }}" data-status="{{ $stKey }}">
                    <i class="material-icons" style="font-size:15px;">{{ $st['icon'] }}</i> {{ $st['label'] }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- KPIs DE INSPECCIÓN --}}
    <div class="cmi-kpi-grid" style="margin-bottom:18px;">
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#dcfce7;color:#15803d;"><i class="material-icons">weekend</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $summary['enabled_spaces'] }}</div>
                <div class="cmi-kpi-lbl">Espacios Activos ({{ $summary['total_items'] }} ítems)</div>
            </div>
        </div>
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="material-icons">vpn_key</i></div>
            <div>
                <div class="cmi-kpi-val" style="font-size:18px;">B:{{ $summary['init_b'] }} · R:{{ $summary['init_r'] }} · M:{{ $summary['init_m'] }}</div>
                <div class="cmi-kpi-lbl">Calificación Entrega Inicial</div>
            </div>
        </div>
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:#ede9fe;color:#6d28d9;"><i class="material-icons">assignment_return</i></div>
            <div>
                <div class="cmi-kpi-val" style="font-size:18px;">B:{{ $summary['final_b'] }} · R:{{ $summary['final_r'] }} · M:{{ $summary['final_m'] }}</div>
                <div class="cmi-kpi-lbl">Calificación Entrega Final</div>
            </div>
        </div>
        <div class="cmi-kpi-card">
            <div class="cmi-kpi-icon" style="background:{{ count($deteriorations) > 0 ? '#fee2e2' : '#ecfdf5' }};color:{{ count($deteriorations) > 0 ? '#b91c1c' : '#15803d' }};"><i class="material-icons">{{ count($deteriorations) > 0 ? 'warning' : 'verified_user' }}</i></div>
            <div>
                <div class="cmi-kpi-val">{{ count($deteriorations) }}</div>
                <div class="cmi-kpi-lbl">Deterioros Detectados</div>
            </div>
        </div>
    </div>

    {{-- ALERTA AUTOMÁTICA DE DETERIOROS INICIAL VS FINAL --}}
    @if(count($deteriorations) > 0)
        <div class="inv-alert-det">
            <div style="font-weight:800;color:#991b1b;font-size:14px;display:flex;align-items:center;gap:6px;margin-bottom:8px;">
                <i class="material-icons" style="font-size:20px;">report_problem</i>
                Se detectaron {{ count($deteriorations) }} novedad(es) o deterioro(s) entre Entrega Inicial y Restitución Final:
            </div>
            <ul style="margin:0;padding-left:18px;font-size:12.8px;color:#7f1d1d;">
                @foreach($deteriorations as $d)
                    <li style="margin-bottom:4px;">
                        <strong>{{ $d['space'] }} › {{ $d['item'] }}:</strong>
                        pasó de <span style="background:#dcfce7;color:#166534;padding:1px 6px;border-radius:4px;font-weight:800;">{{ $d['from'] }}</span>
                        a <span style="background:#fee2e2;color:#b91c1c;padding:1px 6px;border-radius:4px;font-weight:800;">{{ $d['to'] }}</span>
                        @if(!empty($d['obs'])) — <em>{{ $d['obs'] }}</em> @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="inv-exp-grid">
        {{-- COLUMNA IZQUIERDA --}}
        <div>
            {{-- FIRMAS ELECTRÓNICAS INTEGRADAS --}}
            <div class="inv-card" style="border-color:#bbf7d0;background:linear-gradient(180deg,#f0fdf4,#ffffff);">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">border_color</i> Firmas Electrónicas (Ley 527/1999)</h6>
                @if($envelopes->isEmpty())
                    <p style="font-size:12.5px;color:#475569;margin:0 0 12px;">
                        Aún no se ha enviado esta acta a firma electrónica remota. Puedes crear un sobre con enlaces seguros por WhatsApp/correo y OTP para las 4 partes.
                    </p>
                    <a href="{{ route('backoffice.juridica.firmas.create', ['source' => 'inventario', 'id' => $inventory->id]) }}" class="btn waves-effect waves-light green darken-3 white-text" style="width:100%;">
                        <i class="material-icons">border_color</i><span>Solicitar Firmas Electrónicas</span>
                    </a>
                @else
                    @foreach($envelopes as $env)
                        @php $eMeta = $env->statusMeta(); @endphp
                        <div style="border:1px solid #d1fae5;border-radius:10px;padding:10px 12px;background:#fff;margin-bottom:10px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;">
                                <a href="{{ route('backoffice.juridica.firmas.show', $env->id) }}" style="font-family:monospace;font-weight:800;font-size:12.5px;color:#0f172a;">{{ $env->code }}</a>
                                <span style="background:{{ $eMeta['bg'] }};color:{{ $eMeta['color'] }};padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:800;">{{ $eMeta['label'] }}</span>
                            </div>
                            <div style="font-size:11.8px;color:#475569;margin:6px 0;">
                                Firmantes: <strong>{{ $env->signedCount() }} / {{ $env->totalSignersCount() }}</strong>
                            </div>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <a href="{{ route('backoffice.juridica.firmas.show', $env->id) }}" class="btn-small green darken-3 white-text" style="flex:1;">Gestionar</a>
                                <a href="{{ route('backoffice.juridica.firmas.certificate', $env->id) }}" target="_blank" class="btn-small blue darken-2 white-text" style="flex:1;">Certificado</a>
                            </div>
                        </div>
                    @endforeach
                    <a href="{{ route('backoffice.juridica.firmas.create', ['source' => 'inventario', 'id' => $inventory->id]) }}" class="btn-small blue-grey darken-2 white-text" style="width:100%;margin-top:4px;">
                        <i class="material-icons">add</i><span>Nuevo Sobre de Firma</span>
                    </a>
                @endif
            </div>

            {{-- DATOS GENERALES --}}
            <div class="inv-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">home</i> Datos del Inmueble y Fechas</h6>
                <div class="inv-kv"><span>Código Acta</span><span style="font-family:monospace;">{{ $inventory->code }}</span></div>
                <div class="inv-kv"><span>Inmueble</span><span>{{ $inventory->property_name ?: $inventory->name }}</span></div>
                <div class="inv-kv"><span>Código Inmueble</span><span>{{ $inventory->property_code ?: '—' }}</span></div>
                <div class="inv-kv"><span>Dirección</span><span>{{ $inventory->property_address ?: '—' }}</span></div>
                <div class="inv-kv"><span>Fecha Inicial</span><span>{{ $inventory->initial_date ? date('d/m/Y', strtotime($inventory->initial_date)) : '—' }}</span></div>
                <div class="inv-kv"><span>Fecha Final</span><span>{{ $inventory->final_date ? date('d/m/Y', strtotime($inventory->final_date)) : 'Pendiente' }}</span></div>
                @if($inventory->property)
                    <div class="inv-kv"><span>Ficha Inmueble</span><span><a href="{{ route('backoffice.property.show', $inventory->property) }}">Ver Propiedad</a></span></div>
                @endif
                @if($inventory->contract)
                    <div class="inv-kv"><span>Contrato Vinculado</span><span><a href="{{ route('backoffice.juridica.contrataciones.show', $inventory->contract->id) }}">{{ $inventory->contract->code }}</a></span></div>
                @endif
                <div style="margin-top:10px;">
                    <button type="button" id="btnDuplicateInv" class="btn-small blue-grey lighten-1 white-text" style="width:100%;">
                        <i class="material-icons">content_copy</i><span>Duplicar esta Acta</span>
                    </button>
                </div>
            </div>

            {{-- PARTES --}}
            <div class="inv-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">group</i> Partes Intervinientes</h6>
                @foreach([
                    'landlord' => 'Arrendador / Entrega',
                    'tenant' => 'Arrendatario / Recibe',
                    'owner' => 'Propietario',
                    'agency_receiver' => 'Recibe por Agencia',
                    'agency_deliverer' => 'Entrega a Agencia',
                ] as $pk => $pLabel)
                    @php $p = $parties[$pk] ?? []; @endphp
                    @if(!empty($p['name']))
                        <div style="padding:7px 0;border-bottom:1px dashed #e2e8f0;">
                            <div style="font-size:10.8px;font-weight:800;color:#15803d;text-transform:uppercase;">{{ $pLabel }}</div>
                            <div style="font-size:13px;font-weight:800;color:#0f172a;">{{ $p['name'] }}</div>
                            <div style="font-size:11.5px;color:#475569;">{{ ($p['doc_number'] ?? '') ? ('Doc: ' . $p['doc_number']) : '' }} {{ ($p['phone'] ?? '') ? ('· Tel: ' . $p['phone']) : '' }}</div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- SELLO SHA-256 + QR + CÓDIGO DE BARRAS --}}
            @php
                $invBarcodeData = \App\Support\BarcodeService::resolveForInventory($inventory);
            @endphp
            <div class="inv-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">verified_user</i> Sello de Integridad SHA-256</h6>
                <div style="display:flex;align-items:center;gap:12px;background:#f8fafc;border:1px dashed #94a3b8;border-radius:10px;padding:10px;">
                    @if($qrSvg)
                        <div style="flex-shrink:0;background:#fff;padding:4px;border-radius:8px;">{!! $qrSvg !!}</div>
                    @endif
                    <div style="min-width:0;word-break:break-all;">
                        <div style="font-size:11px;font-weight:800;color:#166534;">Huella Criptográfica</div>
                        <div style="font-family:monospace;font-size:10px;color:#475569;margin-top:3px;">{{ $inventory->verification_hash ?: 'Pendiente' }}</div>
                    </div>
                </div>
                @if(!empty($invBarcodeData['src']))
                    <div style="margin-top:12px;text-align:center;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:8px;">
                        <img src="{{ $invBarcodeData['src'] }}" alt="Código de barras {{ $invBarcodeData['code'] }}" style="max-width:100%;height:auto;display:block;margin:0 auto;">
                        @if(!empty($invBarcodeData['url']))
                            <a href="{{ $invBarcodeData['url'] }}" download="codigo-barras-{{ $invBarcodeData['code'] }}.png" style="display:inline-block;margin-top:6px;font-size:11.5px;font-weight:700;color:#15803d;text-decoration:none;">
                                <i class="material-icons" style="font-size:14px;vertical-align:middle;">download</i> Descargar Código de Barras
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- COLUMNA DERECHA --}}
        <div>
            {{-- SERVICIOS PÚBLICOS --}}
            <div class="inv-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">flash_on</i> Servicios Públicos y Lecturas de Medidores (Art. 15 Ley 820/2003)</h6>
                <div style="overflow-x:auto;">
                    <table class="inv-space-summary-table">
                        <thead>
                            <tr>
                                <th>Servicio</th>
                                <th>Cuenta / Contrato</th>
                                <th>Lectura Inicial</th>
                                <th>Lectura Final</th>
                                <th>Estado</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($utilities as $u)
                                <tr>
                                    <td style="font-weight:700;">{{ $u['name'] ?? '' }}</td>
                                    <td>{{ $u['account_no'] ?? '—' }}</td>
                                    <td>{{ $u['initial_reading'] ?? '—' }}</td>
                                    <td>{{ $u['final_reading'] ?? '—' }}</td>
                                    <td><strong>{{ $u['status'] ?? '—' }}</strong></td>
                                    <td>{{ $u['observations'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- LLAVES Y CONTROLES --}}
            <div class="inv-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">vpn_key</i> Control de Llaves, Controles y Accesos</h6>
                <div style="overflow-x:auto;">
                    <table class="inv-space-summary-table">
                        <thead>
                            <tr>
                                <th>Elemento</th>
                                <th style="width:110px;text-align:center;">Entrega Inicial</th>
                                <th style="width:110px;text-align:center;">Entrega Final</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($keys as $k)
                                <tr>
                                    <td style="font-weight:700;">{{ $k['name'] ?? '' }}</td>
                                    <td style="text-align:center;">{{ $k['qty_initial'] !== '' ? $k['qty_initial'] : '—' }}</td>
                                    <td style="text-align:center;">{{ $k['qty_final'] !== '' ? $k['qty_final'] : '—' }}</td>
                                    <td>{{ $k['observations'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- RESUMEN POR ESPACIOS --}}
            <div class="inv-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">grid_on</i> Resumen de Espacios Inspeccionados ({{ $summary['enabled_spaces'] }})</h6>
                <div style="overflow-x:auto;">
                    <table class="inv-space-summary-table">
                        <thead>
                            <tr>
                                <th>Espacio / Área</th>
                                <th style="text-align:center;">Ítems</th>
                                <th style="text-align:center;">Inicial (B/R/M)</th>
                                <th style="text-align:center;">Final (B/R/M)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($spaces as $sp)
                                @if(!empty($sp['enabled']))
                                    @php
                                        $items = $sp['items'] ?? [];
                                        $ib=$ir=$im=$fb=$fr=$fm=0;
                                        foreach($items as $it){
                                            $is = strtoupper((string)($it['init_state'] ?? ''));
                                            $fs = strtoupper((string)($it['final_state'] ?? ''));
                                            if($is==='B') $ib++; elseif($is==='R') $ir++; elseif($is==='M') $im++;
                                            if($fs==='B') $fb++; elseif($fs==='R') $fr++; elseif($fs==='M') $fm++;
                                        }
                                    @endphp
                                    <tr>
                                        <td style="font-weight:800;color:#0f291e;">{{ $sp['name'] ?? '' }}</td>
                                        <td style="text-align:center;">{{ count($items) }}</td>
                                        <td style="text-align:center;">
                                            <span style="color:#15803d;font-weight:800;">B:{{ $ib }}</span> ·
                                            <span style="color:#b45309;font-weight:800;">R:{{ $ir }}</span> ·
                                            <span style="color:#b91c1c;font-weight:800;">M:{{ $im }}</span>
                                        </td>
                                        <td style="text-align:center;">
                                            <span style="color:#15803d;font-weight:800;">B:{{ $fb }}</span> ·
                                            <span style="color:#b45309;font-weight:800;">R:{{ $fr }}</span> ·
                                            <span style="color:#b91c1c;font-weight:800;">M:{{ $fm }}</span>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- EVIDENCIAS FOTOGRÁFICAS Y VIDEO --}}
            <div class="inv-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">photo_library</i> Evidencia Fotográfica y Video / Tour 360° (Art. 243–244 CGP)</h6>
                @if(!empty($evidences['video_url']))
                    <div style="margin-bottom:10px;padding:10px 12px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;font-size:12.5px;">
                        <strong>Video / Carpeta de Evidencia:</strong>
                        <a href="{{ $evidences['video_url'] }}" target="_blank" rel="noopener" style="font-weight:800;color:#1d4ed8;word-break:break-all;">{{ $evidences['video_url'] }}</a>
                    </div>
                @endif
                @if(!empty($photos))
                    <div class="inv-photo-grid">
                        @foreach($photos as $ph)
                            <a href="{{ asset($ph['path']) }}" target="_blank" class="inv-photo-tile">
                                <img src="{{ asset($ph['path']) }}" alt="{{ $ph['name'] ?? 'Evidencia' }}">
                                <span>{{ $ph['name'] ?? 'Evidencia' }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p style="font-size:12.5px;color:#64748b;margin:0;">Sin fotografías adjuntas aún. Puedes subir evidencia fotográfica desde <strong>Editar / Diligenciar</strong>.</p>
                @endif
            </div>

            @if($inventory->observations)
                <div class="inv-card">
                    <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">subject</i> Observaciones Generales</h6>
                    <p style="margin:0;font-size:13.2px;color:#334155;white-space:pre-line;">{{ $inventory->observations }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
$(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    $('#invStatusPipeline').on('click', '.inv-step-btn', function () {
        var $btn = $(this);
        $.post("{{ route('backoffice.inventory.update_status', $inventory->id) }}", { status: $btn.data('status') }, function (resp) {
            if (resp.success) {
                $('#invStatusPipeline .inv-step-btn').removeClass('current');
                $btn.addClass('current');
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
            }
        });
    });

    $('#btnDuplicateInv').on('click', function () {
        Swal.fire({
            title: '¿Duplicar esta acta de inventario?',
            text: 'Se copiarán todos los espacios, ítems y cláusulas como un nuevo borrador.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#15803d',
            confirmButtonText: 'Sí, duplicar',
            cancelButtonText: 'Cancelar'
        }).then(function (r) {
            if (r.isConfirmed || r.value) {
                $.post("{{ route('backoffice.inventory.duplicate', $inventory->id) }}", {}, function (resp) {
                    if (resp.success && resp.id) {
                        window.location.href = "{{ url('inventory') }}/" + resp.id + "/edit";
                    }
                });
            }
        });
    });
});
</script>
@endsection
