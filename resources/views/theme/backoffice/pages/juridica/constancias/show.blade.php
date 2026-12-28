@extends('theme.backoffice.layouts.admin')

@section('title', 'Constancia · ' . $certificate->code)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .cns-pipe { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; justify-content: space-between; }
        .cns-step-btn { border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; padding: 7px 14px; border-radius: 999px; font-size: 12px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; }
        .cns-step-btn.current { background: #14532d; border-color: #14532d; color: #fff; }
        .cns-step-btn.danger.current { background: #991b1b; border-color: #991b1b; color: #fff; }

        .cns-grid { display: grid; grid-template-columns: 360px minmax(0, 1fr); gap: 18px; align-items: start; }
        @media (max-width: 1080px) { .cns-grid { grid-template-columns: 1fr; } }
        .cns-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; margin-bottom: 14px; box-shadow: 0 4px 12px rgba(15,23,42,.03); }
        .cns-card h6 { margin: 0 0 10px; font-size: 13.5px; font-weight: 800; color: #0f291e; display: flex; align-items: center; gap: 6px; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9; }
        .cns-kv { display: flex; justify-content: space-between; gap: 8px; font-size: 12.4px; padding: 5px 0; border-bottom: 1px dashed #f1f5f9; }
        .cns-kv span:first-child { color: #64748b; font-weight: 600; }
        .cns-kv span:last-child { color: #0f172a; font-weight: 800; text-align: right; }

        .cns-paper { background: #fff; border: 1px solid #cbd5e1; border-radius: 14px; padding: 34px 40px; font-family: Georgia, "Times New Roman", serif; font-size: 14.3px; line-height: 1.7; color: #111827; box-shadow: 0 10px 28px rgba(15,23,42,.06); }
        .cns-paper h2, .cns-paper h3 { font-family: Arial, sans-serif; color: #0f291e; }
        .cns-paper p { text-align: justify; margin-bottom: 11px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.constancias.index') }}" style="color:black;">Constancias y Paz y Salvos</a></li>
    <li class="breadcrumb-item active">{{ $certificate->code }}</li>
@endsection

@section('content')
@php
    $tMeta = $certificate->typeMeta();
    $sub = $certificate->subjectArray();
    $cod = $certificate->coDebtorArray();
    $own = $certificate->ownerArray();
    $prop = $certificate->propertyArray();
    $verifyUrl = $certificate->publicVerifyUrl();
    $waDigits = preg_replace('/\D+/', '', (string) ($sub['phone'] ?? ''));
    if (strlen($waDigits) === 10) $waDigits = '57' . $waDigits;
    $waText = 'Hola ' . ($sub['name'] ?? '') . ', compartimos tu constancia oficial "' . $certificate->title . '" (' . $certificate->code . ') emitida por Consulta Mis Inmuebles S.A.S. Puedes verificar su autenticidad aquí: ' . $verifyUrl;
    $waHref = ($waDigits !== '' ? 'https://wa.me/' . $waDigits : 'https://wa.me/') . '?text=' . rawurlencode($waText);
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => $tMeta['icon'],
        'title' => $certificate->code . ' · ' . $certificate->title,
        'subtitle' => ($certificate->has_ph === 'Si' ? 'Régimen CON Propiedad Horizontal (Ley 675/2001)' : 'Régimen SIN Propiedad Horizontal') . ' · ' . ($certificate->legal_basis ?: $tMeta['law']),
        'actions' => [
            ['label' => 'Imprimir / PDF Membrete', 'url' => route('backoffice.juridica.constancias.print', $certificate->id), 'icon' => 'print', 'primary' => true, 'blank' => true],
            ['label' => 'Enviar a Firma Electrónica', 'url' => route('backoffice.juridica.firmas.create', ['source' => 'constancia', 'id' => $certificate->id]), 'icon' => 'border_color'],
            ['label' => 'Word (.doc)', 'url' => route('backoffice.juridica.constancias.word', $certificate->id), 'icon' => 'description'],
            ['label' => 'Editar', 'url' => route('backoffice.juridica.constancias.edit', $certificate->id), 'icon' => 'edit'],
            ['label' => 'Volver', 'url' => route('backoffice.juridica.constancias.index'), 'icon' => 'arrow_back'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    <div class="cns-pipe">
        <div style="font-size:12.5px;font-weight:800;color:#0f291e;display:flex;align-items:center;gap:6px;">
            <i class="material-icons green-text text-darken-3" style="font-size:18px;">timeline</i> Estado de Validez Pública (QR):
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:6px;" id="cnsStatusPipe">
            @foreach($statusMeta as $stKey => $st)
                <button type="button"
                        class="cns-step-btn {{ $stKey === 'anulado' ? 'danger' : '' }} {{ $certificate->status === $stKey ? 'current' : '' }}"
                        data-status="{{ $stKey }}">
                    <i class="material-icons" style="font-size:15px;">{{ $st['icon'] }}</i> {{ $st['label'] }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="cns-grid">
        <div>
            {{-- VERIFICACIÓN QR Y ENVÍO MANUAL --}}
            <div class="cns-card" style="border-color:#bbf7d0;background:linear-gradient(180deg,#f0fdf4,#ffffff);">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">verified_user</i> Autenticidad QR y Envío</h6>
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                    @if($qrSvg)
                        <div style="background:#fff;padding:5px;border-radius:8px;border:1px solid #cbd5e1;flex-shrink:0;">{!! $qrSvg !!}</div>
                    @endif
                    <div style="min-width:0;word-break:break-all;">
                        <div style="font-size:11px;font-weight:800;color:#166534;">Código Público QR</div>
                        <div style="font-family:monospace;font-size:13px;font-weight:900;color:#0f172a;">{{ $certificate->verification_code }}</div>
                        <div id="cnsHash" style="font-family:monospace;font-size:10px;color:#64748b;margin-top:4px;">SHA-256: {{ substr((string) $certificate->verification_hash, 0, 24) }}...</div>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:7px;">
                    <a href="{{ $waHref }}" target="_blank" class="btn-small green darken-2 white-text" style="width:100%;">
                        <i class="material-icons">chat</i><span>Compartir por WhatsApp (Manual)</span>
                    </a>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ $verifyUrl }}" target="_blank" class="btn-small blue darken-2 white-text" style="flex:1;">Ver Validador QR</a>
                        <button type="button" id="btnCopyVerifyUrl" data-url="{{ $verifyUrl }}" class="btn-small grey darken-3 white-text" style="flex:1;">Copiar Link</button>
                    </div>
                </div>
            </div>

            {{-- RESUMEN Y VÍNCULOS --}}
            <div class="cns-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">info</i> Datos del Expediente</h6>
                <div class="cns-kv"><span>Tipo</span><span style="color:{{ $tMeta['color'] }};">{{ $tMeta['short'] }}</span></div>
                <div class="cns-kv"><span>Propiedad Horizontal</span><span>{{ $certificate->has_ph === 'Si' ? 'SÍ (Ley 675/2001)' : 'NO (Sin P.H.)' }}</span></div>
                <div class="cns-kv"><span>Fecha Emisión</span><span>{{ $certificate->issued_date ? date('d/m/Y', strtotime($certificate->issued_date)) : '—' }}</span></div>
                <div class="cns-kv"><span>Vigencia</span><span>{{ $certificate->valid_until ? date('d/m/Y', strtotime($certificate->valid_until)) : 'Sin límite' }}</span></div>
                <div class="cns-kv"><span>Dirigida a</span><span>{{ $certificate->directed_to }}</span></div>
                @if($certificate->property)
                    <div class="cns-kv"><span>Inmueble</span><span><a href="{{ route('backoffice.property.show', $certificate->property) }}">{{ $certificate->property->code }}</a></span></div>
                @endif
                @if($certificate->contract)
                    <div class="cns-kv"><span>Contrato</span><span><a href="{{ route('backoffice.juridica.contrataciones.show', $certificate->contract->id) }}">{{ $certificate->contract->code }}</a></span></div>
                @endif
                @if($certificate->inventory)
                    <div class="cns-kv"><span>Inventario</span><span><a href="{{ route('backoffice.inventory.show', $certificate->inventory->id) }}">{{ $certificate->inventory->code }}</a></span></div>
                @endif
            </div>

            {{-- TITULAR Y RELACIONADOS --}}
            <div class="cns-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">person</i> Titular y Partes</h6>
                <div style="margin-bottom:8px;">
                    <div style="font-size:10.5px;font-weight:800;color:#15803d;text-transform:uppercase;">{{ $sub['role'] ?? $tMeta['subject_role'] }}</div>
                    <div style="font-size:13.5px;font-weight:800;color:#0f172a;">{{ $sub['name'] ?? 'Sin definir' }}</div>
                    <div style="font-size:12px;color:#475569;">{{ ($sub['doc_type'] ?? 'C.C.') . ' ' . ($sub['doc_number'] ?? '—') }}</div>
                    @if(!empty($sub['phone']) || !empty($sub['email']))
                        <div style="font-size:11.5px;color:#64748b;">{{ $sub['phone'] ?? '' }} · {{ $sub['email'] ?? '' }}</div>
                    @endif
                </div>
                @if(!empty($cod['name']))
                    <div style="padding-top:8px;border-top:1px solid #f1f5f9;margin-bottom:8px;">
                        <div style="font-size:10.5px;font-weight:800;color:#92400e;text-transform:uppercase;">Deudor Solidario / Codeudor</div>
                        <div style="font-size:13px;font-weight:800;color:#0f172a;">{{ $cod['name'] }}</div>
                        <div style="font-size:12px;color:#475569;">{{ ($cod['doc_type'] ?? 'C.C.') . ' ' . ($cod['doc_number'] ?? '') }}</div>
                    </div>
                @endif
                @if(!empty($own['name']))
                    <div style="padding-top:8px;border-top:1px solid #f1f5f9;">
                        <div style="font-size:10.5px;font-weight:800;color:#1d4ed8;text-transform:uppercase;">Propietario</div>
                        <div style="font-size:13px;font-weight:800;color:#0f172a;">{{ $own['name'] }}</div>
                        <div style="font-size:12px;color:#475569;">{{ ($own['doc_type'] ?? 'C.C.') . ' ' . ($own['doc_number'] ?? '') }}</div>
                    </div>
                @endif
            </div>

            {{-- FIRMAS ELECTRÓNICAS --}}
            @if(!empty($envelopes) && $envelopes->isNotEmpty())
                <div class="cns-card">
                    <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">border_color</i> Sobres de Firma Electrónica</h6>
                    @foreach($envelopes as $env)
                        @php $em = $env->statusMeta(); @endphp
                        <div style="border:1px solid #d1fae5;border-radius:10px;padding:9px 11px;margin-bottom:8px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <a href="{{ route('backoffice.juridica.firmas.show', $env->id) }}" style="font-family:monospace;font-weight:800;font-size:12px;">{{ $env->code }}</a>
                                <span style="background:{{ $em['bg'] }};color:{{ $em['color'] }};padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:800;">{{ $em['label'] }}</span>
                            </div>
                            <div style="font-size:11.5px;color:#475569;margin-top:4px;">Firmantes: {{ $env->signedCount() }}/{{ $env->totalSignersCount() }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- VISTA PREVIA DEL DOCUMENTO --}}
        <div>
            <div class="cns-paper">
                {!! $certificate->body_html !!}
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
$(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    $('#cnsStatusPipe').on('click', '.cns-step-btn', function () {
        var $btn = $(this);
        $.post("{{ route('backoffice.juridica.constancias.update_status', $certificate->id) }}", { status: $btn.data('status') }, function (resp) {
            if (resp.success) {
                $('#cnsStatusPipe .cns-step-btn').removeClass('current');
                $btn.addClass('current');
                if (resp.hash) $('#cnsHash').text('SHA-256: ' + resp.hash.substring(0, 24) + '...');
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
            }
        });
    });

    $('#btnCopyVerifyUrl').on('click', function () {
        var url = $(this).data('url');
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(function () {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Enlace de verificación QR copiado', showConfirmButton: false, timer: 2000 });
            });
        }
    });
});
</script>
@endsection
