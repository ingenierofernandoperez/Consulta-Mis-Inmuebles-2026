@php
    $parties = old('parties', $inventory->partiesArray());
    $spacesData = $inventory->spacesArray();
    $utilitiesData = $inventory->utilitiesArray();
    $keysData = $inventory->keysArray();
    $evidences = $inventory->evidencesArray();
    $photos = $evidences['photos'] ?? [];
@endphp

<style>
    .inv-sec { background:#fff; border:1px solid #e2e8f0; border-radius:15px; padding:20px 22px; margin-bottom:18px; box-shadow:0 4px 14px rgba(15,23,42,.03); }
    .inv-sec-hdr { display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; padding-bottom:12px; margin-bottom:16px; border-bottom:1px solid #f1f5f9; }
    .inv-sec-title { display:flex; align-items:center; gap:9px; font-size:15px; font-weight:800; color:#0f291e; }
    .inv-sec-badge { width:26px; height:26px; border-radius:8px; background:#14532d !important; color:#ffffff !important; font-size:12.5px; font-weight:900; display:inline-flex; align-items:center; justify-content:center; }
    .inv-grid-3 { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:14px; }
    .inv-grid-2 { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:14px; }
    @media (max-width: 960px) { .inv-grid-3, .inv-grid-2 { grid-template-columns:1fr; } }
    .inv-field label { display:block; font-size:11.8px; font-weight:800; color:#334155; margin-bottom:5px; }
    .inv-field input[type="text"],
    .inv-field input[type="date"],
    .inv-field input[type="email"],
    .inv-field input[type="url"],
    .inv-field select,
    .inv-field textarea {
        display:block !important; width:100% !important; box-sizing:border-box !important;
        border:1px solid #cbd5e1 !important; border-radius:9px !important; background:#fff !important;
        padding:8px 11px !important; height:auto !important; margin:0 !important; font-size:13px !important; color:#0f172a !important;
    }
    .inv-field select:focus, .inv-field input:focus, .inv-field textarea:focus { border-color:#15803d !important; box-shadow:0 0 0 3px rgba(21,128,61,.12) !important; outline:none !important; }
    .inv-party-box { border:1px solid #e2e8f0; border-radius:12px; padding:13px 14px; background:#f8fafc; }
    .inv-party-box h6 { margin:0 0 10px; font-size:12.5px; font-weight:800; color:#14532d; text-transform:uppercase; display:flex; align-items:center; justify-content:space-between; gap:8px; }

    /* Chips de espacios */
    .inv-space-chips { display:flex; flex-wrap:wrap; gap:7px; margin-bottom:14px; }
    .inv-space-chip {
        border:1px solid #cbd5e1; border-radius:999px; padding:6px 12px; font-size:11.8px; font-weight:800;
        background:#f8fafc; color:#475569; cursor:pointer; display:inline-flex; align-items:center; gap:6px; transition:all .15s;
    }
    .inv-space-chip.is-enabled { background:#ecfdf5; border-color:#86efac; color:#166534; }
    .inv-space-chip.is-active { background:#14532d !important; border-color:#14532d !important; color:#fff !important; box-shadow:0 4px 12px rgba(20,83,45,.24); }
    .inv-space-chip.is-disabled { opacity:.52; text-decoration:line-through; }

    /* Tabla editora del espacio activo */
    .inv-editor-bar { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; padding:11px 14px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:11px; margin-bottom:12px; }
    .inv-edit-tbl { width:100%; border-collapse:collapse; font-size:12px; }
    .inv-edit-tbl th { background:#0f291e !important; color:#ffffff !important; padding:7px 6px; font-size:11px; font-weight:800; text-align:center; border:1px solid #1e3a2f; }
    .inv-edit-tbl td { border:1px solid #e2e8f0; padding:4px 5px; vertical-align:middle; }
    .inv-edit-tbl input[type="text"] {
        width:100% !important; border:1px solid #e2e8f0 !important; border-radius:6px !important;
        padding:4px 6px !important; height:auto !important; margin:0 !important; font-size:11.8px !important; box-sizing:border-box !important;
    }
    .inv-brm-group { display:inline-flex; gap:3px; justify-content:center; }
    .inv-brm-btn {
        width:24px; height:24px; border-radius:6px; border:1px solid #cbd5e1; background:#fff;
        color:#475569; font-size:11px; font-weight:900; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; padding:0;
    }
    .inv-brm-btn.sel-B { background:#15803d; border-color:#15803d; color:#fff; }
    .inv-brm-btn.sel-R { background:#d97706; border-color:#d97706; color:#fff; }
    .inv-brm-btn.sel-M { background:#dc2626; border-color:#dc2626; color:#fff; }
    .inv-mini-btn {
        border:none; border-radius:8px; padding:6px 11px; font-size:11.8px; font-weight:800; cursor:pointer;
        display:inline-flex; align-items:center; gap:5px; color:#ffffff !important; background:#14532d !important;
    }
    .inv-mini-btn * { color:#ffffff !important; }
    .inv-mini-btn.is-blue { background:#1d4ed8 !important; color:#ffffff !important; }
    .inv-mini-btn.is-amber { background:#b45309 !important; color:#ffffff !important; }
    .inv-mini-btn.is-slate { background:#475569 !important; color:#ffffff !important; }
    .inv-mini-btn.is-red { background:#b91c1c !important; color:#ffffff !important; padding:4px 7px; }
</style>

@if($errors->any())
    <div class="card-panel red lighten-5 red-text text-darken-4" style="border-radius:12px;border:1px solid #fecaca;padding:12px 16px;">
        <strong>Revisa los siguientes campos:</strong>
        <ul style="margin:6px 0 0 18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- SECCIÓN 1: IDENTIFICACIÓN DEL ACTA, INMUEBLE Y CONTRATO --}}
<div class="inv-sec">
    <div class="inv-sec-hdr">
        <div class="inv-sec-title"><span class="inv-sec-badge">1</span> Identificación del Inmueble, Fechas y Contrato</div>
        <span style="font-size:11.5px;color:#15803d;font-weight:700;">Al seleccionar un inmueble se autocompletan dirección, código, partes y espacios</span>
    </div>

    <div class="inv-grid-3">
        <div class="inv-field">
            <label>Inmueble del Portafolio (Autocompletado Inteligente)</label>
            <select name="property_id" id="invPropertySelect" class="browser-default">
                <option value="">-- Seleccionar inmueble (opcional) --</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}" {{ (string) old('property_id', $inventory->property_id) === (string) $prop->id ? 'selected' : '' }}>
                        [{{ $prop->code ?: ('INM-' . $prop->id) }}] {{ \Illuminate\Support\Str::limit($prop->title, 52) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="inv-field">
            <label>Contrato Jurídico Vinculado (Opcional)</label>
            <select name="contract_id" class="browser-default">
                <option value="">-- Sin contrato asociado --</option>
                @foreach($contracts as $ctr)
                    <option value="{{ $ctr->id }}" {{ (string) old('contract_id', $inventory->contract_id) === (string) $ctr->id ? 'selected' : '' }}>
                        {{ $ctr->code }} · {{ \Illuminate\Support\Str::limit($ctr->title, 45) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="inv-field">
            <label>Tipo de Acta / Fase</label>
            <select name="inventory_type" class="browser-default">
                @foreach(['entrega_inicial' => 'Entrega Inicial', 'entrega_final' => 'Restitución / Entrega Final', 'mixto' => 'Comparativo Inicial + Final'] as $tk => $tl)
                    <option value="{{ $tk }}" {{ old('inventory_type', $inventory->inventory_type ?: 'entrega_inicial') === $tk ? 'selected' : '' }}>{{ $tl }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="inv-grid-3" style="margin-top:12px;">
        <div class="inv-field">
            <label>Nombre / Título del Acta de Inventario *</label>
            <input type="text" name="name" id="invNameInput" required value="{{ old('name', $inventory->name) }}" placeholder="Ej: Inventario Apartamento 402 Torre B · La Pola">
        </div>
        <div class="inv-field">
            <label>Nombre del Inmueble (Impresión Oficial)</label>
            <input type="text" name="property_name" id="invPropNameInput" value="{{ old('property_name', $inventory->property_name) }}" placeholder="Ej: Apartamento 402 Edificio Mirador">
        </div>
        <div class="inv-field">
            <label>Código del Inmueble (Ej: 00096)</label>
            <input type="text" name="property_code" id="invPropCodeInput" value="{{ old('property_code', $inventory->property_code) }}" placeholder="Código del bien inmueble">
        </div>
    </div>

    <div class="inv-grid-3" style="margin-top:12px;">
        <div class="inv-field" style="grid-column:span 1;">
            <label>Dirección Completa del Inmueble</label>
            <input type="text" name="property_address" id="invPropAddressInput" value="{{ old('property_address', $inventory->property_address) }}" placeholder="Dirección, torre, apto, barrio y ciudad">
        </div>
        <div class="inv-field">
            <label>Fecha Entrega Inicial</label>
            <input type="date" name="initial_date" value="{{ old('initial_date', $inventory->initial_date) }}">
        </div>
        <div class="inv-field">
            <label>Fecha Entrega Final / Restitución</label>
            <input type="date" name="final_date" value="{{ old('final_date', $inventory->final_date) }}">
        </div>
    </div>

    <div class="inv-grid-3" style="margin-top:12px;">
        <div class="inv-field">
            <label>Estado del Flujo</label>
            <select name="status" class="browser-default">
                @foreach($statusMeta as $sk => $sm)
                    <option value="{{ $sk }}" {{ old('status', $inventory->status ?: 'entrega_inicial') === $sk ? 'selected' : '' }}>{{ $sm['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="inv-field">
            <label>Agencia Inmobiliaria</label>
            <select name="agency_id" class="browser-default">
                @foreach($agencies as $ag)
                    <option value="{{ $ag->id }}" {{ (string) old('agency_id', $inventory->agency_id) === (string) $ag->id ? 'selected' : '' }}>{{ $ag->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="inv-field">
            <label>Categoría Legacy (Opcional)</label>
            <select name="type_inventory_id" class="browser-default">
                <option value="">-- Ninguna --</option>
                @foreach($typeInventories as $ti)
                    <option value="{{ $ti->id }}" {{ (string) old('type_inventory_id', $inventory->type_inventory_id) === (string) $ti->id ? 'selected' : '' }}>{{ $ti->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

{{-- SECCIÓN 2: PARTES DEL ACTA (4 FIRMAS OFICIALES) --}}
<div class="inv-sec">
    <div class="inv-sec-hdr">
        <div class="inv-sec-title"><span class="inv-sec-badge">2</span> Partes y Firmantes Oficiales del Acta</div>
        <span style="font-size:11.5px;color:#64748b;">Puedes elegir un usuario registrado para autocompletar o escribir manualmente</span>
    </div>

    <div class="inv-grid-2">
        @foreach([
            ['key' => 'landlord', 'user_field' => 'landlord_user_id', 'title' => '1. Entrega en Representación del Arrendador'],
            ['key' => 'tenant', 'user_field' => 'tenant_user_id', 'title' => '2. Recibe en Representación de los Arrendatarios'],
            ['key' => 'agency_receiver', 'user_field' => null, 'title' => '3. Recibe el Inmueble por la Agencia Inmobiliaria'],
            ['key' => 'agency_deliverer', 'user_field' => null, 'title' => '4. Entrega el Inmueble a la Agencia Inmobiliaria'],
        ] as $pBlock)
            @php $pVal = $parties[$pBlock['key']] ?? []; @endphp
            <div class="inv-party-box">
                <h6>{{ $pBlock['title'] }}</h6>
                <div class="inv-field" style="margin-bottom:8px;">
                    <label>Cargar rápido desde Usuarios</label>
                    <select @if($pBlock['user_field']) name="{{ $pBlock['user_field'] }}" @endif class="browser-default inv-user-picker" data-party="{{ $pBlock['key'] }}">
                        <option value="">-- Seleccionar usuario para autocompletar --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ $pBlock['user_field'] && (string) old($pBlock['user_field'], $inventory->{$pBlock['user_field']}) === (string) $u->id ? 'selected' : '' }}>
                                {{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }} {{ $u->document ? ('· ' . $u->document) : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="inv-grid-2" style="gap:8px;">
                    <div class="inv-field">
                        <label>Nombre Completo</label>
                        <input type="text" name="parties[{{ $pBlock['key'] }}][name]" id="party_{{ $pBlock['key'] }}_name" value="{{ $pVal['name'] ?? '' }}" placeholder="Nombre y apellidos">
                    </div>
                    <div class="inv-field">
                        <label>C.C. / NIT</label>
                        <input type="text" name="parties[{{ $pBlock['key'] }}][doc_number]" id="party_{{ $pBlock['key'] }}_doc" value="{{ $pVal['doc_number'] ?? '' }}" placeholder="Número de documento">
                    </div>
                    <div class="inv-field">
                        <label>Teléfono / WhatsApp</label>
                        <input type="text" name="parties[{{ $pBlock['key'] }}][phone]" id="party_{{ $pBlock['key'] }}_phone" value="{{ $pVal['phone'] ?? '' }}" placeholder="Celular">
                    </div>
                    <div class="inv-field">
                        <label>Correo Electrónico (Para Firma)</label>
                        <input type="email" name="parties[{{ $pBlock['key'] }}][email]" id="party_{{ $pBlock['key'] }}_email" value="{{ $pVal['email'] ?? '' }}" placeholder="correo@ejemplo.com">
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- SECCIÓN 3: MATRIZ DINÁMICA DE ESPACIOS (15 ESPACIOS OFICIALES + PERSONALIZABLES) --}}
<div class="inv-sec">
    <div class="inv-sec-hdr">
        <div class="inv-sec-title"><span class="inv-sec-badge">3</span> Matriz Dinámica de Espacios e Inspección (Formato Institucional)</div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" id="btnAddCustomSpace" class="inv-mini-btn is-blue">
                <i class="material-icons" style="font-size:15px;">add_circle</i> Agregar Espacio
            </button>
            <button type="button" id="btnMarkAllSpacesB" class="inv-mini-btn">
                <i class="material-icons" style="font-size:15px;">done_all</i> Marcar Todos los Activos Inicial = B
            </button>
        </div>
    </div>

    <div style="font-size:12px;color:#475569;margin-bottom:10px;">
        Haz clic en un espacio para editar sus ítems. Puedes activar/desactivar espacios según el inmueble real (ej. si el apartamento tiene 2 alcobas, desactiva Alcoba 3 y Alcoba de Servicio).
    </div>

    <div class="inv-space-chips" id="invSpaceChips"></div>

    <div id="invActiveSpaceEditor"></div>

    <input type="hidden" name="spaces_payload" id="invSpacesPayload">
</div>

{{-- SECCIÓN 4: SERVICIOS PÚBLICOS Y MEDIDORES (ART. 15 LEY 820/2003) --}}
<div class="inv-sec">
    <div class="inv-sec-hdr">
        <div class="inv-sec-title"><span class="inv-sec-badge">4</span> Servicios Públicos y Lecturas de Medidores (Art. 15 Ley 820 de 2003)</div>
        <button type="button" id="btnAddUtilityRow" class="inv-mini-btn is-blue">
            <i class="material-icons" style="font-size:15px;">add</i> Agregar Servicio
        </button>
    </div>

    <div style="overflow-x:auto;">
        <table class="inv-edit-tbl" id="invUtilitiesTable">
            <thead>
                <tr>
                    <th style="width:24%;">Servicio / Obligación</th>
                    <th style="width:15%;">No. Cuenta / Contrato</th>
                    <th style="width:13%;">Lectura Inicial</th>
                    <th style="width:13%;">Lectura Final</th>
                    <th style="width:13%;">Estado</th>
                    <th style="width:18%;">Observaciones</th>
                    <th style="width:4%;"></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <input type="hidden" name="utilities_payload" id="invUtilitiesPayload">
</div>

{{-- SECCIÓN 5: CONTROL DE LLAVES, CONTROLES Y ACCESOS --}}
<div class="inv-sec">
    <div class="inv-sec-hdr">
        <div class="inv-sec-title"><span class="inv-sec-badge">5</span> Control de Llaves, Controles y Tarjetas de Acceso</div>
        <button type="button" id="btnAddKeyRow" class="inv-mini-btn is-blue">
            <i class="material-icons" style="font-size:15px;">add</i> Agregar Concepto
        </button>
    </div>

    <div style="overflow-x:auto;">
        <table class="inv-edit-tbl" id="invKeysTable">
            <thead>
                <tr>
                    <th style="width:40%;">Elemento / Acceso</th>
                    <th style="width:14%;">Cant. Inicial</th>
                    <th style="width:14%;">Cant. Final</th>
                    <th style="width:28%;">Observaciones</th>
                    <th style="width:4%;"></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <input type="hidden" name="keys_payload" id="invKeysPayload">
</div>

{{-- SECCIÓN 6: EVIDENCIAS FOTOGRÁFICAS, VIDEO Y OBSERVACIONES --}}
<div class="inv-sec">
    <div class="inv-sec-hdr">
        <div class="inv-sec-title"><span class="inv-sec-badge">6</span> Evidencia Fotográfica, Video / 360° y Observaciones Generales</div>
    </div>

    <div class="inv-grid-2">
        <div class="inv-field">
            <label>Subir Fotografías de Soporte (JPG, PNG, WEBP — Múltiples)</label>
            <input type="file" name="evidence_photos[]" multiple accept="image/*,.dng,.DNG" style="padding:7px;border:1px dashed #94a3b8;border-radius:9px;width:100%;background:#f8fafc;">
            @if(!empty($photos))
                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:8px;">
                    @foreach($photos as $ph)
                        <a href="{{ asset($ph['path']) }}" target="_blank" style="display:inline-block;border:1px solid #cbd5e1;border-radius:7px;overflow:hidden;">
                            <img src="{{ asset($ph['path']) }}" alt="Foto" style="width:68px;height:52px;object-fit:cover;display:block;">
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="inv-field">
            <label>Enlace Video Recorrido / Google Drive / Tour 360°</label>
            <input type="url" name="video_url" value="{{ old('video_url', $evidences['video_url'] ?? '') }}" placeholder="https://drive.google.com/... o https://youtu.be/...">
        </div>
    </div>

    <div class="inv-field" style="margin-top:12px;">
        <label>Observaciones Generales del Acta</label>
        <textarea name="observations" rows="3" placeholder="Deja constancia de acuerdos especiales, pintura, arreglos pendientes o condiciones de entrega...">{{ old('observations', $inventory->observations) }}</textarea>
    </div>
</div>

{{-- SECCIÓN 7: CLÁUSULA LEGAL ACTUALIZADA --}}
<div class="inv-sec">
    <div class="inv-sec-hdr">
        <div class="inv-sec-title"><span class="inv-sec-badge">7</span> Cláusula Jurídica Actualizada (Ley 820/2003 · CGP Art. 422 · Ley 527/1999)</div>
        <button type="button" id="btnResetLegalClause" class="inv-mini-btn is-slate">Restaurar Cláusula Estándar</button>
    </div>
    <div class="inv-field">
        <textarea name="legal_clause_text" id="invLegalClauseText" rows="7">{{ old('legal_clause_text', $inventory->legalClause()) }}</textarea>
    </div>
</div>

<div style="display:flex;justify-content:flex-end;gap:12px;margin-top:18px;flex-wrap:wrap;">
    <a href="{{ route('backoffice.inventory.index') }}" class="btn grey lighten-1 white-text">Cancelar</a>
    <button type="submit" class="btn green darken-3 white-text" style="padding:0 26px;">
        <i class="material-icons">save</i><span>{{ $isEdit ? 'Guardar Cambios del Acta' : 'Crear Acta de Inventario' }}</span>
    </button>
</div>

@section('foot')
<script>
(function () {
    var propertiesMap = @json($propertiesPayload);
    var usersMap = @json($usersPayload);
    var defaultClause = @json($defaultLegalClause);

    var spaces = @json($spacesData);
    var utilities = @json($utilitiesData);
    var keysList = @json($keysData);
    var activeSpaceIdx = 0;

    function esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function syncHiddenPayloads() {
        document.getElementById('invSpacesPayload').value = JSON.stringify(spaces);
        document.getElementById('invUtilitiesPayload').value = JSON.stringify(utilities);
        document.getElementById('invKeysPayload').value = JSON.stringify(keysList);
    }

    function renderSpaceChips() {
        var box = document.getElementById('invSpaceChips');
        box.innerHTML = spaces.map(function (sp, idx) {
            var filled = (sp.items || []).filter(function (i) { return i.init_state || i.final_state; }).length;
            var cls = 'inv-space-chip'
                + (sp.enabled ? ' is-enabled' : ' is-disabled')
                + (idx === activeSpaceIdx ? ' is-active' : '');
            return '<button type="button" class="' + cls + '" data-idx="' + idx + '">'
                + '<span>' + esc(sp.name) + '</span>'
                + '<span style="font-size:10px;opacity:.85;">(' + filled + '/' + (sp.items ? sp.items.length : 0) + ')</span>'
                + '</button>';
        }).join('');
    }

    function renderActiveSpace() {
        var sp = spaces[activeSpaceIdx];
        if (!sp) return;
        var html = '<div class="inv-editor-bar">'
            + '<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">'
            + '<label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;font-weight:800;font-size:12.5px;color:#0f291e;">'
            + '<input type="checkbox" id="chkSpaceEnabled" ' + (sp.enabled ? 'checked' : '') + ' style="position:static;opacity:1;pointer-events:auto;width:16px;height:16px;">'
            + '<span>Incluir en Acta</span></label>'
            + '<input type="text" id="inpSpaceName" value="' + esc(sp.name) + '" style="width:260px !important;border:1px solid #86efac !important;border-radius:8px !important;padding:5px 9px !important;font-weight:800 !important;background:#fff !important;margin:0 !important;height:auto !important;">'
            + '</div>'
            + '<div style="display:flex;gap:6px;flex-wrap:wrap;">'
            + '<button type="button" class="inv-mini-btn" id="btnSpaceMarkB">Inicial = Todo B</button>'
            + '<button type="button" class="inv-mini-btn is-amber" id="btnSpaceCopyToFinal">Copiar Inicial → Final</button>'
            + '<button type="button" class="inv-mini-btn is-blue" id="btnSpaceAddItem">+ Agregar Ítem</button>'
            + '</div></div>';

        html += '<div style="overflow-x:auto;"><table class="inv-edit-tbl"><thead>'
            + '<tr>'
            + '<th rowspan="2" style="width:21%;">Elemento</th>'
            + '<th rowspan="2" style="width:7%;">Cant.</th>'
            + '<th rowspan="2" style="width:12%;">Material</th>'
            + '<th colspan="2" style="width:28%;">Entrega Inicial</th>'
            + '<th colspan="2" style="width:28%;">Entrega Final</th>'
            + '<th rowspan="2" style="width:4%;"></th>'
            + '</tr><tr>'
            + '<th style="width:10%;">B / R / M</th><th style="width:18%;">Observación Inicial</th>'
            + '<th style="width:10%;">B / R / M</th><th style="width:18%;">Observación Final</th>'
            + '</tr></thead><tbody>';

        (sp.items || []).forEach(function (it, rIdx) {
            var iSt = it.init_state || '';
            var fSt = it.final_state || '';
            html += '<tr data-row="' + rIdx + '">'
                + '<td><input type="text" class="sp-fld" data-f="name" value="' + esc(it.name) + '" style="' + (it.is_sub ? 'padding-left:16px !important;font-style:italic;' : 'font-weight:700;') + '"></td>'
                + '<td><input type="text" class="sp-fld" data-f="qty" value="' + esc(it.qty) + '" placeholder="#"></td>'
                + '<td><input type="text" class="sp-fld" data-f="material" value="' + esc(it.material) + '" placeholder="Madera, alum..."></td>'
                + '<td style="text-align:center;"><div class="inv-brm-group">'
                + ['B', 'R', 'M'].map(function (v) {
                    return '<button type="button" class="inv-brm-btn ' + (iSt === v ? ('sel-' + v) : '') + '" data-which="init_state" data-val="' + v + '">' + v + '</button>';
                }).join('')
                + '</div></td>'
                + '<td><input type="text" class="sp-fld" data-f="init_obs" value="' + esc(it.init_obs) + '" placeholder="Obs. inicial..."></td>'
                + '<td style="text-align:center;"><div class="inv-brm-group">'
                + ['B', 'R', 'M'].map(function (v) {
                    return '<button type="button" class="inv-brm-btn ' + (fSt === v ? ('sel-' + v) : '') + '" data-which="final_state" data-val="' + v + '">' + v + '</button>';
                }).join('')
                + '</div></td>'
                + '<td><input type="text" class="sp-fld" data-f="final_obs" value="' + esc(it.final_obs) + '" placeholder="Obs. final..."></td>'
                + '<td style="text-align:center;"><button type="button" class="inv-mini-btn is-red btnDelSpaceRow" title="Quitar fila">&times;</button></td>'
                + '</tr>';
        });

        html += '</tbody></table></div>';
        document.getElementById('invActiveSpaceEditor').innerHTML = html;
        syncHiddenPayloads();
    }

    function renderUtilities() {
        var tbody = document.querySelector('#invUtilitiesTable tbody');
        tbody.innerHTML = utilities.map(function (u, idx) {
            return '<tr data-uidx="' + idx + '">'
                + '<td><input type="text" class="ut-fld" data-f="name" value="' + esc(u.name) + '"></td>'
                + '<td><input type="text" class="ut-fld" data-f="account_no" value="' + esc(u.account_no) + '" placeholder="No. cuenta"></td>'
                + '<td><input type="text" class="ut-fld" data-f="initial_reading" value="' + esc(u.initial_reading) + '" placeholder="Ej: 1450 kWh"></td>'
                + '<td><input type="text" class="ut-fld" data-f="final_reading" value="' + esc(u.final_reading) + '" placeholder="Lectura final"></td>'
                + '<td><input type="text" class="ut-fld" data-f="status" value="' + esc(u.status) + '" placeholder="Al día"></td>'
                + '<td><input type="text" class="ut-fld" data-f="observations" value="' + esc(u.observations) + '"></td>'
                + '<td style="text-align:center;"><button type="button" class="inv-mini-btn is-red btnDelUtil">&times;</button></td>'
                + '</tr>';
        }).join('');
        syncHiddenPayloads();
    }

    function renderKeys() {
        var tbody = document.querySelector('#invKeysTable tbody');
        tbody.innerHTML = keysList.map(function (k, idx) {
            return '<tr data-kidx="' + idx + '">'
                + '<td><input type="text" class="ky-fld" data-f="name" value="' + esc(k.name) + '"></td>'
                + '<td><input type="text" class="ky-fld" data-f="qty_initial" value="' + esc(k.qty_initial) + '" placeholder="Ej: 2"></td>'
                + '<td><input type="text" class="ky-fld" data-f="qty_final" value="' + esc(k.qty_final) + '" placeholder="Ej: 2"></td>'
                + '<td><input type="text" class="ky-fld" data-f="observations" value="' + esc(k.observations) + '"></td>'
                + '<td style="text-align:center;"><button type="button" class="inv-mini-btn is-red btnDelKey">&times;</button></td>'
                + '</tr>';
        }).join('');
        syncHiddenPayloads();
    }

    // Eventos de chips de espacios
    document.getElementById('invSpaceChips').addEventListener('click', function (e) {
        var btn = e.target.closest('.inv-space-chip');
        if (!btn) return;
        activeSpaceIdx = parseInt(btn.getAttribute('data-idx'), 10);
        renderSpaceChips();
        renderActiveSpace();
    });

    // Eventos dentro del editor del espacio activo
    document.getElementById('invActiveSpaceEditor').addEventListener('change', function (e) {
        var sp = spaces[activeSpaceIdx];
        if (!sp) return;
        if (e.target.id === 'chkSpaceEnabled') {
            sp.enabled = e.target.checked;
            renderSpaceChips();
            syncHiddenPayloads();
        }
    });

    document.getElementById('invActiveSpaceEditor').addEventListener('input', function (e) {
        var sp = spaces[activeSpaceIdx];
        if (!sp) return;
        if (e.target.id === 'inpSpaceName') {
            sp.name = e.target.value;
            renderSpaceChips();
            syncHiddenPayloads();
            return;
        }
        if (e.target.classList.contains('sp-fld')) {
            var tr = e.target.closest('tr');
            var rIdx = parseInt(tr.getAttribute('data-row'), 10);
            sp.items[rIdx][e.target.getAttribute('data-f')] = e.target.value;
            syncHiddenPayloads();
        }
    });

    document.getElementById('invActiveSpaceEditor').addEventListener('click', function (e) {
        var sp = spaces[activeSpaceIdx];
        if (!sp) return;
        if (e.target.id === 'btnSpaceMarkB') {
            sp.items.forEach(function (it) { it.init_state = 'B'; });
            renderActiveSpace();
            renderSpaceChips();
        } else if (e.target.id === 'btnSpaceCopyToFinal') {
            sp.items.forEach(function (it) {
                if (it.init_state) it.final_state = it.init_state;
                if (it.init_obs && !it.final_obs) it.final_obs = it.init_obs;
            });
            renderActiveSpace();
            renderSpaceChips();
        } else if (e.target.id === 'btnSpaceAddItem') {
            sp.items.push({ name: 'NUEVO ELEMENTO', is_sub: false, qty: '', material: '', init_state: 'B', init_obs: '', final_state: '', final_obs: '' });
            renderActiveSpace();
            renderSpaceChips();
        } else if (e.target.classList.contains('inv-brm-btn')) {
            var tr = e.target.closest('tr');
            var rIdx = parseInt(tr.getAttribute('data-row'), 10);
            var which = e.target.getAttribute('data-which');
            var val = e.target.getAttribute('data-val');
            sp.items[rIdx][which] = (sp.items[rIdx][which] === val) ? '' : val;
            renderActiveSpace();
            renderSpaceChips();
        } else if (e.target.classList.contains('btnDelSpaceRow')) {
            var tr2 = e.target.closest('tr');
            var rIdx2 = parseInt(tr2.getAttribute('data-row'), 10);
            sp.items.splice(rIdx2, 1);
            renderActiveSpace();
            renderSpaceChips();
        }
    });

    document.getElementById('btnAddCustomSpace').addEventListener('click', function () {
        var title = prompt('Nombre del nuevo espacio (Ej: TERRAZA, ESTUDIO, ZONA BBQ, DEPÓSITO):');
        if (!title || !title.trim()) return;
        spaces.push({
            key: 'custom_' + Date.now(),
            name: title.trim().toUpperCase(),
            enabled: true,
            items: [
                { name: 'PISOS', is_sub: false, qty: '', material: '', init_state: 'B', init_obs: '', final_state: '', final_obs: '' },
                { name: 'PAREDES', is_sub: false, qty: '', material: '', init_state: 'B', init_obs: '', final_state: '', final_obs: '' },
                { name: 'TECHOS / ILUMINACIÓN', is_sub: false, qty: '', material: '', init_state: 'B', init_obs: '', final_state: '', final_obs: '' }
            ]
        });
        activeSpaceIdx = spaces.length - 1;
        renderSpaceChips();
        renderActiveSpace();
    });

    document.getElementById('btnMarkAllSpacesB').addEventListener('click', function () {
        spaces.forEach(function (sp) {
            if (sp.enabled) {
                (sp.items || []).forEach(function (it) { if (!it.init_state) it.init_state = 'B'; });
            }
        });
        renderSpaceChips();
        renderActiveSpace();
    });

    // Servicios públicos
    document.getElementById('invUtilitiesTable').addEventListener('input', function (e) {
        if (!e.target.classList.contains('ut-fld')) return;
        var idx = parseInt(e.target.closest('tr').getAttribute('data-uidx'), 10);
        utilities[idx][e.target.getAttribute('data-f')] = e.target.value;
        syncHiddenPayloads();
    });
    document.getElementById('invUtilitiesTable').addEventListener('click', function (e) {
        if (!e.target.classList.contains('btnDelUtil')) return;
        var idx = parseInt(e.target.closest('tr').getAttribute('data-uidx'), 10);
        utilities.splice(idx, 1);
        renderUtilities();
    });
    document.getElementById('btnAddUtilityRow').addEventListener('click', function () {
        utilities.push({ name: '', account_no: '', initial_reading: '', final_reading: '', status: 'Al día', observations: '' });
        renderUtilities();
    });

    // Llaves
    document.getElementById('invKeysTable').addEventListener('input', function (e) {
        if (!e.target.classList.contains('ky-fld')) return;
        var idx = parseInt(e.target.closest('tr').getAttribute('data-kidx'), 10);
        keysList[idx][e.target.getAttribute('data-f')] = e.target.value;
        syncHiddenPayloads();
    });
    document.getElementById('invKeysTable').addEventListener('click', function (e) {
        if (!e.target.classList.contains('btnDelKey')) return;
        var idx = parseInt(e.target.closest('tr').getAttribute('data-kidx'), 10);
        keysList.splice(idx, 1);
        renderKeys();
    });
    document.getElementById('btnAddKeyRow').addEventListener('click', function () {
        keysList.push({ name: '', qty_initial: '', qty_final: '', observations: '' });
        renderKeys();
    });

    // Restaurar cláusula estándar
    document.getElementById('btnResetLegalClause').addEventListener('click', function () {
        document.getElementById('invLegalClauseText').value = defaultClause;
    });

    // Autocompletar usuario por parte
    function fillPartyFromUser(partyKey, userId) {
        var u = usersMap[userId];
        if (!u) return;
        var nEl = document.getElementById('party_' + partyKey + '_name');
        var dEl = document.getElementById('party_' + partyKey + '_doc');
        var pEl = document.getElementById('party_' + partyKey + '_phone');
        var eEl = document.getElementById('party_' + partyKey + '_email');
        if (nEl) nEl.value = u.name || '';
        if (dEl) dEl.value = u.doc_number || '';
        if (pEl) pEl.value = u.phone || '';
        if (eEl) eEl.value = u.email || '';
    }

    document.querySelectorAll('.inv-user-picker').forEach(function (sel) {
        sel.addEventListener('change', function () {
            fillPartyFromUser(this.getAttribute('data-party'), this.value);
        });
    });

    // Autocompletar al elegir Inmueble (datos + activación inteligente de alcobas/baños/garaje!)
    document.getElementById('invPropertySelect').addEventListener('change', function () {
        var p = propertiesMap[this.value];
        if (!p) return;
        var nameInput = document.getElementById('invNameInput');
        if (!nameInput.value.trim()) {
            nameInput.value = 'Acta Inventario · ' + (p.code ? (p.code + ' · ') : '') + p.title;
        }
        document.getElementById('invPropNameInput').value = p.title || '';
        document.getElementById('invPropCodeInput').value = p.code || '';
        document.getElementById('invPropAddressInput').value = (p.address || '') + (p.city ? (' · ' + p.city) : '');

        if (p.owner_id) fillPartyFromUser('landlord', p.owner_id);
        if (p.tenant_id) fillPartyFromUser('tenant', p.tenant_id);

        // Adaptar espacios automáticamente según habitaciones / baños / garajes del inmueble
        spaces.forEach(function (sp) {
            if (sp.key === 'alcoba_2' && p.bedrooms > 0) sp.enabled = p.bedrooms >= 2;
            if (sp.key === 'alcoba_3' && p.bedrooms > 0) sp.enabled = p.bedrooms >= 3;
            if (sp.key === 'alcoba_servicio' && p.bedrooms > 0) sp.enabled = p.bedrooms >= 4;
            if (sp.key === 'bano_auxiliar' && p.bathrooms > 0) sp.enabled = p.bathrooms >= 2;
            if (sp.key === 'bano_servicio' && p.bathrooms > 0) sp.enabled = p.bathrooms >= 3;
            if (sp.key === 'garaje') sp.enabled = p.garages > 0;
        });
        renderSpaceChips();
        renderActiveSpace();
    });

    document.getElementById('inventoryMainForm').addEventListener('submit', syncHiddenPayloads);

    renderSpaceChips();
    renderActiveSpace();
    renderUtilities();
    renderKeys();
})();
</script>
@endsection
