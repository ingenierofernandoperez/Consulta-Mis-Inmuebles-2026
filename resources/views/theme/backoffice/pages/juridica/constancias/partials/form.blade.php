@php
    $sub = old('subject', $certificate->subjectArray());
    $cod = old('co_debtor', $certificate->coDebtorArray());
    $own = old('owner', $certificate->ownerArray());
    $prop = old('property', $certificate->propertyArray());
    $chk = old('checklist', $certificate->checklistArray());
    $det = old('details', $certificate->detailsArray());
    $currentType = old('certificate_type', $certificate->certificate_type ?: 'paz_salvo_arriendo_sin_ph');
    $currentPh = old('has_ph', $certificate->has_ph ?: ($types[$currentType]['default_ph'] ?? 'No'));
    $currentBody = old('body_html', $certificate->body_html ?? '');
    $pubServicesList = is_array($chk['public_services'] ?? null) ? $chk['public_services'] : [];
@endphp

<style>
    .cns-sec { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 20px; margin-bottom: 18px; box-shadow: 0 4px 12px rgba(15,23,42,.03); }
    .cns-sec-h { font-size: 15px; font-weight: 800; color: #0f291e; margin: 0 0 14px; display: flex; align-items: center; gap: 8px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; }
    .cns-g2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .cns-g3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
    .cns-g4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    @media (max-width: 991px) { .cns-g3, .cns-g4 { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .cns-g2, .cns-g3, .cns-g4 { grid-template-columns: 1fr; } }

    .cns-f label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; }
    .cns-f input[type="text"], .cns-f input[type="number"], .cns-f input[type="email"], .cns-f input[type="date"], .cns-f select, .cns-f textarea {
        width: 100% !important; box-sizing: border-box !important; border: 1px solid #cbd5e1 !important; border-radius: 10px !important;
        padding: 9px 12px !important; height: auto !important; margin: 0 !important; font-size: 13.4px !important; color: #0f172a !important; background: #fff !important;
    }
    .cns-f input:focus, .cns-f select:focus, .cns-f textarea:focus { border-color: #16a34a !important; box-shadow: 0 0 0 3px rgba(22,163,74,.14) !important; outline: none; }

    .cns-law-banner { background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 4px solid #15803d; border-radius: 10px; padding: 10px 14px; font-size: 12.2px; color: #14532d; margin-top: 12px; }
    .cns-box { border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; background: #f8fafc; margin-bottom: 14px; }
    .cns-chk-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
    @media (max-width: 860px) { .cns-chk-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 575px) { .cns-chk-grid { grid-template-columns: 1fr; } }
    .cns-chk-pill { display: flex; align-items: center; gap: 8px; padding: 9px 11px; border-radius: 10px; border: 1px solid #cbd5e1; background: #fff; cursor: pointer; font-size: 12.2px; font-weight: 700; color: #0f172a; }
    .cns-chk-pill input { position: static !important; opacity: 1 !important; pointer-events: auto !important; width: 16px !important; height: 16px !important; margin: 0 !important; accent-color: #15803d; flex-shrink: 0; }
    .cns-editor {
        min-height: 410px; max-height: 660px; overflow-y: auto; padding: 26px 32px; background: #fff;
        border: 1px solid #cbd5e1; border-radius: 12px; font-family: Georgia, "Times New Roman", serif;
        font-size: 14.5px; line-height: 1.65; color: #111827; outline: none;
    }
    .cns-editor h2, .cns-editor h3 { font-family: Arial, sans-serif; color: #0f291e; }
    .cns-editor p { text-align: justify; margin-bottom: 10px; }
    .cns-editor table { width: 100%; border-collapse: collapse; margin: 10px 0; }
</style>

@if($errors->any())
    <div class="card-panel red lighten-5 red-text text-darken-4" style="border-radius:12px;border:1px solid #fecaca;padding:12px 16px;">
        <strong>Revisa los siguientes campos:</strong>
        <ul style="margin:6px 0 0 18px;">
            @foreach($errors->all() as $err)
                <li style="list-style:disc;">{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- SECCIÓN 1: TIPO, RÉGIMEN P.H. Y DATOS GENERALES --}}
<div class="cns-sec">
    <h6 class="cns-sec-h"><i class="material-icons green-text text-darken-3">verified_user</i> 1. Tipo de Constancia, Régimen Propiedad Horizontal y Encabezado</h6>

    <div class="cns-g3" style="margin-bottom:14px;">
        <div class="cns-f" style="grid-column: span 2;">
            <label for="cns_type">Tipo de Constancia / Certificado *</label>
            <select id="cns_type" name="certificate_type" class="browser-default" required>
                @foreach($groupedTypes as $gName => $gItems)
                    <optgroup label="{{ $gName }}">
                        @foreach($gItems as $tKey => $meta)
                            <option value="{{ $tKey }}" {{ $currentType === $tKey ? 'selected' : '' }}>
                                {{ $meta['label'] }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
        <div class="cns-f">
            <label for="cns_has_ph">¿Aplica Propiedad Horizontal (Ley 675/2001)? *</label>
            <select id="cns_has_ph" name="has_ph" class="browser-default" required>
                <option value="No" {{ $currentPh === 'No' ? 'selected' : '' }}>NO · Inmueble SIN Propiedad Horizontal</option>
                <option value="Si" {{ $currentPh === 'Si' ? 'selected' : '' }}>SÍ · Inmueble CON Propiedad Horizontal (P.H.)</option>
            </select>
        </div>
    </div>

    <div class="cns-g3" style="margin-bottom:14px;">
        <div class="cns-f" style="grid-column: span 2;">
            <label for="cns_title">Título Oficial de la Constancia *</label>
            <input type="text" id="cns_title" name="title" value="{{ old('title', $certificate->title) }}" required>
        </div>
        <div class="cns-f">
            <label for="cns_status">Estado del Documento *</label>
            <select id="cns_status" name="status" class="browser-default" required>
                @foreach($statusMeta as $stKey => $st)
                    <option value="{{ $stKey }}" {{ old('status', $certificate->status ?: 'emitido') === $stKey ? 'selected' : '' }}>{{ $st['label'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="cns-g4">
        <div class="cns-f">
            <label for="cns_directed_to">Dirigida a (Destinatario)</label>
            <input type="text" id="cns_directed_to" name="directed_to" value="{{ old('directed_to', $certificate->directed_to ?: 'A QUIEN INTERESE') }}" placeholder="Ej: A QUIEN INTERESE / Administración Conjunto...">
        </div>
        <div class="cns-f">
            <label for="cns_city">Ciudad de Expedición</label>
            <input type="text" id="cns_city" name="city_issued" value="{{ old('city_issued', $certificate->city_issued ?: 'Ibagué') }}">
        </div>
        <div class="cns-f">
            <label for="cns_issued_date">Fecha de Expedición *</label>
            <input type="date" id="cns_issued_date" name="issued_date" value="{{ old('issued_date', $certificate->issued_date ?: date('Y-m-d')) }}" required>
        </div>
        <div class="cns-f">
            <label for="cns_valid_until">Vigente Hasta (opcional)</label>
            <input type="date" id="cns_valid_until" name="valid_until" value="{{ old('valid_until', $certificate->valid_until) }}">
        </div>
    </div>

    <div class="cns-g2" style="margin-top:12px;">
        <div class="cns-f">
            <label for="cns_legal_basis">Marco Jurídico Aplicable (Colombia 2026)</label>
            <input type="text" id="cns_legal_basis" name="legal_basis" value="{{ old('legal_basis', $certificate->legal_basis ?: ($types[$currentType]['law'] ?? '')) }}">
        </div>
        <div class="cns-f">
            <label for="cns_agency_id">Agencia Emisora</label>
            <select id="cns_agency_id" name="agency_id" class="browser-default">
                @foreach($agencies as $ag)
                    <option value="{{ $ag->id }}" {{ (int) old('agency_id', $certificate->agency_id) === (int) $ag->id ? 'selected' : '' }}>{{ $ag->name }} ({{ $ag->nit }})</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="cns-law-banner" id="cnsTypeInfoBox">
        <strong><i class="material-icons tiny" style="vertical-align:middle;">gavel</i> Alcance:</strong>
        <span id="cnsTypeDesc">{{ $types[$currentType]['desc'] ?? '' }}</span>
    </div>
</div>

{{-- SECCIÓN 2: CONEXIÓN CON CONTRATO, INMUEBLE, INVENTARIO Y P.H. --}}
<div class="cns-sec">
    <h6 class="cns-sec-h"><i class="material-icons green-text text-darken-3">location_city</i> 2. Inmueble, Contrato, Inventario y Propiedad Horizontal (Auto-relleno BD)</h6>

    <div class="cns-g3" style="margin-bottom:14px;">
        <div class="cns-f">
            <label for="cns_contract_id">Vincular Contrato Jurídico (Auto-rellena partes y canon)</label>
            <select id="cns_contract_id" name="contract_id" class="browser-default">
                <option value="">-- Sin contrato vinculado --</option>
                @foreach($contracts as $ctr)
                    <option value="{{ $ctr->id }}" {{ (int) old('contract_id', $certificate->contract_id) === (int) $ctr->id ? 'selected' : '' }}>
                        {{ $ctr->code }} · {{ \Illuminate\Support\Str::limit($ctr->title, 52) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="cns-f">
            <label for="cns_property_id">Vincular Inmueble BD (Carga dirección y servicios públicos)</label>
            <select id="cns_property_id" name="property_id" class="browser-default">
                <option value="">-- Ninguno / Diligenciar manual --</option>
                @foreach($properties as $p)
                    <option value="{{ $p->id }}" {{ (int) old('property_id', $certificate->property_id) === (int) $p->id ? 'selected' : '' }}>
                        {{ $p->code }} · {{ \Illuminate\Support\Str::limit($p->address ?: $p->title, 58) }} ({{ optional($p->city)->city_name }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="cns-f">
            <label for="cns_inventory_id">Vincular Acta de Inventario</label>
            <select id="cns_inventory_id" name="inventory_id" class="browser-default">
                <option value="">-- Ninguna --</option>
                @foreach($inventories as $inv)
                    <option value="{{ $inv->id }}" data-code="{{ $inv->code }}" {{ (int) old('inventory_id', $certificate->inventory_id) === (int) $inv->id ? 'selected' : '' }}>
                        {{ $inv->code }} · {{ \Illuminate\Support\Str::limit($inv->property_name ?: $inv->name, 45) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="cns-g4" style="margin-bottom:12px;">
        <div class="cns-f"><label>Código Inmueble</label><input type="text" id="prop_code" name="property[code]" value="{{ $prop['code'] ?? '' }}"></div>
        <div class="cns-f"><label>Tipo de Inmueble</label><input type="text" id="prop_category" name="property[category]" value="{{ $prop['category'] ?? '' }}" placeholder="Apartamento, Casa, Local..."></div>
        <div class="cns-f" style="grid-column: span 2;"><label>Dirección del Inmueble</label><input type="text" id="prop_address" name="property[address]" value="{{ $prop['address'] ?? '' }}" placeholder="Ej: Cra 14 Sur # 100-80 Apto 1102"></div>
        <div class="cns-f"><label>Barrio / Sector</label><input type="text" id="prop_neighborhood" name="property[neighborhood]" value="{{ $prop['neighborhood'] ?? '' }}"></div>
        <div class="cns-f"><label>Ciudad</label><input type="text" id="prop_city" name="property[city]" value="{{ $prop['city'] ?? 'Ibagué' }}"></div>
        <div class="cns-f"><label>Departamento</label><input type="text" id="prop_state" name="property[state]" value="{{ $prop['state'] ?? 'Tolima' }}"></div>
        <div class="cns-f"><label>Matrícula Inmobiliaria</label><input type="text" id="prop_enrollment" name="property[enrollment]" value="{{ $prop['enrollment'] ?? '' }}"></div>
    </div>

    {{-- BLOQUE PROPIEDAD HORIZONTAL (VISIBLE CUANDO has_ph == Si) --}}
    <div id="cnsPhBox" class="cns-box" style="background:#f0f9ff;border-color:#bae6fd;margin-bottom:0;{{ $currentPh === 'Si' ? '' : 'display:none;' }}">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
            <div style="font-size:12.5px;font-weight:800;color:#0369a1;display:flex;align-items:center;gap:6px;">
                <i class="material-icons" style="font-size:17px;">domain</i> Datos de la Copropiedad / Propiedad Horizontal (Ley 675 de 2001)
            </div>
            <a href="{{ route('backoffice.copropiedades.index') }}" target="_blank" style="font-size:11.5px;font-weight:700;color:#1b5e20;text-decoration:none;">
                <i class="material-icons" style="font-size:14px;vertical-align:middle;">open_in_new</i> Directorio Copropiedades P.H.
            </a>
        </div>
        @if(!empty($copropiedades) && $copropiedades->count() > 0)
            <div class="cns-f" style="margin-bottom:10px;">
                <label for="cns_copropiedad_id">Auto-rellenar desde Copropiedad P.H. Registrada (Tolima / Colombia)</label>
                <select id="cns_copropiedad_id" name="property[copropiedad_id]" class="browser-default">
                    <option value="">-- Seleccionar copropiedad registrada o diligenciar manualmente --</option>
                    @foreach($copropiedades as $copOpt)
                        @php
                            $cCity = optional($copOpt->city)->city_name;
                            $cNit  = $copOpt->nit ? (' · NIT ' . $copOpt->nit) : '';
                            $cAdm  = $copOpt->admin_name ? (' · Adm: ' . \Illuminate\Support\Str::limit($copOpt->admin_name, 26)) : '';
                        @endphp
                        <option value="{{ $copOpt->id }}" {{ (int) ($prop['copropiedad_id'] ?? 0) === (int) $copOpt->id ? 'selected' : '' }}>
                            {{ $copOpt->complex_name }}{{ $cCity ? ' (' . $cCity . ')' : '' }}{{ $cNit }}{{ $cAdm }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="cns-g3">
            <div class="cns-f"><label>Nombre del Conjunto / Edificio P.H.</label><input type="text" id="prop_ph_name" name="property[ph_name]" value="{{ $prop['ph_name'] ?? '' }}" placeholder="Ej: Conjunto Residencial Bio Santa Cruz P.H."></div>
            <div class="cns-f"><label>NIT de la Propiedad Horizontal</label><input type="text" id="prop_ph_nit" name="property[ph_nit]" value="{{ $prop['ph_nit'] ?? '' }}" placeholder="Ej: 901.234.567-8"></div>
            <div class="cns-f"><label>Administrador(a) de la P.H.</label><input type="text" id="prop_ph_admin" name="property[ph_admin_name]" value="{{ $prop['ph_admin_name'] ?? '' }}" placeholder="Nombre del administrador o empresa"></div>
        </div>
    </div>
</div>

{{-- SECCIÓN 3: TITULAR, CODEUDOR Y PROPIETARIO --}}
<div class="cns-sec">
    <h6 class="cns-sec-h"><i class="material-icons green-text text-darken-3">group</i> 3. Personas Relacionadas (Titular, Deudor Solidario y Propietario)</h6>

    <div class="cns-box">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
            <strong style="font-size:13px;color:#0f291e;">Titular Principal (<span id="lblSubjectRole">{{ $types[$currentType]['subject_role'] ?? 'Titular' }}</span>)</strong>
            <select id="cns_subject_user" name="subject_user_id" class="browser-default" style="max-width:300px;height:35px;border:1px solid #cbd5e1;border-radius:8px;padding:0 10px;font-size:12.5px;background:#fff;">
                <option value="">Auto-rellenar desde usuario BD...</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ (int) old('subject_user_id', $certificate->subject_user_id) === (int) $u->id ? 'selected' : '' }}>
                        {{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }} {{ $u->document ? '(' . $u->document . ')' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="cns-g4">
            <div class="cns-f"><label>Nombre Completo *</label><input type="text" id="sub_name" name="subject[name]" value="{{ $sub['name'] ?? '' }}" placeholder="Nombre completo"></div>
            <div class="cns-f"><label>Tipo Doc.</label><input type="text" id="sub_doc_type" name="subject[doc_type]" value="{{ $sub['doc_type'] ?? 'C.C.' }}"></div>
            <div class="cns-f"><label>Número Documento *</label><input type="text" id="sub_doc_number" name="subject[doc_number]" value="{{ $sub['doc_number'] ?? '' }}"></div>
            <div class="cns-f"><label>Lugar Expedición</label><input type="text" id="sub_expedition" name="subject[expedition]" value="{{ $sub['expedition'] ?? 'Ibagué' }}"></div>
            <div class="cns-f"><label>Celular / WhatsApp</label><input type="text" id="sub_phone" name="subject[phone]" value="{{ $sub['phone'] ?? '' }}"></div>
            <div class="cns-f" style="grid-column: span 2;"><label>Correo Electrónico</label><input type="email" id="sub_email" name="subject[email]" value="{{ $sub['email'] ?? '' }}"></div>
            <div class="cns-f"><label>Rol / Calidad</label><input type="text" id="sub_role" name="subject[role]" value="{{ $sub['role'] ?? ($types[$currentType]['subject_role'] ?? 'Titular') }}"></div>
        </div>
    </div>

    <div class="cns-g2">
        <div class="cns-box" style="margin-bottom:0;background:#fffbeb;border-color:#fde68a;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:10px;">
                <strong style="font-size:12.5px;color:#92400e;">Deudor Solidario / Codeudor (Opcional)</strong>
                <select id="cns_codebtor_user" name="co_debtor_user_id" class="browser-default" style="max-width:220px;height:32px;border:1px solid #fcd34d;border-radius:8px;padding:0 8px;font-size:12px;background:#fff;">
                    <option value="">Auto-rellenar...</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ (int) old('co_debtor_user_id', $certificate->co_debtor_user_id) === (int) $u->id ? 'selected' : '' }}>
                            {{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="cns-g2">
                <div class="cns-f"><label>Nombre Codeudor</label><input type="text" id="cod_name" name="co_debtor[name]" value="{{ $cod['name'] ?? '' }}"></div>
                <div class="cns-f"><label>Documento</label><input type="text" id="cod_doc_number" name="co_debtor[doc_number]" value="{{ $cod['doc_number'] ?? '' }}"></div>
                <input type="hidden" id="cod_doc_type" name="co_debtor[doc_type]" value="{{ $cod['doc_type'] ?? 'C.C.' }}">
            </div>
        </div>

        <div class="cns-box" style="margin-bottom:0;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:10px;">
                <strong style="font-size:12.5px;color:#0f291e;">Propietario del Inmueble (Opcional)</strong>
                <select id="cns_owner_user" name="owner_user_id" class="browser-default" style="max-width:220px;height:32px;border:1px solid #cbd5e1;border-radius:8px;padding:0 8px;font-size:12px;background:#fff;">
                    <option value="">Auto-rellenar...</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ (int) old('owner_user_id', $certificate->owner_user_id) === (int) $u->id ? 'selected' : '' }}>
                            {{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="cns-g2">
                <div class="cns-f"><label>Nombre Propietario</label><input type="text" id="own_name" name="owner[name]" value="{{ $own['name'] ?? '' }}"></div>
                <div class="cns-f"><label>Documento</label><input type="text" id="own_doc_number" name="owner[doc_number]" value="{{ $own['doc_number'] ?? '' }}"></div>
                <input type="hidden" id="own_doc_type" name="owner[doc_type]" value="{{ $own['doc_type'] ?? 'C.C.' }}">
            </div>
        </div>
    </div>
</div>

{{-- SECCIÓN 4: CHECKLIST DE VERIFICACIÓN Y DETALLES ESPECÍFICOS --}}
<div class="cns-sec">
    <h6 class="cns-sec-h"><i class="material-icons green-text text-darken-3">fact_check</i> 4. Checklist de Verificación, Servicios Públicos y Datos del Certificado</h6>

    <div class="cns-chk-grid" style="margin-bottom:14px;">
        <label class="cns-chk-pill"><input type="checkbox" name="checklist[canons_ok]" value="1" {{ !empty($chk['canons_ok']) ? 'checked' : '' }}> Cánones al día</label>
        <label class="cns-chk-pill"><input type="checkbox" name="checklist[services_ok]" value="1" {{ !empty($chk['services_ok']) ? 'checked' : '' }}> Servicios públicos al día (Ley 142)</label>
        <label class="cns-chk-pill"><input type="checkbox" name="checklist[inventory_ok]" value="1" {{ !empty($chk['inventory_ok']) ? 'checked' : '' }}> Inventario verificado a satisfacción</label>
        <label class="cns-chk-pill"><input type="checkbox" name="checklist[keys_ok]" value="1" {{ !empty($chk['keys_ok']) ? 'checked' : '' }}> Llaves completas entregadas</label>
        <label class="cns-chk-pill"><input type="checkbox" name="checklist[policy_ok]" value="1" {{ !empty($chk['policy_ok']) ? 'checked' : '' }}> Póliza / codeudor liberado</label>
        <label class="cns-chk-pill" style="background:#f0f9ff;border-color:#bae6fd;"><input type="checkbox" id="chk_ph_admin" name="checklist[ph_admin_ok]" value="1" {{ !empty($chk['ph_admin_ok']) ? 'checked' : '' }}> Administración P.H. al día (Ley 675)</label>
        <label class="cns-chk-pill" style="background:#f0f9ff;border-color:#bae6fd;"><input type="checkbox" id="chk_ph_fines" name="checklist[ph_fines_ok]" value="1" {{ !empty($chk['ph_fines_ok']) ? 'checked' : '' }}> Sin multas P.H. / tags devueltos</label>
    </div>

    <div id="cnsPubServicesInfo" style="margin-bottom:14px;padding:10px 13px;border-radius:10px;background:#f0fdf4;border:1px dashed #86efac;font-size:12px;color:#14532d;{{ empty($pubServicesList) ? 'display:none;' : '' }}">
        <strong><i class="material-icons tiny" style="vertical-align:middle;">bolt</i> Servicios Públicos vinculados automáticamente al inmueble:</strong>
        <span id="cnsPubServicesSummary">
            @foreach($pubServicesList as $ps)
                {{ ($ps['type_label'] ?? 'Servicio') . ': ' . ($ps['provider_name'] ?? '') . ($ps['account_code'] ? ' (' . $ps['account_code'] . ')' : '') }}{{ !$loop->last ? ' · ' : '' }}
            @endforeach
        </span>
    </div>

    <div class="cns-g4" style="margin-bottom:12px;">
        <div class="cns-f"><label>Radicado Contrato Ref.</label><input type="text" id="det_contract_code" name="details[contract_code]" value="{{ $det['contract_code'] ?? '' }}" placeholder="Ej: ARR-2026-0001"></div>
        <div class="cns-f"><label>Código Inventario Ref.</label><input type="text" id="det_inventory_code" name="details[inventory_code]" value="{{ $det['inventory_code'] ?? '' }}" placeholder="Ej: INV-2026-0001"></div>
        <div class="cns-f"><label>Período Desde</label><input type="date" id="det_period_from" name="details[period_from]" value="{{ $det['period_from'] ?? '' }}"></div>
        <div class="cns-f"><label>Período Hasta</label><input type="date" id="det_period_to" name="details[period_to]" value="{{ $det['period_to'] ?? date('Y-m-d') }}"></div>

        <div class="cns-f"><label>Canon Mensual ($ COP)</label><input type="number" step="1" min="0" id="det_monthly_canon" name="details[monthly_canon]" value="{{ $det['monthly_canon'] ?? 0 }}"></div>
        <div class="cns-f"><label>Valor Total Certificado ($ COP)</label><input type="number" step="1" min="0" id="det_total_amount" name="details[total_amount]" value="{{ $det['total_amount'] ?? 0 }}"></div>
        <div class="cns-f"><label>Comisión / Honorarios ($ COP)</label><input type="number" step="1" min="0" id="det_commission_amount" name="details[commission_amount]" value="{{ $det['commission_amount'] ?? 0 }}"></div>
        <div class="cns-f">
            <label>Destinación</label>
            <select id="det_destinacion" name="details[destinacion]" class="browser-default">
                @foreach(['Vivienda Urbana (Ley 820 de 2003)', 'Local Comercial (Arts. 518–524 C. de Co.)', 'Oficina / Consultorio', 'Bodega / Industrial'] as $dst)
                    <option value="{{ $dst }}" {{ ($det['destinacion'] ?? '') === $dst ? 'selected' : '' }}>{{ $dst }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- CAMPOS CONDICIONALES COMPACTOS SEGÚN TIPO --}}
    <div class="cns-g3" style="margin-bottom:10px;">
        <div class="cns-f">
            <label>Comportamiento de Pago (Buen Arrendatario)</label>
            <input type="text" name="details[payment_behavior]" value="{{ $det['payment_behavior'] ?? 'Excelente — Pago oportuno y cumplimiento íntegro de obligaciones' }}">
        </div>
        <div class="cns-f">
            <label>Perspectiva Certificación DIAN / Bancos</label>
            <select name="details[cert_perspective]" class="browser-default">
                @foreach(['Propietario (Ingresos recibidos por arrendamiento)', 'Arrendatario (Cánones pagados por arrendamiento)'] as $cp)
                    <option value="{{ $cp }}" {{ ($det['cert_perspective'] ?? '') === $cp ? 'selected' : '' }}>{{ $cp }}</option>
                @endforeach
            </select>
        </div>
        <div class="cns-f">
            <label>Tipo de Notificación / Preaviso (IPC / Terminación)</label>
            <select name="details[notice_mode]" class="browser-default">
                @foreach(['Incremento Anual de Canon de Arrendamiento (IPC DANE — Art. 20 Ley 820 de 2003)', 'Preaviso Legal de Terminación / No Prórroga (Art. 22 Ley 820 de 2003)', 'Desahucio Comercial (Art. 520 Código de Comercio — 6 meses)'] as $nm)
                    <option value="{{ $nm }}" {{ ($det['notice_mode'] ?? '') === $nm ? 'selected' : '' }}>{{ $nm }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="cns-g4" style="margin-bottom:10px;">
        <div class="cns-f"><label>IPC (%) · Incremento</label><input type="text" name="details[ipc_pct]" value="{{ $det['ipc_pct'] ?? '5.10' }}" placeholder="5.10"></div>
        <div class="cns-f"><label>Fecha Mudanza / Visita</label><input type="date" name="details[move_date]" value="{{ $det['move_date'] ?? date('Y-m-d') }}"></div>
        <div class="cns-f"><label>Horario Mudanza / Placa</label><input type="text" name="details[move_hours]" value="{{ $det['move_hours'] ?? '8:00 a.m. a 5:00 p.m.' }}"></div>
        <div class="cns-f"><label>Placa Vehículo / Servicio</label><input type="text" name="details[move_vehicle_plate]" value="{{ $det['move_vehicle_plate'] ?? '' }}" placeholder="Ej: ABC-123 / Pintor Prof."></div>
    </div>

    <div class="cns-g2">
        <div class="cns-f">
            <label>Detalle Llaves / Servicio / Texto Personalizado</label>
            <input type="text" name="details[service_name]" value="{{ $det['service_name'] ?? '' }}" placeholder="Ej: Servicio de Avalúo R.A.A. / Pintor Profesional / 3 juegos de llaves...">
        </div>
        <div class="cns-f">
            <label>Observaciones o Salvedades Específicas (se incluyen al pie)</label>
            <input type="text" name="observations" value="{{ old('observations', $certificate->observations) }}" placeholder="Ej: Salvedad sobre factura de acueducto ciclo pendiente...">
        </div>
    </div>
</div>

{{-- SECCIÓN 5: COMPILACIÓN EN VIVO Y FIRMA GERENCIAL --}}
<div class="cns-sec">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">
        <h6 style="margin:0;font-size:15px;font-weight:800;color:#0f291e;display:flex;align-items:center;gap:8px;">
            <i class="material-icons green-text text-darken-3">stars</i> 5. Texto Jurídico Oficial y Firma Gerencial
        </h6>
        <button type="button" id="btnCompileCert" class="btn waves-effect waves-light amber darken-2 black-text" style="border-radius:10px;text-transform:none;font-weight:800;">
            <i class="material-icons">flash_on</i><span>Generar / Actualizar Redacción Jurídica</span>
        </button>
    </div>

    <div id="cnsCompileStatus" style="display:none;margin-bottom:10px;padding:10px 14px;border-radius:10px;font-size:12.5px;font-weight:700;"></div>

    <div id="cnsBodyVisual" class="cns-editor" contenteditable="true">{!! $currentBody !!}</div>
    <textarea id="cnsBodyTextarea" name="body_html" style="display:none;">{{ $currentBody }}</textarea>

    <div class="cns-g3" style="margin-top:14px;">
        <div class="cns-f">
            <label for="cns_inc_sig">¿Incluir Firma del Gerente en PDF?</label>
            <select id="cns_inc_sig" name="include_manager_signature" class="browser-default">
                <option value="Si" {{ old('include_manager_signature', $certificate->include_manager_signature ?: 'Si') === 'Si' ? 'selected' : '' }}>Sí · Incluir firma oficial de Fernando Pérez</option>
                <option value="No" {{ old('include_manager_signature', $certificate->include_manager_signature) === 'No' ? 'selected' : '' }}>No · Dejar espacio en blanco para firma física/electrónica</option>
            </select>
        </div>
        <div class="cns-f">
            <label>Nombre Firmante</label>
            <input type="text" name="signer_name" value="{{ old('signer_name', $certificate->signer_name ?: \App\Services\CorporateSignatureService::MANAGER_NAME) }}">
        </div>
        <div class="cns-f">
            <label>Cargo Firmante</label>
            <input type="text" name="signer_title" value="{{ old('signer_title', $certificate->signer_title ?: \App\Services\CorporateSignatureService::MANAGER_TITLE) }}">
        </div>
    </div>
</div>

<div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:10px;">
    <a href="{{ route('backoffice.juridica.constancias.index') }}" class="btn-flat waves-effect" style="border:1px solid #cbd5e1;border-radius:10px;text-transform:none;font-weight:700;color:#334155;">Cancelar</a>
    <button type="submit" class="btn waves-effect waves-light green darken-3 white-text" style="border-radius:10px;text-transform:none;font-weight:800;padding:0 26px;">
        <i class="material-icons left">save</i>{{ $submitLabel ?? 'Emitir y Guardar Constancia' }}
    </button>
</div>

<script>
(function () {
    var typesMap = @json($types);
    var propertiesMap = @json($propertiesPayload);
    var copropiedadesMap = @json($copropiedadesPayload ?? []);
    var usersMap = @json($usersPayload);
    var contractsMap = @json($contractsPayload);

    function applyCopropiedad(cid) {
        var c = copropiedadesMap[cid];
        if (!c) return;
        var setVal = function (id, val) { var el = document.getElementById(id); if (el) el.value = val || ''; };
        setVal('prop_ph_name', c.name);
        setVal('prop_ph_nit', c.nit);
        setVal('prop_ph_admin', c.admin_name);
        if (c.city && !document.getElementById('prop_city').value.trim()) setVal('prop_city', c.city);
        if (c.state && !document.getElementById('prop_state').value.trim()) setVal('prop_state', c.state);
        var phSel = document.getElementById('cns_has_ph');
        if (phSel && phSel.value !== 'Si') {
            phSel.value = 'Si';
            phSel.dispatchEvent(new Event('change'));
        }
    }

    var copSelectEl = document.getElementById('cns_copropiedad_id');
    if (copSelectEl) {
        copSelectEl.addEventListener('change', function () { applyCopropiedad(this.value); });
    }

    var visual = document.getElementById('cnsBodyVisual');
    var hiddenArea = document.getElementById('cnsBodyTextarea');
    function syncVisual() { hiddenArea.value = visual.innerHTML; }
    visual.addEventListener('input', syncVisual);

    function togglePhUI(isPh) {
        var box = document.getElementById('cnsPhBox');
        if (box) box.style.display = isPh ? 'block' : 'none';
    }

    document.getElementById('cns_has_ph').addEventListener('change', function () {
        var isPh = this.value === 'Si';
        togglePhUI(isPh);
        var chkA = document.getElementById('chk_ph_admin');
        var chkF = document.getElementById('chk_ph_fines');
        if (chkA) chkA.checked = isPh;
        if (chkF) chkF.checked = isPh;
    });

    document.getElementById('cns_type').addEventListener('change', function () {
        var meta = typesMap[this.value];
        if (!meta) return;
        document.getElementById('cns_title').value = meta.label;
        document.getElementById('cns_legal_basis').value = meta.law;
        document.getElementById('cnsTypeDesc').textContent = meta.desc;
        document.getElementById('lblSubjectRole').textContent = meta.subject_role;
        document.getElementById('sub_role').value = meta.subject_role;
        var phSel = document.getElementById('cns_has_ph');
        phSel.value = meta.default_ph || 'No';
        phSel.dispatchEvent(new Event('change'));
    });

    function fillUser(prefix, uid) {
        var u = usersMap[uid];
        if (!u) return;
        var setIf = function (id, val) { var el = document.getElementById(id); if (el && val) el.value = val; };
        setIf(prefix + '_name', u.name);
        setIf(prefix + '_doc_type', u.doc_type);
        setIf(prefix + '_doc_number', u.doc_number);
        setIf(prefix + '_phone', u.phone);
        setIf(prefix + '_email', u.email);
    }

    document.getElementById('cns_subject_user').addEventListener('change', function () { fillUser('sub', this.value); });
    document.getElementById('cns_codebtor_user').addEventListener('change', function () { fillUser('cod', this.value); });
    document.getElementById('cns_owner_user').addEventListener('change', function () { fillUser('own', this.value); });

    function applyProperty(pid) {
        var p = propertiesMap[pid];
        if (!p) return;
        var setIf = function (id, val) { var el = document.getElementById(id); if (el && val !== undefined && val !== null) el.value = val; };
        setIf('prop_code', p.code);
        setIf('prop_category', p.category);
        setIf('prop_address', p.address);
        setIf('prop_neighborhood', p.neighborhood);
        setIf('prop_city', p.city);
        setIf('prop_state', p.state);
        setIf('prop_enrollment', p.enrollment);
        if (p.rental_price > 0) {
            var mc = document.getElementById('det_monthly_canon');
            if (mc && (!mc.value || parseFloat(mc.value) <= 0)) mc.value = p.rental_price;
        }
        if (p.has_admin_fee || p.ph_name) {
            var phSel = document.getElementById('cns_has_ph');
            if (phSel && phSel.value === 'No') {
                phSel.value = 'Si';
                phSel.dispatchEvent(new Event('change'));
            }
            if (p.copropiedad_id && copSelectEl) {
                copSelectEl.value = p.copropiedad_id;
            }
            if (p.ph_name) setIf('prop_ph_name', p.ph_name);
            if (p.ph_nit) setIf('prop_ph_nit', p.ph_nit);
            if (p.ph_admin_name) setIf('prop_ph_admin', p.ph_admin_name);
        }
        if (p.tenant_id && !document.getElementById('sub_name').value.trim()) {
            document.getElementById('cns_subject_user').value = p.tenant_id;
            fillUser('sub', p.tenant_id);
        }
        if (p.owner_id && !document.getElementById('own_name').value.trim()) {
            document.getElementById('cns_owner_user').value = p.owner_id;
            fillUser('own', p.owner_id);
        }
        if (p.debtor_id && !document.getElementById('cod_name').value.trim()) {
            document.getElementById('cns_codebtor_user').value = p.debtor_id;
            fillUser('cod', p.debtor_id);
        }
        var psBox = document.getElementById('cnsPubServicesInfo');
        var psSum = document.getElementById('cnsPubServicesSummary');
        if (psBox && psSum && Array.isArray(p.public_services) && p.public_services.length > 0) {
            psSum.textContent = p.public_services.map(function (s) {
                return (s.type_label || 'Servicio') + ': ' + (s.provider_name || '') + (s.account_code ? ' (' + s.account_code + ')' : '');
            }).join(' · ');
            psBox.style.display = 'block';
        } else if (psBox) {
            psBox.style.display = 'none';
        }
    }

    document.getElementById('cns_property_id').addEventListener('change', function () { applyProperty(this.value); });

    document.getElementById('cns_contract_id').addEventListener('change', function () {
        var c = contractsMap[this.value];
        if (!c) return;
        document.getElementById('det_contract_code').value = c.code || '';
        if (c.amount > 0) document.getElementById('det_monthly_canon').value = c.amount;
        if (c.commission_amount > 0) document.getElementById('det_commission_amount').value = c.commission_amount;
        if (c.start_date) document.getElementById('det_period_from').value = c.start_date;
        if (c.end_date) document.getElementById('det_period_to').value = c.end_date;
        if (c.secondary && c.secondary.name) {
            document.getElementById('sub_name').value = c.secondary.name;
            if (c.secondary.doc_number) document.getElementById('sub_doc_number').value = c.secondary.doc_number;
            if (c.secondary.phone) document.getElementById('sub_phone').value = c.secondary.phone;
            if (c.secondary.email) document.getElementById('sub_email').value = c.secondary.email;
        }
        if (c.primary && c.primary.name) {
            document.getElementById('own_name').value = c.primary.name;
            if (c.primary.doc_number) document.getElementById('own_doc_number').value = c.primary.doc_number;
        }
        if (c.guarantor && c.guarantor.name) {
            document.getElementById('cod_name').value = c.guarantor.name;
            if (c.guarantor.doc_number) document.getElementById('cod_doc_number').value = c.guarantor.doc_number;
        }
        if (c.property_id) {
            document.getElementById('cns_property_id').value = c.property_id;
            applyProperty(c.property_id);
        }
        if (c.admin_fee > 0) {
            var phSel = document.getElementById('cns_has_ph');
            phSel.value = 'Si';
            phSel.dispatchEvent(new Event('change'));
        }
    });

    document.getElementById('cns_inventory_id').addEventListener('change', function () {
        var opt = this.options[this.selectedIndex];
        if (opt && opt.getAttribute('data-code')) {
            document.getElementById('det_inventory_code').value = opt.getAttribute('data-code');
        }
    });

    document.getElementById('btnCompileCert').addEventListener('click', function () {
        var btn = this;
        var st = document.getElementById('cnsCompileStatus');
        var form = btn.closest('form');
        syncVisual();
        btn.disabled = true;

        var fd = new FormData(form);
        fd.delete('_method');

        fetch("{{ route('backoffice.juridica.constancias.compile_ajax') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: fd
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            st.style.display = 'block';
            if (res.ok && res.data.success) {
                visual.innerHTML = res.data.html;
                syncVisual();
                st.style.background = '#dcfce7';
                st.style.color = '#166534';
                st.style.border = '1px solid #86efac';
                st.textContent = '✓ Redacción jurídica generada con marco legal vigente (' + (res.data.legal_basis || 'Colombia 2026') + '). Puedes editar cualquier párrafo antes de guardar.';
            } else {
                st.style.background = '#fef2f2';
                st.style.color = '#991b1b';
                st.textContent = (res.data && res.data.message) ? res.data.message : 'No se pudo generar la redacción.';
            }
        })
        .catch(function () {
            st.style.display = 'block';
            st.style.background = '#fef2f2';
            st.style.color = '#991b1b';
            st.textContent = 'Error de conexión al generar el texto jurídico.';
        })
        .finally(function () { btn.disabled = false; });
    });

    var formEl = visual.closest('form');
    if (formEl) {
        formEl.addEventListener('submit', syncVisual);
    }
})();
</script>
