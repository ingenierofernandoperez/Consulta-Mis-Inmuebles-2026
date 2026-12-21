<style>
    .pf-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    @media (max-width: 991px) { .pf-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .pf-grid { grid-template-columns: 1fr; } }
    .pf-field { display: flex; flex-direction: column; gap: 5px; }
    .pf-field.span-2 { grid-column: span 2; }
    .pf-field.span-3 { grid-column: 1 / -1; }
    @media (max-width: 991px) { .pf-field.span-2 { grid-column: 1 / -1; } }
    .pf-field label { font-size: 12.5px; font-weight: 700; color: #1e293b; }
    .pf-input, .pf-select, .pf-textarea {
        width: 100%; border: 1.5px solid #cbd5e1 !important; border-radius: 10px !important;
        padding: 9px 12px !important; background: #fff !important; font-size: 13.5px !important;
        color: #0f172a !important; box-sizing: border-box !important; height: auto !important; margin: 0 !important;
    }
    .pf-input:focus, .pf-select:focus, .pf-textarea:focus { border-color: #1b5e20 !important; outline: none; box-shadow: 0 0 0 3px rgba(27,94,32,.12) !important; }
    .pf-section-title { grid-column: 1 / -1; margin: 8px 0 2px; padding-bottom: 6px; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 800; color: #14532d; text-transform: uppercase; letter-spacing: .04em; }
</style>

@if ($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:16px;">
        <strong>Revisa los errores:</strong>
        <ul style="margin:6px 0 0 18px;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="pf-grid">
    <div class="pf-section-title">1. Identificación del Pagador</div>

    <div class="pf-field span-2">
        <label for="pf_user_id">Asociar usuario registrado (Opcional — autocompleta datos)</label>
        <select id="pf_user_id" name="user_id" class="pf-select browser-default">
            <option value="">-- Pagador externo o diligenciar manual --</option>
            @foreach($users as $u)
                @php $uName = $u->fullname ?: trim(($u->name ?? '') . ' ' . ($u->last_name ?? '')); @endphp
                <option value="{{ $u->id }}"
                    data-name="{{ $uName }}"
                    data-email="{{ $u->email }}"
                    data-phone="{{ $u->phone }}"
                    data-doc="{{ $u->document }}"
                    {{ (string) old('user_id', $payment->user_id) === (string) $u->id ? 'selected' : '' }}>
                    {{ $uName }} {{ $u->document ? '(' . $u->document . ')' : '' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="pf-field">
        <label for="pf_reference">Código de Referencia</label>
        <input type="text" id="pf_reference" name="reference" class="pf-input" value="{{ old('reference', $payment->reference) }}" placeholder="Auto-generada CMI-...">
    </div>

    <div class="pf-field">
        <label for="pf_type_document">Tipo de Documento</label>
        <select id="pf_type_document" name="type_document" class="pf-select browser-default">
            @foreach(['CC' => 'Cédula (CC)', 'CE' => 'Cédula Extranjería (CE)', 'NIT' => 'NIT', 'Pasaporte' => 'Pasaporte'] as $dk => $dl)
                <option value="{{ $dk }}" {{ old('type_document', $payment->type_document ?: 'CC') === $dk ? 'selected' : '' }}>{{ $dl }}</option>
            @endforeach
        </select>
    </div>

    <div class="pf-field">
        <label for="pf_document_number">Número de Documento</label>
        <input type="text" id="pf_document_number" name="document_number" class="pf-input" value="{{ old('document_number', $payment->document_number) }}">
    </div>

    <div class="pf-field">
        <label for="pf_name">Nombre / Recibí de *</label>
        <input type="text" id="pf_name" name="name" class="pf-input" value="{{ old('name', $payment->name) }}" required>
    </div>

    <div class="pf-field">
        <label for="pf_email">Correo Electrónico</label>
        <input type="email" id="pf_email" name="email" class="pf-input" value="{{ old('email', $payment->email) }}">
    </div>

    <div class="pf-field">
        <label for="pf_phone">Celular / WhatsApp</label>
        <input type="text" id="pf_phone" name="phone" class="pf-input" value="{{ old('phone', $payment->phone) }}">
    </div>

    <div class="pf-section-title">2. Detalle Financiero y Pasarela de Colombia</div>

    <div class="pf-field span-2">
        <label for="pf_concept">Concepto del Pago *</label>
        <input type="text" id="pf_concept" name="concept" list="pfConceptList" class="pf-input" value="{{ old('concept', $payment->concept) }}" required placeholder="Ej: Canon de Arrendamiento Mes Actual">
        <datalist id="pfConceptList">
            @foreach($concepts as $c)
                <option value="{{ $c }}">
            @endforeach
        </datalist>
    </div>

    <div class="pf-field">
        <label for="pf_amount">Monto en COP ($) *</label>
        <input type="number" id="pf_amount" name="amount" step="0.01" min="100" class="pf-input" value="{{ old('amount', $payment->amount) }}" required>
    </div>

    <div class="pf-field">
        <label for="pf_gateway_id">Pasarela / Medio de Pago</label>
        <select id="pf_gateway_id" name="payment_gateway_id" class="pf-select browser-default">
            <option value="">-- Seleccionar pasarela --</option>
            @foreach($gateways as $gw)
                <option value="{{ $gw->id }}" {{ (string) old('payment_gateway_id', $payment->payment_gateway_id) === (string) $gw->id ? 'selected' : '' }}>
                    {{ $gw->name }} ({{ $gw->type }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="pf-field">
        <label for="pf_payment_method">Sub-medio (PSE, Nequi, Visa, Efectivo...)</label>
        <input type="text" id="pf_payment_method" name="payment_method" class="pf-input" value="{{ old('payment_method', $payment->payment_method) }}" placeholder="Ej: PSE / Nequi / Transferencia">
    </div>

    <div class="pf-field">
        <label for="pf_gateway_ref">Referencia Pasarela / # Comprobante Bancario</label>
        <input type="text" id="pf_gateway_ref" name="gateway_reference" class="pf-input" value="{{ old('gateway_reference', $payment->gateway_reference) }}">
    </div>

    <div class="pf-field">
        <label for="pf_status">Estado del Pago *</label>
        <select id="pf_status" name="status" class="pf-select browser-default" required>
            @foreach(\App\Models\Payment::STATUS_META as $sk => $sm)
                <option value="{{ $sk }}" {{ old('status', $payment->status ?: 'approved') === $sk ? 'selected' : '' }}>{{ $sm['label'] }}</option>
            @endforeach
        </select>
    </div>

    <div class="pf-field">
        <label for="pf_date">Fecha del Pago *</label>
        <input type="date" id="pf_date" name="payment_date" class="pf-input" value="{{ old('payment_date', $payment->payment_date ?: date('Y-m-d')) }}" required>
    </div>

    <div class="pf-field">
        <label for="pf_property_id">Inmueble Asociado (Opcional)</label>
        <select id="pf_property_id" name="property_id" class="pf-select browser-default">
            <option value="">-- Ninguno --</option>
            @foreach($properties as $prop)
                <option value="{{ $prop->id }}" {{ (string) old('property_id', $payment->property_id) === (string) $prop->id ? 'selected' : '' }}>
                    [{{ $prop->code }}] {{ \Illuminate\Support\Str::limit($prop->title, 45) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="pf-field span-2">
        <label for="pf_cash_receipt_id">Vincular a Recibo de Caja (Opcional — descuenta saldo al aprobar)</label>
        <select id="pf_cash_receipt_id" name="cash_receipt_id" class="pf-select browser-default">
            <option value="">-- Sin recibo de caja vinculado --</option>
            @foreach($cashReceipts as $cr)
                <option value="{{ $cr->id }}" {{ (string) old('cash_receipt_id', $payment->cash_receipt_id) === (string) $cr->id ? 'selected' : '' }}>
                    Recibo #{{ $cr->id }} — {{ $cr->received_from }} (Saldo: ${{ number_format((float) $cr->balance, 0, ',', '.') }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="pf-field">
        <label for="pf_receipt_file">Adjuntar Comprobante (JPG, PNG, PDF máx 5MB)</label>
        <input type="file" id="pf_receipt_file" name="receipt_file" accept=".jpg,.jpeg,.png,.webp,.pdf,.dng,.DNG" class="pf-input">
        @if($payment->receiptUrl())
            <a href="{{ $payment->receiptUrl() }}" target="_blank" style="font-size:12px;color:#0284c7;font-weight:700;">Ver soporte actual ↗</a>
        @endif
    </div>

    <div class="pf-field span-3">
        <label for="pf_observations">Observaciones</label>
        <textarea id="pf_observations" name="observations" rows="3" class="pf-textarea">{{ old('observations', $payment->observations) }}</textarea>
    </div>
</div>

<div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
    <a href="{{ route('backoffice.payment.index') }}" class="btn grey lighten-2 black-text" style="border-radius:10px;box-shadow:none;text-transform:none;">Cancelar</a>
    <button type="submit" class="btn green darken-3 white-text waves-effect waves-light" style="border-radius:10px;text-transform:none;font-weight:700;">
        <i class="material-icons left">save</i>{{ $submitLabel ?? 'Guardar Recaudo' }}
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var sel = document.getElementById('pf_user_id');
    if (sel) {
        sel.addEventListener('change', function () {
            var opt = sel.options[sel.selectedIndex];
            if (!opt || !opt.value) return;
            if (opt.dataset.name) document.getElementById('pf_name').value = opt.dataset.name;
            if (opt.dataset.email) document.getElementById('pf_email').value = opt.dataset.email;
            if (opt.dataset.phone) document.getElementById('pf_phone').value = opt.dataset.phone;
            if (opt.dataset.doc) document.getElementById('pf_document_number').value = opt.dataset.doc;
        });
    }
});
</script>
