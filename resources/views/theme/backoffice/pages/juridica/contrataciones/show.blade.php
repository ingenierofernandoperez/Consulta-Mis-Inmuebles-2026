@extends('theme.backoffice.layouts.admin')

@section('title', 'Expediente Jurídico · ' . $contract->code)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .exp-pipeline { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; justify-content: space-between; }
        .exp-step-btn { border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; padding: 7px 13px; border-radius: 999px; font-size: 12px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all .15s; }
        .exp-step-btn:hover { border-color: #15803d; color: #15803d; }
        .exp-step-btn.current { background: #14532d; border-color: #14532d; color: #fff; box-shadow: 0 4px 12px rgba(20,83,45,.25); }
        .exp-step-btn.danger.current { background: #991b1b; border-color: #991b1b; color: #fff; }

        .exp-grid { display: grid; grid-template-columns: 355px minmax(0, 1fr); gap: 18px; align-items: start; }
        @media (max-width: 1080px) { .exp-grid { grid-template-columns: 1fr; } }
        .exp-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; margin-bottom: 14px; box-shadow: 0 4px 12px rgba(15,23,42,.03); }
        .exp-card h6 { margin: 0 0 10px; font-size: 13.5px; font-weight: 800; color: #0f291e; display: flex; align-items: center; gap: 6px; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9; }
        .exp-kv { display: flex; justify-content: space-between; gap: 8px; font-size: 12.5px; padding: 5px 0; border-bottom: 1px dashed #f1f5f9; }
        .exp-kv span:first-child { color: #64748b; font-weight: 600; }
        .exp-kv span:last-child { color: #0f172a; font-weight: 800; text-align: right; }

        .exp-paper { background: #fff; border: 1px solid #cbd5e1; border-radius: 14px; padding: 36px 42px; font-family: Georgia, "Times New Roman", serif; font-size: 14.5px; line-height: 1.7; color: #111827; box-shadow: 0 10px 28px rgba(15,23,42,.06); }
        .exp-paper h2, .exp-paper h3 { font-family: Arial, sans-serif; color: #0f291e; }
        .exp-paper p { text-align: justify; margin-bottom: 12px; }
        .exp-seal { background: #f8fafc; border: 1px dashed #94a3b8; border-radius: 12px; padding: 12px; display: flex; align-items: center; gap: 12px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.contrataciones.index') }}" style="color:black;">Jurídica · Contrataciones</a></li>
    <li class="breadcrumb-item active">{{ $contract->code }}</li>
@endsection

@section('content')
@php
    $tMeta = $contract->typeMeta();
    $stMeta = $contract->statusMeta();
    $parties = $contract->partiesArray();
    $p1 = $parties['primary'] ?? [];
    $p2 = $parties['secondary'] ?? [];
    $gu = $parties['guarantor'] ?? [];
    $fin = $contract->financialArray();
    $attachments = $contract->attachmentsArray();
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => $tMeta['icon'],
        'title' => $contract->code . ' · ' . $contract->title,
        'subtitle' => $tMeta['full_label'] . ' · ' . $tMeta['law'],
        'actions' => [
            ['label' => 'Imprimir / PDF Notarial', 'url' => route('backoffice.juridica.contrataciones.print', $contract->id), 'icon' => 'print', 'primary' => true, 'blank' => true],
            ['label' => 'Solicitar Firmas Electrónicas', 'url' => route('backoffice.juridica.firmas.create', ['source' => 'contrato', 'id' => $contract->id]), 'icon' => 'border_color'],
            ['label' => 'Emitir Constancia / Paz y Salvo', 'url' => route('backoffice.juridica.constancias.create', ['contract_id' => $contract->id]), 'icon' => 'verified_user'],
            ['label' => 'Descargar Word (.doc)', 'url' => route('backoffice.juridica.contrataciones.word', $contract->id), 'icon' => 'description'],
            ['label' => 'Editar', 'url' => route('backoffice.juridica.contrataciones.edit', $contract->id), 'icon' => 'edit'],
            ['label' => 'Volver', 'url' => route('backoffice.juridica.contrataciones.index'), 'icon' => 'arrow_back'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    {{-- PIPELINE DE ESTADOS --}}
    <div class="exp-pipeline">
        <div style="font-size:12.5px;font-weight:800;color:#0f291e;display:flex;align-items:center;gap:6px;">
            <i class="material-icons green-text text-darken-3" style="font-size:18px;">timeline</i> Pipeline Jurídico:
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:6px;" id="expStatusPipeline">
            @foreach($statusMeta as $stKey => $st)
                <button type="button"
                        class="exp-step-btn {{ $stKey === 'anulado' ? 'danger' : '' }} {{ $contract->status === $stKey ? 'current' : '' }}"
                        data-status="{{ $stKey }}">
                    <i class="material-icons" style="font-size:15px;">{{ $st['icon'] }}</i> {{ $st['label'] }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="exp-grid">
        <div>
            {{-- FIRMAS ELECTRÓNICAS INTEGRADAS (LEY 527/1999 · DECRETO 2364/2012) --}}
            <div class="exp-card" style="border-color:#bbf7d0;background:linear-gradient(180deg,#f0fdf4,#ffffff);">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">border_color</i> Firmas Electrónicas (Ley 527/1999)</h6>
                @if(empty($envelopes) || $envelopes->isEmpty())
                    <p style="font-size:12.2px;color:#475569;margin:0 0 10px;">
                        Envía este contrato a firma electrónica remota por WhatsApp o correo con OTP, firma manuscrita y certificado forense.
                    </p>
                    <a href="{{ route('backoffice.juridica.firmas.create', ['source' => 'contrato', 'id' => $contract->id]) }}" class="btn-small green darken-3 white-text" style="width:100%;">
                        <i class="material-icons">border_color</i><span>Solicitar Firmas Electrónicas</span>
                    </a>
                @else
                    @foreach($envelopes as $env)
                        @php $em = $env->statusMeta(); @endphp
                        <div style="border:1px solid #d1fae5;border-radius:10px;padding:9px 11px;background:#fff;margin-bottom:8px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;">
                                <a href="{{ route('backoffice.juridica.firmas.show', $env->id) }}" style="font-family:monospace;font-weight:800;font-size:12px;color:#0f172a;">{{ $env->code }}</a>
                                <span style="background:{{ $em['bg'] }};color:{{ $em['color'] }};padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:800;">{{ $em['label'] }}</span>
                            </div>
                            <div style="font-size:11.5px;color:#475569;margin:5px 0;">Avance: <strong>{{ $env->signedCount() }}/{{ $env->totalSignersCount() }} firmantes</strong></div>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('backoffice.juridica.firmas.show', $env->id) }}" class="btn-small green darken-3 white-text" style="flex:1;">Gestionar</a>
                                <a href="{{ route('backoffice.juridica.firmas.certificate', $env->id) }}" target="_blank" class="btn-small blue darken-2 white-text" style="flex:1;">Certificado</a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- RESUMEN ECONÓMICO --}}
            <div class="exp-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">payment</i> Resumen Económico</h6>
                <div class="exp-kv"><span>Pilar</span><span style="color:{{ $tMeta['color'] }};">{{ $tMeta['label'] }}</span></div>
                <div class="exp-kv"><span>Valor Principal</span><span>{{ $contract->formattedAmount() }}</span></div>
                <div class="exp-kv">
                    <span>Honorarios / Comisión</span>
                    <span style="color:#166534;">
                        {{ $contract->formattedCommission() }}
                        @if(!empty($fin['commission_pct']) && (float) $fin['commission_pct'] > 0)
                            ({{ rtrim(rtrim(number_format((float) $fin['commission_pct'], 2, '.', ''), '0'), '.') }}%)
                        @endif
                    </span>
                </div>
                <div class="exp-kv"><span>Inicio / Suscripción</span><span>{{ $contract->start_date ? date('d/m/Y', strtotime($contract->start_date)) : '—' }}</span></div>
                <div class="exp-kv"><span>Terminación / Entrega</span><span>{{ $contract->end_date ? date('d/m/Y', strtotime($contract->end_date)) : '—' }}</span></div>
                <div class="exp-kv"><span>Fecha Firma</span><span id="expSignedAt">{{ $contract->signed_at ? $contract->signed_at->format('d/m/Y H:i') : 'Pendiente' }}</span></div>
            </div>

            {{-- PARTES --}}
            <div class="exp-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">group</i> Partes Contratantes</h6>
                <div style="margin-bottom:10px;padding-bottom:8px;border-bottom:1px solid #f1f5f9;">
                    <div style="font-size:11px;font-weight:800;color:#15803d;text-transform:uppercase;">{{ $p1['role'] ?? $tMeta['primary_role'] }}</div>
                    <div style="font-size:13.5px;font-weight:800;color:#0f172a;">{{ $p1['name'] ?? 'Sin diligenciar' }}</div>
                    <div style="font-size:12px;color:#475569;">{{ ($p1['doc_type'] ?? 'C.C.') . ' ' . ($p1['doc_number'] ?? '—') }}</div>
                    @if(!empty($p1['phone']) || !empty($p1['email']))
                        <div style="font-size:11.5px;color:#64748b;">{{ $p1['phone'] ?? '' }} · {{ $p1['email'] ?? '' }}</div>
                    @endif
                </div>
                <div>
                    <div style="font-size:11px;font-weight:800;color:#1d4ed8;text-transform:uppercase;">{{ $p2['role'] ?? $tMeta['secondary_role'] }}</div>
                    <div style="font-size:13.5px;font-weight:800;color:#0f172a;">{{ $p2['name'] ?? 'Sin diligenciar' }}</div>
                    <div style="font-size:12px;color:#475569;">{{ ($p2['doc_type'] ?? 'C.C.') . ' ' . ($p2['doc_number'] ?? '—') }}</div>
                    @if(!empty($p2['phone']) || !empty($p2['email']))
                        <div style="font-size:11.5px;color:#64748b;">{{ $p2['phone'] ?? '' }} · {{ $p2['email'] ?? '' }}</div>
                    @endif
                </div>
                @if(!empty($gu['name']))
                    <div style="margin-top:10px;padding-top:8px;border-top:1px solid #f1f5f9;">
                        <div style="font-size:11px;font-weight:800;color:#92400e;text-transform:uppercase;">Deudor Solidario / Codeudor</div>
                        <div style="font-size:13px;font-weight:800;color:#0f172a;">{{ $gu['name'] }}</div>
                        <div style="font-size:12px;color:#475569;">{{ ($gu['doc_type'] ?? 'C.C.') . ' ' . ($gu['doc_number'] ?? '') }} · {{ $gu['phone'] ?? '' }}</div>
                    </div>
                @endif
            </div>

            {{-- SERVICIO PROFESIONAL RELACIONADO --}}
            @if($contract->contract_type === 'servicios_profesionales' || $contract->service || !empty($fin['service_name']))
                <div class="exp-card" style="border-color:#99f6e4;background:linear-gradient(180deg,#f0fdfa,#ffffff);">
                    <h6><i class="material-icons teal-text text-darken-2" style="font-size:18px;">work</i> Servicio Profesional Contratado</h6>
                    @if($contract->service)
                        <div class="exp-kv"><span>Catálogo CMI</span><span><a href="{{ route('backoffice.service.show', $contract->service) }}" style="color:#0f766e;">{{ $contract->service->name }}</a></span></div>
                    @elseif(!empty($fin['service_name']))
                        <div class="exp-kv"><span>Servicio</span><span>{{ $fin['service_name'] }}</span></div>
                    @endif
                    @if(!empty($fin['service_category']))
                        <div class="exp-kv"><span>Especialidad</span><span>{{ $fin['service_category'] }}</span></div>
                    @endif
                    @if(!empty($fin['service_modality']))
                        <div class="exp-kv"><span>Modalidad</span><span>{{ $fin['service_modality'] }}</span></div>
                    @endif
                    @if(!empty($fin['service_warranty']))
                        <div class="exp-kv"><span>Garantía</span><span>{{ $fin['service_warranty'] }}</span></div>
                    @endif
                    @if(!empty($fin['service_commission_mode']) || (float) $contract->commission_amount > 0)
                        @php
                            $srvCommModeLbl = \App\Services\LegalTemplateEngine::serviceCommissionModeLabel(
                                $fin['service_commission_mode'] ?? null,
                                (float) $contract->commission_amount,
                                (float) ($fin['commission_pct'] ?? 0)
                            );
                            $srvNetContractor = \App\Services\LegalTemplateEngine::computeServiceContractorNet(
                                (float) $contract->amount,
                                (float) $contract->commission_amount,
                                $fin
                            );
                        @endphp
                        <div class="exp-kv"><span>Esquema Comisión</span><span>{{ $srvCommModeLbl }}</span></div>
                        @if(!empty($fin['commission_pct']) && (float) $fin['commission_pct'] > 0)
                            <div class="exp-kv"><span>% Comisión</span><span style="color:#0f766e;">{{ rtrim(rtrim(number_format((float) $fin['commission_pct'], 2, '.', ''), '0'), '.') }}%</span></div>
                        @endif
                        @if(!empty($fin['service_commission_fixed']) && (float) $fin['service_commission_fixed'] > 0)
                            <div class="exp-kv"><span>Comisión Fija</span><span>${{ number_format((float) $fin['service_commission_fixed'], 0, ',', '.') }} COP</span></div>
                        @endif
                        @if(!empty($fin['service_commission_payer']))
                            <div class="exp-kv"><span>Asume Comisión</span><span>{{ \Illuminate\Support\Str::limit($fin['service_commission_payer'], 36) }}</span></div>
                        @endif
                        <div class="exp-kv"><span>Neto Contratista</span><span style="color:#166534;">${{ number_format($srvNetContractor, 0, ',', '.') }} COP</span></div>
                    @endif
                </div>
            @endif

            {{-- INMUEBLE Y PLANTILLA --}}
            <div class="exp-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">location_city</i> Inmueble y Plantilla</h6>
                @if($contract->property)
                    <div class="exp-kv"><span>Inmueble BD</span><span><a href="{{ route('backoffice.property.show', $contract->property) }}">{{ $contract->property->code }}</a></span></div>
                @endif
                <div class="exp-kv"><span>Dirección</span><span>{{ $fin['property_address'] ?? optional($contract->property)->address ?? '—' }}</span></div>
                <div class="exp-kv"><span>Matrícula</span><span>{{ $fin['property_matricula'] ?? optional($contract->property)->enrollment ?? '—' }}</span></div>
                @if($contract->template)
                    <div class="exp-kv"><span>Modelo Base</span><span><a href="{{ route('backoffice.juridica.documentos.show', $contract->template->id) }}">{{ $contract->template->code }}</a></span></div>
                @endif
                @if(!empty($attachments))
                    <div style="margin-top:10px;padding-top:8px;border-top:1px solid #f1f5f9;">
                        <div style="font-size:11.5px;font-weight:800;color:#334155;margin-bottom:5px;">Soportes Adjuntos ({{ count($attachments) }}):</div>
                        @foreach($attachments as $att)
                            <div style="font-size:12px;margin-bottom:4px;">
                                <a href="{{ asset($att['path']) }}" target="_blank" style="font-weight:700;color:#1d4ed8;">
                                    <i class="material-icons tiny" style="vertical-align:middle;">attach_file</i> {{ $att['name'] }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- SELLO DE INTEGRIDAD SHA-256 + QR --}}
            <div class="exp-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">verified_user</i> Sello de Integridad Jurídica</h6>
                <div class="exp-seal">
                    @if($qrSvg)
                        <div style="flex-shrink:0;background:#fff;padding:4px;border-radius:8px;border:1px solid #e2e8f0;">{!! $qrSvg !!}</div>
                    @endif
                    <div style="min-width:0;word-break:break-all;">
                        <div style="font-size:11px;font-weight:800;color:#166534;">Huella SHA-256 Verificada</div>
                        <div id="expHash" style="font-family:monospace;font-size:10.5px;color:#475569;margin-top:3px;">{{ $contract->verification_hash ?: 'Pendiente' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- DOCUMENTO COMPILADO --}}
        <div>
            <div class="exp-paper">
                @if($contract->rendered_html)
                    {!! $contract->rendered_html !!}
                @else
                    <div style="text-align:center;padding:40px 20px;color:#64748b;">
                        <i class="material-icons" style="font-size:48px;color:#cbd5e1;">description</i>
                        <p style="text-align:center;">Este expediente aún no tiene texto compilado. Pulsa <strong>Editar</strong> y luego <strong>Compilar Documento Dinámico</strong>.</p>
                    </div>
                @endif
            </div>

            @if($contract->observations)
                <div class="exp-card" style="margin-top:16px;">
                    <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">subject</i> Observaciones Internas</h6>
                    <p style="margin:0;font-size:13.5px;color:#334155;white-space:pre-line;">{{ $contract->observations }}</p>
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

    $('#expStatusPipeline').on('click', '.exp-step-btn', function () {
        var $btn = $(this);
        var newStatus = $btn.data('status');
        $.post("{{ route('backoffice.juridica.contrataciones.update_status', $contract->id) }}", { status: newStatus }, function (resp) {
            if (resp.success) {
                $('#expStatusPipeline .exp-step-btn').removeClass('current');
                $btn.addClass('current');
                if (resp.signed_at) $('#expSignedAt').text(resp.signed_at);
                if (resp.hash) $('#expHash').text(resp.hash);
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2400 });
            }
        });
    });
});
</script>
@endsection
