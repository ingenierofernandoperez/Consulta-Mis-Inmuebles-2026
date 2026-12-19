@php
    $mapAttrForJs = function ($collection, string $type) {
        return $collection->map(function ($a) use ($type) {
            return [
                'id' => (int) $a->id,
                'name' => $a->name,
                'slug' => $a->slug,
                'active' => $a->active ?: 'Si',
                'is_active' => ($a->active === 'Si') && is_null($a->deleted_at),
                'is_trashed' => !is_null($a->deleted_at),
                'deleted_at' => $a->deleted_at ? $a->deleted_at->format('d/m/Y H:i') : null,
                'type' => $type,
            ];
        })->values()->all();
    };

    $jsInternalAttrs = $mapAttrForJs($internal_attributes ?? collect(), 'internal');
    $jsExternalAttrs = $mapAttrForJs($external_attributes ?? collect(), 'external');
    $jsIndustryAttrs = $mapAttrForJs($industry_attributes ?? collect(), 'industry');

    $jsSelected = [
        'internal' => array_values(array_map('intval', (array) old('internal_attributes', is_array($property->internal_attributes) ? $property->internal_attributes : []))),
        'external' => array_values(array_map('intval', (array) old('external_attributes', is_array($property->external_attributes) ? $property->external_attributes : []))),
        'industry' => array_values(array_map('intval', (array) old('industry_attributes', is_array($property->industry_attributes) ? $property->industry_attributes : []))),
        'entities' => array_values(array_map('intval', (array) old('entities', is_array($property->entities) ? $property->entities : []))),
    ];
@endphp

<script>
(function () {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";
    const CATALOG_URLS = {
        optionsBase: "{{ url('property-catalogs/options') }}",
        attrBase: "{{ url('property-catalogs/attributes') }}",
        attrSeed: "{{ route('backoffice.property.catalog.attributes.seed') }}",
        attrReorganize: "{{ route('backoffice.property.catalog.attributes.reorganize') }}",
        entitiesBase: "{{ url('property-catalogs/entities') }}",
        entitiesDiscover: "{{ route('backoffice.property.catalog.entities.discover') }}",
        typeEntityStore: "{{ route('backoffice.property.catalog.type_entities.store') }}",
        states: "{{ url('property-locations/states') }}",
        cities: "{{ url('property-locations/cities') }}",
        neighborhoods: "{{ url('property-locations/neighborhoods') }}"
    };

    const ATTR_FIELD_NAMES = {
        internal: 'internal_attributes[]',
        external: 'external_attributes[]',
        industry: 'industry_attributes[]',
        entities: 'entities[]'
    };

    const ATTR_LABELS = {
        internal: 'Atributo Interno',
        external: 'Atributo Externo',
        industry: 'Atributo del Sector'
    };

    const SUGGESTED_CATALOG = @json(\App\Services\PropertyAttributeCatalog::catalog());

    const state = {
        attrs: {
            internal: @json($jsInternalAttrs),
            external: @json($jsExternalAttrs),
            industry: @json($jsIndustryAttrs)
        },
        selected: {
            internal: new Set(@json($jsSelected['internal'])),
            external: new Set(@json($jsSelected['external'])),
            industry: new Set(@json($jsSelected['industry'])),
            entities: new Set(@json($jsSelected['entities']))
        },
        showInactive: {
            internal: false,
            external: false,
            industry: false,
            entities: false
        },
        search: {
            internal: '',
            external: '',
            industry: '',
            entities: ''
        },
        entities: [],
        entityMode: 'auto',
        entityCounts: { active: 0, inactive: 0, trashed: 0, total_global: 0 },
        discoveredItems: []
    };

    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function normalizeText(str) {
        return String(str || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    function notifyToast(msg, icon) {
        if (window.Swal) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon || 'success',
                title: msg,
                showConfirmButton: false,
                timer: 2600,
                timerProgressBar: true
            });
        }
    }

    function openCustomModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.add('is-open');
            el.setAttribute('aria-hidden', 'false');
        }
    }

    function closeCustomModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('is-open');
            el.setAttribute('aria-hidden', 'true');
        }
    }

    function extractErrorMsg(xhr, fallback) {
        if (xhr && xhr.responseJSON) {
            if (xhr.responseJSON.errors) {
                const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                if (firstKey && xhr.responseJSON.errors[firstKey][0]) {
                    return xhr.responseJSON.errors[firstKey][0];
                }
            }
            if (xhr.responseJSON.message) {
                return xhr.responseJSON.message;
            }
        }
        return fallback || 'Ocurrió un error al procesar la solicitud.';
    }

    // ==================== 1. SINCRONIZACIÓN DE INPUTS OCULTOS ====================
    function syncHiddenInputs() {
        const container = document.getElementById('catalogHiddenInputs');
        if (!container) return;
        let html = '';
        ['internal', 'external', 'industry', 'entities'].forEach(function (group) {
            const name = ATTR_FIELD_NAMES[group];
            state.selected[group].forEach(function (id) {
                html += '<input type="hidden" name="' + name + '" value="' + Number(id) + '">';
            });
        });
        container.innerHTML = html;

        // Actualizar contadores de selección
        ['internal', 'external', 'industry'].forEach(function (g) {
            const c = state.selected[g].size;
            const badge = document.getElementById('count-' + g);
            if (badge) badge.textContent = c + (c === 1 ? ' seleccionado' : ' seleccionados');
        });
        const entC = state.selected.entities.size;
        const entBadge = document.getElementById('count-entities');
        if (entBadge) entBadge.textContent = entC + (entC === 1 ? ' seleccionada' : ' seleccionadas');

        // Notificar al generador de título persuasivo en vivo
        document.dispatchEvent(new CustomEvent('cmi:attributes-changed'));
    }

    window.cmiGetSelectedAttributeNames = function () {
        const names = [];
        ['internal', 'external', 'industry'].forEach(function (g) {
            const set = state.selected[g];
            if (!set || !set.size) return;
            const list = state.attrs[g] || [];
            list.forEach(function (item) {
                if (set.has(Number(item.id)) && item.name) {
                    names.push(String(item.name).trim());
                }
            });
        });
        return names;
    };

    // ==================== 2. RENDER DE ATRIBUTOS (INTERNOS, EXTERNOS, SECTOR) ====================
    function renderAttributeGroup(type) {
        const grid = document.getElementById('attr-grid-' + type);
        if (!grid) return;

        const all = state.attrs[type] || [];
        const showInact = state.showInactive[type];
        const term = normalizeText(state.search[type]);
        const selectedSet = state.selected[type];

        let inactiveOrTrashed = 0;
        all.forEach(function (item) {
            if (item.is_trashed || !item.is_active) inactiveOrTrashed++;
        });
        const inactBadge = document.getElementById('inactive-count-' + type);
        if (inactBadge) {
            inactBadge.textContent = inactiveOrTrashed + ' inactivos/papelera';
        }

        const visible = all.filter(function (item) {
            const isSel = selectedSet.has(item.id);
            if (!showInact && (item.is_trashed || !item.is_active) && !isSel) {
                return false;
            }
            if (term && normalizeText(item.name).indexOf(term) === -1) {
                return false;
            }
            return true;
        });

        if (!visible.length) {
            grid.innerHTML = '<p class="prop-empty-note">No se encontraron atributos con el filtro actual. Puedes crear uno nuevo con <strong>+ Nuevo</strong>.</p>';
            syncHiddenInputs();
            return;
        }

        let html = '';
        visible.forEach(function (item) {
            const checked = selectedSet.has(item.id);
            const classes = ['prop-item-card'];
            if (checked) classes.push('is-checked');
            if (item.is_trashed) classes.push('is-trashed');
            else if (!item.is_active) classes.push('is-inactive');

            let tagHtml = '';
            if (item.is_trashed) {
                tagHtml = '<span class="prop-state-tag prop-tag-trashed">Papelera</span>';
            } else if (!item.is_active) {
                tagHtml = '<span class="prop-state-tag prop-tag-inactive">Inactivo</span>';
            }

            let actionsHtml = '';
            actionsHtml += '<button type="button" class="prop-ic-btn prop-ic-edit" data-attr-action="edit" data-type="' + type + '" data-id="' + item.id + '" title="Editar atributo"><i class="material-icons">edit</i></button>';
            actionsHtml += '<button type="button" class="prop-ic-btn prop-ic-move" data-attr-action="move" data-type="' + type + '" data-id="' + item.id + '" title="Mover a Internos / Externos / Sector"><i class="material-icons">swap_horiz</i></button>';

            if (item.is_trashed) {
                actionsHtml += '<button type="button" class="prop-ic-btn prop-ic-restore" data-attr-action="restore" data-type="' + type + '" data-id="' + item.id + '" title="Restaurar y activar"><i class="material-icons">restore</i></button>';
            } else {
                const toggleIcon = item.is_active ? 'visibility_off' : 'visibility';
                const toggleTitle = item.is_active ? 'Desactivar' : 'Activar';
                actionsHtml += '<button type="button" class="prop-ic-btn prop-ic-toggle" data-attr-action="toggle" data-type="' + type + '" data-id="' + item.id + '" title="' + toggleTitle + '"><i class="material-icons">' + toggleIcon + '</i></button>';
                actionsHtml += '<button type="button" class="prop-ic-btn prop-ic-del" data-attr-action="delete" data-type="' + type + '" data-id="' + item.id + '" title="Enviar a papelera"><i class="material-icons">delete</i></button>';
            }

            html += '<div class="' + classes.join(' ') + '">' +
                '<label class="prop-item-main">' +
                    '<input type="checkbox" class="js-attr-toggle-cb" data-type="' + type + '" value="' + item.id + '" ' + (checked ? 'checked' : '') + (item.is_trashed ? ' disabled' : '') + '>' +
                    '<span class="prop-item-text">' + esc(item.name) + tagHtml + '</span>' +
                '</label>' +
                '<div class="prop-item-actions">' + actionsHtml + '</div>' +
            '</div>';
        });

        grid.innerHTML = html;
        syncHiddenInputs();
    }

    // ==================== 3. MODAL CRUD ATRIBUTO (CREAR / EDITAR / MOVER) ====================
    function openAttributeModal(type, item, focusMove) {
        const isEdit = !!item;
        document.getElementById('attr_modal_id').value = isEdit ? String(item.id) : '';
        document.getElementById('attr_modal_source_type').value = type;
        document.getElementById('attr_modal_target_type').value = type;
        document.getElementById('attr_modal_name').value = isEdit ? item.name : '';
        document.getElementById('attr_modal_active').value = isEdit ? (item.active || 'Si') : 'Si';
        document.getElementById('attr_modal_autoselect').checked = !isEdit || state.selected[type].has(item.id);
        document.getElementById('attrModalTitle').innerHTML = '<i class="material-icons">' + (focusMove ? 'swap_horiz' : (isEdit ? 'edit' : 'add_circle_outline')) + '</i> ' +
            (focusMove ? 'Mover / Editar ' : (isEdit ? 'Editar ' : 'Nuevo ')) + ATTR_LABELS[type];
        document.getElementById('attrModalSaveLabel').textContent = isEdit ? 'Guardar Cambios' : 'Crear Atributo';
        document.getElementById('attrMoveHint').style.display = 'none';
        const fb = document.getElementById('attrModalFeedback');
        if (fb) { fb.textContent = ''; fb.className = 'prop-modal-feedback'; }

        openCustomModal('attributeCrudModal');
        setTimeout(function () {
            if (focusMove) {
                document.getElementById('attr_modal_target_type')?.focus();
            } else {
                document.getElementById('attr_modal_name')?.focus();
            }
        }, 60);
    }

    function handleAttributeModalTargetChange() {
        const id = document.getElementById('attr_modal_id').value;
        const src = document.getElementById('attr_modal_source_type').value;
        const dst = document.getElementById('attr_modal_target_type').value;
        const isMove = id !== '' && src !== dst;
        document.getElementById('attrMoveHint').style.display = isMove ? 'block' : 'none';
        document.getElementById('attrModalSaveLabel').textContent = isMove ? 'Mover y Guardar' : (id ? 'Guardar Cambios' : 'Crear Atributo');
    }

    function saveAttributeFromModal() {
        const btn = document.getElementById('saveAttributeModalBtn');
        const fb = document.getElementById('attrModalFeedback');
        const id = document.getElementById('attr_modal_id').value;
        const srcType = document.getElementById('attr_modal_source_type').value;
        const targetType = document.getElementById('attr_modal_target_type').value;
        const name = (document.getElementById('attr_modal_name').value || '').trim();
        const active = document.getElementById('attr_modal_active').value;
        const autoSelect = document.getElementById('attr_modal_autoselect').checked;

        if (!name) {
            fb.textContent = 'Escribe el nombre del atributo.';
            fb.className = 'prop-modal-feedback is-error';
            return;
        }

        btn.disabled = true;
        fb.textContent = 'Guardando...';
        fb.className = 'prop-modal-feedback';

        const isEdit = id !== '';
        const url = isEdit
            ? (CATALOG_URLS.attrBase + '/' + srcType + '/' + id)
            : (CATALOG_URLS.attrBase + '/' + targetType);

        jQuery.ajax({
            url: url,
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: { name: name, active: active, target_type: targetType },
            success: function (resp) {
                btn.disabled = false;
                if (resp.moved) {
                    state.attrs[resp.from_type] = resp.source_catalog.items;
                    state.attrs[resp.to_type] = resp.target_catalog.items;
                    const wasSelected = state.selected[resp.from_type].has(resp.old_id);
                    state.selected[resp.from_type].delete(resp.old_id);
                    if (wasSelected || autoSelect) {
                        state.selected[resp.to_type].add(resp.new_id);
                    }
                    renderAttributeGroup(resp.from_type);
                    renderAttributeGroup(resp.to_type);
                } else {
                    const gType = isEdit ? srcType : targetType;
                    state.attrs[gType] = resp.catalog.items;
                    if (resp.item) {
                        if (autoSelect && resp.item.is_active) {
                            state.selected[gType].add(resp.item.id);
                        } else if (!autoSelect) {
                            state.selected[gType].delete(resp.item.id);
                        }
                    }
                    renderAttributeGroup(gType);
                }
                closeCustomModal('attributeCrudModal');
                notifyToast(resp.message || 'Guardado correctamente.', 'success');
            },
            error: function (xhr) {
                btn.disabled = false;
                fb.textContent = extractErrorMsg(xhr, 'No se pudo guardar el atributo.');
                fb.className = 'prop-modal-feedback is-error';
            }
        });
    }

    function executeQuickAttributeAction(action, type, id) {
        const item = (state.attrs[type] || []).find(function (x) { return x.id === id; });
        if (!item) return;

        if (action === 'edit') {
            openAttributeModal(type, item, false);
            return;
        }
        if (action === 'move') {
            openAttributeModal(type, item, true);
            return;
        }

        let url = '';
        let method = 'POST';
        if (action === 'toggle') {
            url = CATALOG_URLS.attrBase + '/' + type + '/' + id + '/toggle-active';
        } else if (action === 'restore') {
            url = CATALOG_URLS.attrBase + '/' + type + '/' + id + '/restore';
        } else if (action === 'delete') {
            if (!window.confirm('¿Enviar "' + item.name + '" a la papelera? Podrás restaurarlo luego.')) return;
            url = CATALOG_URLS.attrBase + '/' + type + '/' + id;
            method = 'DELETE';
        }

        jQuery.ajax({
            url: url,
            method: method,
            headers: { 'X-CSRF-TOKEN': CSRF },
            success: function (resp) {
                if (resp.catalog) {
                    state.attrs[type] = resp.catalog.items;
                }
                if (action === 'delete') {
                    state.selected[type].delete(id);
                }
                renderAttributeGroup(type);
                notifyToast(resp.message || 'Acción aplicada.', 'success');
            },
            error: function (xhr) {
                notifyToast(extractErrorMsg(xhr, 'No se pudo aplicar la acción.'), 'error');
            }
        });
    }

    // ==================== 4. MODAL CATÁLOGO SUGERIDO ====================
    function renderSuggestedAttributesModal() {
        const container = document.getElementById('suggestedAttributesContainer');
        if (!container) return;

        const existingMap = {};
        ['internal', 'external', 'industry'].forEach(function (g) {
            (state.attrs[g] || []).forEach(function (a) {
                if (!a.is_trashed && a.is_active) {
                    existingMap[normalizeText(a.name)] = g;
                }
            });
        });

        let html = '';
        ['internal', 'external', 'industry'].forEach(function (g) {
            html += '<div class="prop-suggest-sec"><h6>' + ATTR_LABELS[g] + 's</h6><div class="prop-suggest-grid">';
            SUGGESTED_CATALOG[g].forEach(function (name) {
                const existsIn = existingMap[normalizeText(name)];
                if (existsIn) {
                    html += '<label class="prop-suggest-chip is-exists"><input type="checkbox" disabled checked><span>' + esc(name) + ' <small>(Ya existe)</small></span></label>';
                } else {
                    html += '<label class="prop-suggest-chip"><input type="checkbox" class="js-suggested-cb" data-type="' + g + '" data-name="' + esc(name) + '"><span>' + esc(name) + '</span></label>';
                }
            });
            html += '</div></div>';
        });

        container.innerHTML = html;
        updateSuggestedCount();
        const fb = document.getElementById('suggestedModalFeedback');
        if (fb) { fb.textContent = ''; fb.className = 'prop-modal-feedback'; }
        openCustomModal('suggestedAttributesModal');
    }

    function updateSuggestedCount() {
        const n = document.querySelectorAll('.js-suggested-cb:checked').length;
        const el = document.getElementById('suggestedSelectedCount');
        if (el) el.textContent = n + ' seleccionados';
    }

    function applySuggestedAttributes() {
        const items = [];
        document.querySelectorAll('.js-suggested-cb:checked').forEach(function (cb) {
            items.push({ type: cb.getAttribute('data-type'), name: cb.getAttribute('data-name') });
        });

        const fb = document.getElementById('suggestedModalFeedback');
        if (!items.length) {
            fb.textContent = 'Marca al menos un atributo faltante para agregar.';
            fb.className = 'prop-modal-feedback is-error';
            return;
        }

        const btn = document.getElementById('btnApplySuggestedAttributes');
        btn.disabled = true;
        fb.textContent = 'Agregando atributos al catálogo...';
        fb.className = 'prop-modal-feedback';

        jQuery.ajax({
            url: CATALOG_URLS.attrSeed,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: { items: items },
            success: function (resp) {
                btn.disabled = false;
                if (resp.catalogs) {
                    Object.keys(resp.catalogs).forEach(function (g) {
                        state.attrs[g] = resp.catalogs[g].items;
                        renderAttributeGroup(g);
                    });
                }
                closeCustomModal('suggestedAttributesModal');
                notifyToast(resp.message || 'Catálogo actualizado.', 'success');
            },
            error: function (xhr) {
                btn.disabled = false;
                fb.textContent = extractErrorMsg(xhr, 'No se pudieron agregar los atributos.');
                fb.className = 'prop-modal-feedback is-error';
            }
        });
    }

    // ==================== 5. ENTIDADES CERCANAS: CONSULTA PROFUNDA GPS / DEPTO / CIUDAD ====================
    function getPropertyGeoContext() {
        return {
            country_code: (jQuery('#country_code').val() || '').trim(),
            state_code: (jQuery('#state_code').val() || '').trim(),
            city_code: (jQuery('#city_code').val() || '').trim(),
            neighborhood_code: (jQuery('#neighborhood_code').val() || '').trim(),
            latitude: (document.getElementById('latitude')?.value || '').trim(),
            longitude: (document.getElementById('longitude')?.value || '').trim()
        };
    }

    function extractCoordsFromMapFields() {
        const link = document.getElementById('map_link')?.value || '';
        const embed = document.getElementById('map_code')?.value || '';
        const text = link + ' ' + embed;

        let lat = null, lng = null;
        // Patrón @lat,lng (Google Maps URL)
        let m = text.match(/@(-?\d{1,2}\.\d+),\s*(-?\d{1,3}\.\d+)/);
        if (m) { lat = m[1]; lng = m[2]; }

        // Patrón !3dLAT!4dLNG o !2dLNG!3dLAT (Google Maps iframe embed)
        if (!lat) {
            const m3 = text.match(/!3d(-?\d{1,2}\.\d+)/);
            const m4 = text.match(/!4d(-?\d{1,3}\.\d+)/);
            const m2 = text.match(/!2d(-?\d{1,3}\.\d+)/);
            if (m3 && m4) { lat = m3[1]; lng = m4[1]; }
            else if (m3 && m2) { lat = m3[1]; lng = m2[1]; }
        }

        // Patrón q=lat,lng o ll=lat,lng
        if (!lat) {
            m = text.match(/[?&](?:q|ll|query)=(-?\d{1,2}\.\d+),\s*(-?\d{1,3}\.\d+)/);
            if (m) { lat = m[1]; lng = m[2]; }
        }

        if (lat && lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            notifyToast('Coordenadas extraídas: ' + lat + ', ' + lng, 'success');
            fetchEntities();
        } else {
            notifyToast('No se encontraron coordenadas en el enlace o iframe del mapa.', 'info');
        }
    }

    let entityFetchTimer = null;
    function scheduleFetchEntities(delay) {
        clearTimeout(entityFetchTimer);
        entityFetchTimer = setTimeout(fetchEntities, delay || 200);
    }

    function fetchEntities() {
        const grid = document.getElementById('entitiesGrid');
        const statusEl = document.getElementById('entityContextStatus');
        if (!grid) return;

        const geo = getPropertyGeoContext();
        const radiusKm = document.getElementById('entityRadiusSelect')?.value || 5;
        const typeEntityId = document.getElementById('entityTypeFilter')?.value || '';
        const search = (document.getElementById('entitySearchInput')?.value || '').trim();

        if (statusEl) statusEl.textContent = 'Consultando entidades cercanas...';

        jQuery.ajax({
            url: CATALOG_URLS.entitiesBase,
            method: 'GET',
            data: {
                mode: state.entityMode,
                country_code: geo.country_code,
                state_code: geo.state_code,
                city_code: geo.city_code,
                latitude: geo.latitude,
                longitude: geo.longitude,
                radius_km: radiusKm,
                type_entity_id: typeEntityId,
                search: search,
                include_inactive: state.showInactive.entities ? 1 : 0,
                selected_ids: Array.from(state.selected.entities)
            },
            success: function (resp) {
                state.entities = resp.items || [];
                state.entityCounts = resp.counts || state.entityCounts;

                const inact = (state.entityCounts.inactive || 0) + (state.entityCounts.trashed || 0);
                const inactBadge = document.getElementById('inactive-count-entities');
                if (inactBadge) inactBadge.textContent = inact + ' inactivas/papelera';

                if (statusEl) {
                    const modeLabels = {
                        nearby: resp.has_gps ? ('Cercanas por GPS (radio ' + resp.radius_km + ' km)') : 'Sin GPS en el inmueble (mostrando ciudad seleccionada)',
                        city: 'Todas las entidades de la Ciudad seleccionada',
                        state: 'Todas las entidades del Departamento seleccionado',
                        all: 'Catálogo completo de todas las ciudades'
                    };
                    statusEl.innerHTML = '<strong>Modo activo:</strong> ' + esc(modeLabels[resp.mode] || resp.mode) +
                        ' &middot; <strong>' + state.entities.length + '</strong> encontradas (Total catálogo: ' + (state.entityCounts.total_global || 0) + ')';
                }

                renderEntitiesGrid();
            },
            error: function (xhr) {
                if (statusEl) statusEl.textContent = extractErrorMsg(xhr, 'No se pudieron consultar las entidades.');
            }
        });
    }

    function renderEntitiesGrid() {
        const grid = document.getElementById('entitiesGrid');
        if (!grid) return;

        if (!state.entities.length) {
            grid.innerHTML = '<p class="prop-empty-note">No hay entidades registradas para este criterio. Usa <strong>Descubrir nuevas (GPS / Ciudad)</strong> para buscar en el mapa o crea una con <strong>+ Nueva Entidad</strong>.</p>';
            syncHiddenInputs();
            return;
        }

        let html = '';
        state.entities.forEach(function (ent) {
            const checked = state.selected.entities.has(ent.id);
            const classes = ['prop-ent-card'];
            if (checked) classes.push('is-checked');
            if (ent.is_trashed) classes.push('is-trashed');
            else if (!ent.is_active) classes.push('is-inactive');

            let tagHtml = '';
            if (ent.is_trashed) tagHtml = '<span class="prop-state-tag prop-tag-trashed">Papelera</span>';
            else if (!ent.is_active) tagHtml = '<span class="prop-state-tag prop-tag-inactive">Inactiva</span>';

            let actionsHtml = '<button type="button" class="prop-ic-btn prop-ic-edit" data-ent-action="edit" data-id="' + ent.id + '" title="Editar entidad"><i class="material-icons">edit</i></button>';
            if (ent.is_trashed) {
                actionsHtml += '<button type="button" class="prop-ic-btn prop-ic-restore" data-ent-action="restore" data-id="' + ent.id + '" title="Restaurar y activar"><i class="material-icons">restore</i></button>';
            } else {
                const tIcon = ent.is_active ? 'visibility_off' : 'visibility';
                const tTitle = ent.is_active ? 'Desactivar' : 'Activar';
                actionsHtml += '<button type="button" class="prop-ic-btn prop-ic-toggle" data-ent-action="toggle" data-id="' + ent.id + '" title="' + tTitle + '"><i class="material-icons">' + tIcon + '</i></button>';
                actionsHtml += '<button type="button" class="prop-ic-btn prop-ic-del" data-ent-action="delete" data-id="' + ent.id + '" title="Enviar a papelera"><i class="material-icons">delete</i></button>';
            }

            const locParts = [ent.city_name, ent.neighborhood_name, ent.address].filter(Boolean);

            html += '<div class="' + classes.join(' ') + '">' +
                '<div class="prop-ent-top">' +
                    '<label class="prop-item-main">' +
                        '<input type="checkbox" class="js-ent-toggle-cb" value="' + ent.id + '" ' + (checked ? 'checked' : '') + (ent.is_trashed ? ' disabled' : '') + '>' +
                        '<span class="prop-item-text"><strong>' + esc(ent.name) + '</strong>' + tagHtml + '</span>' +
                    '</label>' +
                    '<div class="prop-item-actions">' + actionsHtml + '</div>' +
                '</div>' +
                '<div class="prop-ent-meta">' +
                    '<span class="prop-ent-pill prop-ent-pill-type">' + esc(ent.type_entity_name || 'General') + '</span>' +
                    (ent.distance_label ? '<span class="prop-ent-pill prop-ent-pill-dist"><i class="material-icons" style="font-size:12px;">place</i> ' + esc(ent.distance_label) + '</span>' : '') +
                    (ent.latitude && ent.longitude ? '<span class="prop-ent-pill">GPS</span>' : '') +
                '</div>' +
                (locParts.length ? '<div class="prop-ent-addr">' + esc(locParts.join(' · ')) + '</div>' : '') +
            '</div>';
        });

        grid.innerHTML = html;
        syncHiddenInputs();
    }

    // ==================== 6. DESCUBRIMIENTO PROFUNDO DE NUEVAS ENTIDADES (OPENSTREETMAP) ====================
    function runDiscoverNearbyEntities() {
        const statusEl = document.getElementById('discoverStatusMsg');
        const gridEl = document.getElementById('discoverResultsGrid');
        const btn = document.getElementById('btnRunDiscoverEntities');
        const geo = getPropertyGeoContext();
        const category = document.getElementById('discoverCategorySelect')?.value || 'all';
        const radiusKm = document.getElementById('discoverRadiusSelect')?.value || 2;

        if (btn) btn.disabled = true;
        statusEl.textContent = 'Buscando entidades reales en la zona (OpenStreetMap)... esto puede tardar unos segundos.';
        gridEl.innerHTML = '';

        jQuery.ajax({
            url: CATALOG_URLS.entitiesDiscover,
            method: 'GET',
            data: {
                latitude: geo.latitude,
                longitude: geo.longitude,
                country_code: geo.country_code,
                state_code: geo.state_code,
                city_code: geo.city_code,
                category: category,
                radius_km: radiusKm
            },
            success: function (resp) {
                if (btn) btn.disabled = false;
                state.discoveredItems = resp.items || [];

                if (resp.external_unavailable) {
                    statusEl.textContent = resp.message || 'El mapa externo no respondió.';
                    return;
                }

                const srcTxt = resp.center && resp.center.source === 'gps'
                    ? ('GPS del inmueble (' + resp.center.latitude + ', ' + resp.center.longitude + ')')
                    : ('Centro de ciudad geocodificado (' + (resp.center?.latitude || '') + ', ' + (resp.center?.longitude || '') + ')');

                statusEl.innerHTML = 'Se encontraron <strong>' + state.discoveredItems.length + '</strong> entidades reales en un radio de ' + resp.radius_km + ' km usando: ' + esc(srcTxt) + '.';
                renderDiscoveredEntities();
            },
            error: function (xhr) {
                if (btn) btn.disabled = false;
                statusEl.textContent = extractErrorMsg(xhr, 'No se pudo consultar el mapa externo.');
            }
        });
    }

    function renderDiscoveredEntities() {
        const gridEl = document.getElementById('discoverResultsGrid');
        if (!gridEl) return;

        if (!state.discoveredItems.length) {
            gridEl.innerHTML = '<p class="prop-empty-note">No se hallaron puntos de interés con ese radio o categoría. Prueba ampliar el radio o crear la entidad manualmente.</p>';
            return;
        }

        let html = '';
        state.discoveredItems.forEach(function (poi, idx) {
            let btns = '';
            if (poi.already_exists) {
                btns = '<span class="prop-ent-pill" style="background:#dcfce7;color:#166534;">Ya registrada</span>' +
                    '<button type="button" class="prop-attr-btn" data-poi-select-existing="' + poi.existing_entity_id + '" data-poi-trashed="' + (poi.existing_is_trashed ? '1' : '0') + '">' +
                        (poi.existing_is_trashed ? 'Restaurar y seleccionar' : 'Seleccionar existente') +
                    '</button>';
            } else {
                btns = '<button type="button" class="prop-attr-btn prop-btn-add-inline" data-poi-quick-create="' + idx + '"><i class="material-icons">add</i> Crear y Seleccionar</button>' +
                    '<button type="button" class="prop-attr-btn" data-poi-open-modal="' + idx + '"><i class="material-icons">edit</i> Revisar en modal</button>';
            }

            html += '<div class="prop-poi-card ' + (poi.already_exists ? 'is-existing' : '') + '">' +
                '<div class="prop-poi-title">' +
                    '<span>' + esc(poi.name) + '</span>' +
                    '<span class="prop-ent-pill prop-ent-pill-dist">' + esc(poi.distance_label) + '</span>' +
                '</div>' +
                '<div style="display:flex;flex-wrap:wrap;gap:5px;">' +
                    '<span class="prop-ent-pill prop-ent-pill-type">' + esc(poi.category_label) + '</span>' +
                    '<span class="prop-ent-pill">' + esc(poi.latitude + ', ' + poi.longitude) + '</span>' +
                '</div>' +
                (poi.address ? '<div style="font-size:0.76rem;color:#475569;">' + esc(poi.address) + '</div>' : '') +
                '<div class="prop-poi-actions">' + btns + '</div>' +
            '</div>';
        });

        gridEl.innerHTML = html;
    }

    function quickCreateDiscoveredPoi(idx, btnEl) {
        const poi = state.discoveredItems[idx];
        const geo = getPropertyGeoContext();
        if (!poi) return;

        if (!geo.country_code || !geo.state_code || !geo.city_code) {
            notifyToast('Selecciona País, Departamento y Ciudad en el inmueble antes de crear entidades.', 'warning');
            openEntityModalFromPoi(poi);
            return;
        }

        if (btnEl) btnEl.disabled = true;

        jQuery.ajax({
            url: CATALOG_URLS.entitiesBase,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: {
                name: poi.name,
                type_entity_id: poi.suggested_type_entity_id || null,
                country_code: geo.country_code,
                state_code: geo.state_code,
                city_code: geo.city_code,
                neighborhood_code: geo.neighborhood_code || null,
                address: poi.address || '',
                latitude: poi.latitude,
                longitude: poi.longitude,
                map_link: poi.map_link || '',
                phone: poi.phone || '',
                email: poi.email || '',
                url: poi.url || '',
                description: poi.category_label || '',
                active: 'Si'
            },
            success: function (resp) {
                if (resp.entity) {
                    poi.already_exists = true;
                    poi.existing_entity_id = resp.entity.id;
                    poi.existing_is_trashed = false;
                    state.selected.entities.add(resp.entity.id);
                    renderDiscoveredEntities();
                    fetchEntities();
                    notifyToast('"' + resp.entity.name + '" creada y seleccionada.', 'success');
                }
            },
            error: function (xhr) {
                if (btnEl) btnEl.disabled = false;
                notifyToast(extractErrorMsg(xhr, 'No se pudo crear la entidad.'), 'error');
            }
        });
    }

    // ==================== 7. MODAL CRUD COMPLETO DE ENTIDAD CERCANA ====================
    function loadModalLocationSelect(url, selId, valueKey, labelKey, placeholder, selectedValue, onDone) {
        const sel = document.getElementById(selId);
        if (!sel) return;
        sel.innerHTML = '<option value="">' + placeholder + '</option>';
        if (!url) {
            if (onDone) onDone();
            return;
        }
        jQuery.getJSON(url, function (data) {
            let html = '<option value="">' + placeholder + '</option>';
            (data || []).forEach(function (item) {
                const v = String(item[valueKey] || '');
                const l = String(item[labelKey] || '');
                const isSel = selectedValue && String(selectedValue) === v ? ' selected' : '';
                html += '<option value="' + esc(v) + '"' + isSel + '>' + esc(l) + '</option>';
            });
            sel.innerHTML = html;
            if (onDone) onDone();
        });
    }

    function populateEntityModalLocations(countryCode, stateCode, cityCode, neighborhoodCode) {
        document.getElementById('ent_modal_country_code').value = countryCode || '';
        if (!countryCode) {
            document.getElementById('ent_modal_state_code').innerHTML = '<option value="">Departamento...</option>';
            document.getElementById('ent_modal_city_code').innerHTML = '<option value="">Ciudad...</option>';
            document.getElementById('ent_modal_neighborhood_code').innerHTML = '<option value="">Opcional...</option>';
            return;
        }

        loadModalLocationSelect(
            CATALOG_URLS.states + '/' + encodeURIComponent(countryCode),
            'ent_modal_state_code', 'state_code', 'state_name', 'Departamento...', stateCode,
            function () {
                if (!stateCode) {
                    document.getElementById('ent_modal_city_code').innerHTML = '<option value="">Ciudad...</option>';
                    document.getElementById('ent_modal_neighborhood_code').innerHTML = '<option value="">Opcional...</option>';
                    return;
                }
                loadModalLocationSelect(
                    CATALOG_URLS.cities + '/' + encodeURIComponent(stateCode),
                    'ent_modal_city_code', 'city_code', 'city_name', 'Ciudad...', cityCode,
                    function () {
                        if (!cityCode) {
                            document.getElementById('ent_modal_neighborhood_code').innerHTML = '<option value="">Opcional...</option>';
                            return;
                        }
                        loadModalLocationSelect(
                            CATALOG_URLS.neighborhoods + '/' + encodeURIComponent(cityCode),
                            'ent_modal_neighborhood_code', 'neighborhood_code', 'neighborhood_name', 'Opcional...', neighborhoodCode
                        );
                    }
                );
            }
        );
    }

    function openEntityModal(entityData, titleText) {
        const geo = getPropertyGeoContext();
        const isEdit = !!(entityData && entityData.id);
        const d = entityData || {};

        document.getElementById('ent_modal_id').value = isEdit ? String(d.id) : '';
        document.getElementById('ent_modal_name').value = d.name || '';
        document.getElementById('ent_modal_type_entity_id').value = d.type_entity_id || d.suggested_type_entity_id || '';
        document.getElementById('ent_modal_nit').value = d.nit || '';
        document.getElementById('ent_modal_active').value = d.active || 'Si';
        document.getElementById('ent_modal_address').value = d.address || '';
        document.getElementById('ent_modal_map_link').value = d.map_link || '';
        document.getElementById('ent_modal_latitude').value = d.latitude || '';
        document.getElementById('ent_modal_longitude').value = d.longitude || '';
        document.getElementById('ent_modal_phone').value = d.phone || '';
        document.getElementById('ent_modal_email').value = d.email || '';
        document.getElementById('ent_modal_url').value = d.url || '';
        document.getElementById('ent_modal_description').value = d.description || d.category_label || '';
        document.getElementById('ent_modal_autoselect').checked = !isEdit || state.selected.entities.has(d.id);

        document.getElementById('entityModalTitle').innerHTML = '<i class="material-icons">' + (isEdit ? 'edit' : 'store') + '</i> ' + esc(titleText || (isEdit ? 'Editar Entidad Cercana' : 'Nueva Entidad Cercana'));
        document.getElementById('entityModalSaveLabel').textContent = isEdit ? 'Guardar Cambios' : 'Crear Entidad';

        const fb = document.getElementById('entityModalFeedback');
        if (fb) { fb.textContent = ''; fb.className = 'prop-modal-feedback'; }

        populateEntityModalLocations(
            d.country_code || geo.country_code,
            d.state_code || geo.state_code,
            d.city_code || geo.city_code,
            d.neighborhood_code || geo.neighborhood_code
        );

        openCustomModal('entityCrudModal');
        setTimeout(function () { document.getElementById('ent_modal_name')?.focus(); }, 60);
    }

    function openEntityModalFromPoi(poi) {
        openEntityModal(poi, 'Crear Entidad desde el Mapa');
    }

    function saveEntityFromModal() {
        const btn = document.getElementById('saveEntityModalBtn');
        const fb = document.getElementById('entityModalFeedback');
        const id = document.getElementById('ent_modal_id').value;
        const isEdit = id !== '';
        const autoSelect = document.getElementById('ent_modal_autoselect').checked;

        const payload = {
            name: (document.getElementById('ent_modal_name').value || '').trim(),
            type_entity_id: document.getElementById('ent_modal_type_entity_id').value || null,
            nit: (document.getElementById('ent_modal_nit').value || '').trim(),
            active: document.getElementById('ent_modal_active').value,
            country_code: document.getElementById('ent_modal_country_code').value,
            state_code: document.getElementById('ent_modal_state_code').value,
            city_code: document.getElementById('ent_modal_city_code').value,
            neighborhood_code: document.getElementById('ent_modal_neighborhood_code').value || null,
            address: (document.getElementById('ent_modal_address').value || '').trim(),
            map_link: (document.getElementById('ent_modal_map_link').value || '').trim(),
            latitude: (document.getElementById('ent_modal_latitude').value || '').trim(),
            longitude: (document.getElementById('ent_modal_longitude').value || '').trim(),
            phone: (document.getElementById('ent_modal_phone').value || '').trim(),
            email: (document.getElementById('ent_modal_email').value || '').trim(),
            url: (document.getElementById('ent_modal_url').value || '').trim(),
            description: (document.getElementById('ent_modal_description').value || '').trim()
        };

        if (!payload.name || !payload.country_code || !payload.state_code || !payload.city_code) {
            fb.textContent = 'Completa Nombre, País, Departamento y Ciudad de la entidad.';
            fb.className = 'prop-modal-feedback is-error';
            return;
        }

        btn.disabled = true;
        fb.textContent = 'Guardando entidad...';
        fb.className = 'prop-modal-feedback';

        jQuery.ajax({
            url: isEdit ? (CATALOG_URLS.entitiesBase + '/' + id) : CATALOG_URLS.entitiesBase,
            method: isEdit ? 'PUT' : 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: payload,
            success: function (resp) {
                btn.disabled = false;
                if (resp.entity) {
                    if (autoSelect && resp.entity.is_active) {
                        state.selected.entities.add(resp.entity.id);
                    } else if (!autoSelect) {
                        state.selected.entities.delete(resp.entity.id);
                    }
                }
                closeCustomModal('entityCrudModal');
                fetchEntities();
                notifyToast(resp.message || 'Entidad guardada.', 'success');
            },
            error: function (xhr) {
                btn.disabled = false;
                fb.textContent = extractErrorMsg(xhr, 'No se pudo guardar la entidad.');
                fb.className = 'prop-modal-feedback is-error';
            }
        });
    }

    function executeQuickEntityAction(action, id) {
        const ent = state.entities.find(function (x) { return x.id === id; });
        if (action === 'edit') {
            jQuery.getJSON(CATALOG_URLS.entitiesBase + '/' + id, function (resp) {
                if (resp && resp.entity) openEntityModal(resp.entity, 'Editar Entidad Cercana');
            });
            return;
        }

        let url = '';
        let method = 'POST';
        if (action === 'toggle') {
            url = CATALOG_URLS.entitiesBase + '/' + id + '/toggle-active';
        } else if (action === 'restore') {
            url = CATALOG_URLS.entitiesBase + '/' + id + '/restore';
        } else if (action === 'delete') {
            if (!window.confirm('¿Enviar la entidad "' + (ent ? ent.name : id) + '" a la papelera?')) return;
            url = CATALOG_URLS.entitiesBase + '/' + id;
            method = 'DELETE';
        }

        jQuery.ajax({
            url: url,
            method: method,
            headers: { 'X-CSRF-TOKEN': CSRF },
            success: function (resp) {
                if (action === 'delete') {
                    state.selected.entities.delete(id);
                }
                fetchEntities();
                notifyToast(resp.message || 'Acción aplicada.', 'success');
            },
            error: function (xhr) {
                notifyToast(extractErrorMsg(xhr, 'No se pudo aplicar la acción.'), 'error');
            }
        });
    }

    // ==================== 8. BINDING DE EVENTOS ====================
    document.addEventListener('DOMContentLoaded', function () {
        // Render inicial de los 3 bloques de atributos
        ['internal', 'external', 'industry'].forEach(renderAttributeGroup);

        // Eventos en bloques de atributos (delegados)
        document.getElementById('sec-atributos')?.addEventListener('change', function (e) {
            if (e.target.classList.contains('js-attr-toggle-cb')) {
                const type = e.target.getAttribute('data-type');
                const id = parseInt(e.target.value, 10);
                if (e.target.checked) state.selected[type].add(id);
                else state.selected[type].delete(id);
                e.target.closest('.prop-item-card')?.classList.toggle('is-checked', e.target.checked);
                syncHiddenInputs();
            } else if (e.target.classList.contains('js-ent-toggle-cb')) {
                const id = parseInt(e.target.value, 10);
                if (e.target.checked) state.selected.entities.add(id);
                else state.selected.entities.delete(id);
                e.target.closest('.prop-ent-card')?.classList.toggle('is-checked', e.target.checked);
                syncHiddenInputs();
            }
        });

        document.getElementById('sec-atributos')?.addEventListener('click', function (e) {
            const attrBtn = e.target.closest('[data-attr-action]');
            if (attrBtn) {
                e.preventDefault();
                e.stopPropagation();
                executeQuickAttributeAction(
                    attrBtn.getAttribute('data-attr-action'),
                    attrBtn.getAttribute('data-type'),
                    parseInt(attrBtn.getAttribute('data-id'), 10)
                );
                return;
            }

            const newAttrBtn = e.target.closest('[data-new-attr]');
            if (newAttrBtn) {
                openAttributeModal(newAttrBtn.getAttribute('data-new-attr'), null, false);
                return;
            }

            const toggleInactBtn = e.target.closest('[data-toggle-inactive]');
            if (toggleInactBtn) {
                const g = toggleInactBtn.getAttribute('data-toggle-inactive');
                state.showInactive[g] = !state.showInactive[g];
                toggleInactBtn.classList.toggle('is-active', state.showInactive[g]);
                renderAttributeGroup(g);
                return;
            }

            const clearBtn = e.target.closest('[data-clear-group]');
            if (clearBtn) {
                const g = clearBtn.getAttribute('data-clear-group');
                state.selected[g].clear();
                if (g === 'entities') renderEntitiesGrid();
                else renderAttributeGroup(g);
                return;
            }

            const entBtn = e.target.closest('[data-ent-action]');
            if (entBtn) {
                e.preventDefault();
                e.stopPropagation();
                executeQuickEntityAction(entBtn.getAttribute('data-ent-action'), parseInt(entBtn.getAttribute('data-id'), 10));
                return;
            }

            const modeBtn = e.target.closest('[data-entity-mode]');
            if (modeBtn) {
                document.querySelectorAll('[data-entity-mode]').forEach(function (b) { b.classList.remove('active'); });
                modeBtn.classList.add('active');
                state.entityMode = modeBtn.getAttribute('data-entity-mode');
                fetchEntities();
                return;
            }

            const poiQuick = e.target.closest('[data-poi-quick-create]');
            if (poiQuick) {
                quickCreateDiscoveredPoi(parseInt(poiQuick.getAttribute('data-poi-quick-create'), 10), poiQuick);
                return;
            }

            const poiModal = e.target.closest('[data-poi-open-modal]');
            if (poiModal) {
                const poi = state.discoveredItems[parseInt(poiModal.getAttribute('data-poi-open-modal'), 10)];
                if (poi) openEntityModalFromPoi(poi);
                return;
            }

            const poiSel = e.target.closest('[data-poi-select-existing]');
            if (poiSel) {
                const exId = parseInt(poiSel.getAttribute('data-poi-select-existing'), 10);
                const isTrashed = poiSel.getAttribute('data-poi-trashed') === '1';
                if (isTrashed) {
                    jQuery.post({
                        url: CATALOG_URLS.entitiesBase + '/' + exId + '/restore',
                        headers: { 'X-CSRF-TOKEN': CSRF },
                        success: function () {
                            state.selected.entities.add(exId);
                            fetchEntities();
                            notifyToast('Entidad restaurada y seleccionada.', 'success');
                        }
                    });
                } else {
                    state.selected.entities.add(exId);
                    renderEntitiesGrid();
                    notifyToast('Entidad existente seleccionada.', 'success');
                }
            }
        });

        // Buscadores en atributos
        document.querySelectorAll('.prop-attr-search[data-search-group]').forEach(function (inp) {
            inp.addEventListener('input', function () {
                const g = inp.getAttribute('data-search-group');
                state.search[g] = inp.value;
                renderAttributeGroup(g);
            });
        });

        // Modal Atributos
        document.getElementById('attr_modal_target_type')?.addEventListener('change', handleAttributeModalTargetChange);
        document.getElementById('saveAttributeModalBtn')?.addEventListener('click', saveAttributeFromModal);

        // Modal Sugeridos
        document.getElementById('btnOpenSuggestedAttributes')?.addEventListener('click', renderSuggestedAttributesModal);
        document.getElementById('suggestedAttributesContainer')?.addEventListener('change', updateSuggestedCount);
        document.getElementById('btnSelectAllMissingSuggested')?.addEventListener('click', function () {
            document.querySelectorAll('.js-suggested-cb').forEach(function (cb) { cb.checked = true; });
            updateSuggestedCount();
        });
        document.getElementById('btnClearSuggested')?.addEventListener('click', function () {
            document.querySelectorAll('.js-suggested-cb').forEach(function (cb) { cb.checked = false; });
            updateSuggestedCount();
        });
        document.getElementById('btnApplySuggestedAttributes')?.addEventListener('click', applySuggestedAttributes);

        // Entidades Cercanas controles
        document.getElementById('btnExtractCoordsFromMap')?.addEventListener('click', extractCoordsFromMapFields);
        document.getElementById('btnNewEntityModal')?.addEventListener('click', function () { openEntityModal(null, 'Nueva Entidad Cercana'); });
        document.getElementById('btnToggleInactiveEntities')?.addEventListener('click', function () {
            state.showInactive.entities = !state.showInactive.entities;
            this.classList.toggle('is-active', state.showInactive.entities);
            fetchEntities();
        });
        document.getElementById('entityRadiusSelect')?.addEventListener('change', fetchEntities);
        document.getElementById('entityTypeFilter')?.addEventListener('change', fetchEntities);
        document.getElementById('entitySearchInput')?.addEventListener('input', function () { scheduleFetchEntities(300); });
        document.getElementById('btnRefreshEntities')?.addEventListener('click', fetchEntities);

        // Panel Descubrimiento
        document.getElementById('btnToggleDiscoverEntities')?.addEventListener('click', function () {
            const panel = document.getElementById('entityDiscoverPanel');
            if (!panel) return;
            const opening = panel.style.display === 'none';
            panel.style.display = opening ? 'block' : 'none';
            if (opening && !state.discoveredItems.length) {
                runDiscoverNearbyEntities();
            }
        });
        document.getElementById('btnCloseDiscoverEntities')?.addEventListener('click', function () {
            const panel = document.getElementById('entityDiscoverPanel');
            if (panel) panel.style.display = 'none';
        });
        document.getElementById('btnRunDiscoverEntities')?.addEventListener('click', runDiscoverNearbyEntities);

        // Modal Entidad CRUD: cascada interna y botones auxiliares
        document.getElementById('ent_modal_country_code')?.addEventListener('change', function () {
            populateEntityModalLocations(this.value, '', '', '');
        });
        document.getElementById('ent_modal_state_code')?.addEventListener('change', function () {
            const c = document.getElementById('ent_modal_country_code').value;
            populateEntityModalLocations(c, this.value, '', '');
        });
        document.getElementById('ent_modal_city_code')?.addEventListener('change', function () {
            const c = document.getElementById('ent_modal_country_code').value;
            const s = document.getElementById('ent_modal_state_code').value;
            populateEntityModalLocations(c, s, this.value, '');
        });
        document.getElementById('btnCopyPropertyCoordsToEntity')?.addEventListener('click', function () {
            const geo = getPropertyGeoContext();
            if (!geo.latitude || !geo.longitude) {
                notifyToast('El inmueble aún no tiene Latitud/Longitud diligenciada.', 'info');
                return;
            }
            document.getElementById('ent_modal_latitude').value = geo.latitude;
            document.getElementById('ent_modal_longitude').value = geo.longitude;
            notifyToast('Coordenadas copiadas al formulario de entidad.', 'success');
        });
        document.getElementById('btnQuickNewTypeEntity')?.addEventListener('click', function () {
            const name = window.prompt('Nombre del nuevo Tipo de Entidad (ej: Centro Comercial, Clínica, Universidad):');
            if (!name || !name.trim()) return;
            jQuery.ajax({
                url: CATALOG_URLS.typeEntityStore,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF },
                data: { name: name.trim() },
                success: function (resp) {
                    if (resp.type_entity) {
                        const te = resp.type_entity;
                        ['ent_modal_type_entity_id', 'entityTypeFilter'].forEach(function (sid) {
                            const sel = document.getElementById(sid);
                            if (sel && !sel.querySelector('option[value="' + te.id + '"]')) {
                                sel.appendChild(new Option(te.name, te.id));
                            }
                        });
                        document.getElementById('ent_modal_type_entity_id').value = String(te.id);
                        notifyToast('Tipo "' + te.name + '" agregado.', 'success');
                    }
                },
                error: function (xhr) {
                    notifyToast(extractErrorMsg(xhr, 'No se pudo crear el tipo de entidad.'), 'error');
                }
            });
        });
        document.getElementById('saveEntityModalBtn')?.addEventListener('click', saveEntityFromModal);

        // Re-consultar entidades automáticamente cuando cambie departamento, ciudad o GPS del inmueble
        if (window.jQuery) {
            jQuery('#state_code, #city_code').on('change', function () { scheduleFetchEntities(350); });
        }
        document.getElementById('latitude')?.addEventListener('change', function () { scheduleFetchEntities(300); });
        document.getElementById('longitude')?.addEventListener('change', function () { scheduleFetchEntities(300); });

        // Consulta inicial de entidades cercanas
        fetchEntities();

        // ==================== 9. AUDITORÍA Y REORGANIZACIÓN AUTOMÁTICA DE ATRIBUTOS ====================
        document.getElementById('btnAutoReorganizeAttributes')?.addEventListener('click', function () {
            const btn = this;
            const fb = document.getElementById('suggestedModalFeedback');
            if (fb) fb.textContent = '';

            btn.disabled = true;
            btn.innerHTML = '<i class="material-icons">hourglass_empty</i> Auditando y reorganizando...';

            jQuery.ajax({
                url: CATALOG_URLS.attrReorganize,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF },
                success: function (resp) {
                    if (resp.catalogs) {
                        ['internal', 'external', 'industry'].forEach(function (t) {
                            if (resp.catalogs[t] && resp.catalogs[t].items) {
                                state.attrs[t] = resp.catalogs[t].items;
                                renderAttributeGroup(t);
                            }
                        });
                    }
                    if (typeof renderSuggestedAttributesModal === 'function') {
                        renderSuggestedAttributesModal();
                    }
                    if (fb) {
                        fb.className = 'prop-modal-feedback is-ok';
                        fb.textContent = resp.message || 'Catálogos reorganizados y completados correctamente.';
                    }
                    notifyToast(resp.message || 'Catálogos reorganizados correctamente.', 'success');
                },
                error: function (xhr) {
                    const msg = extractErrorMsg(xhr, 'No se pudo reorganizar el catálogo.');
                    if (fb) {
                        fb.className = 'prop-modal-feedback is-err';
                        fb.textContent = msg;
                    }
                    notifyToast(msg, 'error');
                },
                complete: function () {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="material-icons">sync</i> Auditar, mover y completar automáticamente';
                }
            });
        });

        // ==================== 10. MODAL UNIVERSAL "+ NUEVO" PARA TODOS LOS SELECTS ====================
        const QUICK_SELECT_CONFIG = {
            status: {
                title: 'Nuevo Estado de Gestión',
                icon: 'flag',
                label: 'Nombre del Estado',
                placeholder: 'Ej: En Venta, En Arriendo, Venta / Arriendo, Permuta...',
                hint: 'Se guardará en el catálogo de Estados y quedará seleccionado en este inmueble.',
                showDesc: true
            },
            category: {
                title: 'Nueva Categoría de Inmueble',
                icon: 'category',
                label: 'Nombre de la Categoría',
                placeholder: 'Ej: Apartamento, Casa Campestre, Apartaestudio, Bodega, Local...',
                hint: 'Se guardará en el catálogo de Categorías y quedará seleccionada automáticamente.',
                showDesc: true
            },
            condition: {
                title: 'Nueva Condición del Inmueble',
                icon: 'verified_user',
                label: 'Nombre de la Condición',
                placeholder: 'Ej: Nuevo, Usado, Remodelado, Obra Gris, Sobre Planos...',
                hint: 'Define el estado físico o constructivo del inmueble.'
            },
            zone: {
                title: 'Nueva Zona',
                icon: 'layers',
                label: 'Nombre de la Zona',
                placeholder: 'Ej: Urbana, Rural, Campestre, Industrial, Comercial...',
                hint: 'Clasificación de zona para el inmueble.'
            },
            stratum: {
                title: 'Nuevo Estrato',
                icon: 'equalizer',
                label: 'Nombre del Estrato',
                placeholder: 'Ej: Estrato 4, Rural, Comercial...',
                hint: 'Indica el nombre y el número correspondiente.',
                showNumber: true
            },
            country: {
                title: 'Nuevo País',
                icon: 'public',
                label: 'Nombre del País',
                placeholder: 'Ej: Colombia, México, Estados Unidos...',
                hint: 'El código ISO/DANE (máx. 3 caracteres) es opcional; si lo dejas vacío se genera automáticamente.',
                showCode: true,
                codeLabel: 'Código de País (máx. 3 chars)',
                codePlaceholder: 'Ej: CO, US, EC',
                codeMax: 3
            },
            state: {
                title: 'Nuevo Departamento / Estado',
                icon: 'map',
                label: 'Nombre del Departamento / Estado',
                placeholder: 'Ej: Tolima, Cundinamarca, Antioquia...',
                hint: 'Quedará asociado al País seleccionado actualmente.',
                showCode: true,
                codeLabel: 'Código de Departamento (opcional, máx. 3 chars)',
                codePlaceholder: 'Ej: 73, 11 (opcional)',
                codeMax: 3,
                requires: ['country_code']
            },
            city: {
                title: 'Nueva Ciudad / Municipio',
                icon: 'location_city',
                label: 'Nombre de la Ciudad / Municipio',
                placeholder: 'Ej: Ibagué, Espinal, Melgar...',
                hint: 'Quedará asociada al País y Departamento seleccionados actualmente.',
                showCode: true,
                codeLabel: 'Código de Ciudad (opcional, máx. 6 chars)',
                codePlaceholder: 'Ej: 73001 (opcional)',
                codeMax: 6,
                requires: ['country_code', 'state_code']
            },
            type_complex: {
                title: 'Nuevo Tipo de Complejo',
                icon: 'domain',
                label: 'Nombre del Tipo de Complejo',
                placeholder: 'Ej: Conjunto Cerrado, Edificio, Condominio, Unidad Residencial...',
                hint: 'Se agregará inmediatamente a la lista de Tipos de Complejo.'
            },
            type_direction: {
                title: 'Nuevo Tipo de Vía',
                icon: 'directions',
                label: 'Nombre del Tipo de Vía',
                placeholder: 'Ej: Calle, Carrera, Avenida, Diagonal, Transversal, Manzana...',
                hint: 'Se agregará a la lista de Tipos de Vía para armar direcciones.'
            },
            currency: {
                title: 'Nueva Moneda',
                icon: 'attach_money',
                label: 'Nombre de la Moneda',
                placeholder: 'Ej: Peso Colombiano, Dólar Estadounidense, Euro...',
                hint: 'Completa el nombre, código ISO de 3 letras y símbolo.',
                showCurrency: true
            },
            type_area: {
                title: 'Nueva Unidad de Área',
                icon: 'straighten',
                label: 'Nombre de la Unidad',
                placeholder: 'Ej: Metros Cuadrados, Hectáreas, Fanegadas, Cuadras...',
                hint: 'Indica el nombre y el símbolo corto (ej: m², Ha, Fan).',
                showArea: true
            },
            user: {
                title: 'Registrar Nueva Persona',
                icon: 'person_add',
                hint: 'Se creará el registro y quedará disponible en Agente, Propietario, Referente, Arrendatario y Deudor sin recargar la página.',
                isUser: true
            }
        };

        function openQuickSelectOptionModal(catalog, targetSelectId, defaultRoleSlug) {
            const cfg = QUICK_SELECT_CONFIG[catalog];
            if (!cfg) return;

            if (cfg.requires) {
                for (let i = 0; i < cfg.requires.length; i++) {
                    const reqId = cfg.requires[i];
                    const reqVal = document.getElementById(reqId)?.value;
                    if (!reqVal) {
                        const friendly = reqId === 'country_code' ? 'País' : 'Departamento';
                        notifyToast('Primero selecciona un ' + friendly + ' para asociar el nuevo registro.', 'warning');
                        return;
                    }
                }
            }

            document.getElementById('qso_catalog').value = catalog;
            document.getElementById('qso_target_select').value = targetSelectId;
            document.getElementById('quickSelectModalTitle').innerHTML = '<i class="material-icons">' + esc(cfg.icon || 'add_circle_outline') + '</i> ' + esc(cfg.title);

            let hintText = cfg.hint || '';
            if (catalog === 'state') {
                const cText = jQuery('#country_code option:selected').text().trim();
                hintText = 'Se asociará al país: ' + cText + '.';
            } else if (catalog === 'city') {
                const sText = jQuery('#state_code option:selected').text().trim();
                const cText = jQuery('#country_code option:selected').text().trim();
                hintText = 'Se asociará a: ' + sText + ' (' + cText + ').';
            }
            document.getElementById('qso_context_hint').textContent = hintText;

            const fb = document.getElementById('quickSelectOptionFeedback');
            fb.className = 'prop-modal-feedback';
            fb.textContent = '';

            const stdFields = document.getElementById('qso_standard_fields');
            const userFields = document.getElementById('qso_user_fields');

            if (cfg.isUser) {
                stdFields.style.display = 'none';
                userFields.style.display = 'block';
                ['qso_user_name', 'qso_user_last_name', 'qso_user_email', 'qso_user_phone', 'qso_user_document'].forEach(function (id) {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
                const roleSel = document.getElementById('qso_user_role_id');
                if (roleSel) {
                    roleSel.value = '';
                    if (defaultRoleSlug) {
                        Array.from(roleSel.options).forEach(function (opt) {
                            const s = normalizeText(opt.getAttribute('data-slug') || opt.textContent);
                            if (s.indexOf(normalizeText(defaultRoleSlug)) !== -1) {
                                roleSel.value = opt.value;
                            }
                        });
                    }
                }
                openCustomModal('quickSelectOptionModal');
                setTimeout(function () { document.getElementById('qso_user_name')?.focus(); }, 100);
                return;
            }

            stdFields.style.display = 'block';
            userFields.style.display = 'none';
            document.getElementById('qso_name_label').innerHTML = esc(cfg.label || 'Nombre') + ' <span class="req">*</span>';
            const nameInput = document.getElementById('qso_name');
            nameInput.value = '';
            nameInput.placeholder = cfg.placeholder || '';

            document.getElementById('qso_extra_code_wrap').style.display = cfg.showCode ? 'flex' : 'none';
            if (cfg.showCode) {
                document.getElementById('qso_code_label').textContent = cfg.codeLabel || 'Código';
                const codeIn = document.getElementById('qso_code');
                codeIn.value = '';
                codeIn.placeholder = cfg.codePlaceholder || '';
                codeIn.maxLength = cfg.codeMax || 6;
            }

            document.getElementById('qso_extra_number_wrap').style.display = cfg.showNumber ? 'flex' : 'none';
            if (cfg.showNumber) document.getElementById('qso_number').value = '';

            document.getElementById('qso_extra_currency_wrap').style.display = cfg.showCurrency ? 'grid' : 'none';
            if (cfg.showCurrency) {
                document.getElementById('qso_iso').value = '';
                document.getElementById('qso_symbol').value = '$';
            }

            document.getElementById('qso_extra_area_wrap').style.display = cfg.showArea ? 'flex' : 'none';
            if (cfg.showArea) document.getElementById('qso_area_symbol').value = '';

            document.getElementById('qso_extra_desc_wrap').style.display = cfg.showDesc ? 'flex' : 'none';
            if (cfg.showDesc) document.getElementById('qso_description').value = '';

            openCustomModal('quickSelectOptionModal');
            setTimeout(function () { nameInput.focus(); }, 100);
        }

        function saveQuickSelectOption() {
            const catalog = document.getElementById('qso_catalog').value;
            const targetSelectId = document.getElementById('qso_target_select').value;
            const cfg = QUICK_SELECT_CONFIG[catalog];
            const fb = document.getElementById('quickSelectOptionFeedback');
            const btn = document.getElementById('saveQuickSelectOptionBtn');
            if (!cfg) return;

            let payload = {};
            if (cfg.isUser) {
                payload = {
                    name: document.getElementById('qso_user_name').value.trim(),
                    last_name: document.getElementById('qso_user_last_name').value.trim(),
                    email: document.getElementById('qso_user_email').value.trim(),
                    phone: document.getElementById('qso_user_phone').value.trim(),
                    document: document.getElementById('qso_user_document').value.trim(),
                    role_id: document.getElementById('qso_user_role_id').value || null
                };
                if (!payload.name || !payload.last_name || !payload.email || !payload.phone) {
                    fb.className = 'prop-modal-feedback is-err';
                    fb.textContent = 'Completa nombres, apellidos, correo y teléfono.';
                    return;
                }
            } else {
                payload.name = document.getElementById('qso_name').value.trim();
                if (!payload.name) {
                    fb.className = 'prop-modal-feedback is-err';
                    fb.textContent = 'El nombre es obligatorio.';
                    return;
                }
                if (cfg.showCode) {
                    payload.code = document.getElementById('qso_code').value.trim();
                }
                if (cfg.showNumber) {
                    const num = document.getElementById('qso_number').value.trim();
                    if (num !== '') payload.number = num;
                }
                if (cfg.showCurrency) {
                    payload.iso = document.getElementById('qso_iso').value.trim().toUpperCase();
                    payload.symbol = document.getElementById('qso_symbol').value.trim();
                    payload.country_code = document.getElementById('country_code')?.value || '';
                    if (!payload.iso) {
                        fb.className = 'prop-modal-feedback is-err';
                        fb.textContent = 'El código ISO (ej: COP, USD) es obligatorio.';
                        return;
                    }
                }
                if (cfg.showArea) {
                    payload.symbol = document.getElementById('qso_area_symbol').value.trim();
                    if (!payload.symbol) {
                        fb.className = 'prop-modal-feedback is-err';
                        fb.textContent = 'El símbolo de la unidad (ej: m², Ha) es obligatorio.';
                        return;
                    }
                }
                if (cfg.showDesc) {
                    payload.description = document.getElementById('qso_description').value.trim();
                }
                if (catalog === 'state') {
                    payload.country_code = document.getElementById('country_code')?.value || '';
                } else if (catalog === 'city') {
                    payload.country_code = document.getElementById('country_code')?.value || '';
                    payload.state_code = document.getElementById('state_code')?.value || '';
                }
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="material-icons">hourglass_empty</i> Guardando...';
            fb.className = 'prop-modal-feedback';
            fb.textContent = '';

            jQuery.ajax({
                url: CATALOG_URLS.optionsBase + '/' + encodeURIComponent(catalog),
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF },
                data: payload,
                success: function (resp) {
                    const opt = resp.option;
                    if (opt && opt.value !== undefined) {
                        const selectIds = Array.isArray(resp.sync_selects) && resp.sync_selects.length
                            ? resp.sync_selects
                            : [targetSelectId];

                        selectIds.forEach(function (sid) {
                            const $sel = jQuery('#' + sid);
                            if (!$sel.length) return;
                            const isPrimary = (sid === targetSelectId);
                            const isMultiple = $sel.prop('multiple') === true;
                            let $existing = $sel.find('option').filter(function () {
                                return String(jQuery(this).val()) === String(opt.value);
                            });

                            if (!$existing.length) {
                                const newOpt = new Option(opt.label, opt.value, false, false);
                                if (opt.fullname !== undefined) newOpt.setAttribute('data-fullname', opt.fullname || opt.label);
                                if (opt.document !== undefined) newOpt.setAttribute('data-document', opt.document || '');
                                if (opt.email !== undefined) newOpt.setAttribute('data-email', opt.email || '');
                                if (opt.photo !== undefined) newOpt.setAttribute('data-photo', opt.photo || '');
                                $sel.append(newOpt);
                            } else {
                                $existing.text(opt.label);
                                if (opt.fullname !== undefined) $existing.attr('data-fullname', opt.fullname || opt.label);
                                if (opt.document !== undefined) $existing.attr('data-document', opt.document || '');
                                if (opt.email !== undefined) $existing.attr('data-email', opt.email || '');
                                if (opt.photo !== undefined) $existing.attr('data-photo', opt.photo || '');
                            }

                            if (isPrimary) {
                                if (isMultiple) {
                                    const currentVals = Array.isArray($sel.val()) ? $sel.val().map(String) : [];
                                    if (currentVals.indexOf(String(opt.value)) === -1) {
                                        currentVals.push(String(opt.value));
                                    }
                                    $sel.val(currentVals).trigger('change');
                                } else {
                                    $sel.val(String(opt.value)).trigger('change');
                                }
                            }
                        });

                        // Si crearon un país, añadirlo también al selector del modal de Entidad Cercana
                        if (catalog === 'country') {
                            const entCountry = document.getElementById('ent_modal_country_code');
                            if (entCountry && !entCountry.querySelector('option[value="' + opt.value + '"]')) {
                                entCountry.appendChild(new Option(opt.label, opt.value));
                            }
                        }
                    }

                    closeCustomModal('quickSelectOptionModal');
                    notifyToast(resp.message || 'Registro agregado y seleccionado.', 'success');
                },
                error: function (xhr) {
                    fb.className = 'prop-modal-feedback is-err';
                    fb.textContent = extractErrorMsg(xhr, 'No se pudo guardar el registro.');
                },
                complete: function () {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="material-icons">check</i> Guardar y Seleccionar';
                }
            });
        }

        document.querySelectorAll('[data-quick-catalog]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const catalog = this.getAttribute('data-quick-catalog');
                const targetSelect = this.getAttribute('data-target-select');
                const defaultRole = this.getAttribute('data-default-role') || '';
                openQuickSelectOptionModal(catalog, targetSelect, defaultRole);
            });
        });

        document.getElementById('saveQuickSelectOptionBtn')?.addEventListener('click', saveQuickSelectOption);
        document.getElementById('qso_name')?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                saveQuickSelectOption();
            }
        });
    });
})();
</script>
