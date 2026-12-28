@php
    $baUid = $repeaterId ?? 'cmiBankRepeater';
    $baOwnerName = $defaultHolderName ?? '';
    $baOwnerDoc  = $defaultHolderDocument ?? '';
    $baBanks = $banks ?? collect();
    $baTypes = $type_accounts_banks ?? collect();

    $oldRows = old('bank_accounts');
    if (is_array($oldRows)) {
        $initialRows = [];
        $oldDef = (string) old('bank_accounts_default', '0');
        foreach ($oldRows as $k => $r) {
            $initialRows[] = [
                'id' => $r['id'] ?? '',
                'bank_id' => $r['bank_id'] ?? '',
                'type_account_bank_id' => $r['type_account_bank_id'] ?? '',
                'bank_account_number' => $r['bank_account_number'] ?? '',
                'account_holder' => $r['account_holder'] ?? '',
                'holder_document' => $r['holder_document'] ?? '',
                'notes' => $r['notes'] ?? '',
                'is_default' => ((string) $k === $oldDef),
            ];
        }
    } else {
        $initialRows = [];
        foreach (($bankAccounts ?? collect()) as $acc) {
            $isDef = method_exists($acc, 'isDefault')
                ? $acc->isDefault()
                : in_array(strtolower((string) ($acc->default_account ?? '')), ['si', '1', 'true', 'yes'], true);
            $initialRows[] = [
                'id' => $acc->id ?? '',
                'bank_id' => $acc->bank_id ?? '',
                'type_account_bank_id' => $acc->type_account_bank_id ?? '',
                'bank_account_number' => $acc->bank_account_number ?? '',
                'account_holder' => $acc->account_holder ?? '',
                'holder_document' => $acc->holder_document ?? '',
                'notes' => $acc->notes ?? '',
                'is_default' => $isDef,
            ];
        }
    }

    // Garantizar al menos 1 predeterminada si hay cuentas
    if (!empty($initialRows)) {
        $hasDef = false;
        foreach ($initialRows as $ir) {
            if (!empty($ir['is_default'])) { $hasDef = true; break; }
        }
        if (!$hasDef) {
            $initialRows[0]['is_default'] = true;
        }
    }
@endphp

<style>
    .cmi-ba-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }
    .cmi-ba-add-btn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px;
        padding: 9px 15px !important;
        border-radius: 10px !important;
        background: linear-gradient(135deg, #14532d 0%, #15803d 100%) !important;
        color: #ffffff !important;
        font-size: 0.8rem !important;
        font-weight: 800 !important;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(20, 83, 45, .2);
    }
    .cmi-ba-add-btn:hover { opacity: .94; }
    .cmi-ba-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .cmi-ba-row {
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
        overflow: hidden;
        transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }
    .cmi-ba-row.is-default-row {
        border-color: #15803d;
        background: #f0fdf4;
        box-shadow: 0 6px 18px rgba(21, 128, 61, .10);
    }
    .cmi-ba-row-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
    }
    .cmi-ba-row.is-default-row .cmi-ba-row-head {
        background: #dcfce7;
        border-bottom-color: #bbf7d0;
    }
    .cmi-ba-row-num {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 0.82rem;
        font-weight: 800;
        color: #0f172a;
    }
    .cmi-ba-def-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.76rem;
        font-weight: 800;
        cursor: pointer;
        user-select: none;
    }
    .cmi-ba-def-label input[type="radio"] {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        margin: 0 !important;
        accent-color: #15803d;
        width: 15px;
        height: 15px;
    }
    .cmi-ba-row.is-default-row .cmi-ba-def-label {
        background: #14532d;
        border-color: #14532d;
        color: #ffffff;
    }
    .cmi-ba-rm-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 10px;
        border-radius: 8px;
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
    }
    .cmi-ba-rm-btn:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    .cmi-ba-row-body {
        padding: 14px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 12px;
    }
    .cmi-ba-f label {
        display: block;
        font-size: 0.75rem;
        font-weight: 800;
        color: #334155;
        margin-bottom: 4px;
    }
    .cmi-ba-f input,
    .cmi-ba-f select {
        width: 100% !important;
        height: 40px !important;
        padding: 0 11px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 9px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.84rem !important;
        box-shadow: none !important;
        box-sizing: border-box !important;
        margin: 0 !important;
    }
    .cmi-ba-f input:focus,
    .cmi-ba-f select:focus {
        border-color: #15803d !important;
        box-shadow: 0 0 0 3px rgba(21, 128, 61, .16) !important;
        outline: none !important;
    }
    .cmi-ba-empty {
        text-align: center;
        padding: 24px 16px;
        border: 1.5px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        color: #64748b;
        font-size: 0.84rem;
    }
</style>

<div id="{{ $baUid }}" class="cmi-ba-repeater" data-holder="{{ $baOwnerName }}" data-doc="{{ $baOwnerDoc }}">
    <input type="hidden" name="bank_accounts_present" value="1">

    <div class="cmi-ba-toolbar">
        <div style="font-size:0.82rem;color:#475569;">
            <strong style="color:#0f172a;" class="cmi-ba-count-lbl">{{ count($initialRows) }} {{ count($initialRows) === 1 ? 'cuenta registrada' : 'cuentas registradas' }}</strong>
            · Marca una como <strong>★ Predeterminada</strong> para pagos, contratos y recibos.
        </div>
        <button type="button" class="cmi-ba-add-btn" data-ba-add>
            <i class="material-icons" style="font-size:18px;">add_circle_outline</i>
            Agregar Cuenta Bancaria
        </button>
    </div>

    <div class="cmi-ba-list" data-ba-list>
        @foreach($initialRows as $idx => $row)
            <div class="cmi-ba-row {{ !empty($row['is_default']) ? 'is-default-row' : '' }}" data-ba-row data-idx="{{ $idx }}">
                <input type="hidden" name="bank_accounts[{{ $idx }}][id]" value="{{ $row['id'] }}">
                <div class="cmi-ba-row-head">
                    <span class="cmi-ba-row-num">
                        <i class="material-icons" style="font-size:18px;color:#15803d;">account_balance</i>
                        <span data-ba-title>Cuenta #{{ $idx + 1 }}</span>
                    </span>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <label class="cmi-ba-def-label">
                            <input type="radio" class="browser-default" name="bank_accounts_default" value="{{ $idx }}" {{ !empty($row['is_default']) ? 'checked' : '' }} data-ba-default-radio>
                            <span data-ba-def-txt>{{ !empty($row['is_default']) ? '★ Cuenta Predeterminada' : 'Marcar predeterminada' }}</span>
                        </label>
                        <button type="button" class="cmi-ba-rm-btn" data-ba-remove title="Quitar cuenta">
                            <i class="material-icons" style="font-size:15px;">delete_outline</i> Quitar
                        </button>
                    </div>
                </div>
                <div class="cmi-ba-row-body">
                    <div class="cmi-ba-f">
                        <label>Entidad Bancaria / Billetera *</label>
                        <select name="bank_accounts[{{ $idx }}][bank_id]" class="browser-default">
                            <option value="">-- Seleccionar banco --</option>
                            @foreach($baBanks as $bk)
                                <option value="{{ $bk->id }}" {{ (string) ($row['bank_id'] ?? '') === (string) $bk->id ? 'selected' : '' }}>{{ $bk->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-ba-f">
                        <label>Tipo de Cuenta</label>
                        <select name="bank_accounts[{{ $idx }}][type_account_bank_id]" class="browser-default">
                            <option value="">-- Seleccionar tipo --</option>
                            @foreach($baTypes as $tp)
                                <option value="{{ $tp->id }}" {{ (string) ($row['type_account_bank_id'] ?? '') === (string) $tp->id ? 'selected' : '' }}>{{ $tp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-ba-f">
                        <label>Número de Cuenta / Llave Bre-B *</label>
                        <input type="text" name="bank_accounts[{{ $idx }}][bank_account_number]" class="browser-default"
                               value="{{ $row['bank_account_number'] }}" placeholder="Ej. 067-000123-45 o 3203052255" maxlength="80">
                    </div>
                    <div class="cmi-ba-f">
                        <label>Titular de la Cuenta</label>
                        <input type="text" name="bank_accounts[{{ $idx }}][account_holder]" class="browser-default"
                               value="{{ $row['account_holder'] }}" placeholder="{{ $baOwnerName ?: 'Nombre o Razón Social' }}" maxlength="190">
                    </div>
                    <div class="cmi-ba-f">
                        <label>NIT / Cédula del Titular</label>
                        <input type="text" name="bank_accounts[{{ $idx }}][holder_document]" class="browser-default"
                               value="{{ $row['holder_document'] }}" placeholder="{{ $baOwnerDoc ?: 'Ej. 901575056-8' }}" maxlength="40">
                    </div>
                    <div class="cmi-ba-f">
                        <label>Uso / Observaciones</label>
                        <input type="text" name="bank_accounts[{{ $idx }}][notes]" class="browser-default"
                               value="{{ $row['notes'] }}" placeholder="Ej. Recaudo arriendos, Nequi, Comisiones..." maxlength="255">
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="cmi-ba-empty" data-ba-empty style="{{ !empty($initialRows) ? 'display:none;' : '' }}">
        No hay cuentas bancarias agregadas todavía. Haz clic en <strong>+ Agregar Cuenta Bancaria</strong> para registrar una o varias cuentas.
    </div>

    <template data-ba-template>
        <div class="cmi-ba-row" data-ba-row data-idx="__IDX__">
            <input type="hidden" name="bank_accounts[__IDX__][id]" value="">
            <div class="cmi-ba-row-head">
                <span class="cmi-ba-row-num">
                    <i class="material-icons" style="font-size:18px;color:#15803d;">account_balance</i>
                    <span data-ba-title>Cuenta #__NUM__</span>
                </span>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <label class="cmi-ba-def-label">
                        <input type="radio" class="browser-default" name="bank_accounts_default" value="__IDX__" data-ba-default-radio>
                        <span data-ba-def-txt>Marcar predeterminada</span>
                    </label>
                    <button type="button" class="cmi-ba-rm-btn" data-ba-remove title="Quitar cuenta">
                        <i class="material-icons" style="font-size:15px;">delete_outline</i> Quitar
                    </button>
                </div>
            </div>
            <div class="cmi-ba-row-body">
                <div class="cmi-ba-f">
                    <label>Entidad Bancaria / Billetera *</label>
                    <select name="bank_accounts[__IDX__][bank_id]" class="browser-default">
                        <option value="">-- Seleccionar banco --</option>
                        @foreach($baBanks as $bk)
                            <option value="{{ $bk->id }}">{{ $bk->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="cmi-ba-f">
                    <label>Tipo de Cuenta</label>
                    <select name="bank_accounts[__IDX__][type_account_bank_id]" class="browser-default">
                        <option value="">-- Seleccionar tipo --</option>
                        @foreach($baTypes as $tp)
                            <option value="{{ $tp->id }}">{{ $tp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="cmi-ba-f">
                    <label>Número de Cuenta / Llave Bre-B *</label>
                    <input type="text" name="bank_accounts[__IDX__][bank_account_number]" class="browser-default"
                           placeholder="Ej. 067-000123-45 o 3203052255" maxlength="80">
                </div>
                <div class="cmi-ba-f">
                    <label>Titular de la Cuenta</label>
                    <input type="text" name="bank_accounts[__IDX__][account_holder]" class="browser-default"
                           value="__HOLDER__" placeholder="Nombre o Razón Social" maxlength="190">
                </div>
                <div class="cmi-ba-f">
                    <label>NIT / Cédula del Titular</label>
                    <input type="text" name="bank_accounts[__IDX__][holder_document]" class="browser-default"
                           value="__DOC__" placeholder="Ej. 901575056-8" maxlength="40">
                </div>
                <div class="cmi-ba-f">
                    <label>Uso / Observaciones</label>
                    <input type="text" name="bank_accounts[__IDX__][notes]" class="browser-default"
                           placeholder="Ej. Recaudo arriendos, Nequi, Comisiones..." maxlength="255">
                </div>
            </div>
        </div>
    </template>
</div>

<script>
(function() {
    var root = document.getElementById(@json($baUid));
    if (!root) return;

    var list = root.querySelector('[data-ba-list]');
    var emptyBox = root.querySelector('[data-ba-empty]');
    var tpl = root.querySelector('[data-ba-template]');
    var addBtn = root.querySelector('[data-ba-add]');
    var countLbl = root.querySelector('.cmi-ba-count-lbl');
    var nextIdx = list.querySelectorAll('[data-ba-row]').length;

    function escAttr(s) {
        return String(s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    }

    function refreshState() {
        var rows = list.querySelectorAll('[data-ba-row]');
        var checkedRadio = list.querySelector('[data-ba-default-radio]:checked');
        if (rows.length > 0 && !checkedRadio) {
            var firstRadio = rows[0].querySelector('[data-ba-default-radio]');
            if (firstRadio) firstRadio.checked = true;
        }
        rows.forEach(function(row, i) {
            var title = row.querySelector('[data-ba-title]');
            if (title) title.textContent = 'Cuenta #' + (i + 1);
            var radio = row.querySelector('[data-ba-default-radio]');
            var isDef = radio && radio.checked;
            row.classList.toggle('is-default-row', !!isDef);
            var txt = row.querySelector('[data-ba-def-txt]');
            if (txt) txt.textContent = isDef ? '★ Cuenta Predeterminada' : 'Marcar predeterminada';
        });
        if (emptyBox) emptyBox.style.display = rows.length === 0 ? 'block' : 'none';
        if (countLbl) countLbl.textContent = rows.length + (rows.length === 1 ? ' cuenta registrada' : ' cuentas registradas');
    }

    if (addBtn && tpl) {
        addBtn.addEventListener('click', function() {
            var idx = nextIdx++;
            var holder = root.getAttribute('data-holder') || '';
            var doc = root.getAttribute('data-doc') || '';
            // Tomar nombre/documento actual del formulario si existe
            var nameInp = document.getElementById('name');
            var lastInp = document.getElementById('last_name');
            var docInp = document.getElementById('nit') || document.getElementById('document');
            if (!holder && nameInp && nameInp.value.trim()) {
                holder = (nameInp.value.trim() + (lastInp && lastInp.value.trim() ? (' ' + lastInp.value.trim()) : '')).trim();
            }
            if (!doc && docInp && docInp.value.trim()) {
                doc = docInp.value.trim();
            }
            var html = tpl.innerHTML
                .replace(/__IDX__/g, String(idx))
                .replace(/__NUM__/g, String(list.querySelectorAll('[data-ba-row]').length + 1))
                .replace(/__HOLDER__/g, escAttr(holder))
                .replace(/__DOC__/g, escAttr(doc));
            var wrap = document.createElement('div');
            wrap.innerHTML = html.trim();
            var newRow = wrap.firstElementChild;
            list.appendChild(newRow);
            refreshState();
            var sel = newRow.querySelector('select');
            if (sel) sel.focus();
        });
    }

    list.addEventListener('change', function(e) {
        if (e.target && e.target.matches('[data-ba-default-radio]')) {
            refreshState();
        }
    });

    list.addEventListener('click', function(e) {
        var btn = e.target.closest('[data-ba-remove]');
        if (!btn) return;
        var row = btn.closest('[data-ba-row]');
        if (row) {
            row.remove();
            refreshState();
        }
    });

    refreshState();
})();
</script>
