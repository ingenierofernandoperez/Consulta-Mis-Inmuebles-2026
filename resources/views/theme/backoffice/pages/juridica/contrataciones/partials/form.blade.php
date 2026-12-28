@php
    $parties = $contract->partiesArray();
    $p1 = old('parties.primary', $parties['primary'] ?? []);
    $p2 = old('parties.secondary', $parties['secondary'] ?? []);
    $gu = old('parties.guarantor', $parties['guarantor'] ?? []);
    $fin = old('financial', $contract->financialArray());
    $currentType = old('contract_type', $contract->contract_type ?: 'venta');
    $currentRendered = old('rendered_html', $contract->rendered_html ?? '');
@endphp

<style>
    .ctr-sec { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 20px; margin-bottom: 18px; box-shadow: 0 4px 12px rgba(15,23,42,.03); }
    .ctr-sec-h { font-size: 15px; font-weight: 800; color: #0f291e; margin: 0 0 14px; display: flex; align-items: center; gap: 8px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; }
    .ctr-type-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 11px; margin-bottom: 16px; }
    @media (max-width: 1280px) { .ctr-type-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 860px) { .ctr-type-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 575px) { .ctr-type-grid { grid-template-columns: 1fr; } }
    .ctr-type-opt { border: 2px solid #e2e8f0; border-radius: 14px; padding: 13px 14px; cursor: pointer; transition: all .15s; background: #fff; }
    .ctr-type-opt:hover { border-color: #94a3b8; }
    .ctr-type-opt.selected { border-color: #15803d; background: #f0fdf4; box-shadow: 0 6px 16px rgba(21,128,61,.14); }
    .ctr-type-opt input { display: none; }

    .ctr-g2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .ctr-g3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
    .ctr-g4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    @media (max-width: 991px) { .ctr-g3, .ctr-g4 { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .ctr-g2, .ctr-g3, .ctr-g4 { grid-template-columns: 1fr; } }

    .ctr-f label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; }
    .ctr-f input[type="text"], .ctr-f input[type="number"], .ctr-f input[type="email"], .ctr-f input[type="date"], .ctr-f select, .ctr-f textarea {
        width: 100% !important; box-sizing: border-box !important; border: 1px solid #cbd5e1 !important; border-radius: 10px !important;
        padding: 9px 12px !important; height: auto !important; margin: 0 !important; font-size: 13.5px !important; color: #0f172a !important; background: #fff !important;
    }
    .ctr-f input:focus, .ctr-f select:focus, .ctr-f textarea:focus { border-color: #16a34a !important; box-shadow: 0 0 0 3px rgba(22,163,74,.14) !important; outline: none; }

    .ctr-party-box { border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; background: #f8fafc; margin-bottom: 14px; }
    .ctr-party-hdr { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 12px; }
    .ctr-doc-editor {
        min-height: 430px; max-height: 680px; overflow-y: auto; padding: 26px 32px; background: #fff;
        border: 1px solid #cbd5e1; border-radius: 12px; font-family: Georgia, "Times New Roman", serif;
        font-size: 14.5px; line-height: 1.65; color: #111827; outline: none;
    }
    .ctr-doc-editor h2, .ctr-doc-editor h3 { font-family: Arial, sans-serif; color: #0f291e; }
    .ctr-doc-editor p { text-align: justify; margin-bottom: 11px; }
    .ctr-specific-pane { display: none; }
    .ctr-specific-pane.active { display: block; }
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

{{-- SECCIÓN 1: PILAR Y PLANTILLA --}}
<div class="ctr-sec">
    <h6 class="ctr-sec-h"><i class="material-icons green-text text-darken-3">gavel</i> 1. Tipo de Contratación y Modelo Dinámico</h6>

    <div class="ctr-type-grid" id="ctrTypeCards">
        @foreach($contractTypes as $tKey => $meta)
            <label class="ctr-type-opt {{ $currentType === $tKey ? 'selected' : '' }}" data-type="{{ $tKey }}">
                <input type="radio" name="contract_type" value="{{ $tKey }}" {{ $currentType === $tKey ? 'checked' : '' }}>
                <div style="display:flex;align-items:center;gap:9px;">
                    <span style="width:36px;height:36px;border-radius:10px;background:{{ $meta['bg'] }};color:{{ $meta['color'] }};display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="material-icons" style="font-size:20px;">{{ $meta['icon'] }}</i>
                    </span>
                    <div>
                        <div style="font-size:13.5px;font-weight:800;color:#0f172a;">{{ $meta['label'] }}</div>
                        <div style="font-size:10.5px;color:#64748b;line-height:1.25;">{{ \Illuminate\Support\Str::limit($meta['law'], 42) }}</div>
                    </div>
                </div>
            </label>
        @endforeach
    </div>

    <div class="ctr-g3">
        <div class="ctr-f" style="grid-column: span 2;">
            <label for="ctr_title">Título / Objeto de la Contratación *</label>
            <input type="text" id="ctr_title" name="title" value="{{ old('title', $contract->title) }}" required placeholder="Ej: Promesa de Compraventa Apto 402 Edificio La Pola">
        </div>
        <div class="ctr-f">
            <label for="ctr_status">Estado del Expediente *</label>
            <select id="ctr_status" name="status" class="browser-default" required>
                @foreach($statusMeta as $stKey => $st)
                    <option value="{{ $stKey }}" {{ old('status', $contract->status ?: 'borrador') === $stKey ? 'selected' : '' }}>{{ $st['label'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="ctr-g3" style="margin-top:14px;">
        <div class="ctr-f" style="grid-column: span 2;">
            <label for="ctr_template_id">Plantilla Jurídica Dinámica (Biblioteca)</label>
            <select id="ctr_template_id" name="template_id" class="browser-default">
                <option value="">-- Selecciona un modelo jurídico para compilar --</option>
                @foreach($templates as $tpl)
                    @php
                        $badge = $tpl->status === 'publicado' ? '★ LISTO' : ($tpl->status === 'parametrizado' ? '● PARAMETRIZADO' : '○ Pendiente');
                    @endphp
                    <option value="{{ $tpl->id }}"
                            data-cat="{{ $tpl->contracting_category }}"
                            data-status="{{ $tpl->status }}"
                            {{ (int) old('template_id', $contract->template_id) === (int) $tpl->id ? 'selected' : '' }}>
                        [{{ $badge }}] {{ $tpl->code }} — {{ \Illuminate\Support\Str::limit($tpl->title, 95) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="ctr-f">
            <label for="ctr_agency_id">Inmobiliaria / Agencia</label>
            <select id="ctr_agency_id" name="agency_id" class="browser-default">
                @foreach($agencies as $ag)
                    <option value="{{ $ag->id }}" {{ (int) old('agency_id', $contract->agency_id) === (int) $ag->id ? 'selected' : '' }}>{{ $ag->name }} ({{ $ag->nit }})</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

{{-- SECCIÓN 2: INMUEBLE --}}
<div class="ctr-sec">
    <h6 class="ctr-sec-h"><i class="material-icons green-text text-darken-3">location_city</i> 2. Inmueble Objeto de la Contratación (Auto-relleno desde BD)</h6>

    <div class="ctr-g3" style="margin-bottom:12px;">
        <div class="ctr-f" style="grid-column: span 2;">
            <label for="ctr_property_id">Seleccionar Inmueble Registrado (Opcional — auto-rellena datos y precios)</label>
            <select id="ctr_property_id" name="property_id" class="browser-default">
                <option value="">-- Ninguno / Inmueble externo (diligenciar abajo) --</option>
                @foreach($properties as $p)
                    <option value="{{ $p->id }}" {{ (int) old('property_id', $contract->property_id) === (int) $p->id ? 'selected' : '' }}>
                        {{ $p->code }} · {{ \Illuminate\Support\Str::limit($p->title ?: $p->address, 70) }} ({{ optional($p->city)->city_name }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="ctr-f">
            <label for="ctr_agent_id">Agente / Responsable Jurídico</label>
            <select id="ctr_agent_id" name="agent_id" class="browser-default">
                <option value="">-- Seleccionar --</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ (int) old('agent_id', $contract->agent_id ?: auth()->id()) === (int) $u->id ? 'selected' : '' }}>
                        {{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="ctr-g4">
        <div class="ctr-f">
            <label>Dirección del Inmueble</label>
            <input type="text" id="fin_property_address" name="financial[property_address]" value="{{ $fin['property_address'] ?? '' }}" placeholder="Ej: Cra 5 # 12-40 Apto 402">
        </div>
        <div class="ctr-f">
            <label>Barrio / Sector</label>
            <input type="text" id="fin_property_neighborhood" name="financial[property_neighborhood]" value="{{ $fin['property_neighborhood'] ?? '' }}" placeholder="Ej: La Pola">
        </div>
        <div class="ctr-f">
            <label>Folio Matrícula Inmobiliaria</label>
            <input type="text" id="fin_property_matricula" name="financial[property_matricula]" value="{{ $fin['property_matricula'] ?? '' }}" placeholder="Ej: 350-124578">
        </div>
        <div class="ctr-f">
            <label>Cédula / Ficha Catastral</label>
            <input type="text" id="fin_property_cadastral" name="financial[property_cadastral]" value="{{ $fin['property_cadastral'] ?? '' }}" placeholder="Ej: 73001010200340001">
        </div>
    </div>
    <div class="ctr-f" style="margin-top:10px;">
        <label>Linderos / Tradición (opcional, se inserta en @{{inmueble.linderos}})</label>
        <textarea name="financial[property_boundaries]" rows="2" placeholder="Los contenidos en la escritura pública de adquisición y el certificado de tradición y libertad...">{{ $fin['property_boundaries'] ?? '' }}</textarea>
    </div>
</div>

{{-- SECCIÓN 3: PARTES CONTRATANTES --}}
<div class="ctr-sec">
    <h6 class="ctr-sec-h"><i class="material-icons green-text text-darken-3">group</i> 3. Partes Contratantes (Auto-relleno desde Usuarios BD)</h6>

    {{-- PARTE 1 --}}
    <div class="ctr-party-box">
        <div class="ctr-party-hdr">
            <strong style="color:#0f291e;font-size:13.5px;">Parte Principal: <span id="lblPrimaryRole">{{ $contractTypes[$currentType]['primary_role'] }}</span></strong>
            <div style="min-width:280px;">
                <select id="ctr_primary_user" name="primary_party_user_id" class="browser-default" style="height:36px;border:1px solid #cbd5e1;border-radius:8px;padding:0 10px;font-size:12.5px;background:#fff;">
                    <option value="">Auto-rellenar desde usuario registrado...</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ (int) old('primary_party_user_id', $contract->primary_party_user_id) === (int) $u->id ? 'selected' : '' }}>
                            {{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }} {{ $u->document ? '(' . $u->document . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <input type="hidden" id="p1_role" name="parties[primary][role]" value="{{ $p1['role'] ?? $contractTypes[$currentType]['primary_role'] }}">
        <div class="ctr-g4">
            <div class="ctr-f"><label>Nombre Completo / Razón Social</label><input type="text" id="p1_name" name="parties[primary][name]" value="{{ $p1['name'] ?? '' }}"></div>
            <div class="ctr-f"><label>Tipo Doc.</label><input type="text" id="p1_doc_type" name="parties[primary][doc_type]" value="{{ $p1['doc_type'] ?? 'C.C.' }}"></div>
            <div class="ctr-f"><label>Número Documento / NIT</label><input type="text" id="p1_doc_number" name="parties[primary][doc_number]" value="{{ $p1['doc_number'] ?? '' }}"></div>
            <div class="ctr-f"><label>Lugar Expedición</label><input type="text" id="p1_expedition" name="parties[primary][expedition]" value="{{ $p1['expedition'] ?? 'Ibagué' }}"></div>
            <div class="ctr-f"><label>Celular / Teléfono</label><input type="text" id="p1_phone" name="parties[primary][phone]" value="{{ $p1['phone'] ?? '' }}"></div>
            <div class="ctr-f"><label>Correo Electrónico</label><input type="email" id="p1_email" name="parties[primary][email]" value="{{ $p1['email'] ?? '' }}"></div>
            <div class="ctr-f" style="grid-column: span 2;"><label>Dirección de Notificación</label><input type="text" id="p1_address" name="parties[primary][address]" value="{{ $p1['address'] ?? '' }}"></div>
        </div>
    </div>

    {{-- PARTE 2 --}}
    <div class="ctr-party-box">
        <div class="ctr-party-hdr">
            <strong style="color:#0f291e;font-size:13.5px;">Contraparte: <span id="lblSecondaryRole">{{ $contractTypes[$currentType]['secondary_role'] }}</span></strong>
            <div style="min-width:280px;">
                <select id="ctr_secondary_user" name="secondary_party_user_id" class="browser-default" style="height:36px;border:1px solid #cbd5e1;border-radius:8px;padding:0 10px;font-size:12.5px;background:#fff;">
                    <option value="">Auto-rellenar desde usuario registrado...</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ (int) old('secondary_party_user_id', $contract->secondary_party_user_id) === (int) $u->id ? 'selected' : '' }}>
                            {{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }} {{ $u->document ? '(' . $u->document . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <input type="hidden" id="p2_role" name="parties[secondary][role]" value="{{ $p2['role'] ?? $contractTypes[$currentType]['secondary_role'] }}">
        <div class="ctr-g4">
            <div class="ctr-f"><label>Nombre Completo / Razón Social</label><input type="text" id="p2_name" name="parties[secondary][name]" value="{{ $p2['name'] ?? '' }}"></div>
            <div class="ctr-f"><label>Tipo Doc.</label><input type="text" id="p2_doc_type" name="parties[secondary][doc_type]" value="{{ $p2['doc_type'] ?? 'C.C.' }}"></div>
            <div class="ctr-f"><label>Número Documento / NIT</label><input type="text" id="p2_doc_number" name="parties[secondary][doc_number]" value="{{ $p2['doc_number'] ?? '' }}"></div>
            <div class="ctr-f"><label>Lugar Expedición</label><input type="text" id="p2_expedition" name="parties[secondary][expedition]" value="{{ $p2['expedition'] ?? 'Ibagué' }}"></div>
            <div class="ctr-f"><label>Celular / Teléfono</label><input type="text" id="p2_phone" name="parties[secondary][phone]" value="{{ $p2['phone'] ?? '' }}"></div>
            <div class="ctr-f"><label>Correo Electrónico</label><input type="email" id="p2_email" name="parties[secondary][email]" value="{{ $p2['email'] ?? '' }}"></div>
            <div class="ctr-f" style="grid-column: span 2;"><label>Dirección de Notificación</label><input type="text" id="p2_address" name="parties[secondary][address]" value="{{ $p2['address'] ?? '' }}"></div>
        </div>
    </div>

    {{-- CODEUDOR (Opcional / Arriendo) --}}
    <div class="ctr-party-box" style="margin-bottom:0;background:#fffbeb;border-color:#fde68a;">
        <div class="ctr-party-hdr">
            <strong style="color:#92400e;font-size:13px;">Deudor Solidario / Codeudor (Opcional · Recomendado para Arrendamientos)</strong>
            <div style="min-width:280px;">
                <select id="ctr_guarantor_user" name="guarantor_user_id" class="browser-default" style="height:36px;border:1px solid #fcd34d;border-radius:8px;padding:0 10px;font-size:12.5px;background:#fff;">
                    <option value="">Sin codeudor / Auto-rellenar usuario...</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ (int) old('guarantor_user_id', $contract->guarantor_user_id) === (int) $u->id ? 'selected' : '' }}>
                            {{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }} {{ $u->document ? '(' . $u->document . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="ctr-g4">
            <div class="ctr-f"><label>Nombre Completo Codeudor</label><input type="text" id="gu_name" name="parties[guarantor][name]" value="{{ $gu['name'] ?? '' }}"></div>
            <div class="ctr-f"><label>Tipo Doc.</label><input type="text" id="gu_doc_type" name="parties[guarantor][doc_type]" value="{{ $gu['doc_type'] ?? 'C.C.' }}"></div>
            <div class="ctr-f"><label>Número Documento</label><input type="text" id="gu_doc_number" name="parties[guarantor][doc_number]" value="{{ $gu['doc_number'] ?? '' }}"></div>
            <div class="ctr-f"><label>Celular / Teléfono</label><input type="text" id="gu_phone" name="parties[guarantor][phone]" value="{{ $gu['phone'] ?? '' }}"></div>
        </div>
    </div>
</div>

{{-- SECCIÓN 4: CONDICIONES ECONÓMICAS Y ESPECÍFICAS POR PILAR --}}
<div class="ctr-sec">
    <h6 class="ctr-sec-h"><i class="material-icons green-text text-darken-3">payment</i> 4. Condiciones Económicas y Parámetros Específicos</h6>

    <div class="ctr-g4" style="margin-bottom:16px;">
        <div class="ctr-f">
            <label for="ctr_amount" id="lblAmount">Valor Principal ($ COP)</label>
            <input type="number" step="1" min="0" id="ctr_amount" name="amount" value="{{ old('amount', $contract->amount ?: 0) }}">
        </div>
        <div class="ctr-f">
            <label for="ctr_commission_amount">Honorarios / Comisión ($ COP)</label>
            <input type="number" step="1" min="0" id="ctr_commission_amount" name="commission_amount" value="{{ old('commission_amount', $contract->commission_amount ?: 0) }}">
        </div>
        <div class="ctr-f">
            <label for="ctr_start_date">Fecha de Inicio / Suscripción</label>
            <input type="date" id="ctr_start_date" name="start_date" value="{{ old('start_date', $contract->start_date ?: date('Y-m-d')) }}">
        </div>
        <div class="ctr-f">
            <label for="ctr_end_date">Fecha de Terminación / Entrega</label>
            <input type="date" id="ctr_end_date" name="end_date" value="{{ old('end_date', $contract->end_date) }}">
        </div>
    </div>

    {{-- ESPECÍFICOS VENTA --}}
    <div class="ctr-specific-pane {{ $currentType === 'venta' ? 'active' : '' }}" data-pane="venta">
        <div style="font-size:12.5px;font-weight:800;color:#166534;margin-bottom:10px;">Parámetros de Venta / Promesa de Compraventa</div>
        <div class="ctr-g4">
            <div class="ctr-f"><label>Valor de Arras ($ COP)</label><input type="number" step="1" min="0" name="financial[arras_amount]" value="{{ $fin['arras_amount'] ?? 0 }}"></div>
            <div class="ctr-f"><label>Forma de Pago</label><input type="text" name="financial[payment_method]" value="{{ $fin['payment_method'] ?? 'Transferencia bancaria / Crédito hipotecario' }}"></div>
            <div class="ctr-f"><label>Notaría Designada</label><input type="text" name="financial[notary_name]" value="{{ $fin['notary_name'] ?? 'Notaría Primera del Círculo de Ibagué' }}"></div>
            <div class="ctr-f"><label>Fecha Firma Escritura</label><input type="date" name="financial[deed_date]" value="{{ $fin['deed_date'] ?? '' }}"></div>
        </div>
    </div>

    {{-- ESPECÍFICOS ARRIENDO --}}
    <div class="ctr-specific-pane {{ $currentType === 'arriendo' ? 'active' : '' }}" data-pane="arriendo">
        <div style="font-size:12.5px;font-weight:800;color:#1d4ed8;margin-bottom:10px;">Parámetros de Arrendamiento (Ley 820 de 2003 / Cód. Comercio)</div>
        <div class="ctr-g3">
            <div class="ctr-f">
                <label>Destinación del Inmueble</label>
                <select name="financial[destinacion]" class="browser-default">
                    @foreach(['Vivienda Urbana (Ley 820 de 2003)', 'Local Comercial (Arts. 518–524 C. de Co.)', 'Oficina / Consultorio', 'Bodega / Industrial', 'Finca / Recreación'] as $dest)
                        <option value="{{ $dest }}" {{ ($fin['destinacion'] ?? '') === $dest ? 'selected' : '' }}>{{ $dest }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ctr-f"><label>Duración (Meses)</label><input type="number" min="1" name="financial[duration_months]" value="{{ $fin['duration_months'] ?? 12 }}"></div>
            <div class="ctr-f"><label>Día Límite Pago Mensual</label><input type="number" min="1" max="28" name="financial[payment_day]" value="{{ $fin['payment_day'] ?? 5 }}"></div>
            <div class="ctr-f"><label>Cuota Administración ($ COP)</label><input type="number" step="1" min="0" id="fin_admin_fee" name="financial[admin_fee]" value="{{ $fin['admin_fee'] ?? 0 }}"></div>
            <div class="ctr-f"><label>Aseguradora / Afianzadora</label><input type="text" name="financial[insurance_company]" value="{{ $fin['insurance_company'] ?? 'El Libertador / Sura / FianzaCrédito' }}"></div>
            <div class="ctr-f"><label>Número de Póliza / Fianza</label><input type="text" name="financial[policy_number]" value="{{ $fin['policy_number'] ?? '' }}" placeholder="Ej: POL-2026-0094"></div>
        </div>
    </div>

    {{-- ESPECÍFICOS CORRETAJE --}}
    <div class="ctr-specific-pane {{ $currentType === 'corretaje' ? 'active' : '' }}" data-pane="corretaje">
        <div style="font-size:12.5px;font-weight:800;color:#b45309;margin-bottom:10px;">Parámetros de Corretaje / Consignación Inmobiliaria (Art. 1340 C.Co.)</div>
        <div class="ctr-g4">
            <div class="ctr-f">
                <label>Modalidad Exclusividad</label>
                <select name="financial[exclusivity]" class="browser-default">
                    @foreach(['Consignación con Exclusividad', 'Consignación Sin Exclusividad (Abierta)'] as $ex)
                        <option value="{{ $ex }}" {{ ($fin['exclusivity'] ?? '') === $ex ? 'selected' : '' }}>{{ $ex }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ctr-f">
                <label>Operación Encomendada</label>
                <select name="financial[operation_mode]" class="browser-default">
                    @foreach(['Venta', 'Arriendo', 'Venta y Arriendo (Dual)', 'Permuta'] as $op)
                        <option value="{{ $op }}" {{ ($fin['operation_mode'] ?? '') === $op ? 'selected' : '' }}>{{ $op }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ctr-f"><label>% Comisión Pactada (auto-calcula $)</label><input type="number" step="0.1" min="0" max="100" id="fin_commission_pct" name="financial[commission_pct]" value="{{ $fin['commission_pct'] ?? 3 }}"></div>
            <div class="ctr-f"><label>Vigencia Consignación (Días)</label><input type="number" min="15" name="financial[validity_days]" value="{{ $fin['validity_days'] ?? 180 }}"></div>
        </div>
    </div>

    {{-- ESPECÍFICOS AVALÚO R.A.A. --}}
    <div class="ctr-specific-pane {{ $currentType === 'avaluo' ? 'active' : '' }}" data-pane="avaluo">
        <div style="font-size:12.5px;font-weight:800;color:#6d28d9;margin-bottom:10px;">Parámetros de Avalúo Certificado R.A.A. / A.N.A. (Ley 1673/2013 · Decreto 556/2014)</div>
        <div class="ctr-g3">
            <div class="ctr-f">
                <label>Categoría Oficial Decreto 556 de 2014</label>
                <select name="financial[appraisal_category]" class="browser-default">
                    @foreach($appraisalCategories as $cat)
                        <option value="{{ $cat }}" {{ ($fin['appraisal_category'] ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ctr-f">
                <label>Finalidad del Dictamen Valuatorio</label>
                <select name="financial[appraisal_purpose]" class="browser-default">
                    @foreach(['Determinación de Valor Comercial', 'Crédito Hipotecario / Garantía Bancaria', 'Proceso Judicial / Dictamen Pericial (Art. 226 CGP)', 'Sucesión / Liquidación Sociedad Conyugal', 'Normas Internacionales NIIF / Contable', 'Expropiación / Indemnización', 'Cálculo de Canon de Arrendamiento'] as $purp)
                        <option value="{{ $purp }}" {{ ($fin['appraisal_purpose'] ?? '') === $purp ? 'selected' : '' }}>{{ $purp }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ctr-f"><label>No. Inscripción R.A.A. / A.N.A.</label><input type="text" name="financial[raa_number]" value="{{ $fin['raa_number'] ?? 'AVAL-R.A.A. / A.N.A. Vigente — Lonja Colombiana' }}"></div>
            <div class="ctr-f"><label>% Anticipo Previo a Visita</label><input type="number" min="0" max="100" name="financial[advance_pct]" value="{{ $fin['advance_pct'] ?? 50 }}"></div>
            <div class="ctr-f"><label>Plazo de Entrega (Días Hábiles)</label><input type="number" min="1" name="financial[delivery_days]" value="{{ $fin['delivery_days'] ?? 5 }}"></div>
            <div class="ctr-f"><label>Fecha Inspección Técnica</label><input type="date" name="financial[inspection_date]" value="{{ $fin['inspection_date'] ?? date('Y-m-d') }}"></div>
        </div>
    </div>

    {{-- ESPECÍFICOS SERVICIOS PROFESIONALES --}}
    <div class="ctr-specific-pane {{ $currentType === 'servicios_profesionales' ? 'active' : '' }}" data-pane="servicios_profesionales">
        <div style="font-size:12.5px;font-weight:800;color:#0f766e;margin-bottom:10px;">
            Parámetros de Prestación de Servicios Profesionales / Técnicos (Código Civil Arts. 2063–2069 · CST Art. 23 · Ley 1480/2011)
        </div>
        <div class="ctr-g3" style="margin-bottom:12px;">
            <div class="ctr-f" style="grid-column: span 2;">
                <label for="ctr_service_id">Servicio del Portafolio CMI (Auto-rellena objeto, alcance, entregables y tarifa)</label>
                <select id="ctr_service_id" name="service_id" class="browser-default">
                    <option value="">-- Servicio profesional personalizado (diligenciar abajo) --</option>
                    @foreach($services ?? [] as $srv)
                        <option value="{{ $srv->id }}" {{ (int) old('service_id', $contract->service_id ?: ($fin['service_id'] ?? 0)) === (int) $srv->id ? 'selected' : '' }}>
                            {{ $srv->name }} {{ optional($srv->type_service)->name ? '· ' . optional($srv->type_service)->name : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="ctr-f">
                <label for="fin_service_modality">Modalidad de Ejecución y Cobro</label>
                <select id="fin_service_modality" name="financial[service_modality]" class="browser-default">
                    @foreach($serviceModalities ?? \App\Models\LegalContract::SERVICE_MODALITIES as $sMod)
                        <option value="{{ $sMod }}" {{ ($fin['service_modality'] ?? '') === $sMod ? 'selected' : '' }}>{{ $sMod }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="ctr-g4" style="margin-bottom:12px;">
            <div class="ctr-f">
                <label for="fin_service_name">Nombre del Servicio Contratado</label>
                <input type="text" id="fin_service_name" name="financial[service_name]" value="{{ $fin['service_name'] ?? '' }}" placeholder="Ej: Pintor Profesional / Asesoría Jurídica">
            </div>
            <div class="ctr-f">
                <label for="fin_service_category">Especialidad / Categoría</label>
                <input type="text" id="fin_service_category" name="financial[service_category]" value="{{ $fin['service_category'] ?? '' }}" placeholder="Ej: Mantenimiento / Legal / Propiedad Horizontal">
            </div>
            <div class="ctr-f">
                <label for="fin_service_location">Lugar de Prestación del Servicio</label>
                <input type="text" id="fin_service_location" name="financial[service_location]" value="{{ $fin['service_location'] ?? '' }}" placeholder="Ej: Inmueble relacionado / Ibagué / Virtual">
            </div>
            <div class="ctr-f">
                <label for="fin_service_delivery">Plazo de Ejecución / Entrega</label>
                <input type="text" id="fin_service_delivery" name="financial[delivery_days]" value="{{ $fin['delivery_days'] ?? '5 días hábiles' }}" placeholder="Ej: 10 días calendario / Mensual">
            </div>
        </div>
        <div class="ctr-g4" style="margin-bottom:12px;">
            <div class="ctr-f">
                <label>Forma de Pago</label>
                <input type="text" id="fin_service_payment_method" name="financial[payment_method]" value="{{ $fin['payment_method'] ?? 'Transferencia bancaria / PSE contra entrega a satisfacción' }}">
            </div>
            <div class="ctr-f">
                <label>% Anticipo Inicial</label>
                <input type="number" min="0" max="100" name="financial[advance_pct]" value="{{ $fin['advance_pct'] ?? 50 }}">
            </div>
            <div class="ctr-f">
                <label>Garantía de Calidad</label>
                <input type="text" id="fin_service_warranty" name="financial[service_warranty]" value="{{ $fin['service_warranty'] ?? 'Seis (6) meses calendario sobre calidad de ejecución' }}">
            </div>
            <div class="ctr-f">
                <label>% Cláusula Penal (Art. 1592 C.C.)</label>
                <input type="number" min="0" max="100" name="financial[service_penalty_pct]" value="{{ $fin['service_penalty_pct'] ?? 20 }}">
            </div>
        </div>
        <div class="ctr-g2">
            <div class="ctr-f">
                <label for="fin_service_scope">Alcance Técnico y Actividades Cubiertas</label>
                <textarea id="fin_service_scope" name="financial[service_scope]" rows="2" placeholder="Detalle técnico del servicio profesional, especificaciones, insumos, normatividad aplicable...">{{ $fin['service_scope'] ?? '' }}</textarea>
            </div>
            <div class="ctr-f">
                <label for="fin_service_deliverables">Entregables y Criterios de Aceptación</label>
                <textarea id="fin_service_deliverables" name="financial[service_deliverables]" rows="2" placeholder="Ej: Obra finalizada y entregada limpia, informe fotográfico antes/después, acta de recibo a satisfacción...">{{ $fin['service_deliverables'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="ctr-f" style="margin-top:10px;">
            <label>Seguridad Social (PILA / ARL) y Normas de Seguridad Aplicables</label>
            <input type="text" name="financial[service_social_security]" value="{{ $fin['service_social_security'] ?? 'Aportes vigentes a Salud, Pensión y ARL a cargo exclusivo del contratista independiente (Planilla PILA · Ley 1955/2019 · Res. 4272/2021 si aplica alturas).' }}">
        </div>

        {{-- COMISIÓN DE SERVICIOS PROFESIONALES (PORCENTAJE Y/O MONTO FIJO) --}}
        <div style="margin-top:14px;padding:14px 16px;border-radius:12px;background:#f0fdfa;border:1px solid #99f6e4;">
            <div style="font-size:12.5px;font-weight:800;color:#0f766e;margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                <i class="material-icons" style="font-size:17px;">trending_up</i>
                Comisión de Gestión / Intermediación del Servicio (Porcentaje y/o Monto Fijo)
            </div>
            <div class="ctr-g4">
                <div class="ctr-f">
                    <label for="fin_srv_comm_mode">Esquema de Comisión</label>
                    @php $srvCommMode = $fin['service_commission_mode'] ?? 'porcentaje'; @endphp
                    <select id="fin_srv_comm_mode" name="financial[service_commission_mode]" class="browser-default">
                        <option value="porcentaje" {{ $srvCommMode === 'porcentaje' ? 'selected' : '' }}>Porcentaje (%) sobre el servicio</option>
                        <option value="monto_fijo" {{ $srvCommMode === 'monto_fijo' ? 'selected' : '' }}>Monto fijo ($ COP)</option>
                        <option value="mixta" {{ $srvCommMode === 'mixta' ? 'selected' : '' }}>Mixta (% + Monto fijo)</option>
                        <option value="no_aplica" {{ $srvCommMode === 'no_aplica' ? 'selected' : '' }}>Sin comisión / No aplica</option>
                    </select>
                </div>
                <div class="ctr-f">
                    <label for="fin_srv_commission_pct">% Comisión Pactada</label>
                    <input type="number" step="0.1" min="0" max="100" id="fin_srv_commission_pct" name="financial[commission_pct]" value="{{ $fin['commission_pct'] ?? 10 }}" placeholder="Ej: 10">
                </div>
                <div class="ctr-f">
                    <label for="fin_srv_commission_fixed">Comisión Fija / Base ($ COP)</label>
                    <input type="number" step="1" min="0" id="fin_srv_commission_fixed" name="financial[service_commission_fixed]" value="{{ $fin['service_commission_fixed'] ?? 0 }}" placeholder="Ej: 150000">
                </div>
                <div class="ctr-f">
                    <label for="fin_srv_comm_payer">¿Quién asume la comisión?</label>
                    @php
                        $srvPayerOpts = [
                            'El Contratista / Prestador del Servicio (descuento sobre honorarios)',
                            'El Contratante / Cliente (adicional al valor del servicio)',
                            'Partes iguales (50% Contratante / 50% Contratista)',
                            'Incluida dentro del valor total contratado',
                        ];
                    @endphp
                    <select id="fin_srv_comm_payer" name="financial[service_commission_payer]" class="browser-default">
                        @foreach($srvPayerOpts as $po)
                            <option value="{{ $po }}" {{ ($fin['service_commission_payer'] ?? '') === $po ? 'selected' : '' }}>{{ $po }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div id="srvCommSummaryBar" style="margin-top:10px;padding:9px 12px;border-radius:9px;background:#ffffff;border:1px dashed #5eead4;display:flex;flex-wrap:wrap;gap:16px;align-items:center;font-size:12.2px;color:#0f172a;">
                <span><strong>Comisión Total Calculada:</strong> <span id="srvCommCalcTotal" style="color:#0f766e;font-weight:900;">$0 COP</span></span>
                <span><strong>Neto Estimado Contratista:</strong> <span id="srvCommCalcNet" style="color:#166534;font-weight:900;">$0 COP</span></span>
                <span style="color:#64748b;font-size:11.3px;">Sincronizado automáticamente con "Honorarios / Comisión ($ COP)" del expediente y la cláusula 4ª.</span>
            </div>
        </div>
    </div>
</div>

{{-- SECCIÓN 5: COMPILACIÓN Y EDICIÓN DEL CONTRATO --}}
<div class="ctr-sec">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">
        <h6 style="margin:0;font-size:15px;font-weight:800;color:#0f291e;display:flex;align-items:center;gap:8px;">
            <i class="material-icons green-text text-darken-3">stars</i> 5. Documento Compilado y Edición Final
        </h6>
        <button type="button" id="btnCompileContract" class="btn waves-effect waves-light amber darken-2 black-text" style="border-radius:10px;text-transform:none;font-weight:800;">
            <i class="material-icons">flash_on</i><span>Compilar Documento Dinámico con estos Datos</span>
        </button>
    </div>

    <div id="ctrCompileStatus" style="display:none;margin-bottom:10px;padding:10px 14px;border-radius:10px;font-size:12.5px;font-weight:700;"></div>

    <div id="ctrRenderedVisual" class="ctr-doc-editor" contenteditable="true">{!! $currentRendered !!}</div>
    <textarea id="ctrRenderedTextarea" name="rendered_html" style="display:none;">{{ $currentRendered }}</textarea>

    <div class="ctr-g2" style="margin-top:14px;">
        <div class="ctr-f">
            <label for="ctr_attachment">Adjuntar Soporte / Documento Firmado (PDF, Word, Imagen · máx 8MB)</label>
            <input type="file" id="ctr_attachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.dng,.DNG" style="padding:8px !important;">
        </div>
        <div class="ctr-f">
            <label for="ctr_observations">Observaciones Internas del Expediente</label>
            <textarea id="ctr_observations" name="observations" rows="2" placeholder="Notas de seguimiento jurídico, paz y salvos pendientes, radicación notarial...">{{ old('observations', $contract->observations) }}</textarea>
        </div>
    </div>
</div>

<div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:10px;">
    <a href="{{ route('backoffice.juridica.contrataciones.index') }}" class="btn-flat waves-effect" style="border:1px solid #cbd5e1;border-radius:10px;text-transform:none;font-weight:700;color:#334155;">Cancelar</a>
    <button type="submit" class="btn waves-effect waves-light green darken-3 white-text" style="border-radius:10px;text-transform:none;font-weight:800;padding:0 26px;">
        <i class="material-icons left">save</i>{{ $submitLabel ?? 'Guardar Contratación' }}
    </button>
</div>

<script>
(function () {
    var propertiesMap = @json($propertiesPayload);
    var servicesMap = @json($servicesPayload ?? []);
    var usersMap = @json($usersPayload);
    var typesMeta = @json($contractTypes);

    var visual = document.getElementById('ctrRenderedVisual');
    var hiddenArea = document.getElementById('ctrRenderedTextarea');

    function syncVisual() {
        hiddenArea.value = visual.innerHTML;
    }
    visual.addEventListener('input', syncVisual);

    function switchContractType(type, isInit) {
        document.querySelectorAll('#ctrTypeCards .ctr-type-opt').forEach(function (card) {
            var match = card.getAttribute('data-type') === type;
            card.classList.toggle('selected', match);
            var radio = card.querySelector('input[type="radio"]');
            if (radio) radio.checked = match;
        });
        document.querySelectorAll('.ctr-specific-pane').forEach(function (pane) {
            pane.classList.toggle('active', pane.getAttribute('data-pane') === type);
        });
        if (typesMeta[type]) {
            document.getElementById('lblPrimaryRole').textContent = typesMeta[type].primary_role;
            document.getElementById('lblSecondaryRole').textContent = typesMeta[type].secondary_role;
            document.getElementById('p1_role').value = typesMeta[type].primary_role;
            document.getElementById('p2_role').value = typesMeta[type].secondary_role;
        }
        var amountLabels = {
            venta: 'Precio de Compraventa ($ COP)',
            arriendo: 'Canon Mensual ($ COP)',
            corretaje: 'Valor Comercial del Inmueble ($ COP)',
            avaluo: 'Honorarios del Avalúo ($ COP)',
            servicios_profesionales: 'Honorarios / Valor del Servicio ($ COP)'
        };
        document.getElementById('lblAmount').textContent = amountLabels[type] || 'Valor Principal ($ COP)';

        // Evitar envío duplicado de campos con el mismo nombre entre paneles ocultos y activos
        document.querySelectorAll('.ctr-specific-pane').forEach(function (pane) {
            var isActive = pane.getAttribute('data-pane') === type;
            pane.querySelectorAll('input, select, textarea').forEach(function (ctrl) {
                ctrl.disabled = !isActive;
            });
        });

        // Auto-seleccionar plantilla publicada correspondiente si no tiene cuerpo compilado aún
        var tplSelect = document.getElementById('ctr_template_id');
        if (tplSelect && visual.innerHTML.trim() === '') {
            for (var i = 0; i < tplSelect.options.length; i++) {
                var opt = tplSelect.options[i];
                if (opt.getAttribute('data-cat') === type && opt.getAttribute('data-status') === 'publicado') {
                    tplSelect.value = opt.value;
                    break;
                }
            }
        }
        if (typeof recalcCommission === 'function') {
            recalcCommission(!!isInit);
        }
    }

    document.querySelectorAll('#ctrTypeCards .ctr-type-opt').forEach(function (card) {
        card.addEventListener('click', function () {
            switchContractType(card.getAttribute('data-type'));
        });
    });

    function fillParty(prefix, userId) {
        var u = usersMap[userId];
        if (!u) return;
        var setVal = function (id, val) {
            var el = document.getElementById(id);
            if (el && val) el.value = val;
        };
        setVal(prefix + '_name', u.name);
        setVal(prefix + '_doc_type', u.doc_type);
        setVal(prefix + '_doc_number', u.doc_number);
        setVal(prefix + '_phone', u.phone);
        setVal(prefix + '_email', u.email);
        setVal(prefix + '_address', u.address);
    }

    document.getElementById('ctr_primary_user').addEventListener('change', function () { fillParty('p1', this.value); });
    document.getElementById('ctr_secondary_user').addEventListener('change', function () { fillParty('p2', this.value); });
    document.getElementById('ctr_guarantor_user').addEventListener('change', function () { fillParty('gu', this.value); });

    document.getElementById('ctr_property_id').addEventListener('change', function () {
        var p = propertiesMap[this.value];
        if (!p) return;
        var currentType = document.querySelector('input[name="contract_type"]:checked').value;
        document.getElementById('fin_property_address').value = p.address || '';
        document.getElementById('fin_property_neighborhood').value = p.neighborhood || '';
        if (p.enrollment) document.getElementById('fin_property_matricula').value = p.enrollment;
        if (p.admin_price > 0 && document.getElementById('fin_admin_fee')) {
            document.getElementById('fin_admin_fee').value = p.admin_price;
        }
        var amountInput = document.getElementById('ctr_amount');
        if (currentType === 'arriendo' && p.rental_price > 0) {
            amountInput.value = p.rental_price;
        } else if ((currentType === 'venta' || currentType === 'corretaje') && p.sale_price > 0) {
            amountInput.value = p.sale_price;
        }
        var titleInput = document.getElementById('ctr_title');
        if (!titleInput.value.trim()) {
            titleInput.value = (typesMeta[currentType] ? typesMeta[currentType].label : 'Contrato') + ' · ' + (p.category || 'Inmueble') + ' ' + p.code + ' (' + (p.neighborhood || p.city || '') + ')';
        }
        if (p.owner_id && !document.getElementById('p1_name').value.trim()) {
            document.getElementById('ctr_primary_user').value = p.owner_id;
            fillParty('p1', p.owner_id);
        }
        if (currentType === 'arriendo' && p.tenant_id && !document.getElementById('p2_name').value.trim()) {
            document.getElementById('ctr_secondary_user').value = p.tenant_id;
            fillParty('p2', p.tenant_id);
        }
        if (currentType === 'arriendo' && p.debtor_id && !document.getElementById('gu_name').value.trim()) {
            document.getElementById('ctr_guarantor_user').value = p.debtor_id;
            fillParty('gu', p.debtor_id);
        }
        recalcCommission();
    });

    function formatCopJs(n) {
        return '$' + Math.round(n || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' COP';
    }

    function recalcCommission(preserveExisting) {
        var checkedRadio = document.querySelector('input[name="contract_type"]:checked');
        var currentType = checkedRadio ? checkedRadio.value : 'venta';
        var amount = parseFloat(document.getElementById('ctr_amount').value) || 0;
        var commInput = document.getElementById('ctr_commission_amount');

        if (currentType === 'corretaje') {
            var pct = parseFloat(document.getElementById('fin_commission_pct').value) || 0;
            if (!preserveExisting && amount > 0 && pct > 0) {
                commInput.value = Math.round(amount * (pct / 100));
            }
            return;
        }

        if (currentType === 'servicios_profesionales') {
            var modeEl = document.getElementById('fin_srv_comm_mode');
            var pctEl = document.getElementById('fin_srv_commission_pct');
            var fixedEl = document.getElementById('fin_srv_commission_fixed');
            var payerEl = document.getElementById('fin_srv_comm_payer');
            var mode = modeEl ? modeEl.value : 'porcentaje';
            var sPct = pctEl ? (parseFloat(pctEl.value) || 0) : 0;
            var sFixed = fixedEl ? (parseFloat(fixedEl.value) || 0) : 0;
            var existingComm = parseFloat(commInput.value) || 0;
            var totalComm = 0;

            if (preserveExisting && existingComm > 0) {
                totalComm = existingComm;
            } else if (mode === 'porcentaje') {
                totalComm = Math.round(amount * (sPct / 100));
            } else if (mode === 'monto_fijo') {
                totalComm = Math.round(sFixed);
            } else if (mode === 'mixta') {
                totalComm = Math.round(amount * (sPct / 100)) + Math.round(sFixed);
            } else {
                totalComm = 0;
            }

            if (!preserveExisting || existingComm <= 0) {
                commInput.value = totalComm;
            }

            var payer = payerEl ? payerEl.value : '';
            var netContractor = amount;
            if (totalComm > 0 && payer.indexOf('Contratante / Cliente') === -1) {
                netContractor = (payer.indexOf('50%') !== -1) ? Math.max(0, amount - (totalComm / 2)) : Math.max(0, amount - totalComm);
            }
            var lblTot = document.getElementById('srvCommCalcTotal');
            var lblNet = document.getElementById('srvCommCalcNet');
            if (lblTot) {
                var pctInfo = (mode === 'porcentaje' || mode === 'mixta') && sPct > 0 ? ' (' + sPct + '%)' : '';
                lblTot.textContent = formatCopJs(totalComm) + pctInfo;
            }
            if (lblNet) lblNet.textContent = formatCopJs(netContractor);
        }
    }
    document.getElementById('fin_commission_pct').addEventListener('input', function () { recalcCommission(false); });
    document.getElementById('ctr_amount').addEventListener('input', function () { recalcCommission(false); });
    ['fin_srv_comm_mode', 'fin_srv_commission_pct', 'fin_srv_commission_fixed', 'fin_srv_comm_payer'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', function () { recalcCommission(false); });
            el.addEventListener('change', function () { recalcCommission(false); });
        }
    });
    document.getElementById('ctr_commission_amount').addEventListener('input', function () {
        var checkedRadio = document.querySelector('input[name="contract_type"]:checked');
        if (!checkedRadio || checkedRadio.value !== 'servicios_profesionales') return;
        var manualVal = parseFloat(this.value) || 0;
        var amount = parseFloat(document.getElementById('ctr_amount').value) || 0;
        var payerEl = document.getElementById('fin_srv_comm_payer');
        var payer = payerEl ? payerEl.value : '';
        var netContractor = amount;
        if (manualVal > 0 && payer.indexOf('Contratante / Cliente') === -1) {
            netContractor = (payer.indexOf('50%') !== -1) ? Math.max(0, amount - (manualVal / 2)) : Math.max(0, amount - manualVal);
        }
        var lblTot = document.getElementById('srvCommCalcTotal');
        var lblNet = document.getElementById('srvCommCalcNet');
        if (lblTot) lblTot.textContent = formatCopJs(manualVal);
        if (lblNet) lblNet.textContent = formatCopJs(netContractor);
    });

    document.getElementById('btnCompileContract').addEventListener('click', function () {
        var btn = this;
        var statusBox = document.getElementById('ctrCompileStatus');
        var form = btn.closest('form');
        syncVisual();

        btn.disabled = true;
        var fd = new FormData(form);
        fd.delete('_method');
        fd.delete('attachment');

        fetch("{{ route('backoffice.juridica.contrataciones.compile_ajax') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: fd
        })
        .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
        .then(function (r) {
            statusBox.style.display = 'block';
            if (r.ok && r.data.success) {
                visual.innerHTML = r.data.html;
                syncVisual();
                statusBox.style.background = '#dcfce7';
                statusBox.style.color = '#166534';
                statusBox.style.border = '1px solid #86efac';
                statusBox.innerHTML = '✓ Documento compilado desde "' + r.data.template_title + '". Valor en letras: ' + r.data.amount_words
                    + (r.data.missing_count > 0 ? ' · (' + r.data.missing_count + ' variables resaltadas por completar)' : ' · Todas las variables completadas.');
            } else {
                statusBox.style.background = '#fef2f2';
                statusBox.style.color = '#991b1b';
                statusBox.style.border = '1px solid #fecaca';
                statusBox.textContent = (r.data && r.data.message) ? r.data.message : 'No se pudo compilar la plantilla.';
            }
        })
        .catch(function () {
            statusBox.style.display = 'block';
            statusBox.style.background = '#fef2f2';
            statusBox.style.color = '#991b1b';
            statusBox.textContent = 'Error de conexión al compilar el documento.';
        })
        .finally(function () {
            btn.disabled = false;
        });
    });

    var srvSelect = document.getElementById('ctr_service_id');
    if (srvSelect) {
        srvSelect.addEventListener('change', function () {
            var s = servicesMap[this.value];
            if (!s) return;
            var setIf = function (id, val) {
                var el = document.getElementById(id);
                if (el && val) el.value = val;
            };
            setIf('fin_service_name', s.name);
            setIf('fin_service_category', s.category);
            setIf('fin_service_scope', s.scope);
            setIf('fin_service_deliverables', s.deliverables);
            setIf('fin_service_delivery', s.sla);
            if (s.price > 0) {
                var amtEl = document.getElementById('ctr_amount');
                if (amtEl && (!amtEl.value || parseFloat(amtEl.value) <= 0)) {
                    amtEl.value = s.price;
                }
            }
            recalcCommission();
            var titleInput = document.getElementById('ctr_title');
            if (titleInput && (!titleInput.value.trim() || titleInput.value.indexOf('Contrato de Prestación de Servicio') === 0)) {
                titleInput.value = 'Contrato de Prestación de Servicio · ' + s.name;
            }
        });
    }

    // Inicializar estado de paneles al cargar
    switchContractType(@json($currentType), true);

    var formEl = visual.closest('form');
    if (formEl) {
        formEl.addEventListener('submit', syncVisual);
    }
})();
</script>
