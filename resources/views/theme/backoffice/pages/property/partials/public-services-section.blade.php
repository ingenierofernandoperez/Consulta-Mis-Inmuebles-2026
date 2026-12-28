@php
    $psTypes = $publicServiceTypes ?? \App\Models\PropertyPublicService::SERVICE_TYPES;
    $psProviders = $publicServiceProviders ?? \App\Models\PropertyPublicService::colombiaProvidersCatalog();
    $psMeterTypes = \App\Models\PropertyPublicService::METER_TYPES;
    $psResponsibles = \App\Models\PropertyPublicService::RESPONSIBLE_PARTIES;
    $psStatuses = \App\Models\PropertyPublicService::PAYMENT_STATUSES;
    $psCycles = \App\Models\PropertyPublicService::BILLING_CYCLES;

    // Entidades de servicios públicos existentes en BD para sugerencias adicionales
    $psEntitySuggestions = [];
    foreach (($entities ?? collect()) as $ent) {
        $typeName = mb_strtolower((string) optional($ent->type_entity)->name, 'UTF-8');
        $entName = trim((string) ($ent->name ?? ''));
        if ($entName === '') {
            continue;
        }
        if (
            str_contains($typeName, 'servicio') ||
            str_contains($typeName, 'público') ||
            str_contains($typeName, 'publico') ||
            str_contains($typeName, 'acueducto') ||
            str_contains($typeName, 'energ') ||
            str_contains($typeName, 'gas') ||
            str_contains($typeName, 'aseo') ||
            str_contains($typeName, 'telecom') ||
            str_contains($typeName, 'internet')
        ) {
            $psEntitySuggestions[] = [
                'id' => (int) $ent->id,
                'name' => $entName,
                'phone' => trim((string) ($ent->phone ?? $ent->movil ?? '')),
                'url' => trim((string) ($ent->url ?? '')),
            ];
        }
    }

    $oldServices = old('public_services');
    $psInitialRows = [];
    if (is_array($oldServices)) {
        foreach ($oldServices as $r) {
            if (!is_array($r)) {
                continue;
            }
            $psInitialRows[] = [
                'id' => $r['id'] ?? '',
                'service_type' => $r['service_type'] ?? 'acueducto',
                'provider_entity_id' => $r['provider_entity_id'] ?? '',
                'provider_name' => $r['provider_name'] ?? '',
                'account_code' => $r['account_code'] ?? '',
                'meter_number' => $r['meter_number'] ?? '',
                'meter_type' => $r['meter_type'] ?? 'Independiente',
                'stratum_or_tariff' => $r['stratum_or_tariff'] ?? '',
                'holder_name' => $r['holder_name'] ?? '',
                'responsible_party' => $r['responsible_party'] ?? 'Arrendatario',
                'billing_cycle' => $r['billing_cycle'] ?? 'Mensual',
                'due_day' => $r['due_day'] ?? '',
                'average_monthly_cost' => $r['average_monthly_cost'] ?? '',
                'payment_status' => $r['payment_status'] ?? 'Al día',
                'last_reading' => $r['last_reading'] ?? '',
                'provider_phone' => $r['provider_phone'] ?? '',
                'payment_portal_url' => $r['payment_portal_url'] ?? '',
                'notes' => $r['notes'] ?? '',
            ];
        }
    } else {
        foreach (($propertyPublicServices ?? collect()) as $svc) {
            $psInitialRows[] = [
                'id' => $svc->id ?? '',
                'service_type' => $svc->service_type ?? 'acueducto',
                'provider_entity_id' => $svc->provider_entity_id ?? '',
                'provider_name' => $svc->provider_name ?? '',
                'account_code' => $svc->account_code ?? '',
                'meter_number' => $svc->meter_number ?? '',
                'meter_type' => $svc->meter_type ?? 'Independiente',
                'stratum_or_tariff' => $svc->stratum_or_tariff ?? '',
                'holder_name' => $svc->holder_name ?? '',
                'responsible_party' => $svc->responsible_party ?? 'Arrendatario',
                'billing_cycle' => $svc->billing_cycle ?? 'Mensual',
                'due_day' => $svc->due_day ?? '',
                'average_monthly_cost' => ($svc->average_monthly_cost !== null && (float) $svc->average_monthly_cost > 0) ? (string) (int) round((float) $svc->average_monthly_cost) : '',
                'payment_status' => $svc->payment_status ?? 'Al día',
                'last_reading' => $svc->last_reading ?? '',
                'provider_phone' => $svc->provider_phone ?? '',
                'payment_portal_url' => $svc->payment_portal_url ?? '',
                'notes' => $svc->notes ?? '',
            ];
        }
    }

    $psConfigPayload = [
        'types' => $psTypes,
        'providers' => $psProviders,
        'entities' => $psEntitySuggestions,
        'meterTypes' => $psMeterTypes,
        'responsibles' => $psResponsibles,
        'statuses' => $psStatuses,
        'cycles' => $psCycles,
        'initialRows' => $psInitialRows,
    ];
@endphp

<style>
    .cmi-ps-privacy-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #fef3c7;
        border: 1px solid #fde68a;
        color: #92400e;
        font-size: 0.76rem;
        font-weight: 700;
    }
    .cmi-ps-privacy-pill i { font-size: 15px; color: #b45309; }

    .cmi-ps-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 14px;
        background: linear-gradient(135deg, #f8fafc 0%, #f0fdf4 100%);
        border: 1px solid #dcfce7;
        border-radius: 11px;
        margin-bottom: 16px;
    }
    .cmi-ps-presets {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
    }
    .cmi-ps-preset-btn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px;
        padding: 6px 11px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #1e293b !important;
        font-size: 0.77rem !important;
        font-weight: 700 !important;
        cursor: pointer;
        transition: all .15s ease;
        line-height: 1.2 !important;
    }
    .cmi-ps-preset-btn i { font-size: 15px !important; }
    .cmi-ps-preset-btn:hover {
        border-color: #15803d !important;
        background: #f0fdf4 !important;
        color: #14532d !important;
        transform: translateY(-1px);
    }
    .cmi-ps-preset-btn.is-primary {
        background: linear-gradient(135deg, #14532d 0%, #15803d 100%) !important;
        border-color: #14532d !important;
        color: #ffffff !important;
        box-shadow: 0 3px 10px rgba(20, 83, 45, .2);
    }
    .cmi-ps-preset-btn.is-primary:hover {
        opacity: .94;
        color: #ffffff !important;
    }

    .cmi-ps-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .cmi-ps-card {
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .04);
    }
    .cmi-ps-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .cmi-ps-card-title {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.88rem;
        font-weight: 800;
        color: #0f172a;
    }
    .cmi-ps-ico-badge {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .cmi-ps-ico-badge i { font-size: 18px !important; }
    .cmi-ps-rm-btn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px;
        padding: 5px 10px !important;
        border-radius: 8px !important;
        background: #fee2e2 !important;
        color: #991b1b !important;
        border: 1px solid #fecaca !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        cursor: pointer;
    }
    .cmi-ps-rm-btn:hover {
        background: #dc2626 !important;
        color: #ffffff !important;
        border-color: #dc2626 !important;
    }

    .cmi-ps-card-body {
        padding: 14px;
    }
    .cmi-ps-sugg-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 12px;
        padding: 8px 10px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
    }
    .cmi-ps-sugg-lbl {
        font-size: 0.72rem;
        font-weight: 700;
        color: #475569;
        margin-right: 4px;
    }
    .cmi-ps-sugg-chip {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        font-size: 0.73rem;
        font-weight: 700;
        cursor: pointer;
        transition: all .14s ease;
    }
    .cmi-ps-sugg-chip:hover {
        background: #14532d;
        border-color: #14532d;
        color: #ffffff !important;
    }

    .cmi-ps-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 11px 12px;
    }
    @media (max-width: 1150px) {
        .cmi-ps-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .cmi-ps-grid { grid-template-columns: 1fr; }
    }
    .cmi-ps-f {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }
    .cmi-ps-f.span-2 { grid-column: span 2; }
    .cmi-ps-f.span-4 { grid-column: 1 / -1; }
    @media (max-width: 640px) {
        .cmi-ps-f.span-2 { grid-column: 1 / -1; }
    }
    .cmi-ps-f label {
        position: static !important;
        transform: none !important;
        font-size: 0.75rem !important;
        font-weight: 800 !important;
        color: #334155 !important;
        margin: 0 !important;
    }
    .cmi-ps-input,
    .cmi-ps-select {
        width: 100% !important;
        height: 39px !important;
        padding: 0 10px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.83rem !important;
        box-shadow: none !important;
        box-sizing: border-box !important;
        margin: 0 !important;
    }
    .cmi-ps-input:focus,
    .cmi-ps-select:focus {
        border-color: #15803d !important;
        box-shadow: 0 0 0 3px rgba(21, 128, 61, .14) !important;
        outline: none !important;
    }
    .cmi-ps-input.is-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace !important;
        font-weight: 800 !important;
        color: #14532d !important;
        background: #f0fdf4 !important;
        border-color: #86efac !important;
    }

    .cmi-ps-empty {
        text-align: center;
        padding: 26px 18px;
        border: 1.5px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        color: #475569;
    }
    .cmi-ps-empty i {
        font-size: 36px;
        color: #15803d;
        display: block;
        margin-bottom: 6px;
    }
    .cmi-ps-empty strong {
        display: block;
        font-size: 0.92rem;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .cmi-ps-empty small {
        display: block;
        font-size: 0.8rem;
        color: #64748b;
    }
</style>

{{-- ==================== SECCIÓN 9: SERVICIOS PÚBLICOS DOMICILIARIOS ==================== --}}
<section id="sec-servicios-publicos" class="prop-card">
    <div class="prop-card-head">
        <div class="prop-card-title">
            <span class="prop-step-num">9</span>
            <div>
                <h6>Servicios Públicos Domiciliarios (Empresa, Código, Medidor y Facturación)</h6>
                <small>Registra agua, energía, gas, aseo, internet, TV o administración PH. Se vincula automáticamente con Inventarios y Contratos (Ley 142/1994 · Art. 15 Ley 820/2003).</small>
            </div>
        </div>
        <span class="cmi-ps-privacy-pill">
            <i class="material-icons">lock</i> Uso Interno (No se publica en web)
        </span>
    </div>

    <div class="prop-card-body" id="cmiPublicServicesRoot">
        <input type="hidden" name="_public_services_submitted" value="1" />

        <div class="cmi-ps-toolbar">
            <div style="font-size:0.82rem;color:#334155;">
                <strong style="color:#0f172a;" id="cmiPsCountLabel">{{ count($psInitialRows) }} {{ count($psInitialRows) === 1 ? 'servicio público registrado' : 'servicios públicos registrados' }}</strong>
                <span style="color:#64748b;"> · Sugiere empresas según la ciudad/departamento del inmueble.</span>
            </div>
            <div class="cmi-ps-presets">
                <button type="button" class="cmi-ps-preset-btn is-primary" id="cmiPsLoadBasicsBtn" title="Agrega Agua, Energía, Gas y Aseo con empresas sugeridas según la ciudad seleccionada">
                    <i class="material-icons">playlist_add</i> + Cargar 4 Básicos
                </button>
                <button type="button" class="cmi-ps-preset-btn" data-ps-add="acueducto"><i class="material-icons" style="color:#0369a1;">opacity</i> Agua</button>
                <button type="button" class="cmi-ps-preset-btn" data-ps-add="energia"><i class="material-icons" style="color:#b45309;">flash_on</i> Energía</button>
                <button type="button" class="cmi-ps-preset-btn" data-ps-add="gas"><i class="material-icons" style="color:#c2410c;">whatshot</i> Gas</button>
                <button type="button" class="cmi-ps-preset-btn" data-ps-add="aseo"><i class="material-icons" style="color:#15803d;">delete_sweep</i> Aseo</button>
                <button type="button" class="cmi-ps-preset-btn" data-ps-add="internet"><i class="material-icons" style="color:#4338ca;">wifi</i> Internet</button>
                <button type="button" class="cmi-ps-preset-btn" data-ps-add="television"><i class="material-icons" style="color:#7e22ce;">tv</i> TV</button>
                <button type="button" class="cmi-ps-preset-btn" data-ps-add="administracion"><i class="material-icons" style="color:#334155;">domain</i> Admon PH</button>
                <button type="button" class="cmi-ps-preset-btn" data-ps-add="otro"><i class="material-icons" style="color:#475569;">add</i> Otro</button>
            </div>
        </div>

        <datalist id="cmiPsProvidersDatalist">
            @foreach($psProviders as $prov)
                <option value="{{ $prov['name'] }}"></option>
            @endforeach
            @foreach($psEntitySuggestions as $entSugg)
                <option value="{{ $entSugg['name'] }}"></option>
            @endforeach
        </datalist>

        <div class="cmi-ps-list" id="cmiPsList"></div>

        <div class="cmi-ps-empty" id="cmiPsEmptyBox" style="{{ count($psInitialRows) > 0 ? 'display:none;' : '' }}">
            <i class="material-icons">flash_on</i>
            <strong>Aún no has relacionado servicios públicos a este inmueble</strong>
            <small>Usa el botón <strong>+ Cargar 4 Básicos</strong> (Agua, Energía, Gas y Aseo con empresas colombianas sugeridas) o agrega cada servicio individualmente con su empresa, código/contrato y número de medidor.</small>
        </div>
    </div>
</section>

<script>
(function () {
    var cfg = @json($psConfigPayload);
    var root = document.getElementById('cmiPublicServicesRoot');
    if (!root || !cfg) return;

    var listEl = document.getElementById('cmiPsList');
    var emptyEl = document.getElementById('cmiPsEmptyBox');
    var countEl = document.getElementById('cmiPsCountLabel');
    var loadBasicsBtn = document.getElementById('cmiPsLoadBasicsBtn');
    var nextIdx = 0;

    function esc(s) {
        return String(s === null || s === undefined ? '' : s)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function normText(s) {
        return String(s || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function getSelectedLocationHints() {
        var citySel = document.getElementById('city_code');
        var stateSel = document.getElementById('state_code');
        var cityTxt = citySel && citySel.selectedIndex >= 0 ? normText(citySel.options[citySel.selectedIndex].text) : '';
        var stateTxt = stateSel && stateSel.selectedIndex >= 0 ? normText(stateSel.options[stateSel.selectedIndex].text) : '';
        return { city: cityTxt, state: stateTxt };
    }

    function getSelectedStratumLabel() {
        var sel = document.getElementById('stratum_id');
        if (!sel || sel.selectedIndex < 0) return '';
        var val = sel.value;
        if (!val) return '';
        return (sel.options[sel.selectedIndex].text || '').trim();
    }

    function getSelectedOwnerName() {
        var sel = document.getElementById('owners_ids');
        if (!sel) return '';
        for (var i = 0; i < sel.options.length; i++) {
            if (sel.options[i].selected) {
                var fn = sel.options[i].getAttribute('data-fullname') || sel.options[i].text || '';
                return fn.split(' - Doc:')[0].trim();
            }
        }
        return '';
    }

    function scoreProviderForLocation(prov, loc) {
        var regs = prov.regions || [];
        var score = 0;
        for (var i = 0; i < regs.length; i++) {
            var r = normText(regs[i]);
            if (r && loc.city && loc.city.indexOf(r) !== -1) score += 10;
            if (r && loc.state && loc.state.indexOf(r) !== -1) score += 6;
            if (r === 'nacional') score += 1;
        }
        // Priorizar Ibagué/Tolima si todavía no se ha elegido ciudad
        if (!loc.city && !loc.state && regs.indexOf('tolima') !== -1) {
            score += 4;
        }
        return score;
    }

    function getProvidersForType(serviceType) {
        var loc = getSelectedLocationHints();
        var matching = (cfg.providers || []).filter(function (p) {
            return p.service_type === serviceType;
        });
        matching.sort(function (a, b) {
            return scoreProviderForLocation(b, loc) - scoreProviderForLocation(a, loc);
        });
        return matching;
    }

    function buildOptions(items, selectedVal, allowEmpty, emptyLabel) {
        var html = allowEmpty ? '<option value="">' + esc(emptyLabel || '-- Seleccionar --') + '</option>' : '';
        (items || []).forEach(function (it) {
            var val = typeof it === 'object' ? it.value : it;
            var lbl = typeof it === 'object' ? it.label : it;
            var sel = String(val) === String(selectedVal || '') ? ' selected' : '';
            html += '<option value="' + esc(val) + '"' + sel + '>' + esc(lbl) + '</option>';
        });
        return html;
    }

    function updateMetaCount() {
        var total = listEl.querySelectorAll('[data-ps-card]').length;
        if (countEl) {
            countEl.textContent = total + (total === 1 ? ' servicio público registrado' : ' servicios públicos registrados');
        }
        if (emptyEl) {
            emptyEl.style.display = total === 0 ? 'block' : 'none';
        }
        listEl.querySelectorAll('[data-ps-card]').forEach(function (card, i) {
            var numEl = card.querySelector('[data-ps-num]');
            if (numEl) numEl.textContent = '#' + (i + 1);
        });
    }

    function refreshCardVisuals(card, serviceType) {
        var meta = (cfg.types && cfg.types[serviceType]) || (cfg.types && cfg.types.otro) || {
            short: 'Servicio Público', icon: 'settings', color: '#475569', bg: '#f8fafc', border: '#cbd5e1',
            code_label: 'Código / Cuenta Contrato', code_placeholder: 'Código de contrato o suscriptor',
            reading_placeholder: 'Última lectura'
        };

        card.style.borderColor = meta.border;
        var head = card.querySelector('.cmi-ps-card-head');
        if (head) {
            head.style.background = meta.bg;
            head.style.borderBottomColor = meta.border;
        }
        var icoBadge = card.querySelector('.cmi-ps-ico-badge');
        if (icoBadge) {
            icoBadge.style.background = '#ffffff';
            icoBadge.style.color = meta.color;
            icoBadge.style.border = '1px solid ' + meta.border;
            var iEl = icoBadge.querySelector('i');
            if (iEl) iEl.textContent = meta.icon;
        }
        var titleLbl = card.querySelector('[data-ps-type-label]');
        if (titleLbl) titleLbl.textContent = meta.short;

        var codeLbl = card.querySelector('[data-ps-code-label]');
        if (codeLbl) codeLbl.textContent = meta.code_label;
        var codeInp = card.querySelector('[data-ps-code-input]');
        if (codeInp) codeInp.placeholder = meta.code_placeholder;
        var readInp = card.querySelector('[data-ps-reading-input]');
        if (readInp) readInp.placeholder = meta.reading_placeholder;

        // Renderizar sugerencias de empresas para este tipo de servicio
        var suggWrap = card.querySelector('[data-ps-sugg-wrap]');
        if (suggWrap) {
            var provs = getProvidersForType(serviceType).slice(0, 6);
            if (provs.length === 0) {
                suggWrap.style.display = 'none';
            } else {
                suggWrap.style.display = 'flex';
                var html = '<span class="cmi-ps-sugg-lbl">Empresas sugeridas (clic para llenar):</span>';
                provs.forEach(function (p, pIdx) {
                    html += '<button type="button" class="cmi-ps-sugg-chip" data-ps-pick-prov="' + pIdx + '">' + esc(p.name) + '</button>';
                });
                suggWrap.innerHTML = html;
                suggWrap._providers = provs;
            }
        }
    }

    function createCard(data) {
        var idx = nextIdx++;
        var row = Object.assign({
            id: '',
            service_type: 'acueducto',
            provider_entity_id: '',
            provider_name: '',
            account_code: '',
            meter_number: '',
            meter_type: 'Independiente',
            stratum_or_tariff: getSelectedStratumLabel(),
            holder_name: getSelectedOwnerName(),
            responsible_party: 'Arrendatario',
            billing_cycle: 'Mensual',
            due_day: '',
            average_monthly_cost: '',
            payment_status: 'Al día',
            last_reading: '',
            provider_phone: '',
            payment_portal_url: '',
            notes: ''
        }, data || {});

        var typeOpts = Object.keys(cfg.types || {}).map(function (k) {
            return { value: k, label: cfg.types[k].label };
        });

        var card = document.createElement('div');
        card.className = 'cmi-ps-card';
        card.setAttribute('data-ps-card', '1');
        card.setAttribute('data-ps-type', row.service_type);

        card.innerHTML = ''
            + '<input type="hidden" name="public_services[' + idx + '][id]" value="' + esc(row.id) + '">'
            + '<input type="hidden" name="public_services[' + idx + '][provider_entity_id]" value="' + esc(row.provider_entity_id) + '" data-ps-entity-id>'
            + '<div class="cmi-ps-card-head">'
            + '  <span class="cmi-ps-card-title">'
            + '    <span class="cmi-ps-ico-badge"><i class="material-icons">opacity</i></span>'
            + '    <span><span data-ps-num>#1</span> · <span data-ps-type-label>Servicio</span></span>'
            + '  </span>'
            + '  <button type="button" class="cmi-ps-rm-btn" data-ps-remove title="Quitar este servicio">'
            + '    <i class="material-icons" style="font-size:15px;">delete_outline</i> Quitar'
            + '  </button>'
            + '</div>'
            + '<div class="cmi-ps-card-body">'
            + '  <div class="cmi-ps-sugg-row" data-ps-sugg-wrap></div>'
            + '  <div class="cmi-ps-grid">'
            + '    <div class="cmi-ps-f">'
            + '      <label>Tipo de Servicio *</label>'
            + '      <select name="public_services[' + idx + '][service_type]" class="browser-default cmi-ps-select" data-ps-type-select>'
            +          buildOptions(typeOpts, row.service_type, false)
            + '      </select>'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Empresa Prestadora *</label>'
            + '      <input type="text" name="public_services[' + idx + '][provider_name]" list="cmiPsProvidersDatalist" class="browser-default cmi-ps-input" data-ps-provider-input value="' + esc(row.provider_name) + '" placeholder="Ej: IBAL, Celsia, Alcanos, EPM, Enel..." maxlength="180">'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label data-ps-code-label>Código / Cuenta Contrato / NIC *</label>'
            + '      <input type="text" name="public_services[' + idx + '][account_code]" class="browser-default cmi-ps-input is-code" data-ps-code-input value="' + esc(row.account_code) + '" placeholder="Ej: Matrícula / NIC / Cuenta" maxlength="100">'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>N.º de Medidor / Contador</label>'
            + '      <input type="text" name="public_services[' + idx + '][meter_number]" class="browser-default cmi-ps-input" value="' + esc(row.meter_number) + '" placeholder="Ej: M-4598120" maxlength="80">'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Tipo de Medidor / Acometida</label>'
            + '      <select name="public_services[' + idx + '][meter_type]" class="browser-default cmi-ps-select">'
            +          buildOptions(cfg.meterTypes, row.meter_type, true, '-- Tipo medidor --')
            + '      </select>'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Responsable de Pago</label>'
            + '      <select name="public_services[' + idx + '][responsible_party]" class="browser-default cmi-ps-select">'
            +          buildOptions(cfg.responsibles, row.responsible_party, true, '-- Responsable --')
            + '      </select>'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Estado Actual de Cuenta</label>'
            + '      <select name="public_services[' + idx + '][payment_status]" class="browser-default cmi-ps-select">'
            +          buildOptions(cfg.statuses, row.payment_status, false)
            + '      </select>'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Última Lectura / Fecha</label>'
            + '      <input type="text" name="public_services[' + idx + '][last_reading]" class="browser-default cmi-ps-input" data-ps-reading-input value="' + esc(row.last_reading) + '" placeholder="Ej: 1.428 m³ (Dic 2026)" maxlength="80">'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Titular en la Factura</label>'
            + '      <input type="text" name="public_services[' + idx + '][holder_name]" class="browser-default cmi-ps-input" value="' + esc(row.holder_name) + '" placeholder="Nombre del suscriptor en recibo" maxlength="160">'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Estrato / Tarifa Facturada</label>'
            + '      <input type="text" name="public_services[' + idx + '][stratum_or_tariff]" class="browser-default cmi-ps-input" value="' + esc(row.stratum_or_tariff) + '" placeholder="Ej: Estrato 4 / Comercial" maxlength="60">'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Ciclo y Día de Pago</label>'
            + '      <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">'
            + '        <select name="public_services[' + idx + '][billing_cycle]" class="browser-default cmi-ps-select">'
            +            buildOptions(cfg.cycles, row.billing_cycle, true, 'Ciclo')
            + '        </select>'
            + '        <input type="text" name="public_services[' + idx + '][due_day]" class="browser-default cmi-ps-input" value="' + esc(row.due_day) + '" placeholder="Día 15" maxlength="40">'
            + '      </div>'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Promedio Mensual Aprox. (COP)</label>'
            + '      <input type="text" inputmode="numeric" name="public_services[' + idx + '][average_monthly_cost]" class="browser-default cmi-ps-input" value="' + esc(row.average_monthly_cost) + '" placeholder="Ej: 120000" maxlength="30">'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Línea Atención / Daños</label>'
            + '      <input type="text" name="public_services[' + idx + '][provider_phone]" class="browser-default cmi-ps-input" data-ps-phone-input value="' + esc(row.provider_phone) + '" placeholder="Ej: Línea 115 / 116 / 164" maxlength="80">'
            + '    </div>'
            + '    <div class="cmi-ps-f">'
            + '      <label>Portal de Pagos / Factura (URL)</label>'
            + '      <input type="text" name="public_services[' + idx + '][payment_portal_url]" class="browser-default cmi-ps-input" data-ps-portal-input value="' + esc(row.payment_portal_url) + '" placeholder="https://..." maxlength="255">'
            + '    </div>'
            + '    <div class="cmi-ps-f span-2">'
            + '      <label>Observaciones / Ubicación del Medidor</label>'
            + '      <input type="text" name="public_services[' + idx + '][notes]" class="browser-default cmi-ps-input" value="' + esc(row.notes) + '" placeholder="Ej: Medidor en cuarto técnico sótano 1, llave en portería..." maxlength="1000">'
            + '    </div>'
            + '  </div>'
            + '</div>';

        listEl.appendChild(card);
        refreshCardVisuals(card, row.service_type);
        updateMetaCount();
        return card;
    }

    function addServiceByType(serviceType, autoFillTopProvider) {
        var initial = { service_type: serviceType };
        if (autoFillTopProvider) {
            var provs = getProvidersForType(serviceType);
            if (provs.length > 0) {
                initial.provider_name = provs[0].name;
                initial.provider_phone = provs[0].phone || '';
                initial.payment_portal_url = provs[0].portal_url || '';
            }
        }
        var card = createCard(initial);
        var focusTarget = autoFillTopProvider
            ? card.querySelector('[data-ps-code-input]')
            : card.querySelector('[data-ps-provider-input]');
        if (focusTarget) {
            focusTarget.focus();
        }
    }

    // Cargar registros existentes
    (cfg.initialRows || []).forEach(function (r) {
        createCard(r);
    });
    updateMetaCount();

    // Botones rápidos por tipo
    root.querySelectorAll('[data-ps-add]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            addServiceByType(btn.getAttribute('data-ps-add') || 'otro', false);
        });
    });

    // Botón + Cargar 4 Básicos (Agua, Energía, Gas, Aseo) según ciudad/depto
    if (loadBasicsBtn) {
        loadBasicsBtn.addEventListener('click', function () {
            var existingTypes = {};
            listEl.querySelectorAll('[data-ps-type-select]').forEach(function (sel) {
                existingTypes[sel.value] = true;
            });
            var basics = ['acueducto', 'energia', 'gas', 'aseo'];
            var added = 0;
            basics.forEach(function (t) {
                if (!existingTypes[t]) {
                    addServiceByType(t, true);
                    added++;
                }
            });
            if (added === 0 && typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    title: 'Servicios básicos ya presentes',
                    text: 'Ya tienes agregados Agua, Energía, Gas y Aseo en este inmueble. Puedes añadir otro servicio adicional con los botones superiores.',
                    confirmButtonColor: '#15803d'
                });
            }
        });
    }

    // Delegación de eventos en la lista
    listEl.addEventListener('change', function (e) {
        if (e.target && e.target.matches('[data-ps-type-select]')) {
            var card = e.target.closest('[data-ps-card]');
            if (card) {
                card.setAttribute('data-ps-type', e.target.value);
                refreshCardVisuals(card, e.target.value);
            }
        }
    });

    listEl.addEventListener('click', function (e) {
        var rmBtn = e.target.closest('[data-ps-remove]');
        if (rmBtn) {
            var card = rmBtn.closest('[data-ps-card]');
            if (card) {
                card.remove();
                updateMetaCount();
            }
            return;
        }
        var pickBtn = e.target.closest('[data-ps-pick-prov]');
        if (pickBtn) {
            var wrap = pickBtn.closest('[data-ps-sugg-wrap]');
            var card2 = pickBtn.closest('[data-ps-card]');
            var pIdx = parseInt(pickBtn.getAttribute('data-ps-pick-prov'), 10);
            if (wrap && wrap._providers && wrap._providers[pIdx] && card2) {
                var prov = wrap._providers[pIdx];
                var pInp = card2.querySelector('[data-ps-provider-input]');
                var phInp = card2.querySelector('[data-ps-phone-input]');
                var urlInp = card2.querySelector('[data-ps-portal-input]');
                var codeLbl = card2.querySelector('[data-ps-code-label]');
                var codeInp = card2.querySelector('[data-ps-code-input]');
                if (pInp) pInp.value = prov.name || '';
                if (phInp && prov.phone) phInp.value = prov.phone;
                if (urlInp && prov.portal_url) urlInp.value = prov.portal_url;
                if (codeLbl && prov.code_label) codeLbl.textContent = prov.code_label + ' *';
                if (codeInp) codeInp.focus();
            }
        }
    });

    // Actualizar sugerencias de empresas si el usuario cambia ciudad o departamento en Sección 2
    ['city_code', 'state_code'].forEach(function (selId) {
        var el = document.getElementById(selId);
        if (el) {
            el.addEventListener('change', function () {
                listEl.querySelectorAll('[data-ps-card]').forEach(function (card) {
                    var sel = card.querySelector('[data-ps-type-select]');
                    if (sel) refreshCardVisuals(card, sel.value);
                });
            });
        }
    });
})();
</script>
