@php
    $isEdit = !empty($isEditMode);
    $ag = $agency ?? new \App\Models\Agency(['active' => 'Si']);
    $fallbackLogo = url('assets/frontoffice/img/logo.png');
    $currentLongLogo = !empty($ag->long_logo) ? url('images/agencies/long_logo/' . $ag->long_logo) : null;
    $currentShortLogo = !empty($ag->short_logo) ? url('images/agencies/short_logo/' . $ag->short_logo) : null;
    $currentRut = !empty($ag->rut) ? url('archives/agencies/rut/' . $ag->rut) : null;
    $curCountry = old('country_id', $selectedCountry ?? $ag->country_id ?? 'COL');
    $curState = old('state_id', $selectedState ?? $ag->state_id);
    $curCity = old('city_id', $ag->city_id);
@endphp

<style>
    .cmi-agf-card {
        border-radius: 16px !important;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .04) !important;
        margin-bottom: 18px;
    }
    .cmi-agf-field {
        margin-bottom: 16px;
    }
    .cmi-agf-label {
        display: block;
        font-size: 0.79rem;
        font-weight: 800;
        color: #334155;
        margin-bottom: 5px;
        letter-spacing: .01em;
    }
    .cmi-agf-label .req {
        color: #dc2626;
        margin-left: 2px;
    }
    .cmi-agf-input,
    .cmi-agf-select,
    .cmi-agf-textarea {
        width: 100% !important;
        height: 42px !important;
        padding: 0 12px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.88rem !important;
        box-shadow: none !important;
        box-sizing: border-box !important;
        margin: 0 !important;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .cmi-agf-textarea {
        height: auto !important;
        padding: 10px 12px !important;
        min-height: 92px;
        line-height: 1.5;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 0.81rem !important;
    }
    .cmi-agf-input:focus,
    .cmi-agf-select:focus,
    .cmi-agf-textarea:focus {
        border-color: #15803d !important;
        box-shadow: 0 0 0 3px rgba(21, 128, 61, .16) !important;
        outline: none !important;
    }
    .cmi-agf-help {
        display: block;
        font-size: 0.73rem;
        color: #64748b;
        margin-top: 4px;
    }
    .cmi-agf-err {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: #dc2626;
        margin-top: 4px;
    }
    .cmi-agf-upload-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
        margin-bottom: 18px;
    }
    .cmi-agf-upload-box {
        border: 1.5px dashed #cbd5e1;
        border-radius: 14px;
        padding: 14px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 10px;
        transition: border-color .15s ease, background .15s ease;
    }
    .cmi-agf-upload-box:hover {
        border-color: #15803d;
        background: #f0fdf4;
    }
    .cmi-agf-preview-stage {
        height: 112px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        overflow: hidden;
    }
    .cmi-agf-preview-stage img {
        max-width: 100%;
        max-height: 92px;
        width: auto;
        height: auto;
        object-fit: contain;
    }
    .cmi-agf-file-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 9px;
        background: #14532d;
        color: #ffffff !important;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
    }
    .cmi-agf-file-btn input[type="file"] {
        display: none;
    }
    .cmi-agf-map-preview {
        margin-top: 10px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        min-height: 160px;
    }
    .cmi-agf-map-preview iframe {
        width: 100% !important;
        height: 250px !important;
        border: 0 !important;
        display: block !important;
    }
    .cmi-agf-actions-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 20px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .05);
    }
    .cmi-agf-btn-save {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px;
        padding: 11px 22px !important;
        border-radius: 11px !important;
        background: linear-gradient(135deg, #14532d 0%, #15803d 100%) !important;
        color: #ffffff !important;
        font-size: 0.88rem !important;
        font-weight: 800 !important;
        border: none;
        cursor: pointer;
        box-shadow: 0 6px 16px rgba(20, 83, 45, .24);
    }
    .cmi-agf-btn-cancel {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px;
        padding: 10px 18px !important;
        border-radius: 11px !important;
        background: #f1f5f9 !important;
        color: #1e293b !important;
        font-size: 0.85rem !important;
        font-weight: 700 !important;
        border: 1px solid #cbd5e1;
        text-decoration: none !important;
    }
    .cmi-agf-btn-del {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px;
        padding: 10px 16px !important;
        border-radius: 11px !important;
        background: #b91c1c !important;
        color: #ffffff !important;
        font-size: 0.82rem !important;
        font-weight: 700 !important;
        border: none;
        cursor: pointer;
    }
</style>

@if(isset($errors) && $errors->any())
    <div style="padding:14px 18px;border-radius:12px;background:#fef2f2;border:1.5px solid #fecaca;color:#991b1b;margin-bottom:18px;">
        <strong style="display:flex;align-items:center;gap:6px;font-size:0.9rem;">
            <i class="material-icons" style="font-size:20px;">error_outline</i>
            Por favor corrige los siguientes campos antes de guardar:
        </strong>
        <ul style="margin:8px 0 0;padding-left:20px;font-size:0.84rem;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form id="cmiAgencyForm" method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    {{-- SECCIÓN 1: IDENTIFICACIÓN CORPORATIVA Y LIDERAZGO --}}
    <div class="card cmi-agf-card">
        <div class="card-content">
            <div class="cmi-form-section-head">
                <i class="material-icons">business</i>
                <div>
                    <h6>1. Identificación Corporativa y Liderazgo</h6>
                    <p>Razón social, NIT, eslogan institucional y responsables de gerencia y atención.</p>
                </div>
            </div>

            <div class="row">
                <div class="col s12 m6 l4 cmi-agf-field">
                    <label for="name" class="cmi-agf-label">Nombre / Razón Social <span class="req">*</span></label>
                    <input id="name" type="text" name="name" required class="cmi-agf-input browser-default"
                           value="{{ old('name', $ag->name) }}" placeholder="Ej. Consulta Mis Inmuebles S.A.S.">
                    @error('name')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l3 cmi-agf-field">
                    <label for="slug" class="cmi-agf-label">Prefijo / Slug URL</label>
                    <input id="slug" type="text" name="slug" class="cmi-agf-input browser-default"
                           value="{{ old('slug', $ag->slug) }}" placeholder="se-genera-automaticamente">
                    <span class="cmi-agf-help">Se genera automáticamente desde el nombre si lo dejas vacío.</span>
                    @error('slug')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l2 cmi-agf-field">
                    <label for="code" class="cmi-agf-label">Código Interno</label>
                    <input id="code" type="text" name="code" class="cmi-agf-input browser-default"
                           value="{{ old('code', $ag->code) }}" placeholder="AG-01">
                    @error('code')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l3 cmi-agf-field">
                    <label for="nit" class="cmi-agf-label">NIT / Identificación Tributaria</label>
                    <input id="nit" type="text" name="nit" class="cmi-agf-input browser-default"
                           value="{{ old('nit', $ag->nit) }}" placeholder="901575056-8">
                    @error('nit')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l4 cmi-agf-field">
                    <label for="slogan" class="cmi-agf-label">Eslogan Institucional</label>
                    <input id="slogan" type="text" name="slogan" class="cmi-agf-input browser-default"
                           value="{{ old('slogan', $ag->slogan) }}" placeholder="¡Tu nuevo comienzo empieza hoy!">
                    @error('slogan')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l4 cmi-agf-field">
                    <label for="type_agency_id" class="cmi-agf-label">Tipo de Agencia</label>
                    <select id="type_agency_id" name="type_agency_id" class="cmi-agf-select browser-default">
                        <option value="">-- Seleccionar tipo --</option>
                        @foreach(($type_agencies ?? []) as $ta)
                            <option value="{{ $ta->id }}" {{ (string) old('type_agency_id', $ag->type_agency_id) === (string) $ta->id ? 'selected' : '' }}>{{ $ta->name }}</option>
                        @endforeach
                    </select>
                    @error('type_agency_id')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l4 cmi-agf-field">
                    <label for="headquarters" class="cmi-agf-label">Sede / Sucursal</label>
                    <input id="headquarters" type="text" name="headquarters" class="cmi-agf-input browser-default"
                           value="{{ old('headquarters', $ag->headquarters) }}" placeholder="Sede Principal Ibagué">
                    @error('headquarters')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l4 cmi-agf-field">
                    <label for="ceo_id" class="cmi-agf-label">Gerente General / Representante Legal</label>
                    <select id="ceo_id" name="ceo_id" class="cmi-agf-select browser-default">
                        <option value="">-- Seleccionar gerente --</option>
                        @foreach(($ceos ?? []) as $u)
                            <option value="{{ $u->id }}" {{ (string) old('ceo_id', $ag->ceo_id) === (string) $u->id ? 'selected' : '' }}>{{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}</option>
                        @endforeach
                    </select>
                    @error('ceo_id')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l4 cmi-agf-field">
                    <label for="contact_id" class="cmi-agf-label">Usuario Contacto Principal</label>
                    <select id="contact_id" name="contact_id" class="cmi-agf-select browser-default">
                        <option value="">-- Seleccionar contacto --</option>
                        @foreach(($contacts ?? []) as $u)
                            <option value="{{ $u->id }}" {{ (string) old('contact_id', $ag->contact_id) === (string) $u->id ? 'selected' : '' }}>{{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}</option>
                        @endforeach
                    </select>
                    @error('contact_id')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l4 cmi-agf-field">
                    <label for="active" class="cmi-agf-label">Estado</label>
                    <select id="active" name="active" class="cmi-agf-select browser-default">
                        <option value="Si" {{ old('active', $ag->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activa (visible en la plataforma)</option>
                        <option value="No" {{ old('active', $ag->active) === 'No' ? 'selected' : '' }}>Inactiva</option>
                    </select>
                    @error('active')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- SECCIÓN 2: CANALES DE CONTACTO Y PRESENCIA WEB --}}
    <div class="card cmi-agf-card">
        <div class="card-content">
            <div class="cmi-form-section-head">
                <i class="material-icons">contact_phone</i>
                <div>
                    <h6>2. Canales de Contacto y Sitio Web</h6>
                    <p>Líneas telefónicas, WhatsApp comercial, correo electrónico oficial y sitio web.</p>
                </div>
            </div>

            <div class="row">
                <div class="col s12 m6 l3 cmi-agf-field">
                    <label for="movil" class="cmi-agf-label">Celular / WhatsApp</label>
                    <input id="movil" type="text" name="movil" class="cmi-agf-input browser-default"
                           value="{{ old('movil', $ag->movil) }}" placeholder="3203052255">
                    @error('movil')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l3 cmi-agf-field">
                    <label for="phone" class="cmi-agf-label">Teléfono Principal</label>
                    <input id="phone" type="text" name="phone" class="cmi-agf-input browser-default"
                           value="{{ old('phone', $ag->phone) }}" placeholder="+57 320 305 2255">
                    @error('phone')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l3 cmi-agf-field">
                    <label for="email" class="cmi-agf-label">Correo Electrónico Oficial</label>
                    <input id="email" type="email" name="email" class="cmi-agf-input browser-default"
                           value="{{ old('email', $ag->email) }}" placeholder="info@consultamisinmuebles.com">
                    @error('email')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l3 cmi-agf-field">
                    <label for="url" class="cmi-agf-label">Sitio Web</label>
                    <input id="url" type="text" name="url" class="cmi-agf-input browser-default"
                           value="{{ old('url', $ag->url) }}" placeholder="www.consultamisinmuebles.com">
                    @error('url')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- SECCIÓN 3: UBICACIÓN GEOGRÁFICA Y MAPA --}}
    <div class="card cmi-agf-card">
        <div class="card-content">
            <div class="cmi-form-section-head">
                <i class="material-icons">location_on</i>
                <div>
                    <h6>3. Ubicación Geográfica y Mapa de la Sede</h6>
                    <p>Selecciona país, departamento y ciudad en cascada junto con la dirección y el mapa de Google Maps.</p>
                </div>
            </div>

            <div class="row">
                <div class="col s12 m4 cmi-agf-field">
                    <label for="ag_country_id" class="cmi-agf-label">País</label>
                    <select id="ag_country_id" name="country_id" class="cmi-agf-select browser-default">
                        <option value="">-- Seleccionar país --</option>
                        @foreach(($countries ?? []) as $co)
                            <option value="{{ $co->country_code }}" {{ (string) $curCountry === (string) $co->country_code ? 'selected' : '' }}>{{ $co->country_name }}</option>
                        @endforeach
                    </select>
                    @error('country_id')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m4 cmi-agf-field">
                    <label for="ag_state_id" class="cmi-agf-label">Departamento</label>
                    <select id="ag_state_id" name="state_id" class="cmi-agf-select browser-default" data-selected="{{ $curState }}">
                        <option value="">-- Seleccionar departamento --</option>
                        @foreach(($states ?? []) as $st)
                            <option value="{{ $st->state_code }}" {{ (string) $curState === (string) $st->state_code ? 'selected' : '' }}>{{ $st->state_name }}</option>
                        @endforeach
                    </select>
                    @error('state_id')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m4 cmi-agf-field">
                    <label for="ag_city_id" class="cmi-agf-label">Ciudad / Municipio</label>
                    <select id="ag_city_id" name="city_id" class="cmi-agf-select browser-default" data-selected="{{ $curCity }}">
                        <option value="">-- Seleccionar ciudad --</option>
                        @foreach(($cities ?? []) as $ci)
                            <option value="{{ $ci->city_code }}" {{ (string) $curCity === (string) $ci->city_code ? 'selected' : '' }}>{{ $ci->city_name }}</option>
                        @endforeach
                    </select>
                    @error('city_id')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m6 l3 cmi-agf-field">
                    <label for="type_direction_id" class="cmi-agf-label">Tipo de Vía</label>
                    <select id="type_direction_id" name="type_direction_id" class="cmi-agf-select browser-default">
                        <option value="">-- Seleccionar vía --</option>
                        @foreach(($type_directions ?? []) as $td)
                            <option value="{{ $td->id }}" {{ (string) old('type_direction_id', $ag->type_direction_id) === (string) $td->id ? 'selected' : '' }}>{{ $td->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col s12 m6 l3 cmi-agf-field">
                    <label for="complement" class="cmi-agf-label">Número Principal / Vía</label>
                    <input id="complement" type="text" name="complement" class="cmi-agf-input browser-default"
                           value="{{ old('complement', $ag->complement) }}" placeholder="Ej. 3">
                </div>

                <div class="col s6 m4 l2 cmi-agf-field">
                    <label for="numeral" class="cmi-agf-label"># Numeral</label>
                    <input id="numeral" type="text" name="numeral" class="cmi-agf-input browser-default"
                           value="{{ old('numeral', $ag->numeral) }}" placeholder="Ej. 8">
                </div>

                <div class="col s6 m4 l2 cmi-agf-field">
                    <label for="stripe" class="cmi-agf-label">- Guión / Placa</label>
                    <input id="stripe" type="text" name="stripe" class="cmi-agf-input browser-default"
                           value="{{ old('stripe', $ag->stripe) }}" placeholder="Ej. 39">
                </div>

                <div class="col s12 m4 l2 cmi-agf-field">
                    <label for="zipcode" class="cmi-agf-label">Código Postal</label>
                    <input id="zipcode" type="text" name="zipcode" class="cmi-agf-input browser-default"
                           value="{{ old('zipcode', $ag->zipcode) }}" placeholder="730001">
                </div>

                <div class="col s12 m12 l6 cmi-agf-field">
                    <label for="address" class="cmi-agf-label">Dirección / Edificio / Oficina / Barrio</label>
                    <input id="address" type="text" name="address" class="cmi-agf-input browser-default"
                           value="{{ old('address', trim(strip_tags((string) ($ag->address ?? '')))) }}"
                           placeholder="Ej. Edificio El Escorial Of. T6, Barrio La Pola">
                    @error('address')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s6 m4 l3 cmi-agf-field">
                    <label for="latitude" class="cmi-agf-label">Latitud</label>
                    <input id="latitude" type="text" name="latitude" class="cmi-agf-input browser-default"
                           value="{{ old('latitude', $ag->latitude) }}" placeholder="4.4447">
                </div>

                <div class="col s6 m4 l3 cmi-agf-field">
                    <label for="longitude" class="cmi-agf-label">Longitud</label>
                    <input id="longitude" type="text" name="longitude" class="cmi-agf-input browser-default"
                           value="{{ old('longitude', $ag->longitude) }}" placeholder="-75.2424">
                </div>

                <div class="col s12 cmi-agf-field">
                    <label for="map_link" class="cmi-agf-label">Enlace Directo de Google Maps</label>
                    <input id="map_link" type="text" name="map_link" class="cmi-agf-input browser-default"
                           value="{{ old('map_link', $ag->map_link) }}" placeholder="https://maps.google.com/?q=...">
                    @error('map_link')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 cmi-agf-field">
                    <label for="map_code" class="cmi-agf-label">Código HTML Embebido de Google Maps (&lt;iframe&gt;)</label>
                    <textarea id="map_code" name="map_code" rows="3" class="cmi-agf-textarea browser-default"
                              placeholder='<iframe src="https://www.google.com/maps/embed?..." width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'>{{ old('map_code', $ag->map_code) }}</textarea>
                    <span class="cmi-agf-help">Pega el código <code>&lt;iframe&gt;</code> de Google Maps → Compartir → Insertar mapa (sin editor enriquecido para no dañar el HTML).</span>
                    <div id="cmiAgMapLivePreview" class="cmi-agf-map-preview" style="{{ empty(old('map_code', $ag->map_code)) ? 'display:none;' : '' }}">
                        {!! old('map_code', $ag->map_code) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECCIÓN 4: INFORMACIÓN BANCARIA PARA RECAUDOS --}}
    <div class="card cmi-agf-card">
        <div class="card-content">
            <div class="cmi-form-section-head">
                <i class="material-icons">account_balance</i>
                <div>
                    <h6>4. Información Bancaria Corporativa</h6>
                    <p>Cuenta oficial de la inmobiliaria para pagos, transferencias, recibos de caja y contratos.</p>
                </div>
            </div>

            <div class="row">
                <div class="col s12 m4 cmi-agf-field">
                    <label for="bank_id" class="cmi-agf-label">Entidad Bancaria</label>
                    <select id="bank_id" name="bank_id" class="cmi-agf-select browser-default">
                        <option value="">-- Seleccionar banco --</option>
                        @foreach(($banks ?? []) as $bk)
                            <option value="{{ $bk->id }}" {{ (string) old('bank_id', $ag->bank_id) === (string) $bk->id ? 'selected' : '' }}>{{ $bk->name }}</option>
                        @endforeach
                    </select>
                    @error('bank_id')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m4 cmi-agf-field">
                    <label for="type_account_bank_id" class="cmi-agf-label">Tipo de Cuenta</label>
                    <select id="type_account_bank_id" name="type_account_bank_id" class="cmi-agf-select browser-default">
                        <option value="">-- Seleccionar tipo --</option>
                        @foreach(($type_accounts_banks ?? []) as $tab)
                            <option value="{{ $tab->id }}" {{ (string) old('type_account_bank_id', $ag->type_account_bank_id) === (string) $tab->id ? 'selected' : '' }}>{{ $tab->name }}</option>
                        @endforeach
                    </select>
                    @error('type_account_bank_id')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                <div class="col s12 m4 cmi-agf-field">
                    <label for="account_number" class="cmi-agf-label">Número de Cuenta</label>
                    <input id="account_number" type="text" name="account_number" class="cmi-agf-input browser-default"
                           value="{{ old('account_number', $ag->account_number) }}" placeholder="Ej. 067-000123-45">
                    <span class="cmi-agf-help">Acepta cualquier longitud y formato de bancos de Colombia.</span>
                    @error('account_number')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- SECCIÓN 5: LOGOTIPOS, RUT Y DESCRIPCIÓN INSTITUCIONAL --}}
    <div class="card cmi-agf-card">
        <div class="card-content">
            <div class="cmi-form-section-head">
                <i class="material-icons">palette</i>
                <div>
                    <h6>5. Logotipos, Documento RUT y Reseña Institucional</h6>
                    <p>Imágenes corporativas (JPG, PNG, WEBP, SVG o DNG) y descripción visible en la página Nosotros.</p>
                </div>
            </div>

            <div class="cmi-agf-upload-grid">
                {{-- Logo Largo --}}
                <div class="cmi-agf-upload-box">
                    <strong style="font-size:0.82rem;color:#0f172a;">Logo Principal / Horizontal</strong>
                    <div class="cmi-agf-preview-stage">
                        <img id="prev_long_logo" src="{{ $currentLongLogo ?: $fallbackLogo }}" onerror="this.onerror=null;this.src='{{ $fallbackLogo }}';" alt="Logo Horizontal">
                    </div>
                    <label class="cmi-agf-file-btn">
                        <i class="material-icons" style="font-size:17px;">cloud_upload</i>
                        <span>Seleccionar Logo Largo</span>
                        <input type="file" id="long_logo" name="long_logo" accept="image/*,.dng,.DNG" onchange="cmiPreviewAgImg(this, 'prev_long_logo', 'lbl_long_logo')">
                    </label>
                    <small id="lbl_long_logo" class="cmi-agf-help" style="margin:0;">{{ $ag->long_logo ? ('Actual: ' . $ag->long_logo) : 'PNG/WEBP/SVG/JPG/DNG (máx. 20 MB)' }}</small>
                    @error('long_logo')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                {{-- Logo Corto --}}
                <div class="cmi-agf-upload-box">
                    <strong style="font-size:0.82rem;color:#0f172a;">Logo Corto / Isotipo</strong>
                    <div class="cmi-agf-preview-stage">
                        <img id="prev_short_logo" src="{{ $currentShortLogo ?: $fallbackLogo }}" onerror="this.onerror=null;this.src='{{ $fallbackLogo }}';" alt="Logo Corto">
                    </div>
                    <label class="cmi-agf-file-btn">
                        <i class="material-icons" style="font-size:17px;">cloud_upload</i>
                        <span>Seleccionar Logo Corto</span>
                        <input type="file" id="short_logo" name="short_logo" accept="image/*,.dng,.DNG" onchange="cmiPreviewAgImg(this, 'prev_short_logo', 'lbl_short_logo')">
                    </label>
                    <small id="lbl_short_logo" class="cmi-agf-help" style="margin:0;">{{ $ag->short_logo ? ('Actual: ' . $ag->short_logo) : 'PNG/WEBP/SVG/JPG/DNG (máx. 20 MB)' }}</small>
                    @error('short_logo')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>

                {{-- RUT --}}
                <div class="cmi-agf-upload-box">
                    <strong style="font-size:0.82rem;color:#0f172a;">Documento RUT (PDF o Imagen)</strong>
                    <div class="cmi-agf-preview-stage" style="flex-direction:column;gap:6px;">
                        <i class="material-icons" style="font-size:38px;color:{{ $currentRut ? '#15803d' : '#94a3b8' }};">picture_as_pdf</i>
                        @if($currentRut)
                            <a href="{{ $currentRut }}" target="_blank" rel="noopener" style="font-size:0.76rem;font-weight:700;color:#14532d;text-decoration:underline;">Abrir RUT actual ↗</a>
                        @else
                            <span style="font-size:0.75rem;color:#64748b;">Sin archivo cargado</span>
                        @endif
                    </div>
                    <label class="cmi-agf-file-btn" style="background:#1d4ed8;">
                        <i class="material-icons" style="font-size:17px;">upload_file</i>
                        <span>Subir Archivo RUT</span>
                        <input type="file" id="rut" name="rut" accept=".pdf,image/*,.dng,.DNG" onchange="document.getElementById('lbl_rut').textContent = this.files[0] ? ('Nuevo: ' + this.files[0].name) : '';">
                    </label>
                    <small id="lbl_rut" class="cmi-agf-help" style="margin:0;">{{ $ag->rut ? ('Actual: ' . $ag->rut) : 'PDF, JPG, PNG, WEBP o DNG (máx. 20 MB)' }}</small>
                    @error('rut')<span class="cmi-agf-err">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="cmi-agf-field" style="margin-bottom:0;">
                <label for="description" class="cmi-agf-label">Descripción Institucional (Nosotros / Perfil Corporativo)</label>
                <textarea id="description" name="description" class="ckeditor" rows="8">{{ old('description', $ag->description) }}</textarea>
                @error('description')<span class="cmi-agf-err">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    {{-- BARRA FINAL DE ACCIONES --}}
    <div class="cmi-agf-actions-bar">
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('backoffice.agency.index') }}" class="cmi-agf-btn-cancel">
                <i class="material-icons" style="font-size:18px;">arrow_back</i> Cancelar
            </a>
            @if($isEdit && !empty($ag->id))
                <button type="button" onclick="cmiConfirmDeleteAgency()" class="cmi-agf-btn-del">
                    <i class="material-icons" style="font-size:17px;">delete</i> Eliminar Agencia
                </button>
            @endif
        </div>
        <button type="submit" id="cmiAgencySubmitBtn" class="cmi-agf-btn-save">
            <i class="material-icons" style="font-size:19px;">save</i>
            {{ $isEdit ? 'Guardar Cambios de la Agencia' : 'Registrar Agencia Inmobiliaria' }}
        </button>
    </div>
</form>

<script>
function cmiPreviewAgImg(input, imgId, labelId) {
    if (!input.files || !input.files[0]) return;
    var f = input.files[0];
    var lbl = document.getElementById(labelId);
    if (lbl) lbl.textContent = 'Nuevo: ' + f.name;
    if (/\.dng$/i.test(f.name)) return;
    var reader = new FileReader();
    reader.onload = function(e) {
        var img = document.getElementById(imgId);
        if (img) img.src = e.target.result;
    };
    reader.readAsDataURL(f);
}

document.addEventListener('DOMContentLoaded', function() {
    // Auto-slug al escribir nombre en modo creación (o si slug está vacío)
    var nameInput = document.getElementById('name');
    var slugInput = document.getElementById('slug');
    var slugTouched = slugInput && slugInput.value.trim() !== '';
    if (slugInput) {
        slugInput.addEventListener('input', function() { slugTouched = slugInput.value.trim() !== ''; });
    }
    if (nameInput && slugInput) {
        nameInput.addEventListener('input', function() {
            if (slugTouched) return;
            slugInput.value = nameInput.value
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        });
    }

    // Vista previa en vivo del iframe de Google Maps
    var mapCode = document.getElementById('map_code');
    var mapPrev = document.getElementById('cmiAgMapLivePreview');
    if (mapCode && mapPrev) {
        mapCode.addEventListener('input', function() {
            var val = mapCode.value.trim();
            if (val.toLowerCase().indexOf('<iframe') !== -1) {
                mapPrev.style.display = 'block';
                mapPrev.innerHTML = val;
            } else {
                mapPrev.style.display = 'none';
                mapPrev.innerHTML = '';
            }
        });
    }

    // Cascada País -> Departamento -> Ciudad
    var countrySel = document.getElementById('ag_country_id');
    var stateSel = document.getElementById('ag_state_id');
    var citySel = document.getElementById('ag_city_id');

    function loadStates(countryCode, preselectState, preselectCity) {
        if (!stateSel) return;
        stateSel.innerHTML = '<option value="">Cargando departamentos...</option>';
        if (citySel) citySel.innerHTML = '<option value="">-- Seleccionar ciudad --</option>';
        if (!countryCode) {
            stateSel.innerHTML = '<option value="">-- Seleccionar departamento --</option>';
            return;
        }
        fetch('{{ url("public-states") }}/' + encodeURIComponent(countryCode))
            .then(function(r) { return r.json(); })
            .then(function(list) {
                var html = '<option value="">-- Seleccionar departamento --</option>';
                (list || []).forEach(function(st) {
                    var sel = (String(st.state_code) === String(preselectState)) ? ' selected' : '';
                    html += '<option value="' + st.state_code + '"' + sel + '>' + st.state_name + '</option>';
                });
                stateSel.innerHTML = html;
                if (preselectState) loadCities(preselectState, preselectCity);
            })
            .catch(function() {
                stateSel.innerHTML = '<option value="">-- Error cargando departamentos --</option>';
            });
    }

    function loadCities(stateCode, preselectCity) {
        if (!citySel) return;
        citySel.innerHTML = '<option value="">Cargando ciudades...</option>';
        if (!stateCode) {
            citySel.innerHTML = '<option value="">-- Seleccionar ciudad --</option>';
            return;
        }
        fetch('{{ url("public-cities") }}/' + encodeURIComponent(stateCode))
            .then(function(r) { return r.json(); })
            .then(function(list) {
                var html = '<option value="">-- Seleccionar ciudad --</option>';
                (list || []).forEach(function(ci) {
                    var sel = (String(ci.city_code) === String(preselectCity)) ? ' selected' : '';
                    html += '<option value="' + ci.city_code + '"' + sel + '>' + ci.city_name + '</option>';
                });
                citySel.innerHTML = html;
            })
            .catch(function() {
                citySel.innerHTML = '<option value="">-- Error cargando ciudades --</option>';
            });
    }

    if (countrySel) {
        countrySel.addEventListener('change', function() {
            loadStates(countrySel.value, '', '');
        });
    }
    if (stateSel) {
        stateSel.addEventListener('change', function() {
            loadCities(stateSel.value, '');
        });
    }

    // Evitar doble envío
    var agForm = document.getElementById('cmiAgencyForm');
    var submitBtn = document.getElementById('cmiAgencySubmitBtn');
    if (agForm && submitBtn) {
        agForm.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="material-icons" style="font-size:19px;">hourglass_top</i> Guardando...';
        });
    }
});
</script>
