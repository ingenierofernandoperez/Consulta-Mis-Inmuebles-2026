@extends('theme.backoffice.layouts.admin')

@section('title', 'Sobre de Firma · ' . $envelope->code)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .env-grid { display:grid; grid-template-columns: 360px minmax(0, 1fr); gap:18px; align-items:start; }
        @media (max-width: 1080px) { .env-grid { grid-template-columns:1fr; } }
        .env-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:17px 19px; margin-bottom:15px; box-shadow:0 4px 12px rgba(15,23,42,.03); }
        .env-card h6 { margin:0 0 12px; font-size:14px; font-weight:800; color:#0f291e; display:flex; align-items:center; gap:6px; padding-bottom:8px; border-bottom:1px solid #f1f5f9; }
        .env-signer { border:1px solid #e2e8f0; border-radius:12px; padding:14px 16px; margin-bottom:12px; background:#f8fafc; }
        .env-signer.is-signed { border-color:#86efac; background:#f0fdf4; }
        .env-signer.is-rejected { border-color:#fecaca; background:#fef2f2; }
        .env-sig-preview { background:#fff; border:1px dashed #86efac; border-radius:9px; padding:8px; margin-top:10px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
        .env-sig-preview img { max-height:54px; max-width:190px; object-fit:contain; }
        .env-audit-row { display:flex; gap:10px; padding:9px 0; border-bottom:1px dashed #e2e8f0; font-size:12.2px; }
        .env-audit-dot { width:10px; height:10px; border-radius:50%; background:#15803d; margin-top:5px; flex-shrink:0; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.firmas.index') }}" style="color:black;">Firmas Electrónicas</a></li>
    <li class="breadcrumb-item active">{{ $envelope->code }}</li>
@endsection

@section('content')
@php
    $stMeta = $envelope->statusMeta();
    $dtMeta = $envelope->docTypeMeta();
    $total = max(1, $envelope->totalSignersCount());
    $signed = $envelope->signedCount();
    $pct = (int) round(($signed / $total) * 100);
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'verified_user',
        'title' => $envelope->code . ' · ' . $envelope->title,
        'subtitle' => $dtMeta['label'] . ' · Estado: ' . $stMeta['label'] . ' (' . $signed . '/' . $envelope->totalSignersCount() . ' firmas) · Ley 527 de 1999 y Decreto 2364 de 2012',
        'actions' => [
            ['label' => 'Certificado Oficial PDF', 'url' => route('backoffice.juridica.firmas.certificate', $envelope->id), 'icon' => 'print', 'primary' => true, 'blank' => true],
            ['label' => 'Verificación Pública QR', 'url' => route('frontoffice.firma.verify', $envelope->code), 'icon' => 'open_in_new', 'blank' => true],
            ['label' => 'Volver', 'url' => route('backoffice.juridica.firmas.index'), 'icon' => 'arrow_back'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    <div class="env-grid">
        {{-- COLUMNA IZQUIERDA: METADATOS, PROGRESO Y SELLO CRIPTOGRÁFICO --}}
        <div>
            <div class="env-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">donut_large</i> Avance de Recolección</h6>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <span style="background:{{ $stMeta['bg'] }};color:{{ $stMeta['color'] }};padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:800;">{{ $stMeta['label'] }}</span>
                    <strong style="font-size:14px;color:#0f172a;">{{ $signed }} / {{ $envelope->totalSignersCount() }} ({{ $pct }}%)</strong>
                </div>
                <div style="height:10px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin-bottom:14px;">
                    <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,#15803d,#22c55e);"></div>
                </div>

                <div style="font-size:12.3px;color:#334155;line-height:1.7;">
                    <div><strong>Origen:</strong> {{ $dtMeta['label'] }}</div>
                    <div><strong>Doble Factor OTP:</strong> {{ $envelope->require_otp ? 'Activado (6 dígitos correo)' : 'Estándar (Enlace + Cédula + IP)' }}</div>
                    <div><strong>Creado:</strong> {{ $envelope->created_at ? $envelope->created_at->format('d/m/Y H:i') : '—' }}</div>
                    <div><strong>Vigencia:</strong> {{ $envelope->expires_at ? $envelope->expires_at->format('d/m/Y H:i') : 'Sin límite' }}</div>
                    <div><strong>Sellado Final:</strong> {{ $envelope->completed_at ? $envelope->completed_at->format('d/m/Y H:i') : 'Pendiente' }}</div>
                </div>

                @if($envelope->signable_type === \App\Models\LegalContract::class && $envelope->signable_id)
                    <a href="{{ route('backoffice.juridica.contrataciones.show', $envelope->signable_id) }}" class="btn-small blue darken-2 white-text" style="width:100%;margin-top:12px;">
                        <i class="material-icons">gavel</i><span>Ir al Contrato Vinculado</span>
                    </a>
                @elseif($envelope->signable_type === \App\Models\Inventory::class && $envelope->signable_id)
                    <a href="{{ route('backoffice.inventory.show', $envelope->signable_id) }}" class="btn-small blue darken-2 white-text" style="width:100%;margin-top:12px;">
                        <i class="material-icons">assignment_turned_in</i><span>Ir al Acta de Inventario</span>
                    </a>
                @endif

                @if(!in_array($envelope->status, ['completado', 'anulado']))
                    <button type="button" id="btnCancelEnvelope" class="btn-small red darken-2 white-text" style="width:100%;margin-top:8px;">
                        <i class="material-icons">block</i><span>Anular Sobre de Firma</span>
                    </button>
                @endif
            </div>

            <div class="env-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">lock</i> Integridad Criptográfica SHA-256</h6>
                <div style="display:flex;gap:12px;align-items:center;margin-bottom:10px;">
                    @if($qrSvg)
                        <div style="background:#fff;padding:5px;border:1px solid #cbd5e1;border-radius:8px;flex-shrink:0;">{!! $qrSvg !!}</div>
                    @endif
                    <div style="min-width:0;word-break:break-all;font-size:11px;color:#334155;">
                        <div><strong>Hash Documento Inicial:</strong></div>
                        <div style="font-family:monospace;color:#475569;margin-bottom:6px;">{{ $envelope->document_hash }}</div>
                        @if($envelope->final_hash)
                            <div><strong style="color:#166534;">Sello Final de Cierre:</strong></div>
                            <div style="font-family:monospace;color:#166534;">{{ $envelope->final_hash }}</div>
                        @endif
                    </div>
                </div>
                <div style="font-size:11px;color:#64748b;">
                    Escanea el código QR o abre la verificación pública para validar autenticidad ante terceros o jueces.
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: FIRMANTES + BITÁCORA FORENSE --}}
        <div>
            <div class="env-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">people</i> Firmantes y Enlaces Seguros ({{ $envelope->signers->count() }})</h6>

                @foreach($envelope->signers as $signer)
                    @php
                        $isS = $signer->status === 'firmado';
                        $isR = $signer->status === 'rechazado';
                        $signUrl = $signer->publicSigningUrl();
                    @endphp
                    <div class="env-signer {{ $isS ? 'is-signed' : ($isR ? 'is-rejected' : '') }}">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap;">
                            <div>
                                <div style="font-size:11px;font-weight:800;color:#15803d;text-transform:uppercase;">#{{ $signer->signing_order }} · {{ $signer->role_label }}</div>
                                <div style="font-size:14.5px;font-weight:800;color:#0f172a;">{{ $signer->name }}</div>
                                <div style="font-size:12px;color:#475569;">
                                    {{ $signer->doc_type }} {{ $signer->doc_number ?: 'Por confirmar' }}
                                    @if($signer->email) · {{ $signer->email }} @endif
                                    @if($signer->phone) · {{ $signer->phone }} @endif
                                </div>
                            </div>
                            <span style="padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;background:{{ $isS ? '#dcfce7' : ($isR ? '#fee2e2' : '#fef3c7') }};color:{{ $isS ? '#166534' : ($isR ? '#991b1b' : '#92400e') }};">
                                {{ $isS ? 'Firmado ✓' : ($isR ? 'Rechazado' : 'Pendiente') }}
                            </span>
                        </div>

                        @if($isS)
                            <div class="env-sig-preview">
                                <div>
                                    @if($signer->signature_type === 'manuscrita' && $signer->signature_image)
                                        <img src="{{ $signer->signature_image }}" alt="Firma manuscrita">
                                    @else
                                        <div style="font-family:Georgia,serif;font-style:italic;font-size:20px;color:#0f291e;">{{ $signer->typed_signature ?: $signer->name }}</div>
                                    @endif
                                </div>
                                <div style="font-size:11px;color:#166534;font-family:monospace;">
                                    <div><strong>Fecha UTC/Local:</strong> {{ $signer->signed_at ? $signer->signed_at->format('d/m/Y H:i:s') : '' }}</div>
                                    <div><strong>IP:</strong> {{ $signer->ip_address }}</div>
                                    <div><strong>Hash:</strong> {{ substr((string) $signer->signer_hash, 0, 26) }}…</div>
                                </div>
                            </div>
                        @elseif($isR)
                            <div style="margin-top:8px;font-size:12px;color:#991b1b;"><strong>Motivo de rechazo:</strong> {{ $signer->rejection_reason }}</div>
                        @else
                            <div style="display:flex;flex-wrap:wrap;gap:7px;margin-top:11px;">
                                <button type="button" class="btn-small green darken-3 white-text btnCopyLink" data-url="{{ $signUrl }}">
                                    <i class="material-icons">content_copy</i><span>Copiar Enlace</span>
                                </button>
                                <a href="{{ $signer->whatsappInviteUrl($envelope->title, $envelope->code) }}" target="_blank" rel="noopener" class="btn-small teal darken-2 white-text">
                                    <i class="material-icons">chat</i><span>Enviar por WhatsApp</span>
                                </a>
                                @if($signer->email)
                                    <button type="button" class="btn-small blue darken-2 white-text btnSendEmail" data-signer="{{ $signer->id }}">
                                        <i class="material-icons">email</i><span>Enviar Correo</span>
                                    </button>
                                @endif
                                <a href="{{ $signUrl }}" target="_blank" class="btn-small blue-grey darken-2 white-text">
                                    <i class="material-icons">open_in_new</i><span>Abrir Sala de Firma</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- BITÁCORA FORENSE INMUTABLE --}}
            <div class="env-card">
                <h6><i class="material-icons green-text text-darken-3" style="font-size:18px;">history</i> Bitácora Forense de Auditoría ({{ $envelope->auditLogs->count() }} eventos)</h6>
                @foreach($envelope->auditLogs as $log)
                    <div class="env-audit-row">
                        <div class="env-audit-dot"></div>
                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                                <strong style="color:#0f172a;text-transform:uppercase;font-size:11.5px;">{{ str_replace('_', ' ', $log->event_type) }}</strong>
                                <span style="color:#64748b;font-size:11px;font-family:monospace;">{{ $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '' }} · IP {{ $log->ip_address }}</span>
                            </div>
                            <div style="color:#334155;margin-top:2px;">{{ $log->description }}</div>
                            <div style="font-family:monospace;font-size:10px;color:#94a3b8;margin-top:2px;">Event Hash: {{ substr((string) $log->event_hash, 0, 32) }}…</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
$(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    $(document).on('click', '.btnCopyLink', function () {
        var url = $(this).data('url');
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url);
        } else {
            var ta = document.createElement('textarea');
            ta.value = url;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            ta.remove();
        }
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Enlace seguro copiado al portapapeles', showConfirmButton: false, timer: 2000 });
    });

    $(document).on('click', '.btnSendEmail', function () {
        var $btn = $(this).prop('disabled', true);
        var signerId = $btn.data('signer');
        $.post("{{ url('juridica/firmas/' . $envelope->id . '/firmante') }}/" + signerId + "/enviar-correo", {}, function (resp) {
            Swal.fire({ icon: 'success', title: 'Invitación enviada', text: resp.message });
        }).fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No fue posible enviar el correo.';
            Swal.fire({ icon: 'warning', title: 'Aviso de correo', text: msg });
        }).always(function () { $btn.prop('disabled', false); });
    });

    $('#btnCancelEnvelope').on('click', function () {
        Swal.fire({
            title: '¿Anular este sobre de firma?',
            text: 'Los enlaces pendientes dejarán de ser válidos inmediatamente.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            confirmButtonText: 'Sí, anular',
            cancelButtonText: 'Cancelar'
        }).then(function (r) {
            if (r.isConfirmed || r.value) {
                $.post("{{ route('backoffice.juridica.firmas.cancel', $envelope->id) }}", {}, function (resp) {
                    window.location.reload();
                });
            }
        });
    });
});
</script>
@endsection
