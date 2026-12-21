@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de Pago ' . ($payment->reference ?: '#' . $payment->id))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.payment.index') }}" style="color:black;">Pagos y Recaudos</a></li>
    <li class="breadcrumb-item active">{{ $payment->reference ?: '#' . $payment->id }}</li>
@endsection

@section('content')
@php
    $st = $payment->statusMeta();
    $ref = $payment->reference ?: ('PAG-' . str_pad((string) $payment->id, 5, '0', STR_PAD_LEFT));
    $waMsg = rawurlencode("Hola {$payment->name}, confirmamos el registro de tu pago Ref. {$ref} por {$payment->formattedAmount()} ({$payment->concept}) en estado: {$st['label']}. Consulta Mis Inmuebles S.A.S.");
    $payerDigits = preg_replace('/\D+/', '', (string) $payment->phone);
    $waPayerUrl = $payerDigits ? ('https://wa.me/' . (strlen($payerDigits) === 10 ? '57' . $payerDigits : $payerDigits) . '?text=' . $waMsg) : null;
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'receipt',
        'title' => 'Comprobante ' . $ref,
        'subtitle' => $payment->concept . ' · ' . $payment->formattedAmount(),
        'actions' => [
            ['label' => 'Imprimir Recibo', 'url' => route('backoffice.payment.receipt', $payment), 'icon' => 'print', 'primary' => true, 'blank' => true],
            ['label' => 'Editar', 'url' => route('backoffice.payment.edit', $payment), 'icon' => 'edit'],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.payment.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="row">
        <div class="col s12 l8">
            <div class="card" style="border-radius:14px;">
                <div class="card-content">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #e2e8f0;">
                        <div>
                            <img src="{{ url('images/agencies/long_logo/' . (optional($agency)->long_logo ?: '901575056-8.png')) }}" alt="Consulta Mis Inmuebles" style="max-height:54px;">
                        </div>
                        <div style="text-align:right;">
                            <span style="display:inline-flex;align-items:center;gap:6px;background:{{ $st['badge_bg'] }};color:{{ $st['badge_color'] }};padding:6px 14px;border-radius:999px;font-size:13px;font-weight:800;">
                                <i class="material-icons" style="font-size:16px;">{{ $st['icon'] }}</i> {{ strtoupper($st['label']) }}
                            </span>
                            <div style="font-size:22px;font-weight:900;color:#14532d;margin-top:6px;">{{ $payment->formattedAmount() }}</div>
                        </div>
                    </div>

                    <table class="striped">
                        <tbody>
                            <tr><th style="width:36%;">Referencia Interna</th><td style="font-family:monospace;font-weight:800;">{{ $ref }}</td></tr>
                            <tr><th>Pagador / Titular</th><td><strong>{{ $payment->name }}</strong></td></tr>
                            <tr><th>Documento</th><td>{{ trim(($payment->type_document ? $payment->type_document . ' ' : '') . ($payment->document_number ?: '—')) }}</td></tr>
                            <tr><th>Correo / Celular</th><td>{{ $payment->email ?: '—' }} · {{ $payment->phone ?: '—' }}</td></tr>
                            <tr><th>Concepto</th><td><strong>{{ $payment->concept }}</strong></td></tr>
                            <tr><th>Pasarela / Canal</th><td>{{ optional($payment->gateway)->name ?: ucfirst((string) ($payment->gateway_code ?: 'Manual')) }} @if($payment->payment_method) ({{ $payment->payment_method }}) @endif</td></tr>
                            <tr><th>Ref. Pasarela / Comprobante</th><td style="font-family:monospace;">{{ $payment->gateway_reference ?: '—' }}</td></tr>
                            <tr><th>Fecha Pago / Aprobación</th><td>{{ $payment->payment_date ?: '—' }} @if($payment->paid_at) · Aprobado el {{ $payment->paid_at->format('d/m/Y H:i') }} @endif</td></tr>
                            @if($payment->property)
                                <tr><th>Inmueble Asociado</th><td><a href="{{ route('backoffice.property.show', $payment->property) }}" style="font-weight:700;">[{{ $payment->property->code }}] {{ $payment->property->title }}</a></td></tr>
                            @endif
                            @if($payment->cashReceipt)
                                <tr><th>Recibo de Caja</th><td><a href="{{ route('backoffice.cashreceipt.show', $payment->cashReceipt) }}" style="font-weight:700;">Recibo #{{ $payment->cashReceipt->id }} (Saldo actual: ${{ number_format((float) $payment->cashReceipt->balance, 0, ',', '.') }})</a></td></tr>
                            @endif
                            <tr><th>Observaciones</th><td>{{ $payment->observations ?: 'Sin observaciones' }}</td></tr>
                        </tbody>
                    </table>

                    @if($payment->receiptUrl())
                        <div style="margin-top:18px;padding:14px;background:#f8fafc;border:1px solid #cbd5e1;border-radius:12px;">
                            <strong style="color:#0f172a;display:block;margin-bottom:10px;">Soporte / Comprobante Adjunto:</strong>
                            @if(\Illuminate\Support\Str::endsWith(strtolower($payment->receipt_file), '.pdf'))
                                <a href="{{ $payment->receiptUrl() }}" target="_blank" class="btn blue darken-2 white-text" style="border-radius:9px;text-transform:none;">
                                    <i class="material-icons left">picture_as_pdf</i>Abrir Comprobante PDF
                                </a>
                            @else
                                <a href="{{ $payment->receiptUrl() }}" target="_blank">
                                    <img src="{{ $payment->receiptUrl() }}" alt="Comprobante de pago" style="max-width:100%;max-height:360px;border-radius:10px;border:1px solid #cbd5e1;">
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col s12 l4">
            <div class="card" style="border-radius:14px;">
                <div class="card-content">
                    <h6 style="font-weight:800;color:#0f172a;margin-top:0;">Acciones Rápidas de Estado</h6>
                    <p style="font-size:12px;color:#64748b;">Cambia el estado del recaudo en 1 clic:</p>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        <button type="button" class="btn green darken-3 white-text btnSetStatus" data-status="approved" style="border-radius:10px;text-transform:none;font-weight:700;">
                            <i class="material-icons left">check_circle</i>Aprobar Pago
                        </button>
                        <button type="button" class="btn amber darken-3 white-text btnSetStatus" data-status="in_review" style="border-radius:10px;text-transform:none;font-weight:700;">
                            <i class="material-icons left">hourglass_empty</i>Marcar En Verificación
                        </button>
                        <button type="button" class="btn red darken-2 white-text btnSetStatus" data-status="rejected" style="border-radius:10px;text-transform:none;font-weight:700;">
                            <i class="material-icons left">cancel</i>Rechazar Pago
                        </button>
                        @if($waPayerUrl)
                            <a href="{{ $waPayerUrl }}" target="_blank" rel="noopener" class="btn teal darken-1 white-text" style="border-radius:10px;text-transform:none;font-weight:700;">
                                <i class="material-icons left">chat</i>Notificar Pagador (WhatsApp)
                            </a>
                        @endif
                        @if($payment->reference)
                            <a href="{{ route('frontoffice.pagos.comprobante', $payment->reference) }}" target="_blank" class="btn grey lighten-2 black-text" style="border-radius:10px;box-shadow:none;text-transform:none;font-weight:700;">
                                <i class="material-icons left">public</i>Ver Comprobante Público
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            @if($payment->gateway_payload)
                <div class="card" style="border-radius:14px;">
                    <div class="card-content">
                        <details>
                            <summary style="font-weight:800;font-size:12.5px;color:#334155;cursor:pointer;">Auditoría JSON de Pasarela</summary>
                            <pre style="margin-top:10px;padding:10px;background:#0f172a;color:#e2e8f0;border-radius:8px;font-size:11px;overflow:auto;max-height:240px;">{{ $payment->gateway_payload }}</pre>
                        </details>
                    </div>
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
    $('.btnSetStatus').on('click', function () {
        var st = $(this).data('status');
        $.post("{{ route('backoffice.payment.update_status', $payment->id) }}", { status: st }, function (resp) {
            if (resp.success) {
                Swal.fire({ icon: 'success', title: 'Estado actualizado', text: resp.message, timer: 1600, showConfirmButton: false })
                    .then(function () { window.location.reload(); });
            }
        });
    });
});
</script>
@endsection
