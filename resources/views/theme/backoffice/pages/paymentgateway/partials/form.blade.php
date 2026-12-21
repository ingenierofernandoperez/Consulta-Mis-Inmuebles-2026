@php
    $selectedCode = old('code', $paymentgateway->exists ? $paymentgateway->resolvedCode() : 'wompi');
    $methodsCsv = old('supported_methods', $paymentgateway->exists ? implode(', ', $paymentgateway->methodsList()) : '');
@endphp

<style>
    .pg-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    @media (max-width: 767px) { .pg-form-grid { grid-template-columns: 1fr; } }
    .pg-field { display: flex; flex-direction: column; gap: 5px; }
    .pg-field.is-full { grid-column: 1 / -1; }
    .pg-field label { font-size: 12.5px; font-weight: 700; color: #1e293b; }
    .pg-field small { font-size: 11.2px; color: #64748b; }
    .pg-input, .pg-select, .pg-textarea {
        width: 100%; border: 1.5px solid #cbd5e1 !important; border-radius: 10px !important;
        padding: 9px 12px !important; background: #fff !important; font-size: 13.5px !important;
        color: #0f172a !important; box-sizing: border-box !important; height: auto !important; margin: 0 !important;
    }
    .pg-input:focus, .pg-select:focus, .pg-textarea:focus { border-color: #1b5e20 !important; box-shadow: 0 0 0 3px rgba(27,94,32,.12) !important; outline: none; }
    .pg-provider-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 20px; }
    @media (max-width: 991px) { .pg-provider-grid { grid-template-columns: repeat(2, 1fr); } }
    .pg-provider-card {
        border: 2px solid #e2e8f0; border-radius: 12px; padding: 11px 12px; cursor: pointer;
        background: #fff; transition: all .18s ease; display: flex; align-items: center; gap: 10px;
    }
    .pg-provider-card:hover { border-color: #6eb04f; background: #f0fdf4; }
    .pg-provider-card.is-selected { border-color: #1b5e20; background: #ecfdf5; box-shadow: 0 6px 16px rgba(27,94,32,.14); }
    .pg-provider-ico { width: 34px; height: 34px; border-radius: 9px; color: #fff; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .pg-url-box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; padding: 14px 16px; margin: 18px 0; }
    .pg-url-row { display: flex; align-items: center; gap: 8px; margin-top: 6px; flex-wrap: wrap; }
    .pg-url-code { flex: 1; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 7px 10px; font-family: monospace; font-size: 12px; color: #0f172a; word-break: break-all; }
</style>

@if ($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:16px;">
        <strong>Revisa los siguientes campos:</strong>
        <ul style="margin:6px 0 0 18px;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div style="margin-bottom:10px;font-size:13px;font-weight:800;color:#14532d;">
    1. Selecciona el proveedor o canal colombiano:
</div>
<div class="pg-provider-grid" id="pgProviderGrid">
    @foreach ($catalog as $cKey => $cItem)
        <div class="pg-provider-card {{ $selectedCode === $cKey ? 'is-selected' : '' }}" data-code="{{ $cKey }}">
            <span class="pg-provider-ico" style="background:{{ $cItem['color'] }};">
                <i class="material-icons" style="font-size:18px;">{{ $cItem['material_icon'] }}</i>
            </span>
            <div style="min-width:0;">
                <div style="font-size:12.5px;font-weight:800;color:#0f172a;line-height:1.2;">{{ $cItem['name'] }}</div>
                <div style="font-size:10.5px;color:#64748b;">{{ $cItem['category'] === 'online' ? 'Checkout Online' : 'Canal Directo' }}</div>
            </div>
        </div>
    @endforeach
</div>

<input type="hidden" name="code" id="pg_code" value="{{ $selectedCode }}">
<input type="hidden" name="type" id="pg_type" value="{{ old('type', $paymentgateway->type ?: ($catalog[$selectedCode]['type'] ?? 'Wompi')) }}">

<div class="pg-form-grid">
    <div class="pg-field">
        <label for="pg_name">Nombre visible para el cliente *</label>
        <input type="text" id="pg_name" name="name" class="pg-input" value="{{ old('name', $paymentgateway->name ?: ($catalog[$selectedCode]['name'] ?? '')) }}" required>
    </div>
    <div class="pg-field">
        <label for="pg_commission">Etiqueta destacada / Tiempo de aprobación</label>
        <input type="text" id="pg_commission" name="commission_note" class="pg-input" value="{{ old('commission_note', $paymentgateway->commission_note ?: ($catalog[$selectedCode]['commission_note'] ?? '')) }}" placeholder="Ej: Aprobación en línea inmediata">
    </div>

    <div class="pg-field">
        <label for="pg_active">Estado en el sitio web (/pagos) *</label>
        <select id="pg_active" name="active" class="pg-select browser-default" required>
            <option value="Si" {{ old('active', $paymentgateway->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activa (visible para clientes)</option>
            <option value="No" {{ old('active', $paymentgateway->active) === 'No' ? 'selected' : '' }}>Inactiva (oculta)</option>
        </select>
    </div>
    <div class="pg-field">
        <label for="pg_test_mode">Entorno de ejecución *</label>
        <select id="pg_test_mode" name="test_mode" class="pg-select browser-default" required>
            <option value="Si" {{ old('test_mode', $paymentgateway->test_mode ?: 'Si') === 'Si' ? 'selected' : '' }}>Modo Pruebas (Sandbox)</option>
            <option value="No" {{ old('test_mode', $paymentgateway->test_mode) === 'No' ? 'selected' : '' }}>Modo Producción (Cobros Reales)</option>
        </select>
    </div>

    {{-- SECCIÓN CREDENCIALES ONLINE --}}
    <div class="pg-field pg-online-only" data-field="public_key">
        <label for="pg_public_key" id="lbl_public_key">Llave Pública (Public Key)</label>
        <input type="text" id="pg_public_key" name="public_key" class="pg-input" value="{{ old('public_key', $paymentgateway->public_key) }}" autocomplete="off">
        <small id="hint_public_key"></small>
    </div>
    <div class="pg-field pg-online-only" data-field="private_key">
        <label for="pg_private_key" id="lbl_private_key">Llave Privada / API Key / Access Token</label>
        <input type="text" id="pg_private_key" name="private_key" class="pg-input" value="{{ old('private_key', $paymentgateway->private_key) }}" autocomplete="off">
        <small id="hint_private_key"></small>
    </div>
    <div class="pg-field pg-online-only" data-field="merchant_id">
        <label for="pg_merchant_id" id="lbl_merchant_id">Merchant ID / P_CUST_ID_CLIENTE</label>
        <input type="text" id="pg_merchant_id" name="merchant_id" class="pg-input" value="{{ old('merchant_id', $paymentgateway->merchant_id) }}" autocomplete="off">
        <small id="hint_merchant_id"></small>
    </div>
    <div class="pg-field pg-online-only" data-field="extra_key">
        <label for="pg_extra_key" id="lbl_extra_key">Llave Extra (P_KEY ePayco)</label>
        <input type="text" id="pg_extra_key" name="extra_key" class="pg-input" value="{{ old('extra_key', $paymentgateway->extra_key) }}" autocomplete="off">
        <small id="hint_extra_key"></small>
    </div>
    <div class="pg-field pg-online-only" data-field="integrity_secret">
        <label for="pg_integrity_secret" id="lbl_integrity_secret">Secreto de Integridad (Wompi / Bold)</label>
        <input type="text" id="pg_integrity_secret" name="integrity_secret" class="pg-input" value="{{ old('integrity_secret', $paymentgateway->integrity_secret) }}" autocomplete="off">
        <small id="hint_integrity_secret"></small>
    </div>
    <div class="pg-field pg-online-only" data-field="events_secret">
        <label for="pg_events_secret" id="lbl_events_secret">Secreto de Eventos / Webhook</label>
        <input type="text" id="pg_events_secret" name="events_secret" class="pg-input" value="{{ old('events_secret', $paymentgateway->events_secret) }}" autocomplete="off">
        <small id="hint_events_secret"></small>
    </div>

    {{-- SECCIÓN CUENTA / BILLETERA / PAYU ACCOUNT_ID --}}
    <div class="pg-field" data-field="account_id">
        <label for="pg_account_id" id="lbl_account_id">Número de Cuenta / Account ID / Celular o Llave Bre-B</label>
        <input type="text" id="pg_account_id" name="account_id" class="pg-input" value="{{ old('account_id', $paymentgateway->account_id) }}">
        <small id="hint_account_id"></small>
    </div>
    <div class="pg-field pg-manual-only" data-field="bank_name">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
            <label for="pg_bank_name" id="lbl_bank_name">Banco o Billetera</label>
            <a href="{{ route('backoffice.bank.index') }}" target="_blank" style="font-size:11px;font-weight:700;color:#1b5e20;">+ Gestionar Bancos ↗</a>
        </div>
        <input type="text" id="pg_bank_name" name="bank_name" list="pgBanksList" class="pg-input" value="{{ old('bank_name', $paymentgateway->bank_name) }}" placeholder="Selecciona o escribe: Bancolombia, Nequi, Daviplata...">
        <datalist id="pgBanksList">
            @foreach(($banks ?? collect()) as $bk)
                <option value="{{ $bk->name }}">{{ $bk->entity_type ?: 'Banco' }}{{ $bk->code ? (' · ACH ' . $bk->code) : '' }}</option>
            @endforeach
        </datalist>
    </div>
    <div class="pg-field pg-manual-only" data-field="account_type">
        <label for="pg_account_type" id="lbl_account_type">Tipo de Cuenta / Llave</label>
        <input type="text" id="pg_account_type" name="account_type" list="pgAccountTypesList" class="pg-input" value="{{ old('account_type', $paymentgateway->account_type) }}" placeholder="Ej: Cuenta de Ahorros / Llave Bre-B">
        <datalist id="pgAccountTypesList">
            @foreach(($accountTypes ?? collect()) as $at)
                <option value="{{ $at->name }}"></option>
            @endforeach
        </datalist>
    </div>
    <div class="pg-field pg-manual-only" data-field="account_holder">
        <label for="pg_account_holder" id="lbl_account_holder">Titular y NIT</label>
        <input type="text" id="pg_account_holder" name="account_holder" class="pg-input" value="{{ old('account_holder', $paymentgateway->account_holder) }}" placeholder="Consulta Mis Inmuebles S.A.S. — NIT 901.575.056-8">
    </div>

    <div class="pg-field">
        <label for="pg_payment_url" id="lbl_payment_url">Link de Pago Directo (Opcional)</label>
        <input type="url" id="pg_payment_url" name="payment_url" class="pg-input" value="{{ old('payment_url', $paymentgateway->payment_url) }}" placeholder="https://checkout.wompi.co/l/... o link Bold/MP">
        <small id="hint_payment_url">Útil si prefieres redirigir a un enlace de pago directo del proveedor.</small>
    </div>
    <div class="pg-field">
        <label for="pg_display_order">Orden de aparición en /pagos</label>
        <input type="number" id="pg_display_order" name="display_order" class="pg-input" min="1" max="999" value="{{ old('display_order', $paymentgateway->display_order ?? 10) }}">
    </div>

    <div class="pg-field is-full">
        <label for="pg_supported_methods">Medios de pago aceptados (separados por coma)</label>
        <input type="text" id="pg_supported_methods" name="supported_methods" class="pg-input" value="{{ $methodsCsv }}" placeholder="PSE, Visa / Mastercard, Nequi, Botón Bancolombia">
    </div>
    <div class="pg-field is-full">
        <label for="pg_description">Descripción corta (se muestra al cliente)</label>
        <textarea id="pg_description" name="description" rows="2" class="pg-textarea">{{ old('description', $paymentgateway->description) }}</textarea>
    </div>
    <div class="pg-field is-full">
        <label for="pg_instructions">Instrucciones para el pagador</label>
        <textarea id="pg_instructions" name="instructions" rows="2" class="pg-textarea">{{ old('instructions', $paymentgateway->instructions) }}</textarea>
    </div>
</div>

{{-- URLS DE WEBHOOK Y RESPUESTA AUTOMÁTICA --}}
<div class="pg-url-box" id="pgUrlsBox">
    <strong style="color:#14532d;font-size:13px;"><i class="material-icons tiny" style="vertical-align:middle;">link</i> URLs listas para pegar en el panel del proveedor:</strong>
    <div class="pg-url-row">
        <span style="font-size:12px;font-weight:700;min-width:130px;">URL Confirmación / Webhook:</span>
        <span class="pg-url-code" id="pgWebhookUrl">{{ url('/api/pagos/webhook/' . $selectedCode) }}</span>
        <button type="button" class="btn-small grey lighten-3 black-text pgCopyUrl" data-target="pgWebhookUrl" style="border-radius:8px;box-shadow:none;">Copiar</button>
    </div>
    <div class="pg-url-row">
        <span style="font-size:12px;font-weight:700;min-width:130px;">URL de Respuesta (Retorno):</span>
        <span class="pg-url-code" id="pgResponseUrl">{{ url('/pagos/respuesta/' . $selectedCode) }}</span>
        <button type="button" class="btn-small grey lighten-3 black-text pgCopyUrl" data-target="pgResponseUrl" style="border-radius:8px;box-shadow:none;">Copiar</button>
    </div>
</div>

<div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
    <a href="{{ route('backoffice.paymentgateway.index') }}" class="btn grey lighten-2 black-text" style="border-radius:10px;box-shadow:none;text-transform:none;">Cancelar</a>
    <button type="submit" class="btn green darken-3 white-text waves-effect waves-light" style="border-radius:10px;text-transform:none;font-weight:700;">
        <i class="material-icons left">save</i>{{ $submitLabel ?? 'Guardar Pasarela' }}
    </button>
</div>

<script>
(function () {
    var catalog = @json($catalog);
    var baseWebhook = @json(url('/api/pagos/webhook'));
    var epaycoWebhook = @json(url('/api/epayco/confirmation'));
    var baseResponse = @json(url('/pagos/respuesta'));
    var isCreate = @json(!$paymentgateway->exists);

    function applyProvider(code, fillDefaults) {
        var meta = catalog[code] || catalog['transferencia'];
        document.getElementById('pg_code').value = code;
        document.getElementById('pg_type').value = meta.type || code;

        document.querySelectorAll('#pgProviderGrid .pg-provider-card').forEach(function (c) {
            c.classList.toggle('is-selected', c.getAttribute('data-code') === code);
        });

        var isOnline = meta.category === 'online';
        var fieldsCfg = meta.fields || {};

        document.querySelectorAll('[data-field]').forEach(function (wrap) {
            var f = wrap.getAttribute('data-field');
            var info = fieldsCfg[f];
            if (info) {
                wrap.style.display = 'flex';
                var lbl = document.getElementById('lbl_' + f);
                var hint = document.getElementById('hint_' + f);
                if (lbl) lbl.textContent = info.label + (info.required ? ' *' : '');
                if (hint) hint.textContent = info.hint || '';
            } else {
                wrap.style.display = 'none';
            }
        });

        document.getElementById('pgUrlsBox').style.display = isOnline ? 'block' : 'none';
        document.getElementById('pgWebhookUrl').textContent = code === 'epayco' ? epaycoWebhook : (baseWebhook + '/' + code);
        document.getElementById('pgResponseUrl').textContent = baseResponse + '/' + code;

        if (fillDefaults && isCreate) {
            document.getElementById('pg_name').value = meta.name || '';
            document.getElementById('pg_commission').value = meta.commission_note || '';
            document.getElementById('pg_supported_methods').value = (meta.methods || []).join(', ');
            document.getElementById('pg_description').value = meta.description || '';
            document.getElementById('pg_instructions').value = meta.instructions || '';
            document.getElementById('pg_display_order').value = meta.display_order || 10;
            document.getElementById('pg_test_mode').value = isOnline ? 'Si' : 'No';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#pgProviderGrid .pg-provider-card').forEach(function (card) {
            card.addEventListener('click', function () {
                applyProvider(card.getAttribute('data-code'), true);
            });
        });

        document.querySelectorAll('.pgCopyUrl').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var el = document.getElementById(btn.getAttribute('data-target'));
                if (!el) return;
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(el.textContent.trim());
                }
                var orig = btn.textContent;
                btn.textContent = '¡Copiado!';
                setTimeout(function () { btn.textContent = orig; }, 1500);
            });
        });

        applyProvider(document.getElementById('pg_code').value || 'wompi', false);
    });
})();
</script>
