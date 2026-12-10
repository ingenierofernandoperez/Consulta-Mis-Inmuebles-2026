{{-- ==================== MODAL 1: CREAR / EDITAR / MOVER ATRIBUTO ==================== --}}
<div id="attributeCrudModal" class="prop-custom-modal" aria-hidden="true">
    <div class="prop-custom-modal-dialog" style="max-width:520px;">
        <div class="prop-custom-modal-head">
            <h6 id="attrModalTitle"><i class="material-icons">playlist_add_check</i> Nuevo Atributo</h6>
            <button type="button" class="prop-modal-close" data-close-modal="attributeCrudModal">&times;</button>
        </div>
        <div class="prop-custom-modal-body">
            <input type="hidden" id="attr_modal_id" value="">
            <input type="hidden" id="attr_modal_source_type" value="internal">

            <div class="prop-field">
                <label for="attr_modal_target_type">Categoría del Atributo <span class="req">*</span></label>
                <select id="attr_modal_target_type" class="browser-default prop-select">
                    <option value="internal">Atributos Internos</option>
                    <option value="external">Atributos Externos</option>
                    <option value="industry">Atributos del Sector</option>
                </select>
                <small class="prop-hint" id="attrMoveHint" style="display:none;color:#b45309;font-weight:600;">
                    Al guardar, este atributo se moverá a la categoría destino y se actualizarán automáticamente los inmuebles que lo tenían asignado.
                </small>
            </div>

            <div class="prop-field prop-mt-12">
                <label for="attr_modal_name">Nombre del Atributo <span class="req">*</span></label>
                <input type="text" id="attr_modal_name" class="prop-input" placeholder="Ej: Piscina climatizada, Cocina integral, Vigilancia 24/7..." maxlength="150">
            </div>

            <div class="prop-grid prop-grid-2 prop-mt-12">
                <div class="prop-field">
                    <label for="attr_modal_active">Estado en el Catálogo</label>
                    <select id="attr_modal_active" class="browser-default prop-select">
                        <option value="Si">Activo (Visible)</option>
                        <option value="No">Inactivo (Oculto)</option>
                    </select>
                </div>
                <div class="prop-field" style="justify-content:flex-end;">
                    <label class="prop-inline-check" style="margin-top:20px;">
                        <input type="checkbox" id="attr_modal_autoselect" checked>
                        <span>Marcar en este inmueble</span>
                    </label>
                </div>
            </div>

            <div id="attrModalFeedback" class="prop-modal-feedback"></div>
        </div>
        <div class="prop-custom-modal-foot">
            <button type="button" class="prop-btn-secondary" data-close-modal="attributeCrudModal">Cancelar</button>
            <button type="button" class="prop-btn-primary" id="saveAttributeModalBtn">
                <i class="material-icons">save</i> <span id="attrModalSaveLabel">Guardar Atributo</span>
            </button>
        </div>
    </div>
</div>

{{-- ==================== MODAL 2: CATÁLOGO SUGERIDO DE ATRIBUTOS ==================== --}}
<div id="suggestedAttributesModal" class="prop-custom-modal" aria-hidden="true">
    <div class="prop-custom-modal-dialog prop-modal-lg">
        <div class="prop-custom-modal-head">
            <h6><i class="material-icons">library_add</i> Catálogo Sugerido de Atributos Inmobiliarios</h6>
            <button type="button" class="prop-modal-close" data-close-modal="suggestedAttributesModal">&times;</button>
        </div>
        <div class="prop-custom-modal-body prop-modal-scroll">
            <p class="prop-hint" style="margin-top:0;">
                Selecciona los atributos faltantes que desees agregar a tus catálogos de <strong>Internos</strong>, <strong>Externos</strong> y <strong>del Sector</strong>. Los que ya existen en tu base de datos aparecen marcados para evitar duplicados.
            </p>
            <div class="prop-suggest-toolbar">
                <button type="button" class="prop-attr-btn prop-btn-add-inline" id="btnAutoReorganizeAttributes" title="Revisa tus atributos actuales, mueve los mal clasificados conservando los inmuebles y crea los faltantes">
                    <i class="material-icons">sync</i> Auditar, mover y completar automáticamente
                </button>
                <button type="button" class="prop-attr-btn" id="btnSelectAllMissingSuggested">Marcar todos los faltantes</button>
                <button type="button" class="prop-attr-btn" id="btnClearSuggested">Desmarcar todos</button>
                <span class="prop-attr-badge" id="suggestedSelectedCount">0 seleccionados</span>
            </div>
            <div id="suggestedAttributesContainer" class="prop-mt-12"></div>
            <div id="suggestedModalFeedback" class="prop-modal-feedback"></div>
        </div>
        <div class="prop-custom-modal-foot">
            <button type="button" class="prop-btn-secondary" data-close-modal="suggestedAttributesModal">Cerrar</button>
            <button type="button" class="prop-btn-primary" id="btnApplySuggestedAttributes">
                <i class="material-icons">add_circle_outline</i> Agregar Seleccionados al Catálogo
            </button>
        </div>
    </div>
</div>

{{-- ==================== MODAL 3: CREAR / EDITAR ENTIDAD CERCANA ==================== --}}
<div id="entityCrudModal" class="prop-custom-modal" aria-hidden="true">
    <div class="prop-custom-modal-dialog prop-modal-lg">
        <div class="prop-custom-modal-head">
            <h6 id="entityModalTitle"><i class="material-icons">store</i> Nueva Entidad Cercana</h6>
            <button type="button" class="prop-modal-close" data-close-modal="entityCrudModal">&times;</button>
        </div>
        <div class="prop-custom-modal-body prop-modal-scroll">
            <input type="hidden" id="ent_modal_id" value="">

            <div class="prop-grid prop-grid-2">
                <div class="prop-field">
                    <label for="ent_modal_name">Nombre de la Entidad <span class="req">*</span></label>
                    <input type="text" id="ent_modal_name" class="prop-input" placeholder="Ej: Centro Comercial La Estación, Universidad del Tolima..." maxlength="255">
                </div>

                <div class="prop-field">
                    <div class="prop-label-row">
                        <label for="ent_modal_type_entity_id">Tipo de Entidad</label>
                        <button type="button" class="prop-mini-add" id="btnQuickNewTypeEntity" title="Crear nuevo tipo de entidad">+ Tipo</button>
                    </div>
                    <select id="ent_modal_type_entity_id" class="browser-default prop-select">
                        <option value="">Selecciona tipo...</option>
                        @foreach($type_entities ?? [] as $te)
                            <option value="{{ $te->id }}">{{ $te->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="prop-field">
                    <label for="ent_modal_nit">NIT (Opcional)</label>
                    <input type="text" id="ent_modal_nit" class="prop-input" placeholder="Ej: 890700123-1" maxlength="30">
                </div>

                <div class="prop-field">
                    <label for="ent_modal_active">Estado en el Catálogo</label>
                    <select id="ent_modal_active" class="browser-default prop-select">
                        <option value="Si">Activa (Visible)</option>
                        <option value="No">Inactiva (Oculta)</option>
                    </select>
                </div>
            </div>

            <div class="prop-subdivider"><span>Ubicación de la Entidad</span></div>

            <div class="prop-grid prop-grid-4">
                <div class="prop-field">
                    <label for="ent_modal_country_code">País <span class="req">*</span></label>
                    <select id="ent_modal_country_code" class="browser-default prop-select">
                        <option value="">País...</option>
                        @foreach($countries as $c)
                            <option value="{{ $c->country_code }}">{{ $c->country_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="prop-field">
                    <label for="ent_modal_state_code">Departamento <span class="req">*</span></label>
                    <select id="ent_modal_state_code" class="browser-default prop-select">
                        <option value="">Departamento...</option>
                    </select>
                </div>

                <div class="prop-field">
                    <label for="ent_modal_city_code">Ciudad <span class="req">*</span></label>
                    <select id="ent_modal_city_code" class="browser-default prop-select">
                        <option value="">Ciudad...</option>
                    </select>
                </div>

                <div class="prop-field">
                    <label for="ent_modal_neighborhood_code">Barrio</label>
                    <select id="ent_modal_neighborhood_code" class="browser-default prop-select">
                        <option value="">Opcional...</option>
                    </select>
                </div>
            </div>

            <div class="prop-grid prop-grid-2 prop-mt-12">
                <div class="prop-field">
                    <label for="ent_modal_address">Dirección</label>
                    <input type="text" id="ent_modal_address" class="prop-input" placeholder="Ej: Calle 60 con Carrera 5ta" maxlength="500">
                </div>

                <div class="prop-field">
                    <label for="ent_modal_map_link">Enlace Google Maps</label>
                    <input type="text" id="ent_modal_map_link" class="prop-input" placeholder="https://maps.google.com/..." maxlength="500">
                </div>
            </div>

            <div class="prop-grid prop-grid-3 prop-mt-12">
                <div class="prop-field">
                    <label for="ent_modal_latitude">Latitud GPS</label>
                    <input type="text" id="ent_modal_latitude" class="prop-input" placeholder="Ej: 4.438889" maxlength="60">
                </div>

                <div class="prop-field">
                    <label for="ent_modal_longitude">Longitud GPS</label>
                    <input type="text" id="ent_modal_longitude" class="prop-input" placeholder="Ej: -75.232222" maxlength="60">
                </div>

                <div class="prop-field" style="justify-content:flex-end;">
                    <button type="button" class="prop-attr-btn" id="btnCopyPropertyCoordsToEntity" style="height:42px;">
                        <i class="material-icons" style="font-size:15px;vertical-align:middle;">my_location</i> Usar GPS del inmueble
                    </button>
                </div>
            </div>

            <div class="prop-subdivider"><span>Contacto y Descripción (Opcional)</span></div>

            <div class="prop-grid prop-grid-3">
                <div class="prop-field">
                    <label for="ent_modal_phone">Teléfono</label>
                    <input type="text" id="ent_modal_phone" class="prop-input" placeholder="Ej: 300 000 0000" maxlength="40">
                </div>

                <div class="prop-field">
                    <label for="ent_modal_email">Correo Electrónico</label>
                    <input type="email" id="ent_modal_email" class="prop-input" placeholder="contacto@entidad.com" maxlength="255">
                </div>

                <div class="prop-field">
                    <label for="ent_modal_url">Sitio Web</label>
                    <input type="text" id="ent_modal_url" class="prop-input" placeholder="https://..." maxlength="255">
                </div>
            </div>

            <div class="prop-field prop-mt-12">
                <label for="ent_modal_description">Descripción / Referencia</label>
                <textarea id="ent_modal_description" rows="2" class="prop-textarea" placeholder="Notas breves sobre esta entidad cercana..."></textarea>
            </div>

            <div class="prop-mt-10">
                <label class="prop-inline-check">
                    <input type="checkbox" id="ent_modal_autoselect" checked>
                    <span>Seleccionar automáticamente esta entidad en el inmueble</span>
                </label>
            </div>

            <div id="entityModalFeedback" class="prop-modal-feedback"></div>
        </div>
        <div class="prop-custom-modal-foot">
            <button type="button" class="prop-btn-secondary" data-close-modal="entityCrudModal">Cancelar</button>
            <button type="button" class="prop-btn-primary" id="saveEntityModalBtn">
                <i class="material-icons">save</i> <span id="entityModalSaveLabel">Guardar Entidad</span>
            </button>
        </div>
    </div>
</div>

{{-- ==================== MODAL 4: CREACIÓN RÁPIDA UNIVERSAL PARA SELECTS (+ NUEVO) ==================== --}}
<div id="quickSelectOptionModal" class="prop-custom-modal" aria-hidden="true">
    <div class="prop-custom-modal-dialog" style="max-width:540px;">
        <div class="prop-custom-modal-head">
            <h6 id="quickSelectModalTitle"><i class="material-icons">add_circle_outline</i> Nuevo Registro</h6>
            <button type="button" class="prop-modal-close" data-close-modal="quickSelectOptionModal">&times;</button>
        </div>
        <div class="prop-custom-modal-body">
            <input type="hidden" id="qso_catalog" value="">
            <input type="hidden" id="qso_target_select" value="">

            <p id="qso_context_hint" class="prop-hint" style="margin-top:0;"></p>

            {{-- Campos estándar para catálogos de opciones --}}
            <div id="qso_standard_fields">
                <div class="prop-field">
                    <label for="qso_name" id="qso_name_label">Nombre <span class="req">*</span></label>
                    <input type="text" id="qso_name" class="prop-input" placeholder="" maxlength="120">
                </div>

                <div id="qso_extra_code_wrap" class="prop-field prop-mt-12" style="display:none;">
                    <label for="qso_code" id="qso_code_label">Código</label>
                    <input type="text" id="qso_code" class="prop-input" placeholder="" maxlength="6">
                    <small class="prop-hint" id="qso_code_hint"></small>
                </div>

                <div id="qso_extra_number_wrap" class="prop-field prop-mt-12" style="display:none;">
                    <label for="qso_number">Número de Estrato</label>
                    <input type="number" id="qso_number" min="0" max="20" class="prop-input" placeholder="Ej: 1, 2, 3, 4, 5, 6">
                </div>

                <div id="qso_extra_currency_wrap" class="prop-grid prop-grid-2 prop-mt-12" style="display:none;">
                    <div class="prop-field">
                        <label for="qso_iso">Código ISO (3 letras) <span class="req">*</span></label>
                        <input type="text" id="qso_iso" class="prop-input" placeholder="Ej: COP, USD, EUR" maxlength="3" style="text-transform:uppercase;">
                    </div>
                    <div class="prop-field">
                        <label for="qso_symbol">Símbolo</label>
                        <input type="text" id="qso_symbol" class="prop-input" placeholder="Ej: $, US$, €" maxlength="10">
                    </div>
                </div>

                <div id="qso_extra_area_wrap" class="prop-field prop-mt-12" style="display:none;">
                    <label for="qso_area_symbol">Símbolo de la Unidad <span class="req">*</span></label>
                    <input type="text" id="qso_area_symbol" class="prop-input" placeholder="Ej: m², Ha, Fan, Km²" maxlength="20">
                </div>

                <div id="qso_extra_desc_wrap" class="prop-field prop-mt-12" style="display:none;">
                    <label for="qso_description">Descripción (Opcional)</label>
                    <input type="text" id="qso_description" class="prop-input" placeholder="Breve descripción..." maxlength="255">
                </div>
            </div>

            {{-- Campos específicos para Persona (Agente, Propietario, Referente, Arrendatario, Deudor) --}}
            <div id="qso_user_fields" style="display:none;">
                <div class="prop-grid prop-grid-2">
                    <div class="prop-field">
                        <label for="qso_user_name">Nombres <span class="req">*</span></label>
                        <input type="text" id="qso_user_name" class="prop-input" placeholder="Ej: Carlos Andrés" maxlength="60">
                    </div>
                    <div class="prop-field">
                        <label for="qso_user_last_name">Apellidos <span class="req">*</span></label>
                        <input type="text" id="qso_user_last_name" class="prop-input" placeholder="Ej: Gómez López" maxlength="60">
                    </div>
                    <div class="prop-field">
                        <label for="qso_user_email">Correo Electrónico <span class="req">*</span></label>
                        <input type="email" id="qso_user_email" class="prop-input" placeholder="persona@correo.com" maxlength="255">
                    </div>
                    <div class="prop-field">
                        <label for="qso_user_phone">Teléfono / WhatsApp <span class="req">*</span></label>
                        <input type="text" id="qso_user_phone" class="prop-input" placeholder="Ej: 3101234567" maxlength="20">
                    </div>
                    <div class="prop-field">
                        <label for="qso_user_document">Documento / Cédula</label>
                        <input type="text" id="qso_user_document" class="prop-input" placeholder="Opcional" maxlength="20">
                    </div>
                    <div class="prop-field">
                        <label for="qso_user_role_id">Rol Inicial</label>
                        <select id="qso_user_role_id" class="browser-default prop-select">
                            <option value="">Sin rol específico</option>
                            @foreach($roles ?? [] as $roleItem)
                                <option value="{{ $roleItem->id }}" data-slug="{{ $roleItem->slug }}">{{ $roleItem->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div id="quickSelectOptionFeedback" class="prop-modal-feedback"></div>
        </div>
        <div class="prop-custom-modal-foot">
            <button type="button" class="prop-btn-secondary" data-close-modal="quickSelectOptionModal">Cancelar</button>
            <button type="button" class="prop-btn-primary" id="saveQuickSelectOptionBtn">
                <i class="material-icons">check</i> Guardar y Seleccionar
            </button>
        </div>
    </div>
</div>
