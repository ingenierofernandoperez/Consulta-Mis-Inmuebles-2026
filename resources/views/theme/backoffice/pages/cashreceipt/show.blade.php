@extends('theme.backoffice.layouts.admin')

@section('title', 'Recibo de Caja N.° ' . str_pad((string) $cashreceipt->id, 5, '0', STR_PAD_LEFT))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cashreceipt.index') }}" style="color:black;">Recibos de Caja</a></li>
    <li class="breadcrumb-item active">Recibo #{{ str_pad((string) $cashreceipt->id, 5, '0', STR_PAD_LEFT) }}</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.pdf', $cashreceipt) }}" target="_blank">Descargar PDF Oficial</a></li>
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.juridica.firmas.create', ['source' => 'recibo_caja', 'id' => $cashreceipt->id]) }}">Enviar a Firma Electrónica</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.edit', $cashreceipt) }}">Editar Recibo</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.create') }}">Nuevo Recibo</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.restore') }}">Papelera</a></li>
@endsection

@section('content')
@php
    $numRecibo = str_pad((string) $cashreceipt->id, 5, '0', STR_PAD_LEFT);
    $sig = $managerSig ?? \App\Services\CorporateSignatureService::payload();
    $logo = $logoDataUri ?? \App\Services\CorporateSignatureService::longLogoDataUri();
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'receipt',
        'title' => 'Recibo de Caja Oficial N.° ' . $numRecibo,
        'subtitle' => 'Comprobante con firma institucional autorizada del Gerente General (' . $sig['signer_name'] . ') e integración con Firmas Electrónicas.',
        'actions' => [
            ['label' => 'Descargar PDF', 'url' => route('backoffice.cashreceipt.pdf', $cashreceipt), 'icon' => 'picture_as_pdf', 'primary' => true, 'blank' => true],
            ['label' => 'Firma Electrónica', 'url' => route('backoffice.juridica.firmas.create', ['source' => 'recibo_caja', 'id' => $cashreceipt->id]), 'icon' => 'border_color'],
            ['label' => 'Editar', 'url' => route('backoffice.cashreceipt.edit', $cashreceipt), 'icon' => 'edit'],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.cashreceipt.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card">
        <div class="card-content">
            <div class="row" style="margin-bottom:20px;align-items:center;">
                <div class="col s12 m6">
                    @if(!empty($logo))
                        <img src="{{ $logo }}" alt="Consulta Mis Inmuebles" style="max-width:250px;">
                    @else
                        <img src="{{ asset('images/agencies/long_logo/901575056-8.png') }}" alt="Consulta Mis Inmuebles" style="max-width:250px;">
                    @endif
                </div>
                <div class="col s12 m6 right-align" style="font-size:0.9rem;line-height:1.55;">
                    <span class="cmi-badge-green" style="font-size:0.85rem;margin-bottom:6px;">RECIBO DE CAJA N.° {{ $numRecibo }}</span><br>
                    <strong style="color:#14532d;">Dirección:</strong> <span>Cra 3 # 8-39 Edificio El Escorial Of. T6, Ibagué - Tolima</span><br>
                    <strong style="color:#14532d;">Celular:</strong> <span>+57 320 305 2255</span> · <strong style="color:#14532d;">NIT:</strong> <span>901.575.056-8</span><br>
                    <strong style="color:#14532d;">Email:</strong> <span>info@consultamisinmuebles.com</span>
                </div>
            </div>

            <div style="border:1.5px solid #bbf7d0;border-radius:14px;padding:18px 20px;background:#ffffff;">
                <div class="row" style="margin-bottom:10px;">
                    <div class="col s12 m6">
                        <p style="margin:6px 0;"><strong style="color:#14532d;">Recibí de:</strong> <span style="color:#0f172a;font-weight:700;">{{ $cashreceipt->received_from }}</span></p>
                    </div>
                    <div class="col s12 m6">
                        <p style="margin:6px 0;"><strong style="color:#14532d;">C.C. / NIT:</strong> <span style="color:#0f172a;font-weight:700;">{{ $cashreceipt->document_number }}</span></p>
                    </div>
                    <div class="col s12">
                        <p style="margin:6px 0;"><strong style="color:#14532d;">Por Concepto De:</strong> <span style="color:#1e293b;">{{ $cashreceipt->concept }}</span></p>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(150px, 1fr));gap:12px;margin-top:14px;">
                    <div style="border:1px solid #cbd5e1;border-radius:11px;padding:12px;text-align:center;background:#f8fafc;">
                        <small style="font-weight:800;color:#14532d;display:block;">FECHA</small>
                        <strong style="font-size:1.05rem;color:#0f172a;">{{ $cashreceipt->date }}</strong>
                    </div>
                    <div style="border:1px solid #cbd5e1;border-radius:11px;padding:12px;text-align:center;background:#f8fafc;">
                        <small style="font-weight:800;color:#14532d;display:block;">TOTAL</small>
                        <strong style="font-size:1.05rem;color:#0f172a;">$ {{ number_format((float) $cashreceipt->total, 0, ',', '.') }}</strong>
                    </div>
                    <div style="border:1.5px solid #1b5e20;border-radius:11px;padding:12px;text-align:center;background:#ecfdf5;">
                        <small style="font-weight:800;color:#14532d;display:block;">ABONO RECIBIDO</small>
                        <strong style="font-size:1.1rem;color:#15803d;">$ {{ number_format((float) $cashreceipt->payment, 0, ',', '.') }}</strong>
                    </div>
                    <div style="border:1px solid #cbd5e1;border-radius:11px;padding:12px;text-align:center;background:#f8fafc;">
                        <small style="font-weight:800;color:#14532d;display:block;">SALDO</small>
                        <strong style="font-size:1.05rem;color:{{ (float) $cashreceipt->balance > 0 ? '#b45309' : '#15803d' }};">$ {{ number_format((float) $cashreceipt->balance, 0, ',', '.') }}</strong>
                    </div>
                </div>

                {{-- Firma Institucional Autorizada del Gerente General (siempre visible) --}}
                <div style="margin-top:22px;padding-top:18px;border-top:1px dashed #cbd5e1;display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:20px;align-items:end;text-align:center;">
                    <div>
                        <div style="height:64px;"></div>
                        <div style="border-top:1.5px solid #475569;width:220px;margin:0 auto 6px auto;"></div>
                        <strong style="color:#14532d;font-size:0.88rem;display:block;">FIRMA DEL CLIENTE / PAGADOR</strong>
                        <small style="color:#64748b;">{{ $cashreceipt->received_from }} · Doc. {{ $cashreceipt->document_number }}</small>
                    </div>
                    <div>
                        <div style="height:64px;display:flex;align-items:flex-end;justify-content:center;padding-bottom:4px;">
                            @if(!empty($sig['signature_data_uri']))
                                <img src="{{ $sig['signature_data_uri'] }}" alt="Firma {{ $sig['signer_name'] }}" style="max-height:60px;max-width:220px;object-fit:contain;">
                            @endif
                        </div>
                        <div style="border-top:1.5px solid #14532d;width:230px;margin:0 auto 6px auto;"></div>
                        <strong style="color:#14532d;font-size:0.92rem;display:block;">{{ $sig['signer_name'] }}</strong>
                        <small style="color:#475569;display:block;">{{ $sig['signer_title'] }} · Firma Autorizada</small>
                        <small style="color:#15803d;font-size:0.72rem;">Sincronizada con <a href="{{ route('backoffice.juridica.firmas.index') }}" style="color:#15803d;font-weight:700;text-decoration:underline;">Central de Firmas</a></small>
                    </div>
                </div>
            </div>

            {{-- Sobres de Firma Electrónica vinculados a este Recibo de Caja --}}
            <div style="margin-top:20px;padding:15px 18px;border:1px solid #e2e8f0;border-radius:12px;background:#f8fafc;">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:10px;">
                    <strong style="color:#0f172a;font-size:0.92rem;"><i class="material-icons tiny" style="vertical-align:middle;color:#1b5e20;margin-right:4px;">verified_user</i> Firmas Electrónicas Asociadas (Ley 527 de 1999)</strong>
                    <a href="{{ route('backoffice.juridica.firmas.create', ['source' => 'recibo_caja', 'id' => $cashreceipt->id]) }}" class="btn btn-small green darken-3 white-text" style="border-radius:8px;">
                        <i class="material-icons left" style="font-size:16px;margin-right:4px;">send</i>Solicitar Firma Electrónica
                    </a>
                </div>
                @if(isset($signatureEnvelopes) && $signatureEnvelopes->isNotEmpty())
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach($signatureEnvelopes as $env)
                            @php $st = $env->statusMeta(); @endphp
                            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:10px 14px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                                <div>
                                    <strong style="font-family:monospace;color:#0f172a;">{{ $env->code }}</strong>
                                    <span style="margin-left:8px;padding:2px 9px;border-radius:999px;font-size:11px;font-weight:800;background:{{ $st['bg'] }};color:{{ $st['color'] }};">{{ $st['label'] }}</span>
                                    <small style="display:block;color:#64748b;margin-top:2px;">{{ $env->signedCount() }}/{{ $env->totalSignersCount() }} firmantes · SHA-256: {{ substr((string) ($env->final_hash ?: $env->document_hash), 0, 18) }}…</small>
                                </div>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('backoffice.juridica.firmas.show', $env->id) }}" class="btn btn-small green darken-3 white-text" style="border-radius:7px;">Gestionar</a>
                                    <a href="{{ route('backoffice.juridica.firmas.certificate', $env->id) }}" target="_blank" class="btn btn-small blue darken-2 white-text" style="border-radius:7px;">Certificado</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="margin:0;font-size:0.84rem;color:#64748b;">Aún no se ha generado un sobre de firma electrónica para este recibo. El PDF ya incluye la firma institucional autorizada de <strong>{{ $sig['signer_name'] }}</strong>.</p>
                @endif
            </div>

            @if(isset($cashreceipt) && $cashreceipt->balance > 0)
            <div class="row" style="margin-top:26px;">
                <div class="col s12 center-align">
                    <h6 style="color:#0b5d1e;font-weight:bold;margin-bottom:18px;">Pagar saldo en línea</h6>
                    <div style="display:flex;justify-content:center;gap:15px;flex-wrap:wrap;">
                        @foreach($gateways as $gateway)
                            @php
                                $gwCode = method_exists($gateway, 'resolvedCode') ? $gateway->resolvedCode() : strtolower((string) $gateway->type);
                                $refRecibo = 'RECIBO-' . $cashreceipt->id . '-' . time();
                                $balCop = (int) round((float) $cashreceipt->balance);
                                $balCents = $balCop * 100;
                            @endphp
                            @if($gwCode === 'epayco' && !empty($gateway->public_key))
                                <form>
                                    <script
                                        src="https://checkout.epayco.co/checkout.js"
                                        class="epayco-button"
                                        data-epayco-key="{{ $gateway->public_key }}"
                                        data-epayco-amount="{{ $balCop }}"
                                        data-epayco-name="Pago de Saldo - Recibo #{{ $cashreceipt->id }}"
                                        data-epayco-description="Concepto: {{ $cashreceipt->concept }}"
                                        data-epayco-currency="cop"
                                        data-epayco-country="co"
                                        data-epayco-test="{{ $gateway->test_mode == 'Si' ? 'true' : 'false' }}"
                                        data-epayco-external="false"
                                        data-epayco-response="{{ url('/epayco/response') }}"
                                        data-epayco-confirmation="{{ url('/api/epayco/confirmation') }}"
                                        data-epayco-methodconfirmation="post"
                                        data-epayco-name-billing="{{ $cashreceipt->received_from }}"
                                        data-epayco-type-doc-billing="CC"
                                        data-epayco-number-doc-billing="{{ $cashreceipt->document_number }}">
                                    </script>
                                </form>
                            @elseif($gwCode === 'wompi' && (!empty($gateway->public_key) || !empty($gateway->payment_url)))
                                @if(!empty($gateway->public_key))
                                    @php
                                        $wompiHash = !empty($gateway->integrity_secret)
                                            ? hash('sha256', $refRecibo . $balCents . 'COP' . trim((string) $gateway->integrity_secret))
                                            : '';
                                    @endphp
                                    <form action="https://checkout.wompi.co/p/" method="GET">
                                        <input type="hidden" name="public-key" value="{{ $gateway->public_key }}" />
                                        <input type="hidden" name="currency" value="COP" />
                                        <input type="hidden" name="amount-in-cents" value="{{ $balCents }}" />
                                        <input type="hidden" name="reference" value="{{ $refRecibo }}" />
                                        @if($wompiHash)
                                            <input type="hidden" name="signature:integrity" value="{{ $wompiHash }}" />
                                        @endif
                                        <input type="hidden" name="redirect-url" value="{{ url('/pagos/respuesta/wompi?ref=' . $refRecibo) }}" />
                                        <button type="submit" class="btn" style="background-color:#1e1b4b;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">Pagar con Wompi</button>
                                    </form>
                                @else
                                    <a href="{{ $gateway->payment_url }}" target="_blank" rel="noopener" class="btn" style="background-color:#1e1b4b;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">Pagar con Wompi</a>
                                @endif
                            @elseif($gwCode === 'payu' && !empty($gateway->merchant_id) && !empty($gateway->account_id) && !empty($gateway->private_key))
                                @php
                                    $payuSig = md5(trim($gateway->private_key) . '~' . trim($gateway->merchant_id) . '~' . $refRecibo . '~' . $balCop . '~COP');
                                    $payuUrl = $gateway->test_mode === 'Si'
                                        ? 'https://sandbox.checkout.payulatam.com/ppp-web-gateway-payu/'
                                        : 'https://checkout.payulatam.com/ppp-web-gateway-payu/';
                                @endphp
                                <form action="{{ $payuUrl }}" method="POST">
                                    <input type="hidden" name="merchantId" value="{{ $gateway->merchant_id }}">
                                    <input type="hidden" name="accountId" value="{{ $gateway->account_id }}">
                                    <input type="hidden" name="description" value="Pago de Saldo - Recibo #{{ $cashreceipt->id }}">
                                    <input type="hidden" name="referenceCode" value="{{ $refRecibo }}">
                                    <input type="hidden" name="amount" value="{{ $balCop }}">
                                    <input type="hidden" name="tax" value="0">
                                    <input type="hidden" name="taxReturnBase" value="0">
                                    <input type="hidden" name="currency" value="COP">
                                    <input type="hidden" name="signature" value="{{ $payuSig }}">
                                    <input type="hidden" name="test" value="{{ $gateway->test_mode === 'Si' ? '1' : '0' }}">
                                    <input type="hidden" name="buyerFullName" value="{{ $cashreceipt->received_from }}">
                                    <input type="hidden" name="buyerEmail" value="pagos@consultamisinmuebles.com">
                                    <input type="hidden" name="responseUrl" value="{{ url('/pagos/respuesta/payu?ref=' . $refRecibo) }}">
                                    <input type="hidden" name="confirmationUrl" value="{{ url('/api/pagos/webhook/payu') }}">
                                    <button type="submit" class="btn" style="background-color:#14532d;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">Pagar con PayU</button>
                                </form>
                            @elseif(!empty($gateway->payment_url))
                                <a href="{{ $gateway->payment_url }}" target="_blank" rel="noopener" class="btn" style="background-color:#1b5e20;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">Pagar con {{ $gateway->name }}</a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
