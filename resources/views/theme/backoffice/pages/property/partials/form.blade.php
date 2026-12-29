@php
    $isEdit = ($mode ?? 'create') === 'edit';
    $formAction = $isEdit
        ? route('backoffice.property.update', $property)
        : route('backoffice.property.store');

    $valCode = old('code', $isEdit ? $property->code : ($codeUnico ?? $property->code));
    $valTitleFlag = old('title_flag', $property->title_flag ?: 'No');
    $valTitle = old('title', $property->title);
    $valCountry = old('country_code', $isEdit ? $property->country_code : ($defaultCountryCode ?? $property->country_code));
    $valState = old('state_code', $property->state_code);
    $valCity = old('city_code', $property->city_code);
    $valNeighborhood = old('neighborhood_code', $resolvedNeighborhoodCode ?? $property->neighborhood_code);
    $valTypeComplex = old('type_complex_id', $property->type_complex_id);
    $valComplex = old('complex_code', $property->complex_code);
    $valCopropiedadId = old('copropiedad_id', $property->copropiedad_id);
    $valIsPh = old('is_ph', $property->is_ph ?: ((!empty($valComplex) || !empty($valCopropiedadId) || (is_numeric($property->administration_price) && (float) $property->administration_price > 0)) ? 'Si' : 'No'));
    $valTypeDir = old('type_direction_id', $property->type_direction_id);
    $valCategory = old('category_id', $property->category_id);
    $valZone = old('zone_id', $property->zone_id);
    $valStratum = old('stratum_id', $property->stratum_id);
    $valStatus = old('status_id', $property->status_id);
    $valCondition = old('condition_id', $property->condition_id);
    $valCurrency = old('currency_id', $property->currency_id);
    $valTypeArea = old('type_area_id', $property->type_area_id);
    $valAgent = old('agent_id', $property->agent_id ?? Auth::id());
    $valReferer = old('referer_id', $property->referer_id);
    $valOwner = old('owner_id', $property->owner_id);
    $valTenant = old('tenant_id', $property->tenant_id);
    $valDebtor = old('debtor_id', $property->debtor_id);

    $defaultAgentIds = method_exists($property, 'resolvedPersonIds') ? $property->resolvedPersonIds('agent') : ($valAgent ? [(int) $valAgent] : []);
    if (empty($defaultAgentIds) && Auth::id()) {
        $defaultAgentIds = [(int) Auth::id()];
    }
    $valAgentsIds = array_map('strval', (array) old('agents_ids', $defaultAgentIds));
    $valOwnersIds = array_map('strval', (array) old('owners_ids', method_exists($property, 'resolvedPersonIds') ? $property->resolvedPersonIds('owner') : ($valOwner ? [(int) $valOwner] : [])));
    $valReferersIds = array_map('strval', (array) old('referers_ids', method_exists($property, 'resolvedPersonIds') ? $property->resolvedPersonIds('referer') : ($valReferer ? [(int) $valReferer] : [])));
    $valTenantsIds = array_map('strval', (array) old('tenants_ids', method_exists($property, 'resolvedPersonIds') ? $property->resolvedPersonIds('tenant') : ($valTenant ? [(int) $valTenant] : [])));
    $valDebtorsIds = array_map('strval', (array) old('debtors_ids', method_exists($property, 'resolvedPersonIds') ? $property->resolvedPersonIds('debtor') : ($valDebtor ? [(int) $valDebtor] : [])));

    $valExclusive = old('exclusive', $property->exclusive ?: 'No');
    $valFeatured = old('featured', $property->featured ?: 'No');
    $valNegotiable = old('negotiable', $property->negotiable ?: 'Si');
    $valFurnished = old('furnished', $property->furnished ?: 'No');
    $valAdminIncluded = old('admin_included', $property->admin_included ?: 'No');
    $valActive = old('active', $property->active ?: 'Si');

    $commercialOptionsMeta = \App\Models\Property::commercialOptionsMeta();
    $valCommercial = [];
    foreach ($commercialOptionsMeta as $optKey => $optInfo) {
        $valCommercial[$optKey] = old($optKey, $property->{$optKey} ?: 'No');
    }

    $selectedInternal = old('internal_attributes', is_array($property->internal_attributes) ? $property->internal_attributes : []);
    $selectedExternal = old('external_attributes', is_array($property->external_attributes) ? $property->external_attributes : []);
    $selectedIndustry = old('industry_attributes', is_array($property->industry_attributes) ? $property->industry_attributes : []);
    $selectedEntities = old('entities', is_array($property->entities) ? $property->entities : []);

    $existingDocuments = $isEdit ? $property->mediaList('documents') : [];
    $existingPlans = $isEdit ? $property->mediaList('plans') : [];
    $existingVideos = $isEdit ? $property->mediaList('videos') : [];
    $existingAudios = $isEdit ? $property->mediaList('audios') : [];
@endphp

<div id="super-loading-overlay">
    <div class="prop-loader-box">
        <i class="material-icons prop-loader-icon">cloud_upload</i>
        <h5 class="prop-loader-title" id="propLoaderTitle">{{ $isEdit ? 'Guardando cambios y procesando archivos...' : 'Registrando inmueble y procesando archivos...' }}</h5>
        <p class="prop-loader-text" id="propLoaderText">Por favor no cierres ni recargues esta pestaña. Optimizando y subiendo archivos de forma segura...</p>
        <div class="prop-loader-bar-wrap" id="propLoaderBarWrap">
            <div class="prop-loader-bar-fill" id="propLoaderBarFill" style="width: 10%;"></div>
        </div>
        <div class="prop-loader-meta">
            <span id="propLoaderPct">Preparando...</span>
            <button type="button" id="propLoaderCancelBtn" class="prop-loader-cancel-btn">Cancelar</button>
        </div>
    </div>
</div>

{{-- Barra de navegación rápida entre secciones --}}
<div class="prop-nav-sticky">
    <div class="prop-nav-pills">
        <a href="#sec-basica" class="prop-nav-pill active"><i class="material-icons">home</i> 1. Principal</a>
        <a href="#sec-ubicacion" class="prop-nav-pill"><i class="material-icons">location_on</i> 2. Ubicación</a>
        <a href="#sec-precios" class="prop-nav-pill"><i class="material-icons">attach_money</i> 3. Precios y Áreas</a>
        <a href="#sec-opciones" class="prop-nav-pill"><i class="material-icons">tune</i> 4. Opciones</a>
        <a href="#sec-textos" class="prop-nav-pill"><i class="material-icons">description</i> 5. Textos</a>
        <a href="#sec-atributos" class="prop-nav-pill"><i class="material-icons">playlist_add_check</i> 6. Atributos</a>
        <a href="#sec-multimedia" class="prop-nav-pill"><i class="material-icons">photo_library</i> 7. Multimedia</a>
        <a href="#sec-personas" class="prop-nav-pill"><i class="material-icons">people</i> 8. Personas</a>
        <a href="#sec-servicios-publicos" class="prop-nav-pill"><i class="material-icons">flash_on</i> 9. Servicios Públicos</a>
    </div>
</div>

@if ($errors->any())
    <div class="prop-error-banner">
        <div class="prop-error-banner-head">
            <i class="material-icons">error_outline</i>
            <strong>Por favor revisa los siguientes campos antes de guardar ({{ $errors->count() }}):</strong>
        </div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" id="formProperty" action="{{ $formAction }}" enctype="multipart/form-data" class="prop-form">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <input type="hidden" id="order" name="order" value="" />
    @if($isEdit)
        <input type="hidden" name="editor_id" value="{{ Auth::id() }}" />
    @else
        <input type="hidden" name="creator_id" value="{{ Auth::id() }}" />
    @endif

    {{-- ==================== SECCIÓN 1: INFORMACIÓN PRINCIPAL ==================== --}}
    <section id="sec-basica" class="prop-card">
        <div class="prop-card-head">
            <div class="prop-card-title">
                <span class="prop-step-num">1</span>
                <div>
                    <h6>Información Principal y Clasificación</h6>
                    <small>Datos básicos que identifican el inmueble en el portal y en el panel.</small>
                </div>
            </div>
            <span class="prop-code-pill">Código: <strong>{{ $valCode }}</strong></span>
        </div>

        <div class="prop-card-body">
            <div class="prop-grid prop-grid-4">
                <div class="prop-field">
                    <label for="code">Código del Inmueble <span class="req">*</span></label>
                    <input id="code" type="text" name="code" value="{{ $valCode }}" readonly class="prop-input prop-readonly" />
                    @error('code') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="enrollment">Matrícula Inmobiliaria</label>
                    <input id="enrollment" type="text" name="enrollment" value="{{ old('enrollment', $property->enrollment) }}" placeholder="Ej: 350-123456" class="prop-input" />
                    @error('enrollment') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="status_id">Estado de Gestión <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="status" data-target-select="status_id" title="Crear nuevo estado de gestión">+ Nuevo</button>
                    </div>
                    <select id="status_id" name="status_id" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona estado...</option>
                        @foreach($status as $statu)
                            <option value="{{ $statu->id }}"
                                data-op-mode="{{ \App\Models\Status::classifyName($statu->name, $statu->id) }}"
                                {{ (string) $valStatus === (string) $statu->id ? 'selected' : '' }}>{{ $statu->name }}</option>
                        @endforeach
                    </select>
                    @error('status_id') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="category_id">Categoría / Tipo <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="category" data-target-select="category_id" title="Crear nueva categoría de inmueble">+ Nuevo</button>
                    </div>
                    <select id="category_id" name="category_id" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona categoría...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) $valCategory === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="condition_id">Condición <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="condition" data-target-select="condition_id" title="Crear nueva condición del inmueble">+ Nuevo</button>
                    </div>
                    <select id="condition_id" name="condition_id" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona condición...</option>
                        @foreach($conditions as $condition)
                            <option value="{{ $condition->id }}" {{ (string) $valCondition === (string) $condition->id ? 'selected' : '' }}>{{ $condition->name }}</option>
                        @endforeach
                    </select>
                    @error('condition_id') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="zone_id">Zona <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="zone" data-target-select="zone_id" title="Crear nueva zona">+ Nuevo</button>
                    </div>
                    <select id="zone_id" name="zone_id" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona zona...</option>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}" {{ (string) $valZone === (string) $zone->id ? 'selected' : '' }}>{{ $zone->name }}</option>
                        @endforeach
                    </select>
                    @error('zone_id') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="stratum_id">Estrato <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="stratum" data-target-select="stratum_id" title="Crear nuevo estrato">+ Nuevo</button>
                    </div>
                    <select id="stratum_id" name="stratum_id" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona estrato...</option>
                        @foreach($stratums as $stratum)
                            <option value="{{ $stratum->id }}" {{ (string) $valStratum === (string) $stratum->id ? 'selected' : '' }}>{{ $stratum->name }}</option>
                        @endforeach
                    </select>
                    @error('stratum_id') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label>¿Personalizar Título? <span class="req">*</span></label>
                    <div class="prop-seg-group">
                        <label class="prop-seg-item">
                            <input type="radio" id="title_flag_no" name="title_flag" value="No" {{ $valTitleFlag !== 'Si' ? 'checked' : '' }}>
                            <span>Automático</span>
                        </label>
                        <label class="prop-seg-item">
                            <input type="radio" id="title_flag_si" name="title_flag" value="Si" {{ $valTitleFlag === 'Si' ? 'checked' : '' }}>
                            <span>Personalizado</span>
                        </label>
                    </div>
                    @error('title_flag') <span class="prop-err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div id="opModeBanner" class="prop-op-banner prop-mt-12" style="display:none;">
                <i class="material-icons" id="opModeBannerIcon">info</i>
                <div>
                    <strong id="opModeBannerTitle">Estado de Gestión</strong>
                    <small id="opModeBannerDesc"></small>
                </div>
            </div>

            @php
                $valAutoTitleStyle = old('auto_title_style', 'persuasive');
                if (!in_array($valAutoTitleStyle, ['persuasive', 'premium', 'opportunity', 'seo'], true)) {
                    $valAutoTitleStyle = 'persuasive';
                }
            @endphp

            <input type="hidden" id="auto_title_style" name="auto_title_style" value="{{ $valAutoTitleStyle }}" />

            {{-- MODO PERSONALIZADO --}}
            <div id="oculta_tf" class="prop-title-studio prop-title-studio-custom prop-mt-12 {{ $valTitleFlag === 'Si' ? '' : 'oculta_tf' }}">
                <div class="prop-title-studio-head">
                    <div class="prop-title-studio-badge">
                        <i class="material-icons">edit</i>
                        <div>
                            <label for="title" style="margin:0;cursor:pointer;">Título Personalizado del Inmueble <span class="req">*</span></label>
                            <small>Escribe tu propio titular o aplica en 1 clic cualquiera de las sugerencias persuasivas basadas en los datos del inmueble.</small>
                        </div>
                    </div>
                    <span class="prop-title-counter" id="customTitleCounter">0 / 180</span>
                </div>

                <input id="title" type="text" name="title" value="{{ $valTitle }}" placeholder="Ej: ¡Para Estrenar! Exclusiva Casa en Venta en La Pola, Ibagué · 3 Alcobas, 180 m² con Piscina" class="prop-input" maxlength="255" />
                @error('title') <span class="prop-err">{{ $message }}</span> @enderror

                <div class="prop-title-sugg-wrap">
                    <div class="prop-title-sugg-head">
                        <span><i class="material-icons">stars</i> Sugerencias persuasivas según tus opciones actuales (clic para usar):</span>
                    </div>
                    <div class="prop-title-sugg-grid" id="customTitleSuggestions"></div>
                </div>
            </div>

            {{-- MODO AUTOMÁTICO PERSUASIVO --}}
            <div id="autoTitlePreviewBox" class="prop-title-studio prop-mt-12 {{ $valTitleFlag === 'Si' ? 'oculta_tf' : '' }}">
                <div class="prop-title-studio-head">
                    <div class="prop-title-studio-badge">
                        <i class="material-icons">stars</i>
                        <div>
                            <strong>Título Automático Persuasivo en Vivo</strong>
                            <small>Se actualiza dinámicamente según estado, categoría, ubicación, áreas, opciones comerciales y atributos seleccionados.</small>
                        </div>
                    </div>
                    <div class="prop-title-studio-actions">
                        <span class="prop-title-counter" id="autoTitleCounter">0 / 175</span>
                        <button type="button" class="prop-title-use-btn" id="btnUseAutoAsCustom" title="Copiar este título y pasar a modo Personalizado para editarlo">
                            <i class="material-icons">edit</i> Editar manualmente
                        </button>
                    </div>
                </div>

                <div class="prop-title-tabs" id="autoTitleStyleTabs" role="tablist" aria-label="Estilo del título automático">
                    <button type="button" class="prop-title-tab {{ $valAutoTitleStyle === 'persuasive' ? 'is-active' : '' }}" data-title-style="persuasive">
                        <i class="material-icons">flash_on</i> Persuasivo Comercial
                    </button>
                    <button type="button" class="prop-title-tab {{ $valAutoTitleStyle === 'premium' ? 'is-active' : '' }}" data-title-style="premium">
                        <i class="material-icons">star</i> Premium / Exclusivo
                    </button>
                    <button type="button" class="prop-title-tab {{ $valAutoTitleStyle === 'opportunity' ? 'is-active' : '' }}" data-title-style="opportunity">
                        <i class="material-icons">whatshot</i> Oportunidad / Urgencia
                    </button>
                    <button type="button" class="prop-title-tab {{ $valAutoTitleStyle === 'seo' ? 'is-active' : '' }}" data-title-style="seo">
                        <i class="material-icons">public</i> SEO / Directo
                    </button>
                </div>

                <div class="prop-title-output">
                    <strong id="autoTitlePreviewText">{{ $property->title ?: 'Se generará automáticamente según las opciones seleccionadas del inmueble.' }}</strong>
                </div>

                <div class="prop-title-signals" id="autoTitleSignals"></div>
            </div>
        </div>
    </section>

    {{-- ==================== SECCIÓN 2: UBICACIÓN Y GEOLOCALIZACIÓN ==================== --}}
    <section id="sec-ubicacion" class="prop-card">
        <div class="prop-card-head">
            <div class="prop-card-title">
                <span class="prop-step-num">2</span>
                <div>
                    <h6>Ubicación, Dirección y Mapa</h6>
                    <small>La dirección exacta se mantiene en privacidad administrativa; en el portal se muestra la zona/barrio y mapa si lo configuras.</small>
                </div>
            </div>
        </div>

        <div class="prop-card-body">
            <div class="prop-grid prop-grid-3">
                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="country_code">País <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="country" data-target-select="country_code" title="Crear nuevo país">+ Nuevo</button>
                    </div>
                    <select id="country_code" name="country_code" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona país...</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->country_code }}" {{ (string) $valCountry === (string) $country->country_code ? 'selected' : '' }}>{{ $country->country_name }}</option>
                        @endforeach
                    </select>
                    @error('country_code') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="state_code">Departamento <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="state" data-target-select="state_code" title="Crear nuevo departamento en el país seleccionado">+ Nuevo</button>
                    </div>
                    <select id="state_code" name="state_code" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona departamento...</option>
                        @foreach($states as $state)
                            <option value="{{ $state->state_code }}" {{ (string) $valState === (string) $state->state_code ? 'selected' : '' }}>{{ $state->state_name }}</option>
                        @endforeach
                    </select>
                    @error('state_code') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="city_code">Ciudad / Municipio <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="city" data-target-select="city_code" title="Crear nueva ciudad en el departamento seleccionado">+ Nuevo</button>
                    </div>
                    <select id="city_code" name="city_code" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona ciudad...</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->city_code }}" {{ (string) $valCity === (string) $city->city_code ? 'selected' : '' }}>{{ $city->city_name }}</option>
                        @endforeach
                    </select>
                    @error('city_code') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="neighborhood_code">Barrio / Sector</label>
                        <button type="button" class="prop-mini-add" id="openQuickNeighborhoodModal" title="Crear nuevo barrio en la ciudad seleccionada">+ Nuevo</button>
                    </div>
                    <select id="neighborhood_code" name="neighborhood_code" class="select2 browser-default prop-select">
                        <option value="">Opcional / Selecciona barrio...</option>
                        @foreach($neighborhoods as $neighborhood)
                            <option value="{{ $neighborhood->neighborhood_code }}" {{ (string) $valNeighborhood === (string) $neighborhood->neighborhood_code ? 'selected' : '' }}>{{ $neighborhood->neighborhood_name }}</option>
                        @endforeach
                    </select>
                    @error('neighborhood_code') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="type_complex_id">Tipo de Copropiedad / Complejo</label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="type_complex" data-target-select="type_complex_id" title="Crear nuevo tipo de complejo">+ Nuevo</button>
                    </div>
                    <select id="type_complex_id" name="type_complex_id" class="select2 browser-default prop-select">
                        <option value="">Opcional (Conjunto, Edificio, Condominio...)</option>
                        @foreach($type_complexes as $type_complex)
                            <option value="{{ $type_complex->id }}" {{ (string) $valTypeComplex === (string) $type_complex->id ? 'selected' : '' }}>{{ $type_complex->name }}</option>
                        @endforeach
                    </select>
                    @error('type_complex_id') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="is_ph">¿Régimen P.H. (Ley 675)?</label>
                        <a href="{{ route('backoffice.copropiedades.index') }}" target="_blank" style="font-size:11px;font-weight:700;color:#1b5e20;text-decoration:none;" title="Abrir directorio completo de Copropiedades P.H.">Directorio P.H. ↗</a>
                    </div>
                    <select id="is_ph" name="is_ph" class="browser-default prop-select" style="height:40px;border:1px solid #cbd5e1;border-radius:8px;padding:0 10px;background:#fff;color:#0f172a;">
                        <option value="No" {{ $valIsPh !== 'Si' ? 'selected' : '' }}>No aplica (Casa / Lote independiente)</option>
                        <option value="Si" {{ $valIsPh === 'Si' ? 'selected' : '' }}>Sí — Sometido a Propiedad Horizontal (Ley 675/2001)</option>
                    </select>
                </div>
            </div>

            {{-- PANEL DE VINCULACIÓN DE COPROPIEDAD / PROPIEDAD HORIZONTAL (LEY 675 DE 2001) --}}
            <div id="propPhPanel" style="margin-top:12px;padding:14px 16px;border-radius:12px;background:#f0f9ff;border:1px solid #bae6fd;{{ $valIsPh === 'Si' || !empty($valComplex) ? '' : '' }}">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
                    <div style="font-size:12.5px;font-weight:800;color:#0369a1;display:flex;align-items:center;gap:6px;">
                        <i class="material-icons" style="font-size:18px;">domain</i>
                        Copropiedad / Propiedad Horizontal Asociada (Apartamentos, Casas en Conjunto, Locales, Oficinas)
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <button type="button" class="prop-mini-add" id="openQuickComplexModal" title="Registrar nueva copropiedad con NIT y Administrador">+ Nueva Copropiedad P.H.</button>
                    </div>
                </div>

                <input type="hidden" id="copropiedad_id" name="copropiedad_id" value="{{ $valCopropiedadId }}">
                <div class="prop-field" style="margin-bottom:8px;">
                    <label for="complex_code" style="font-size:12px;color:#0f172a;">Buscar y Seleccionar Conjunto / Edificio / Condominio P.H. (Tolima / Ibagué y Colombia)</label>
                    <select id="complex_code" name="complex_code" class="select2 browser-default prop-select">
                        <option value="">-- Ninguno / Selecciona una copropiedad P.H. --</option>
                        @foreach($complexes as $complex)
                            @php
                                $cmpCity = optional($complex->city)->city_name;
                                $cmpNit  = $complex->nit ? (' · NIT ' . $complex->nit) : '';
                                $cmpAdm  = $complex->admin_name ? (' · Adm: ' . \Illuminate\Support\Str::limit($complex->admin_name, 26)) : '';
                                $cmpLbl  = $complex->complex_name . ($cmpCity ? ' (' . $cmpCity . ')' : '') . $cmpNit . $cmpAdm;
                            @endphp
                            <option value="{{ $complex->complex_code }}"
                                data-cop-id="{{ $complex->id }}"
                                data-city-code="{{ $complex->city_code }}"
                                {{ ((string) $valComplex !== '' && (string) $valComplex === (string) $complex->complex_code) || ((string) $valCopropiedadId !== '' && (string) $valCopropiedadId === (string) $complex->id) ? 'selected' : '' }}>
                                {{ $cmpLbl }}
                            </option>
                        @endforeach
                    </select>
                    @error('complex_code') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div id="propPhPreviewCard" style="display:none;background:#ffffff;border:1px solid #cbd5e1;border-left:4px solid #1b5e20;border-radius:10px;padding:10px 14px;margin-top:8px;font-size:12.5px;color:#0f172a;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap;">
                        <div>
                            <strong id="phPrevName" style="font-size:13.5px;color:#0f291e;"></strong>
                            <span id="phPrevNit" style="margin-left:6px;background:#e0f2fe;color:#0369a1;padding:1px 7px;border-radius:999px;font-size:11px;font-weight:700;"></span>
                            <span id="phPrevRegime" style="margin-left:4px;background:#dcfce7;color:#166534;padding:1px 7px;border-radius:999px;font-size:11px;font-weight:700;"></span>
                            <div id="phPrevAddr" style="font-size:12px;color:#475569;margin-top:3px;"></div>
                            <div id="phPrevAdmin" style="font-size:12px;color:#14532d;margin-top:3px;font-weight:600;"></div>
                        </div>
                        <a id="phPrevLink" href="#" target="_blank" style="display:inline-flex;align-items:center;gap:4px;padding:5px 10px;border-radius:8px;background:#f0fdf4;border:1px solid #86efac;color:#14532d;font-size:11.5px;font-weight:700;text-decoration:none;">
                            <i class="material-icons" style="font-size:14px;">open_in_new</i> Ver / Editar P.H.
                        </a>
                    </div>
                </div>
            </div>

            <div class="prop-subdivider"><span>Dirección Detallada (Uso Privado)</span></div>

            <div class="prop-grid prop-grid-6">
                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="type_direction_id">Tipo Vía</label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="type_direction" data-target-select="type_direction_id" title="Crear nuevo tipo de vía">+ Nuevo</button>
                    </div>
                    <select id="type_direction_id" name="type_direction_id" class="select2 browser-default prop-select">
                        <option value="">Opcional...</option>
                        @foreach($type_directions as $type_direction)
                            <option value="{{ $type_direction->id }}" {{ (string) $valTypeDir === (string) $type_direction->id ? 'selected' : '' }}>{{ $type_direction->name }}</option>
                        @endforeach
                    </select>
                    @error('type_direction_id') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="complement">Vía / Complemento</label>
                    <input id="complement" type="text" name="complement" value="{{ old('complement', $property->complement) }}" placeholder="Ej: 5ta / 42" class="prop-input" />
                    @error('complement') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="numeral">Número (#)</label>
                    <input id="numeral" type="text" name="numeral" value="{{ old('numeral', $property->numeral) }}" placeholder="Ej: 12" class="prop-input" />
                    @error('numeral') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="stripe">Placa (-)</label>
                    <input id="stripe" type="text" name="stripe" value="{{ old('stripe', $property->stripe) }}" placeholder="Ej: 45" class="prop-input" />
                    @error('stripe') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="zipcode">Código Postal</label>
                    <input id="zipcode" type="number" name="zipcode" value="{{ old('zipcode', $property->zipcode) }}" placeholder="Ej: 730001" class="prop-input" />
                    @error('zipcode') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="additional">Interior / Apto / Casa</label>
                    <input id="additional" type="text" name="additional" value="{{ old('additional', $property->additional) }}" placeholder="Ej: Torre 2 Apto 501" class="prop-input" />
                    @error('additional') <span class="prop-err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="prop-preview-box prop-mt-12">
                <i class="material-icons">place</i>
                <div>
                    <small>Dirección armada automáticamente:</small>
                    <strong id="liveAddressPreview">{{ $property->address ?: 'Se armará automáticamente a medida que diligencies los campos de ubicación.' }}</strong>
                </div>
            </div>

            <div class="prop-subdivider"><span>Geolocalización y Google Maps (Opcional)</span></div>

            <div class="prop-grid prop-grid-3">
                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="latitude">Latitud</label>
                        <button type="button" class="prop-mini-add" id="btnExtractCoordsFromMap" title="Extraer latitud y longitud automáticamente del enlace o código iframe de Google Maps">Extraer del mapa</button>
                    </div>
                    <input id="latitude" type="text" name="latitude" value="{{ old('latitude', $property->latitude) }}" placeholder="Ej: 4.438889" class="prop-input" />
                    @error('latitude') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="longitude">Longitud</label>
                    <input id="longitude" type="text" name="longitude" value="{{ old('longitude', $property->longitude) }}" placeholder="Ej: -75.232222" class="prop-input" />
                    @error('longitude') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="map_link">Enlace Google Maps</label>
                    <input id="map_link" type="text" name="map_link" value="{{ old('map_link', $property->map_link) }}" placeholder="https://maps.google.com/..." class="prop-input" />
                    @error('map_link') <span class="prop-err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="prop-field prop-mt-12">
                <label for="map_code">Código HTML Embebido del Mapa (&lt;iframe&gt; de Google Maps)</label>
                <textarea id="map_code" name="map_code" rows="3" class="prop-textarea" placeholder='Pega aquí el código <iframe src="https://www.google.com/maps/embed?..."></iframe>'>{{ old('map_code', $property->map_code) }}</textarea>
                <small class="prop-hint">Pega directamente el código de inserción (&lt;iframe&gt;) de Google Maps. No se corromperá con etiquetas de editor.</small>
                @error('map_code') <span class="prop-err">{{ $message }}</span> @enderror
            </div>
        </div>
    </section>

    {{-- ==================== SECCIÓN 3: PRECIOS, ESPACIOS Y ÁREAS ==================== --}}
    <section id="sec-precios" class="prop-card">
        <div class="prop-card-head">
            <div class="prop-card-title">
                <span class="prop-step-num">3</span>
                <div>
                    <h6>Precios, Distribución y Áreas</h6>
                    <small>Puedes escribir los valores con o sin puntos; el sistema los formatea para facilitar la lectura y los guarda limpiamente.</small>
                </div>
            </div>
        </div>

        <div class="prop-card-body">
            <div class="prop-grid prop-grid-4">
                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="currency_id">Moneda <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="currency" data-target-select="currency_id" title="Crear nueva moneda">+ Nuevo</button>
                    </div>
                    <select id="currency_id" name="currency_id" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona moneda...</option>
                        @foreach($currencies as $currency)
                            <option value="{{ $currency->id }}" {{ (string) $valCurrency === (string) $currency->id ? 'selected' : '' }}>{{ $currency->iso . ' - ' . $currency->name }}</option>
                        @endforeach
                    </select>
                    @error('currency_id') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field" data-op-scope="sale">
                    <div class="prop-label-row">
                        <label for="sale_price">Precio de Venta <span class="req op-req-sale" style="display:none;">*</span></label>
                        <span class="prop-op-tag tag-sale">Venta</span>
                    </div>
                    <input id="sale_price" type="text" inputmode="numeric" name="sale_price" value="{{ old('sale_price', $property->sale_price) }}" placeholder="Ej: 280.000.000" class="prop-input prop-money" />
                    @error('sale_price') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field" data-op-scope="sale">
                    <div class="prop-label-row">
                        <label for="sale_price_old">Precio Venta Anterior (tachado)</label>
                        <span class="prop-op-tag tag-sale">Venta</span>
                    </div>
                    <input id="sale_price_old" type="text" inputmode="numeric" name="sale_price_old" value="{{ old('sale_price_old', $property->sale_price_old) }}" placeholder="Opcional" class="prop-input prop-money" />
                    @error('sale_price_old') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field" data-op-scope="sale">
                    <div class="prop-label-row">
                        <label for="sale_price_range">Rango Precio Venta</label>
                        <span class="prop-op-tag tag-sale">Venta</span>
                    </div>
                    <input id="sale_price_range" type="text" inputmode="numeric" name="sale_price_range" value="{{ old('sale_price_range', $property->sale_price_range) }}" placeholder="Opcional" class="prop-input prop-money" />
                    @error('sale_price_range') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field" data-op-scope="rental">
                    <div class="prop-label-row">
                        <label for="rental_price">Precio de Arriendo (mensual) <span class="req op-req-rental" style="display:none;">*</span></label>
                        <span class="prop-op-tag tag-rental">Arriendo</span>
                    </div>
                    <input id="rental_price" type="text" inputmode="numeric" name="rental_price" value="{{ old('rental_price', $property->rental_price) }}" placeholder="Ej: 1.500.000" class="prop-input prop-money" />
                    @error('rental_price') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field" data-op-scope="rental">
                    <div class="prop-label-row">
                        <label for="rental_price_old">Precio Arriendo Anterior</label>
                        <span class="prop-op-tag tag-rental">Arriendo</span>
                    </div>
                    <input id="rental_price_old" type="text" inputmode="numeric" name="rental_price_old" value="{{ old('rental_price_old', $property->rental_price_old) }}" placeholder="Opcional" class="prop-input prop-money" />
                    @error('rental_price_old') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field" data-op-scope="rental">
                    <div class="prop-label-row">
                        <label for="rental_price_range">Rango Precio Arriendo</label>
                        <span class="prop-op-tag tag-rental">Arriendo</span>
                    </div>
                    <input id="rental_price_range" type="text" inputmode="numeric" name="rental_price_range" value="{{ old('rental_price_range', $property->rental_price_range) }}" placeholder="Opcional" class="prop-input prop-money" />
                    @error('rental_price_range') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field" data-op-scope="both">
                    <div class="prop-label-row">
                        <label for="administration_price">Valor Administración</label>
                        <span class="prop-op-tag tag-both">PH / Ambos</span>
                    </div>
                    <input id="administration_price" type="text" inputmode="numeric" name="administration_price" value="{{ old('administration_price', $property->administration_price) }}" placeholder="0" class="prop-input prop-money" />
                    @error('administration_price') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field" data-op-scope="sale" data-swap-field="1">
                    <div class="prop-label-row">
                        <label for="swap_price">Precio Permuta</label>
                        <span class="prop-op-tag tag-sale">Venta / Permuta</span>
                    </div>
                    <input id="swap_price" type="text" inputmode="numeric" name="swap_price" value="{{ old('swap_price', $property->swap_price) }}" placeholder="Opcional" class="prop-input prop-money" />
                    @error('swap_price') <span class="prop-err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="prop-subdivider"><span>Espacios, Áreas y Antigüedad</span></div>

            <div class="prop-grid prop-grid-5">
                <div class="prop-field">
                    <label for="bedrooms">Habitaciones / Cuartos</label>
                    <input id="bedrooms" type="number" min="0" max="200" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms ?? 0) }}" class="prop-input" />
                    @error('bedrooms') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="bathrooms">Baños</label>
                    <input id="bathrooms" type="number" min="0" max="200" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms ?? 0) }}" class="prop-input" />
                    @error('bathrooms') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="garages">Garajes / Parqueaderos</label>
                    <input id="garages" type="number" min="0" max="200" name="garages" value="{{ old('garages', $property->garages ?? 0) }}" class="prop-input" />
                    @error('garages') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="floors">Pisos / Niveles</label>
                    <input id="floors" type="number" min="0" max="200" name="floors" value="{{ old('floors', $property->floors ?? 1) }}" class="prop-input" />
                    @error('floors') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="antiquity">Año Construcción <span class="req">*</span></label>
                    @php $antiquityVal = ($property && method_exists($property, 'getAttributes')) ? ($property->getAttributes()['antiquity'] ?? null) : null; @endphp
                    <input id="antiquity" type="number" min="1000" max="{{ date('Y') + 5 }}" name="antiquity" value="{{ old('antiquity', $antiquityVal ?: date('Y')) }}" class="prop-input" required />
                    <small class="prop-hint" id="antiquityHint"></small>
                    @error('antiquity') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="area">Área Terreno</label>
                    <input id="area" type="number" step="any" min="0" name="area" value="{{ old('area', $property->area) }}" placeholder="0" class="prop-input" />
                    @error('area') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="built_area">Área Construida</label>
                    <input id="built_area" type="number" step="any" min="0" name="built_area" value="{{ old('built_area', $property->built_area) }}" placeholder="0" class="prop-input" />
                    @error('built_area') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label for="total_area">Área Total <span class="req">*</span></label>
                    <input id="total_area" type="number" step="any" min="0" name="total_area" value="{{ old('total_area', $property->total_area) }}" placeholder="Ej: 120" class="prop-input" required />
                    @error('total_area') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="type_area_id">Unidad de Área <span class="req">*</span></label>
                        <button type="button" class="prop-mini-add" data-quick-catalog="type_area" data-target-select="type_area_id" title="Crear nueva unidad de área">+ Nuevo</button>
                    </div>
                    <select id="type_area_id" name="type_area_id" class="select2 browser-default prop-select" required>
                        <option value="">Selecciona unidad...</option>
                        @foreach($type_areas as $type_area)
                            <option value="{{ $type_area->id }}" {{ (string) $valTypeArea === (string) $type_area->id ? 'selected' : '' }}>{{ $type_area->symbol . ' - ' . $type_area->name }}</option>
                        @endforeach
                    </select>
                    @error('type_area_id') <span class="prop-err">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== SECCIÓN 4: OPCIONES DE PUBLICACIÓN ==================== --}}
    <section id="sec-opciones" class="prop-card">
        <div class="prop-card-head">
            <div class="prop-card-title">
                <span class="prop-step-num">4</span>
                <div>
                    <h6>Opciones Comerciales, Convivencia y Estado de Publicación</h6>
                    <small>Controla visibilidad, distintivos comerciales, condiciones de negocio y normas de convivencia del inmueble en el sitio web.</small>
                </div>
            </div>
        </div>

        <div class="prop-card-body">
            <div class="prop-subdivider" style="margin-top:0;"><span>Publicación y Visibilidad en el Portal</span></div>
            <div class="prop-grid prop-grid-6">
                <div class="prop-field">
                    <label>Activo en Portal <span class="req">*</span></label>
                    <div class="prop-seg-group">
                        <label class="prop-seg-item prop-seg-green"><input type="radio" name="active" value="Si" {{ $valActive === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label class="prop-seg-item prop-seg-red"><input type="radio" name="active" value="No" {{ $valActive !== 'Si' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                    @error('active') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label>Exclusivo <span class="req">*</span></label>
                    <div class="prop-seg-group">
                        <label class="prop-seg-item"><input type="radio" name="exclusive" value="Si" {{ $valExclusive === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label class="prop-seg-item"><input type="radio" name="exclusive" value="No" {{ $valExclusive !== 'Si' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                    @error('exclusive') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label>Destacado <span class="req">*</span></label>
                    <div class="prop-seg-group">
                        <label class="prop-seg-item"><input type="radio" name="featured" value="Si" {{ $valFeatured === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label class="prop-seg-item"><input type="radio" name="featured" value="No" {{ $valFeatured !== 'Si' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                    @error('featured') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label>Negociable <span class="req">*</span></label>
                    <div class="prop-seg-group">
                        <label class="prop-seg-item"><input type="radio" name="negotiable" value="Si" {{ $valNegotiable === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label class="prop-seg-item"><input type="radio" name="negotiable" value="No" {{ $valNegotiable !== 'Si' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                    @error('negotiable') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field">
                    <label>Amoblado <span class="req">*</span></label>
                    <div class="prop-seg-group">
                        <label class="prop-seg-item"><input type="radio" name="furnished" value="Si" {{ $valFurnished === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label class="prop-seg-item"><input type="radio" name="furnished" value="No" {{ $valFurnished !== 'Si' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                    @error('furnished') <span class="prop-err">{{ $message }}</span> @enderror
                </div>

                <div class="prop-field" data-op-scope="rental">
                    <div class="prop-label-row">
                        <label>Admon Incluida <span class="req">*</span></label>
                        <span class="prop-op-tag tag-rental">Arriendo</span>
                    </div>
                    <div class="prop-seg-group">
                        <label class="prop-seg-item"><input type="radio" name="admin_included" value="Si" {{ $valAdminIncluded === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label class="prop-seg-item"><input type="radio" name="admin_included" value="No" {{ $valAdminIncluded !== 'Si' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                    @error('admin_included') <span class="prop-err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="prop-subdivider"><span>Convivencia, Depósito, Mascotas y Servicios</span></div>
            <div class="prop-grid prop-grid-6">
                @foreach($commercialOptionsMeta as $optKey => $optInfo)
                    @if($optInfo['group'] === 'coexistence')
                        @php $optScope = $optInfo['scope'] ?? 'both'; @endphp
                        <div class="prop-field" data-op-scope="{{ $optScope }}" title="{{ $optInfo['hint'] }}">
                            <label class="prop-opt-label">
                                <i class="material-icons">{{ $optInfo['mat_icon'] }}</i>
                                <span>{{ $optInfo['label'] }}</span>
                                @if($optScope === 'rental')<span class="prop-op-tag tag-rental">Arriendo</span>@elseif($optScope === 'sale')<span class="prop-op-tag tag-sale">Venta</span>@endif
                            </label>
                            <div class="prop-seg-group">
                                <label class="prop-seg-item prop-seg-green"><input type="radio" name="{{ $optKey }}" value="Si" {{ ($valCommercial[$optKey] ?? 'No') === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                                <label class="prop-seg-item"><input type="radio" name="{{ $optKey }}" value="No" {{ ($valCommercial[$optKey] ?? 'No') !== 'Si' ? 'checked' : '' }}><span>No</span></label>
                            </div>
                            @error($optKey) <span class="prop-err">{{ $message }}</span> @enderror
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="prop-subdivider"><span>Condiciones de Negocio y Trámite</span></div>
            <div class="prop-grid prop-grid-6">
                @foreach($commercialOptionsMeta as $optKey => $optInfo)
                    @if($optInfo['group'] === 'commercial')
                        @php $optScope = $optInfo['scope'] ?? 'both'; @endphp
                        <div class="prop-field" data-op-scope="{{ $optScope }}" title="{{ $optInfo['hint'] }}">
                            <label class="prop-opt-label">
                                <i class="material-icons">{{ $optInfo['mat_icon'] }}</i>
                                <span>{{ $optInfo['label'] }}</span>
                                @if($optScope === 'rental')<span class="prop-op-tag tag-rental">Arriendo</span>@elseif($optScope === 'sale')<span class="prop-op-tag tag-sale">Venta</span>@endif
                            </label>
                            <div class="prop-seg-group">
                                <label class="prop-seg-item prop-seg-green"><input type="radio" name="{{ $optKey }}" value="Si" {{ ($valCommercial[$optKey] ?? 'No') === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                                <label class="prop-seg-item"><input type="radio" name="{{ $optKey }}" value="No" {{ ($valCommercial[$optKey] ?? 'No') !== 'Si' ? 'checked' : '' }}><span>No</span></label>
                            </div>
                            @if(!$optInfo['public'])
                                <small class="prop-hint" style="font-size:0.72rem;color:#64748b;">Uso interno / red comercial</small>
                            @endif
                            @error($optKey) <span class="prop-err">{{ $message }}</span> @enderror
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    {{-- ==================== SECCIÓN 5: DESCRIPCIONES Y NOTAS PRIVADAS ==================== --}}
    <section id="sec-textos" class="prop-card">
        <div class="prop-card-head">
            <div class="prop-card-title">
                <span class="prop-step-num">5</span>
                <div>
                    <h6>Descripción, Inventario, Requisitos y Notas Privadas</h6>
                    <small>Redacta los detalles públicos y las anotaciones internas de reserva.</small>
                </div>
            </div>
        </div>

        <div class="prop-card-body">
            <div class="prop-editor-tabs">
                <button type="button" class="prop-etab active" data-target="tab-desc"><i class="material-icons">subject</i> Descripción Pública</button>
                <button type="button" class="prop-etab" data-target="tab-inv"><i class="material-icons">list</i> Inventario</button>
                <button type="button" class="prop-etab" data-target="tab-req"><i class="material-icons">assignment</i> Requisitos</button>
                <button type="button" class="prop-etab prop-etab-private" data-target="tab-priv"><i class="material-icons">lock</i> Notas Privadas (Reserva)</button>
            </div>

            <div class="prop-etab-panel active" id="tab-desc">
                <label for="description" class="prop-editor-label">Descripción Manual (visible en el sitio web)</label>
                <textarea id="description" name="description" class="ckeditor" cols="50" rows="8">{{ old('description', $property->description) }}</textarea>
                @error('description') <span class="prop-err">{{ $message }}</span> @enderror
            </div>

            <div class="prop-etab-panel" id="tab-inv">
                <label for="inventory" class="prop-editor-label">Inventario Manual</label>
                <textarea id="inventory" name="inventory" class="ckeditor" cols="50" rows="8">{{ old('inventory', $property->inventory) }}</textarea>
                @error('inventory') <span class="prop-err">{{ $message }}</span> @enderror
            </div>

            <div class="prop-etab-panel" id="tab-req">
                <label for="requirements" class="prop-editor-label" id="reqModeHint">Requisitos Manuales (documentos para arriendo/venta)</label>
                <textarea id="requirements" name="requirements" class="ckeditor" cols="50" rows="8">{{ old('requirements', $property->requirements) }}</textarea>
                @error('requirements') <span class="prop-err">{{ $message }}</span> @enderror
            </div>

            <div class="prop-etab-panel" id="tab-priv">
                <label for="private_notes" class="prop-editor-label" style="color:#b71c1c;">Notas Privadas — Absoluta Reserva (solo visibles en el backoffice)</label>
                <textarea id="private_notes" name="private_notes" class="ckeditor" cols="50" rows="8">{{ old('private_notes', $property->private_notes) }}</textarea>
                @error('private_notes') <span class="prop-err">{{ $message }}</span> @enderror
            </div>
        </div>
    </section>

    {{-- ==================== SECCIÓN 6: ATRIBUTOS Y ENTIDADES CERCANAS ==================== --}}
    <section id="sec-atributos" class="prop-card">
        <div class="prop-card-head">
            <div class="prop-card-title">
                <span class="prop-step-num">6</span>
                <div>
                    <h6>Atributos del Inmueble y Entidades Cercanas</h6>
                    <small>Crea, edita, mueve entre categorías, activa/desactiva o restaura registros directamente desde aquí sin salir ni recargar el formulario.</small>
                </div>
            </div>
            <button type="button" class="prop-attr-btn prop-btn-suggest" id="btnOpenSuggestedAttributes">
                <i class="material-icons">library_add</i> Catálogo sugerido
            </button>
        </div>

        <div class="prop-card-body">
            {{-- Contenedores ocultos que preservan selecciones aunque se filtren o cambien vistas --}}
            <div id="catalogHiddenInputs"></div>

            @php
                $attrBlocks = [
                    [
                        'id' => 'internal',
                        'title' => 'Atributos Internos',
                        'icon' => 'weekend',
                        'name' => 'internal_attributes[]',
                        'items' => $internal_attributes,
                        'selected' => array_map('strval', (array) $selectedInternal),
                    ],
                    [
                        'id' => 'external',
                        'title' => 'Atributos Externos',
                        'icon' => 'nature_people',
                        'name' => 'external_attributes[]',
                        'items' => $external_attributes,
                        'selected' => array_map('strval', (array) $selectedExternal),
                    ],
                    [
                        'id' => 'industry',
                        'title' => 'Atributos del Sector',
                        'icon' => 'location_city',
                        'name' => 'industry_attributes[]',
                        'items' => $industry_attributes,
                        'selected' => array_map('strval', (array) $selectedIndustry),
                    ],
                ];
            @endphp

            @foreach($attrBlocks as $block)
                <div class="prop-attr-group" data-attr-group="{{ $block['id'] }}">
                    <div class="prop-attr-head">
                        <div class="prop-attr-title">
                            <i class="material-icons">{{ $block['icon'] }}</i>
                            <strong>{{ $block['title'] }}</strong>
                            <span class="prop-attr-badge" id="count-{{ $block['id'] }}">{{ count($block['selected']) }} seleccionados</span>
                            <span class="prop-attr-badge-muted" id="inactive-count-{{ $block['id'] }}">0 inactivos/papelera</span>
                        </div>
                        <div class="prop-attr-tools">
                            <input type="text" class="prop-attr-search" placeholder="Filtrar {{ strtolower($block['title']) }}..." data-search-group="{{ $block['id'] }}">
                            <button type="button" class="prop-attr-btn prop-toggle-inactive" data-toggle-inactive="{{ $block['id'] }}" title="Mostrar u ocultar atributos inactivos y en papelera">
                                <i class="material-icons">restore</i> Inactivos / Papelera
                            </button>
                            <button type="button" class="prop-attr-btn prop-btn-add-inline" data-new-attr="{{ $block['id'] }}">
                                <i class="material-icons">add</i> Nuevo
                            </button>
                            <button type="button" class="prop-attr-btn" data-clear-group="{{ $block['id'] }}">Limpiar</button>
                        </div>
                    </div>
                    <div class="prop-attr-grid" id="attr-grid-{{ $block['id'] }}"></div>
                </div>
            @endforeach

            {{-- BLOQUE ESPECIAL: ENTIDADES CERCANAS CON GPS, CIUDAD/DEPTO, DESCUBRIMIENTO Y CRUD INLINE --}}
            <div class="prop-attr-group prop-entity-group" data-attr-group="entities">
                <div class="prop-attr-head">
                    <div class="prop-attr-title">
                        <i class="material-icons">store</i>
                        <strong>Entidades Cercanas</strong>
                        <span class="prop-attr-badge" id="count-entities">{{ count($selectedEntities) }} seleccionadas</span>
                        <span class="prop-attr-badge-muted" id="inactive-count-entities">0 inactivas/papelera</span>
                    </div>
                    <div class="prop-attr-tools">
                        <button type="button" class="prop-attr-btn prop-btn-discover" id="btnToggleDiscoverEntities">
                            <i class="material-icons">explore</i> Descubrir nuevas (GPS / Ciudad)
                        </button>
                        <button type="button" class="prop-attr-btn prop-toggle-inactive" id="btnToggleInactiveEntities" title="Mostrar entidades inactivas y en papelera">
                            <i class="material-icons">restore</i> Inactivas / Papelera
                        </button>
                        <button type="button" class="prop-attr-btn prop-btn-add-inline" id="btnNewEntityModal">
                            <i class="material-icons">add</i> Nueva Entidad
                        </button>
                        <button type="button" class="prop-attr-btn" data-clear-group="entities">Limpiar</button>
                    </div>
                </div>

                {{-- Barra de consulta inteligente (GPS vs Departamento/Ciudad vs Todas) --}}
                <div class="prop-ent-filterbar">
                    <div class="prop-ent-modes" id="entityModeButtons">
                        <button type="button" class="prop-mode-btn active" data-entity-mode="auto"><i class="material-icons">my_location</i> Automático</button>
                        <button type="button" class="prop-mode-btn" data-entity-mode="nearby"><i class="material-icons">gps_fixed</i> Cercanas GPS</button>
                        <button type="button" class="prop-mode-btn" data-entity-mode="city"><i class="material-icons">location_city</i> Ciudad</button>
                        <button type="button" class="prop-mode-btn" data-entity-mode="state"><i class="material-icons">map</i> Departamento</button>
                        <button type="button" class="prop-mode-btn" data-entity-mode="all"><i class="material-icons">public</i> Todas</button>
                    </div>

                    <div class="prop-ent-controls">
                        <select id="entityRadiusSelect" class="browser-default prop-ent-select" title="Radio de búsqueda por GPS">
                            <option value="0.5">Radio 500 m</option>
                            <option value="1">Radio 1 km</option>
                            <option value="2">Radio 2 km</option>
                            <option value="5" selected>Radio 5 km</option>
                            <option value="10">Radio 10 km</option>
                            <option value="25">Radio 25 km</option>
                        </select>

                        <select id="entityTypeFilter" class="browser-default prop-ent-select" title="Filtrar por tipo de entidad">
                            <option value="">Todos los tipos</option>
                            @foreach($type_entities ?? [] as $te)
                                <option value="{{ $te->id }}">{{ $te->name }}</option>
                            @endforeach
                        </select>

                        <input type="text" id="entitySearchInput" class="prop-attr-search" placeholder="Buscar por nombre, barrio o dirección...">

                        <button type="button" class="prop-attr-btn" id="btnRefreshEntities" title="Volver a consultar entidades">
                            <i class="material-icons">refresh</i> Consultar
                        </button>
                    </div>
                </div>

                <div class="prop-ent-context-bar" id="entityContextStatus">
                    Cargando entidades cercanas...
                </div>

                {{-- Panel expandible de descubrimiento profundo de NUEVAS entidades (por crear) --}}
                <div id="entityDiscoverPanel" class="prop-discover-panel" style="display:none;">
                    <div class="prop-discover-head">
                        <div>
                            <strong><i class="material-icons">explore</i> Descubrir Nuevas Entidades en la Zona (Mapa / OpenStreetMap)</strong>
                            <small>Consulta lugares reales alrededor de la Latitud/Longitud del inmueble o de su Ciudad y Departamento, y créalos con un clic.</small>
                        </div>
                        <div class="prop-discover-controls">
                            <select id="discoverCategorySelect" class="browser-default prop-ent-select">
                                <option value="all">Todas las categorías</option>
                                <option value="education">Educación (Colegios / Univ.)</option>
                                <option value="health">Salud (Clínicas / Hospitales / Farmacias)</option>
                                <option value="shopping">Comercio (C. Comerciales / Supermercados)</option>
                                <option value="finance">Bancos / Finanzas</option>
                                <option value="parks">Parques / Iglesias / Deporte / Cultura</option>
                                <option value="transport">Transporte / Seguridad</option>
                            </select>
                            <select id="discoverRadiusSelect" class="browser-default prop-ent-select">
                                <option value="0.5">500 m</option>
                                <option value="1">1 km</option>
                                <option value="2" selected>2 km</option>
                                <option value="3">3 km</option>
                                <option value="5">5 km</option>
                            </select>
                            <button type="button" class="prop-attr-btn prop-btn-add-inline" id="btnRunDiscoverEntities">
                                <i class="material-icons">search</i> Buscar en Mapa
                            </button>
                            <button type="button" class="prop-attr-btn" id="btnCloseDiscoverEntities">Cerrar</button>
                        </div>
                    </div>
                    <div id="discoverStatusMsg" class="prop-discover-status"></div>
                    <div id="discoverResultsGrid" class="prop-discover-grid"></div>
                </div>

                {{-- Grilla de entidades existentes en BD --}}
                <div class="prop-ent-grid" id="entitiesGrid"></div>
            </div>
        </div>
    </section>

    {{-- ==================== SECCIÓN 7: MULTIMEDIA Y DOCUMENTOS ==================== --}}
    <section id="sec-multimedia" class="prop-card">
        <div class="prop-card-head">
            <div class="prop-card-title">
                <span class="prop-step-num">7</span>
                <div>
                    <h6>Fotos, Planos, Documentos, Videos y Audios</h6>
                    <small>Arrastra las fotos de la galería para reordenarlas, rótalas con un clic o elimínalas antes de guardar.</small>
                </div>
            </div>
        </div>

        <div class="prop-card-body">
            {{-- Foto Principal --}}
            <div class="prop-media-box">
                <div class="prop-media-box-head">
                    <strong><i class="material-icons">photo_camera</i> Foto Principal (Portada) @if(!$isEdit)<span class="req">*</span>@endif</strong>
                    <small>Se redimensiona automáticamente y se le aplica la marca de agua corporativa.</small>
                </div>
                <div class="prop-main-photo-row">
                    <div class="prop-main-photo-preview" id="mainPhotoPreviewWrap">
                        @if($isEdit && !empty($property->main_photo))
                            <img id="mainPhotoPreviewImg" src="{{ asset('properties/photos/' . $property->code . '/main/' . $property->main_photo) }}" alt="Foto principal actual" />
                        @else
                            <img id="mainPhotoPreviewImg" src="" alt="Vista previa" style="display:none;" />
                            <div id="mainPhotoEmpty" class="prop-photo-placeholder">
                                <i class="material-icons">add_a_photo</i>
                                <span>Sin imagen seleccionada</span>
                            </div>
                        @endif
                    </div>
                    <div class="prop-main-photo-input">
                        <label class="prop-upload-btn" for="main_photo">
                            <i class="material-icons">cloud_upload</i>
                            <span>{{ $isEdit && !empty($property->main_photo) ? 'Cambiar Foto Principal' : 'Seleccionar Foto Principal' }}</span>
                        </label>
                        <input type="file" id="main_photo" name="main_photo" accept="image/*,.dng,.DNG,.heic,.HEIC,.avif,.AVIF" style="display:none;" {{ !$isEdit ? 'required' : '' }} />
                        <p class="prop-file-name" id="mainPhotoFileName">{{ $isEdit && !empty($property->main_photo) ? 'Actual: ' . $property->main_photo : 'Formatos: JPG, PNG, WEBP, HEIC, DNG (Máx. 50MB)' }}</p>
                        @error('main_photo') <span class="prop-err">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Galería de Fotos --}}
            <div class="prop-media-box prop-mt-16">
                <div class="prop-media-box-head">
                    <strong><i class="material-icons">collections</i> Galería de Fotos (<span id="galleryCountBadge">{{ count($photos ?? []) }}</span> fotos)</strong>
                    <small>Puedes seleccionar múltiples imágenes a la vez, arrastrarlas para cambiar el orden y rotarlas.</small>
                </div>
                <div class="prop-gallery-toolbar">
                    <label class="prop-upload-btn prop-upload-btn-outline" for="photos">
                        <i class="material-icons">add_a_photo</i>
                        <span>Agregar Fotos a la Galería (Máx. 200)</span>
                    </label>
                    <input type="file" id="photos" name="photos[]" accept="image/*,.dng,.DNG,.heic,.HEIC,.avif,.AVIF" multiple style="display:none;" />
                    <button type="button" class="prop-btn-ghost-danger" id="clearAllGalleryBtn" style="display:none;">
                        <i class="material-icons">delete_sweep</i> Quitar todas
                    </button>
                </div>
                @error('photos') <span class="prop-err">{{ $message }}</span> @enderror
                @error('photos.*') <span class="prop-err">{{ $message }}</span> @enderror
                <div id="preview" class="image-preview"></div>
            </div>

            {{-- Planos, Documentos, Videos y Audios --}}
            <div class="prop-grid prop-grid-2 prop-mt-16">
                {{-- Planos --}}
                <div class="prop-media-box">
                    <div class="prop-media-box-head">
                        <strong><i class="material-icons">layers</i> Planos del Inmueble</strong>
                    </div>
                    <div class="prop-field">
                        <label for="main_plan">Plano Principal (Imagen)</label>
                        <input type="file" id="main_plan" name="main_plan" accept="image/*,.dng,.DNG,.heic,.HEIC,.avif,.AVIF" class="prop-file-native" />
                        @if($isEdit && !empty($property->main_plan))
                            <div class="prop-existing-file">
                                <a href="{{ asset('properties/plans/' . $property->code . '/main/' . $property->main_plan) }}" target="_blank">
                                    <i class="material-icons">image</i> Actual: {{ $property->main_plan }}
                                </a>
                            </div>
                        @endif
                        @error('main_plan') <span class="prop-err">{{ $message }}</span> @enderror
                    </div>
                    <div class="prop-field prop-mt-10">
                        <label for="plans">Planos Adicionales (Múltiples)</label>
                        <input type="file" id="plans" name="plans[]" accept="image/*,.dng,.DNG,.heic,.HEIC,.avif,.AVIF" multiple class="prop-file-native" />
                        @if(!empty($existingPlans))
                            <div class="prop-existing-list">
                                @foreach($existingPlans as $pFile)
                                    <label class="prop-existing-item">
                                        <a href="{{ asset('properties/plans/' . $property->code . '/others/' . $pFile) }}" target="_blank">{{ $pFile }}</a>
                                        <span class="prop-rm-tag"><input type="checkbox" name="remove_plans[]" value="{{ $pFile }}"> Eliminar</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        @error('plans.*') <span class="prop-err">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Documentos --}}
                <div class="prop-media-box">
                    <div class="prop-media-box-head">
                        <strong><i class="material-icons">attach_file</i> Documentos del Inmueble</strong>
                    </div>
                    <div class="prop-field">
                        <label for="main_document">Documento Principal (PDF, Word, Excel)</label>
                        <input type="file" id="main_document" name="main_document" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar" class="prop-file-native" />
                        @if($isEdit && !empty($property->main_document))
                            <div class="prop-existing-file">
                                <a href="{{ asset('properties/documents/' . $property->code . '/main/' . $property->main_document) }}" target="_blank">
                                    <i class="material-icons">description</i> Actual: {{ $property->main_document }}
                                </a>
                            </div>
                        @endif
                        @error('main_document') <span class="prop-err">{{ $message }}</span> @enderror
                    </div>
                    <div class="prop-field prop-mt-10">
                        <label for="documents">Documentos Adicionales (Múltiples)</label>
                        <input type="file" id="documents" name="documents[]" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar" multiple class="prop-file-native" />
                        @if(!empty($existingDocuments))
                            <div class="prop-existing-list">
                                @foreach($existingDocuments as $dFile)
                                    <label class="prop-existing-item">
                                        <a href="{{ asset('properties/documents/' . $property->code . '/others/' . $dFile) }}" target="_blank">{{ $dFile }}</a>
                                        <span class="prop-rm-tag"><input type="checkbox" name="remove_documents[]" value="{{ $dFile }}"> Eliminar</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        @error('documents.*') <span class="prop-err">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Videos --}}
                <div class="prop-media-box">
                    <div class="prop-media-box-head">
                        <strong><i class="material-icons">videocam</i> Videos y Enlaces Multimedia</strong>
                    </div>
                    <div class="prop-grid prop-grid-2">
                        <div class="prop-field">
                            <label for="main_video">Video Principal</label>
                            <input type="file" id="main_video" name="main_video" accept="video/*" class="prop-file-native" />
                            @if($isEdit && !empty($property->main_video))
                                <div class="prop-existing-file">
                                    <a href="{{ asset('properties/videos/' . $property->code . '/main/' . $property->main_video) }}" target="_blank">
                                        <i class="material-icons">ondemand_video</i> Actual: {{ $property->main_video }}
                                    </a>
                                </div>
                            @endif
                            @error('main_video') <span class="prop-err">{{ $message }}</span> @enderror
                        </div>
                        <div class="prop-field">
                            <label for="videos">Videos Adicionales</label>
                            <input type="file" id="videos" name="videos[]" accept="video/*" multiple class="prop-file-native" />
                            @if(!empty($existingVideos))
                                <div class="prop-existing-list">
                                    @foreach($existingVideos as $vFile)
                                        <label class="prop-existing-item">
                                            <a href="{{ asset('properties/videos/' . $property->code . '/others/' . $vFile) }}" target="_blank">{{ $vFile }}</a>
                                            <span class="prop-rm-tag"><input type="checkbox" name="remove_videos[]" value="{{ $vFile }}"> Eliminar</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                            @error('videos.*') <span class="prop-err">{{ $message }}</span> @enderror
                        </div>
                        <div class="prop-field">
                            <label for="link_youtube">Link YouTube</label>
                            <input id="link_youtube" type="text" name="link_youtube" value="{{ old('link_youtube', $property->link_youtube) }}" placeholder="https://www.youtube.com/watch?v=..." class="prop-input" />
                            @error('link_youtube') <span class="prop-err">{{ $message }}</span> @enderror
                        </div>
                        <div class="prop-field">
                            <label for="link_facebook">Link Facebook</label>
                            <input id="link_facebook" type="text" name="link_facebook" value="{{ old('link_facebook', $property->link_facebook) }}" placeholder="https://www.facebook.com/..." class="prop-input" />
                            @error('link_facebook') <span class="prop-err">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- Audios --}}
                <div class="prop-media-box">
                    <div class="prop-media-box-head">
                        <strong><i class="material-icons">audiotrack</i> Audios del Inmueble</strong>
                    </div>
                    <div class="prop-field">
                        <label for="main_audio">Audio Principal (MP3, WAV, M4A, OGG)</label>
                        <input type="file" id="main_audio" name="main_audio" accept="audio/*" class="prop-file-native" />
                        @if($isEdit && !empty($property->main_audio))
                            <div class="prop-existing-file">
                                <a href="{{ asset('properties/audios/' . $property->code . '/main/' . $property->main_audio) }}" target="_blank">
                                    <i class="material-icons">audiotrack</i> Actual: {{ $property->main_audio }}
                                </a>
                            </div>
                        @endif
                        @error('main_audio') <span class="prop-err">{{ $message }}</span> @enderror
                    </div>
                    <div class="prop-field prop-mt-10">
                        <label for="audios">Audios Adicionales</label>
                        <input type="file" id="audios" name="audios[]" accept="audio/*" multiple class="prop-file-native" />
                        @if(!empty($existingAudios))
                            <div class="prop-existing-list">
                                @foreach($existingAudios as $aFile)
                                    <label class="prop-existing-item">
                                        <a href="{{ asset('properties/audios/' . $property->code . '/others/' . $aFile) }}" target="_blank">{{ $aFile }}</a>
                                        <span class="prop-rm-tag"><input type="checkbox" name="remove_audios[]" value="{{ $aFile }}"> Eliminar</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        @error('audios.*') <span class="prop-err">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== SECCIÓN 8: PERSONAS ASOCIADAS ==================== --}}
    <section id="sec-personas" class="prop-card">
        <div class="prop-card-head">
            <div class="prop-card-title">
                <span class="prop-step-num">8</span>
                <div>
                    <h6>Personas Asociadas al Inmueble</h6>
                    <small>Asigna uno o varios agentes responsables y opcionalmente propietarios, referentes, arrendatarios o deudores. Puedes buscar por nombre o documento.</small>
                </div>
            </div>
        </div>

        <div class="prop-card-body">
            <input type="hidden" name="_people_multi_submitted" value="1" />
            @php
                $peopleGroups = [
                    [
                        'id' => 'agents_ids',
                        'name' => 'agents_ids[]',
                        'label' => 'Agente(s) Inmobiliario(s)',
                        'required' => true,
                        'role' => 'agente',
                        'placeholder' => 'Selecciona uno o más agentes...',
                        'items' => $agents,
                        'selected' => $valAgentsIds,
                        'err_keys' => ['agent_id', 'agents_ids'],
                        'hint' => 'El primer agente seleccionado queda como agente principal en el portal.',
                    ],
                    [
                        'id' => 'owners_ids',
                        'name' => 'owners_ids[]',
                        'label' => 'Propietario(s) del Inmueble',
                        'required' => false,
                        'role' => 'propietario',
                        'placeholder' => 'Opcional: selecciona uno o más propietarios...',
                        'items' => $owners,
                        'selected' => $valOwnersIds,
                        'err_keys' => ['owner_id', 'owners_ids'],
                        'hint' => 'Puedes asociar varios copropietarios.',
                    ],
                    [
                        'id' => 'referers_ids',
                        'name' => 'referers_ids[]',
                        'label' => 'Referente(s)',
                        'required' => false,
                        'role' => 'referente',
                        'placeholder' => 'Opcional: selecciona uno o más referentes...',
                        'items' => $referers,
                        'selected' => $valReferersIds,
                        'err_keys' => ['referer_id', 'referers_ids'],
                        'hint' => '',
                    ],
                    [
                        'id' => 'tenants_ids',
                        'name' => 'tenants_ids[]',
                        'label' => 'Arrendatario(s)',
                        'required' => false,
                        'role' => 'cliente',
                        'placeholder' => 'Opcional: selecciona uno o más arrendatarios...',
                        'items' => $tenants,
                        'selected' => $valTenantsIds,
                        'err_keys' => ['tenant_id', 'tenants_ids'],
                        'hint' => '',
                    ],
                    [
                        'id' => 'debtors_ids',
                        'name' => 'debtors_ids[]',
                        'label' => 'Deudor(es) / Codeudor(es)',
                        'required' => false,
                        'role' => 'cliente',
                        'placeholder' => 'Opcional: selecciona uno o más deudores o codeudores...',
                        'items' => $debtors,
                        'selected' => $valDebtorsIds,
                        'err_keys' => ['debtor_id', 'debtors_ids'],
                        'hint' => '',
                    ],
                ];
            @endphp

            <div class="prop-grid prop-grid-2">
                @foreach($peopleGroups as $pg)
                    @php
                        $pgScope = in_array($pg['id'], ['tenants_ids', 'debtors_ids'], true) ? 'rental' : 'both';
                    @endphp
                    <div class="prop-field" data-op-scope="{{ $pgScope }}">
                        <div class="prop-label-row">
                            <label for="{{ $pg['id'] }}">{{ $pg['label'] }} @if($pg['required'])<span class="req">*</span>@endif @if($pgScope === 'rental')<span class="prop-op-tag tag-rental" style="margin-left:4px;">Arriendo</span>@endif</label>
                            <button type="button" class="prop-mini-add" data-quick-catalog="user" data-target-select="{{ $pg['id'] }}" data-default-role="{{ $pg['role'] }}" title="Registrar nueva persona">+ Nuevo</button>
                        </div>
                        <select id="{{ $pg['id'] }}" name="{{ $pg['name'] }}" class="select2-person browser-default prop-select" multiple="multiple" data-placeholder="{{ $pg['placeholder'] }}" {{ $pg['required'] ? 'required' : '' }}>
                            @foreach($pg['items'] as $person)
                                @php
                                    $pPhoto = !empty($person->photo) ? asset('images/users/photos/' . $person->photo) : '';
                                    $pFullname = $person->fullname ?: trim(($person->name ?? '') . ' ' . ($person->last_name ?? ''));
                                    $pDoc = trim((string) ($person->document ?? ''));
                                @endphp
                                <option value="{{ $person->id }}"
                                    data-photo="{{ $pPhoto }}"
                                    data-fullname="{{ $pFullname }}"
                                    data-document="{{ $pDoc }}"
                                    data-email="{{ $person->email ?? '' }}"
                                    {{ in_array((string) $person->id, $pg['selected'], true) ? 'selected' : '' }}>
                                    {{ $pFullname }}{{ $pDoc !== '' ? ' - Doc: ' . $pDoc : '' }}
                                </option>
                            @endforeach
                        </select>
                        @if(!empty($pg['hint']))
                            <small class="prop-hint">{{ $pg['hint'] }}</small>
                        @endif
                        @foreach($pg['err_keys'] as $ek)
                            @error($ek) <span class="prop-err">{{ $message }}</span> @enderror
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ==================== SECCIÓN 9: SERVICIOS PÚBLICOS DOMICILIARIOS ==================== --}}
    @include('theme.backoffice.pages.property.partials.public-services-section')

    {{-- ==================== BARRA FIJA INFERIOR DE GUARDADO ==================== --}}
    <div class="prop-sticky-footer">
        <div class="prop-sticky-footer-left">
            <a href="{{ route('backoffice.property.index') }}" class="prop-btn-secondary">
                <i class="material-icons">arrow_back</i> Volver al listado
            </a>
            @if($isEdit)
                <a href="{{ route('backoffice.property.show', $property) }}" class="prop-btn-secondary">
                    <i class="material-icons">visibility</i> Ver detalle
                </a>
            @endif
        </div>
        <div class="prop-sticky-footer-right">
            <span class="prop-required-note"><span class="req">*</span> Campos obligatorios</span>
            <button class="prop-btn-primary" type="submit" id="btnSubmitProperty">
                <i class="material-icons">{{ $isEdit ? 'save' : 'add_circle_outline' }}</i>
                <span>{{ $isEdit ? 'Guardar Cambios' : 'Registrar Inmueble' }}</span>
            </button>
        </div>
    </div>
</form>

{{-- ==================== MODAL RÁPIDO: CREAR NUEVO BARRIO ==================== --}}
<div id="quickNeighborhoodModal" class="prop-custom-modal" aria-hidden="true">
    <div class="prop-custom-modal-dialog">
        <div class="prop-custom-modal-head">
            <h6><i class="material-icons">add_location</i> Crear Nuevo Barrio</h6>
            <button type="button" class="prop-modal-close" data-close-modal="quickNeighborhoodModal">&times;</button>
        </div>
        <div class="prop-custom-modal-body">
            <p class="prop-hint">El barrio quedará asociado al País, Departamento y Ciudad seleccionados actualmente.</p>
            <div class="prop-field">
                <label for="quick_neighborhood_name">Nombre del Barrio <span class="req">*</span></label>
                <input type="text" id="quick_neighborhood_name" class="prop-input" placeholder="Ej: Cadiz, Piedra Pintada, Vergel..." maxlength="120" />
            </div>
            <div id="quickNeighborhoodFeedback" class="prop-modal-feedback"></div>
        </div>
        <div class="prop-custom-modal-foot">
            <button type="button" class="prop-btn-secondary" data-close-modal="quickNeighborhoodModal">Cancelar</button>
            <button type="button" class="prop-btn-primary" id="saveQuickNeighborhoodBtn">
                <i class="material-icons">check</i> Guardar y Seleccionar
            </button>
        </div>
    </div>
</div>

{{-- ==================== MODALES DE CATÁLOGOS INLINE (ATRIBUTOS Y ENTIDADES) ==================== --}}
@include('theme.backoffice.pages.property.partials.catalog-modals')
<div id="quickComplexModal" class="prop-custom-modal" aria-hidden="true">
    <div class="prop-custom-modal-dialog" style="max-width:560px;">
        <div class="prop-custom-modal-head">
            <h6><i class="material-icons">domain</i> Nueva Copropiedad / Propiedad Horizontal (Ley 675/2001)</h6>
            <button type="button" class="prop-modal-close" data-close-modal="quickComplexModal">&times;</button>
        </div>
        <div class="prop-custom-modal-body">
            <p class="prop-hint">La copropiedad quedará registrada en el Directorio Nacional P.H. con la ciudad seleccionada y disponible para Inmuebles y Constancias.</p>
            <div class="prop-field" style="margin-bottom:10px;">
                <label for="quick_complex_name">Nombre Oficial del Conjunto / Edificio P.H. <span class="req">*</span></label>
                <input type="text" id="quick_complex_name" class="prop-input" placeholder="Ej: Conjunto Residencial Reserva del Vergel P.H." maxlength="180" />
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                <div class="prop-field">
                    <label for="quick_complex_nit">NIT de la P.H. (opcional)</label>
                    <input type="text" id="quick_complex_nit" class="prop-input" placeholder="Ej: 901.234.567-8" maxlength="45" />
                </div>
                <div class="prop-field">
                    <label for="quick_complex_regime">Régimen / Uso P.H.</label>
                    <select id="quick_complex_regime" class="browser-default prop-input">
                        @foreach(($phRegimes ?? \App\Models\Complex::PH_REGIMES) as $rk => $rl)
                            <option value="{{ $rk }}">{{ $rk }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="prop-field" style="margin-bottom:10px;">
                <label for="quick_complex_address">Dirección Oficial / Portería</label>
                <input type="text" id="quick_complex_address" class="prop-input" placeholder="Ej: Calle 60 No. 12-224" maxlength="250" />
            </div>
            <div class="prop-field" style="margin-bottom:10px;">
                <label for="quick_complex_admin">Administrador(a) Actual / Representante Legal</label>
                <input type="text" id="quick_complex_admin" class="prop-input" placeholder="Nombre del administrador o empresa P.H." maxlength="180" />
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div class="prop-field">
                    <label for="quick_complex_phone">Teléfono / WhatsApp Admon.</label>
                    <input type="text" id="quick_complex_phone" class="prop-input" placeholder="Ej: 315 000 0000" maxlength="70" />
                </div>
                <div class="prop-field">
                    <label for="quick_complex_email">Correo Administración</label>
                    <input type="email" id="quick_complex_email" class="prop-input" placeholder="admon@conjunto.com" maxlength="150" />
                </div>
            </div>
            <div id="quickComplexFeedback" class="prop-modal-feedback"></div>
        </div>
        <div class="prop-custom-modal-foot">
            <button type="button" class="prop-btn-secondary" data-close-modal="quickComplexModal">Cancelar</button>
            <button type="button" class="prop-btn-primary" id="saveQuickComplexBtn">
                <i class="material-icons">check</i> Guardar y Seleccionar
            </button>
        </div>
    </div>
</div>
