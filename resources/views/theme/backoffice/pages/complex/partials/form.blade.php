@php
    $isEdit = isset($complex) && $complex->exists;
    $selectedAmenities = old('amenities', $isEdit ? $complex->amenitiesList() : []);
    if (!is_array($selectedAmenities)) {
        $selectedAmenities = [];
    }
    $valCountry = old('country_code', $complex->country_code ?: 'COL');
    $valState   = old('state_code', $complex->state_code ?: '');
    $valCity    = old('city_code', $complex->city_code ?: '');
    $valNb      = old('neighborhood_code', $complex->neighborhood_code ?: '');
    $valType    = old('type_complex_id', $complex->type_complex_id ?: '');
    $valRegime  = old('ph_regime', $complex->ph_regime ?: 'Residencial');
    $valIsPh    = old('is_ph', $complex->is_ph ?: 'Si');
    $valAdminTp = old('admin_type', $complex->admin_type ?: 'Persona Natural');
    $valPets    = old('pets_policy', $complex->pets_policy ?: '');
    $valActive  = old('active', $complex->active ?: 'Si');
@endphp

<style>
    .ph-sec {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 18px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .ph-sec-h {
        margin: 0 0 14px;
        font-size: 14.5px;
        font-weight: 800;
        color: #0f291e;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }
    .ph-sec-h i { font-size: 20px; color: #1b5e20; }
    .ph-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .ph-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
    .ph-grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
    @media (max-width: 992px) {
        .ph-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .ph-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .ph-grid-4, .ph-grid-3, .ph-grid-2 { grid-template-columns: minmax(0, 1fr); }
    }
    .ph-f label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }
    .ph-f .req { color: #dc2626; }
    .ph-f input[type="text"],
    .ph-f input[type="email"],
    .ph-f input[type="number"],
    .ph-f input[type="date"],
    .ph-f input[type="url"],
    .ph-f select,
    .ph-f textarea {
        width: 100%;
        height: 40px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 9px !important;
        padding: 0 12px !important;
        font-size: 13px !important;
        color: #0f172a !important;
        background: #ffffff !important;
        box-sizing: border-box !important;
        margin: 0 !important;
        box-shadow: none !important;
    }
    .ph-f textarea {
        height: auto;
        min-height: 76px;
        padding: 10px 12px !important;
    }
    .ph-f input:focus, .ph-f select:focus, .ph-f textarea:focus {
        border-color: #1b5e20 !important;
        outline: none !important;
        box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12) !important;
    }
    .ph-err { display: block; color: #dc2626; font-size: 11.5px; font-weight: 600; margin-top: 4px; }
    .ph-amenities-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 10px;
    }
    .ph-amenity-chk {
        display: flex !important;
        align-items: center !important;
        gap: 10px;
        min-height: 44px;
        height: auto !important;
        padding: 9px 12px !important;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
        cursor: pointer;
        font-size: 12.5px !important;
        font-weight: 600;
        color: #1e293b !important;
        margin: 0 !important;
        line-height: 1.35 !important;
        box-sizing: border-box !important;
    }
    .ph-amenity-chk input[type="checkbox"] {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        width: 16px !important;
        height: 16px !important;
        margin: 0 !important;
        accent-color: #1b5e20;
        flex-shrink: 0;
        display: inline-block !important;
    }
    .ph-amenity-chk input[type="checkbox"] + span {
        position: static !important;
        display: block !important;
        padding: 0 !important;
        padding-left: 0 !important;
        margin: 0 !important;
        height: auto !important;
        min-height: 0 !important;
        line-height: 1.35 !important;
        font-size: 12.5px !important;
        color: #1e293b !important;
        white-space: normal !important;
        flex: 1;
    }
    .ph-amenity-chk input[type="checkbox"] + span::before,
    .ph-amenity-chk input[type="checkbox"] + span::after {
        display: none !important;
        content: none !important;
    }
    .ph-amenity-chk:hover { border-color: #86efac; background: #f0fdf4; }
    .ph-actions-bar {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 10px;
    }
    .ph-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13.5px;
        border: none;
        cursor: pointer;
        text-decoration: none;
    }
    .ph-btn-primary { background: #1b5e20; color: #ffffff !important; }
    .ph-btn-primary:hover { background: #14532d; }
    .ph-btn-cancel { background: #f1f5f9; color: #0f172a !important; border: 1px solid #cbd5e1; }
    .ph-btn-cancel:hover { background: #e2e8f0; }
</style>

@if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-left:4px solid #dc2626;border-radius:10px;padding:12px 16px;margin-bottom:16px;color:#991b1b;font-size:13px;">
        <strong>Revisa los campos obligatorios:</strong>
        <ul style="margin:6px 0 0 18px;padding:0;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- SECCIÓN 1: IDENTIFICACIÓN LEGAL DE LA COPROPIEDAD --}}
<div class="ph-sec">
    <h6 class="ph-sec-h"><i class="material-icons">domain</i> 1. Identificación Jurídica de la Copropiedad (Ley 675 de 2001)</h6>
    <div class="ph-grid-3" style="margin-bottom:14px;">
        <div class="ph-f" style="grid-column: span 2;">
            <label for="complex_name">Nombre Oficial del Conjunto / Edificio / Condominio P.H. <span class="req">*</span></label>
            <input type="text" id="complex_name" name="complex_name" value="{{ old('complex_name', $complex->complex_name) }}" placeholder="Ej: Conjunto Residencial Hacienda Bio Santa Cruz P.H." required>
            @error('complex_name')<span class="ph-err">{{ $message }}</span>@enderror
        </div>
        <div class="ph-f">
            <label for="nit">NIT de la Propiedad Horizontal</label>
            <input type="text" id="nit" name="nit" value="{{ old('nit', $complex->nit) }}" placeholder="Ej: 809.002.861-9">
            @error('nit')<span class="ph-err">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="ph-grid-4" style="margin-bottom:14px;">
        <div class="ph-f">
            <label for="type_complex_id">Tipo de Copropiedad</label>
            <select id="type_complex_id" name="type_complex_id" class="browser-default">
                <option value="">-- Seleccionar tipo --</option>
                @foreach($type_complexes as $tc)
                    <option value="{{ $tc->id }}" {{ (string) $valType === (string) $tc->id ? 'selected' : '' }}>{{ $tc->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="ph-f">
            <label for="ph_regime">Uso / Régimen (Art. 3 Ley 675)</label>
            <select id="ph_regime" name="ph_regime" class="browser-default">
                @foreach($phRegimes as $rKey => $rLbl)
                    <option value="{{ $rKey }}" {{ $valRegime === $rKey ? 'selected' : '' }}>{{ $rLbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="ph-f">
            <label for="is_ph">¿Sometida a Propiedad Horizontal?</label>
            <select id="is_ph" name="is_ph" class="browser-default">
                <option value="Si" {{ $valIsPh === 'Si' ? 'selected' : '' }}>Sí — Régimen P.H. (Ley 675)</option>
                <option value="No" {{ $valIsPh === 'No' ? 'selected' : '' }}>No — Urbanización abierta</option>
            </select>
        </div>
        <div class="ph-f">
            <label for="active">Estado en Plataforma</label>
            <select id="active" name="active" class="browser-default">
                <option value="Si" {{ $valActive === 'Si' ? 'selected' : '' }}>Activa</option>
                <option value="No" {{ $valActive === 'No' ? 'selected' : '' }}>Inactiva</option>
            </select>
        </div>
    </div>

    <div class="ph-grid-4">
        <div class="ph-f">
            <label for="complex_code">Código Interno (Auto si vacío)</label>
            <input type="text" id="complex_code" name="complex_code" value="{{ old('complex_code', $complex->complex_code) }}" placeholder="Auto: PH-73001-0001">
        </div>
        <div class="ph-f">
            <label for="stratum">Estrato Predominante</label>
            <select id="stratum" name="stratum" class="browser-default">
                <option value="">-- N/D --</option>
                @foreach(['1', '2', '3', '4', '5', '6', 'Comercial', 'Rural'] as $stOpt)
                    <option value="{{ $stOpt }}" {{ (string) old('stratum', $complex->stratum) === $stOpt ? 'selected' : '' }}>{{ is_numeric($stOpt) ? 'Estrato ' . $stOpt : $stOpt }}</option>
                @endforeach
            </select>
        </div>
        <div class="ph-f">
            <label for="total_units">Total Unidades Privadas</label>
            <input type="number" id="total_units" name="total_units" min="0" value="{{ old('total_units', $complex->total_units) }}" placeholder="Ej: 180">
        </div>
        <div class="ph-f">
            <label for="admin_fee_approx">Cuota Administración Promedio (COP)</label>
            <input type="number" id="admin_fee_approx" name="admin_fee_approx" min="0" step="1000" value="{{ old('admin_fee_approx', $complex->admin_fee_approx) }}" placeholder="Ej: 280000">
        </div>
        <div class="ph-f">
            <label for="towers_blocks">Torres / Bloques / Manzanas</label>
            <input type="text" id="towers_blocks" name="towers_blocks" value="{{ old('towers_blocks', $complex->towers_blocks) }}" placeholder="Ej: 4 Torres de 12 pisos">
        </div>
        <div class="ph-f">
            <label for="legal_personhood_number">Resolución / Personería Jurídica</label>
            <input type="text" id="legal_personhood_number" name="legal_personhood_number" value="{{ old('legal_personhood_number', $complex->legal_personhood_number) }}" placeholder="Ej: Res. 0421 Alcaldía / Esc. 1245">
        </div>
        <div class="ph-f">
            <label for="legal_personhood_date">Fecha Constitución / Registro</label>
            <input type="text" id="legal_personhood_date" name="legal_personhood_date" value="{{ old('legal_personhood_date', $complex->legal_personhood_date) }}" placeholder="Ej: 2018-05-14">
        </div>
        <div class="ph-f">
            <label for="source_origin">Fuente de Verificación</label>
            <input type="text" id="source_origin" name="source_origin" value="{{ old('source_origin', $complex->source_origin ?: 'Registro Manual Backoffice') }}" placeholder="Cámara de Comercio / Alcaldía / Manual">
        </div>
    </div>
</div>

{{-- SECCIÓN 2: UBICACIÓN GEOGRÁFICA EN CASCADA --}}
<div class="ph-sec">
    <h6 class="ph-sec-h"><i class="material-icons">place</i> 2. Ubicación Geográfica (Colombia · Tolima / Ibagué y Nacional)</h6>
    <div class="ph-grid-4" style="margin-bottom:14px;">
        <div class="ph-f">
            <label for="ph_country_code">País <span class="req">*</span></label>
            <select id="ph_country_code" name="country_code" class="browser-default" required>
                @foreach($countries as $cty)
                    <option value="{{ $cty->country_code }}" {{ $valCountry === $cty->country_code ? 'selected' : '' }}>{{ $cty->country_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="ph-f">
            <label for="ph_state_code">Departamento <span class="req">*</span></label>
            <select id="ph_state_code" name="state_code" class="browser-default" required>
                <option value="">-- Seleccionar departamento --</option>
                @foreach($states as $st)
                    <option value="{{ $st->state_code }}" {{ (string) $valState === (string) $st->state_code ? 'selected' : '' }}>{{ $st->state_name }}</option>
                @endforeach
            </select>
            @error('state_code')<span class="ph-err">{{ $message }}</span>@enderror
        </div>
        <div class="ph-f">
            <label for="ph_city_code">Ciudad / Municipio <span class="req">*</span></label>
            <select id="ph_city_code" name="city_code" class="browser-default" required>
                <option value="">-- Seleccionar ciudad --</option>
                @foreach($cities as $ct)
                    <option value="{{ $ct->city_code }}" {{ (string) $valCity === (string) $ct->city_code ? 'selected' : '' }}>{{ $ct->city_name }}</option>
                @endforeach
            </select>
            @error('city_code')<span class="ph-err">{{ $message }}</span>@enderror
        </div>
        <div class="ph-f">
            <label for="ph_neighborhood_code">Barrio Registrado (Opcional)</label>
            <select id="ph_neighborhood_code" name="neighborhood_code" class="browser-default">
                <option value="">-- Opcional --</option>
                @foreach($neighborhoods as $nb)
                    <option value="{{ $nb->neighborhood_code }}" {{ (string) $valNb === (string) $nb->neighborhood_code ? 'selected' : '' }}>{{ $nb->neighborhood_name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="ph-grid-4">
        <div class="ph-f" style="grid-column: span 2;">
            <label for="address">Dirección Oficial / Portería Principal</label>
            <input type="text" id="address" name="address" value="{{ old('address', $complex->address) }}" placeholder="Ej: Carrera 14 Sur No. 100-80 Vía Aeropuerto Perales">
        </div>
        <div class="ph-f">
            <label for="neighborhood_name_text">Barrio / Sector / Comuna (Texto)</label>
            <input type="text" id="neighborhood_name_text" name="neighborhood_name_text" value="{{ old('neighborhood_name_text', $complex->neighborhood_name_text) }}" placeholder="Ej: El Vergel / La Samaria / Comuna 6">
        </div>
        <div class="ph-f">
            <label for="latitude">Coordenadas (Lat / Lng opcional)</label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $complex->latitude) }}" placeholder="Lat">
                <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $complex->longitude) }}" placeholder="Lng">
            </div>
        </div>
    </div>
</div>

{{-- SECCIÓN 3: ADMINISTRADOR(A) ACTUAL Y ÓRGANOS DE GOBIERNO --}}
<div class="ph-sec" style="border-left:4px solid #1b5e20;">
    <h6 class="ph-sec-h"><i class="material-icons">manage_accounts</i> 3. Administrador(a) Actual y Órganos de Gobierno (Art. 50-56 Ley 675)</h6>
    <div class="ph-grid-3" style="margin-bottom:14px;">
        <div class="ph-f">
            <label for="admin_name">Administrador(a) / Representante Legal Actual</label>
            <input type="text" id="admin_name" name="admin_name" value="{{ old('admin_name', $complex->admin_name) }}" placeholder="Nombre completo o Empresa Administradora P.H.">
        </div>
        <div class="ph-f">
            <label for="admin_type">Naturaleza del Administrador</label>
            <select id="admin_type" name="admin_type" class="browser-default">
                @foreach($adminTypes as $ak => $al)
                    <option value="{{ $ak }}" {{ $valAdminTp === $ak ? 'selected' : '' }}>{{ $al }}</option>
                @endforeach
            </select>
        </div>
        <div class="ph-f">
            <label for="admin_document">Cédula / NIT del Administrador</label>
            <input type="text" id="admin_document" name="admin_document" value="{{ old('admin_document', $complex->admin_document) }}" placeholder="Ej: C.C. o NIT">
        </div>
    </div>

    <div class="ph-grid-4" style="margin-bottom:14px;">
        <div class="ph-f">
            <label for="admin_phone">Teléfono / WhatsApp Administración</label>
            <input type="text" id="admin_phone" name="admin_phone" value="{{ old('admin_phone', $complex->admin_phone) }}" placeholder="Ej: 315 000 0000 / 608 260 0000">
        </div>
        <div class="ph-f">
            <label for="admin_email">Correo Electrónico Administración</label>
            <input type="email" id="admin_email" name="admin_email" value="{{ old('admin_email', $complex->admin_email) }}" placeholder="administracion@conjunto.com">
            @error('admin_email')<span class="ph-err">{{ $message }}</span>@enderror
        </div>
        <div class="ph-f">
            <label for="admin_office_hours">Horario de Atención Oficina P.H.</label>
            <input type="text" id="admin_office_hours" name="admin_office_hours" value="{{ old('admin_office_hours', $complex->admin_office_hours) }}" placeholder="Ej: Lun-Vie 8am-5pm · Sáb 8am-12m">
        </div>
        <div class="ph-f">
            <label for="admin_term_end">Vigencia Nombramiento (Asamblea)</label>
            <input type="date" id="admin_term_end" name="admin_term_end" value="{{ old('admin_term_end', $complex->admin_term_end) }}">
        </div>
    </div>

    <div class="ph-grid-4">
        <div class="ph-f">
            <label for="council_president">Presidente Consejo de Administración</label>
            <input type="text" id="council_president" name="council_president" value="{{ old('council_president', $complex->council_president) }}" placeholder="Nombre del presidente">
        </div>
        <div class="ph-f">
            <label for="fiscal_reviewer">Revisor Fiscal / Contador(a) P.H.</label>
            <input type="text" id="fiscal_reviewer" name="fiscal_reviewer" value="{{ old('fiscal_reviewer', $complex->fiscal_reviewer) }}" placeholder="Nombre y T.P.">
        </div>
        <div class="ph-f">
            <label for="bank_info">Cuenta Bancaria Cuotas de Administración</label>
            <input type="text" id="bank_info" name="bank_info" value="{{ old('bank_info', $complex->bank_info) }}" placeholder="Ej: Bancolombia Cta Ahorros 000-000000-00">
        </div>
        <div class="ph-f">
            <label for="website">Portal Web / Link Pagos PSE</label>
            <input type="text" id="website" name="website" value="{{ old('website', $complex->website) }}" placeholder="https://...">
        </div>
    </div>
</div>

{{-- SECCIÓN 4: ZONAS COMUNES, MASCOTAS Y NORMAS DE MUDANZA --}}
<div class="ph-sec">
    <h6 class="ph-sec-h"><i class="material-icons">pool</i> 4. Zonas Comunes, Convivencia y Reglas de Mudanza / Paz y Salvo</h6>
    <input type="hidden" name="amenities_present" value="1">
    <div style="margin-bottom:14px;">
        <label style="display:block;font-size:12px;font-weight:700;color:#1e293b;margin-bottom:8px;">Zonas Comunes y Dotación de la Copropiedad</label>
        <div class="ph-amenities-grid">
            @foreach($amenitiesCat as $am)
                <label class="ph-amenity-chk">
                    <input type="checkbox" name="amenities[]" value="{{ $am }}" {{ in_array($am, $selectedAmenities, true) ? 'checked' : '' }}>
                    <span>{{ $am }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="ph-grid-3">
        <div class="ph-f">
            <label for="pets_policy">Política de Mascotas</label>
            <select id="pets_policy" name="pets_policy" class="browser-default">
                <option value="">-- No especificada --</option>
                @foreach($petsPolicies as $pk => $pl)
                    <option value="{{ $pk }}" {{ $valPets === $pk ? 'selected' : '' }}>{{ $pl }}</option>
                @endforeach
            </select>
        </div>
        <div class="ph-f" style="grid-column: span 2;">
            <label for="moving_rules">Requisitos de Mudanza y Expedición de Paz y Salvo P.H.</label>
            <textarea id="moving_rules" name="moving_rules" rows="2" placeholder="Ej: Solicitar carta de autorización con 48h de anticipación, paz y salvo de cuotas ordinarias/extraordinarias, horario mudanzas Lun-Sáb 8am-5pm...">{{ old('moving_rules', $complex->moving_rules) }}</textarea>
        </div>
    </div>

    <div class="ph-f" style="margin-top:12px;">
        <label for="description">Observaciones Generales / Notas para Asesores y Jurídica</label>
        <textarea id="description" name="description" rows="2" placeholder="Notas útiles sobre la administración, parqueaderos, requisitos de ingreso para visitas comerciales, etc.">{{ old('description', $complex->description) }}</textarea>
    </div>
</div>

<div class="ph-actions-bar">
    <a href="{{ route('backoffice.complex.index') }}" class="ph-btn ph-btn-cancel">
        <i class="material-icons" style="font-size:18px;">arrow_back</i> Cancelar
    </a>
    <button type="submit" class="ph-btn ph-btn-primary">
        <i class="material-icons" style="font-size:18px;">save</i> {{ $isEdit ? 'Guardar Cambios de Copropiedad' : 'Registrar Copropiedad P.H.' }}
    </button>
</div>

<script>
(function () {
    var stSel = document.getElementById('ph_state_code');
    var ctSel = document.getElementById('ph_city_code');
    var nbSel = document.getElementById('ph_neighborhood_code');

    function loadCities(stateCode, selectedCity) {
        if (!ctSel) return;
        ctSel.innerHTML = '<option value="">Cargando ciudades...</option>';
        if (!stateCode) {
            ctSel.innerHTML = '<option value="">-- Selecciona un departamento --</option>';
            return;
        }
        fetch('{{ url("complex/geo/cities") }}/' + encodeURIComponent(stateCode), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (rows) {
                var html = '<option value="">-- Seleccionar ciudad --</option>';
                (rows || []).forEach(function (c) {
                    var sel = (selectedCity && String(selectedCity) === String(c.city_code)) ? ' selected' : '';
                    html += '<option value="' + c.city_code + '"' + sel + '>' + c.city_name + '</option>';
                });
                ctSel.innerHTML = html;
                if (selectedCity) loadNeighborhoods(selectedCity, '{{ $valNb }}');
            })
            .catch(function () {
                ctSel.innerHTML = '<option value="">-- Error cargando ciudades --</option>';
            });
    }

    function loadNeighborhoods(cityCode, selectedNb) {
        if (!nbSel) return;
        nbSel.innerHTML = '<option value="">-- Opcional --</option>';
        if (!cityCode) return;
        fetch('{{ url("complex/geo/neighborhoods") }}/' + encodeURIComponent(cityCode), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (rows) {
                var html = '<option value="">-- Opcional --</option>';
                (rows || []).forEach(function (n) {
                    var sel = (selectedNb && String(selectedNb) === String(n.neighborhood_code)) ? ' selected' : '';
                    html += '<option value="' + n.neighborhood_code + '"' + sel + '>' + n.neighborhood_name + '</option>';
                });
                nbSel.innerHTML = html;
            })
            .catch(function () {});
    }

    if (stSel) {
        stSel.addEventListener('change', function () {
            loadCities(this.value, '');
            if (nbSel) nbSel.innerHTML = '<option value="">-- Opcional --</option>';
        });
    }
    if (ctSel) {
        ctSel.addEventListener('change', function () {
            loadNeighborhoods(this.value, '');
        });
    }
})();
</script>
