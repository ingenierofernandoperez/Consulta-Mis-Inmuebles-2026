<script src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
(function () {
    const LOC_URLS = {
        states: "{{ url('property-locations/states') }}",
        cities: "{{ url('property-locations/cities') }}",
        neighborhoods: "{{ url('property-locations/neighborhoods') }}",
        complexes: "{{ url('property-locations/complexes') }}",
        quickNeighborhood: "{{ route('backoffice.property.quick_neighborhood') }}",
        quickComplex: "{{ route('backoffice.property.quick_complex') }}"
    };
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";
    const INITIAL_PHOTOS = @json($photos ?? []);
    const CURRENT_YEAR = {{ (int) date('Y') }};

    // ==================== 1. SELECT2 (ESTÁNDAR + PERSONAS CON FOTO, DOCUMENTO Y NOMBRE) ====================
    function escHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function personInitials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        if (!parts.length) return '?';
        if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }

    function formatPersonOption(option) {
        if (!option.id || !option.element) return option.text;
        const el = option.element;
        const fullname = el.getAttribute('data-fullname') || option.text || '';
        const doc = el.getAttribute('data-document') || '';
        const email = el.getAttribute('data-email') || '';
        const photo = el.getAttribute('data-photo') || '';
        const init = personInitials(fullname);

        const avatarHtml = photo
            ? '<img src="' + escHtml(photo) + '" class="prop-person-avatar" alt="' + escHtml(fullname) + '" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'inline-flex\';">' +
              '<span class="prop-person-initials" style="display:none;">' + escHtml(init) + '</span>'
            : '<span class="prop-person-initials">' + escHtml(init) + '</span>';

        const docBadge = '<span class="prop-person-doc">Doc: ' + escHtml(doc || 'Sin documento') + '</span>';
        const emailSpan = email ? '<span>' + escHtml(email) + '</span>' : '';

        return jQuery(
            '<div class="prop-person-opt">' +
                avatarHtml +
                '<div class="prop-person-info">' +
                    '<span class="prop-person-name">' + escHtml(fullname) + '</span>' +
                    '<span class="prop-person-sub">' + docBadge + emailSpan + '</span>' +
                '</div>' +
            '</div>'
        );
    }

    function formatPersonSelection(option) {
        if (!option.id || !option.element) return option.text;
        const el = option.element;
        const fullname = el.getAttribute('data-fullname') || option.text || '';
        const doc = el.getAttribute('data-document') || '';
        const photo = el.getAttribute('data-photo') || '';
        const init = personInitials(fullname);

        const avatarHtml = photo
            ? '<img src="' + escHtml(photo) + '" class="prop-person-chip-img" alt="' + escHtml(fullname) + '" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'inline-flex\';">' +
              '<span class="prop-person-chip-init" style="display:none;">' + escHtml(init) + '</span>'
            : '<span class="prop-person-chip-init">' + escHtml(init) + '</span>';

        const docHtml = doc ? '<span class="prop-person-chip-doc">Doc: ' + escHtml(doc) + '</span>' : '';

        return jQuery(
            '<span class="prop-person-chip">' +
                avatarHtml +
                '<span class="prop-person-chip-txt">' + escHtml(fullname) + '</span>' +
                docHtml +
            '</span>'
        );
    }

    function matchPersonSearch(params, data) {
        if (jQuery.trim(params.term) === '') return data;
        if (!data.element) return null;
        const term = params.term.toLowerCase();
        const el = data.element;
        const haystack = [
            data.text || '',
            el.getAttribute('data-fullname') || '',
            el.getAttribute('data-document') || '',
            el.getAttribute('data-email') || ''
        ].join(' ').toLowerCase();
        return haystack.indexOf(term) > -1 ? data : null;
    }

    function initSelect2() {
        if (window.jQuery && jQuery.fn.select2) {
            jQuery('.prop-form .select2').select2({
                width: '100%',
                dropdownAutoWidth: false,
                language: {
                    noResults: function () { return 'Sin resultados'; },
                    searching: function () { return 'Buscando...'; }
                }
            });

            jQuery('.prop-form .select2-person').each(function () {
                const $el = jQuery(this);
                $el.select2({
                    width: '100%',
                    dropdownAutoWidth: false,
                    closeOnSelect: false,
                    placeholder: $el.attr('data-placeholder') || 'Selecciona una o más personas...',
                    templateResult: formatPersonOption,
                    templateSelection: formatPersonSelection,
                    matcher: matchPersonSearch,
                    language: {
                        noResults: function () { return 'No se encontraron personas con ese nombre o documento'; },
                        searching: function () { return 'Buscando personas...'; }
                    }
                });
            });
        }
    }

    // ==================== 2. FORMATO DE MONEDA EN VIVO ====================
    function formatThousands(val) {
        const digits = String(val || '').replace(/[^\d]/g, '');
        if (!digits) return '';
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function initMoneyInputs() {
        document.querySelectorAll('.prop-money').forEach(function (el) {
            if (el.value) {
                el.value = formatThousands(el.value);
            }
            el.addEventListener('input', function () {
                const cursorFromRight = el.value.length - (el.selectionStart || 0);
                el.value = formatThousands(el.value);
                const nextPos = Math.max(0, el.value.length - cursorFromRight);
                try { el.setSelectionRange(nextPos, nextPos); } catch (err) {}
            });
        });
    }

    // ==================== 3. VISTAS PREVIAS (TÍTULO PERSUASIVO, DIRECCIÓN, ANTIGÜEDAD) ====================
    function selectedText(id) {
        const el = document.getElementById(id);
        if (!el || !el.value) return '';
        const opt = el.options[el.selectedIndex];
        return opt ? opt.text.trim() : '';
    }

    function radioVal(name) {
        const checked = document.querySelector('input[name="' + name + '"]:checked:not(:disabled)');
        return checked ? checked.value : 'No';
    }

    function parseNumInput(id) {
        const el = document.getElementById(id);
        if (!el || el.disabled) return 0;
        const raw = String(el.value || '').replace(/\./g, '').replace(/,/g, '.').replace(/[^\d.]/g, '');
        const n = parseFloat(raw);
        return isNaN(n) ? 0 : n;
    }

    function stripAccentsLower(str) {
        return String(str || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    function detectCurrentOpMode() {
        const sel = document.getElementById('status_id');
        if (!sel || !sel.value) return 'other';
        const opt = sel.options[sel.selectedIndex];
        let mode = opt ? (opt.getAttribute('data-op-mode') || '') : '';
        if (!mode && opt) {
            const norm = stripAccentsLower(opt.textContent || '');
            const hasRent = /arriend|alquil|renta/.test(norm) && !/arrendad|alquilad/.test(norm);
            const hasSale = /vent|vend/.test(norm) && !/vendid/.test(norm);
            if (hasRent && hasSale) mode = 'both';
            else if (hasRent) mode = 'rental';
            else if (hasSale) mode = 'sale';
            else if (/permut/.test(norm)) mode = 'swap';
            else mode = 'other';
        }
        return mode || 'other';
    }

    function fitTitleSegments(segments, maxLen) {
        const limit = maxLen || 175;
        const clean = (segments || []).map(function (s) {
            return String(s || '').replace(/\s+/g, ' ').trim();
        }).filter(Boolean);
        let result = '';
        clean.forEach(function (seg) {
            const candidate = result ? (result + ' · ' + seg) : seg;
            if (candidate.length <= limit) {
                result = candidate;
            } else if (!result) {
                const cut = seg.slice(0, limit);
                const lastSp = cut.lastIndexOf(' ');
                result = lastSp > 40 ? cut.slice(0, lastSp) : cut;
            }
        });
        return result;
    }

    let lastGeneratedVariants = null;

    function buildPersuasiveTitleData() {
        const mode = detectCurrentOpMode();
        const isSaleOp = (mode === 'sale' || mode === 'both');
        const isRentalOp = (mode === 'rental' || mode === 'both');

        const statusTxt = selectedText('status_id');
        const catTxt = selectedText('category_id');
        const condTxt = selectedText('condition_id');
        const zoneTxt = selectedText('zone_id');
        const stratumTxt = selectedText('stratum_id');
        const nbTxt = selectedText('neighborhood_code');
        const tcTxt = selectedText('type_complex_id');
        const cmpTxt = selectedText('complex_code');
        const cityTxt = selectedText('city_code');
        const stateTxt = selectedText('state_code');

        // Símbolo de unidad de área (detectado de paréntesis o texto)
        const areaOptTxt = selectedText('type_area_id');
        let areaSym = 'm²';
        const mSym = areaOptTxt.match(/\(([^)]+)\)/);
        if (mSym && mSym[1]) {
            areaSym = mSym[1].trim();
        } else if (/hect/i.test(areaOptTxt)) {
            areaSym = 'Ha';
        } else if (/faneg/i.test(areaOptTxt)) {
            areaSym = 'Fng';
        }

        const hasCoreData = Boolean(statusTxt || catTxt || nbTxt || cityTxt);
        const catName = catTxt || 'Inmueble';
        const catAscii = stripAccentsLower(catName);
        const isFem = /\b(casa|finca|oficina|bodega|parcela|habitacion|cabana|mansion|quinta|torre|nave|plaza|clinica|estacion|granja|hacienda|suite|villa|terraza|tienda|vivienda|propiedad)\b/.test(catAscii);
        const isCommercial = /\b(local|oficina|bodega|lote|terreno|edificio|consultorio|hotel|deposito|predio|galpon|kiosco|parqueadero|garaje|nave)\b/.test(catAscii);
        const isLand = /\b(lote|terreno|parcela|predio)\b/.test(catAscii);

        let opPhrase = '';
        let opLead = 'Disponible';
        if (mode === 'both') {
            opPhrase = 'en Venta y Arriendo';
            opLead = 'Venta y Arriendo';
        } else if (mode === 'rental') {
            opPhrase = 'en Arriendo';
            opLead = 'Arriendo';
        } else if (mode === 'sale') {
            opPhrase = 'en Venta';
            opLead = 'Venta';
        } else if (mode === 'swap') {
            opPhrase = 'en Permuta';
            opLead = 'Permuta';
        } else if (statusTxt) {
            opPhrase = '(' + statusTxt + ')';
            opLead = statusTxt;
        }

        // Complejo sin duplicar tipo
        let complexPart = '';
        if (cmpTxt) {
            if (tcTxt && stripAccentsLower(cmpTxt).indexOf(stripAccentsLower(tcTxt)) !== 0) {
                complexPart = tcTxt + ' ' + cmpTxt;
            } else {
                complexPart = cmpTxt;
            }
        }

        const locParts = [];
        if (complexPart) locParts.push(complexPart);
        if (nbTxt && (!complexPart || stripAccentsLower(complexPart).indexOf(stripAccentsLower(nbTxt)) === -1)) {
            locParts.push(nbTxt);
        }
        if (cityTxt) locParts.push(cityTxt);
        else if (stateTxt) locParts.push(stateTxt);
        const locationPhrase = locParts.length ? ('en ' + locParts.slice(0, 3).join(', ')) : '';

        const salePrice = parseNumInput('sale_price');
        const saleOld = parseNumInput('sale_price_old');
        const rentPrice = parseNumInput('rental_price');
        const rentOld = parseNumInput('rental_price_old');
        const isDiscounted = (isSaleOp && salePrice > 0 && saleOld > salePrice)
            || (isRentalOp && rentPrice > 0 && rentOld > rentPrice);

        const antVal = parseInt(document.getElementById('antiquity')?.value || '', 10);
        const condAscii = stripAccentsLower(condTxt);
        const isBrandNew = ((isSaleOp || mode === 'other') && radioVal('is_new_project') === 'Si')
            || (!isNaN(antVal) && antVal >= CURRENT_YEAR && antVal <= CURRENT_YEAR + 5)
            || /estrenar|nuevo|nueva|proyecto|planos/.test(condAscii);
        const isRemodeled = /remodelad|renovad/.test(condAscii);
        const isCampestre = /campestre|rural/.test(stripAccentsLower(zoneTxt + ' ' + catName));

        const totalArea = parseNumInput('total_area');
        const areaText = totalArea > 0
            ? (Number.isInteger(totalArea) ? totalArea.toLocaleString('es-CO') : totalArea.toLocaleString('es-CO', { maximumFractionDigits: 2 })) + ' ' + areaSym
            : '';
        const beds = parseInt(document.getElementById('bedrooms')?.value || '0', 10) || 0;
        const baths = parseInt(document.getElementById('bathrooms')?.value || '0', 10) || 0;
        const garages = parseInt(document.getElementById('garages')?.value || '0', 10) || 0;

        const specs = [];
        if (!isLand && !isCommercial && beds > 0) specs.push(beds + (beds === 1 ? ' Alcoba' : ' Alcobas'));
        if (areaText) specs.push(areaText);
        if (!isLand && baths > 0 && specs.length < 3) specs.push(baths + (baths === 1 ? ' Baño' : ' Baños'));
        if (!isLand && garages > 0 && specs.length < 3) specs.push(garages + (garages === 1 ? ' Garaje' : ' Garajes'));
        if (isLand && stratumTxt && specs.length < 2) specs.push('Estrato ' + stratumTxt);
        const specsCompact = specs.slice(0, 3).join(', ');

        // Ventajas comerciales y de convivencia coherentes con el modo de operación
        const perks = [];
        if (radioVal('furnished') === 'Si') perks.push(isFem ? 'Amoblada' : 'Amoblado');
        if (isRentalOp && radioVal('admin_included') === 'Si') perks.push('Admon Incluida');
        if (isRentalOp && radioVal('utilities_included') === 'Si') perks.push('Servicios Incluidos');
        if (isSaleOp && radioVal('valid_appraisal') === 'Si') perks.push('Avalúo Vigente');
        if (isSaleOp && radioVal('accepts_financing') === 'Si') perks.push('Apto Crédito');
        if (isSaleOp && radioVal('accepts_swap') === 'Si') perks.push('Acepta Permuta');
        if (radioVal('pets_allowed') === 'Si') perks.push('Pet Friendly');
        if (isSaleOp && radioVal('deed_ready') === 'Si') perks.push('Papeles al Día');
        if (radioVal('private_security') === 'Si') perks.push('Vigilancia 24/7');
        if (isRentalOp && radioVal('short_term_rental') === 'Si') perks.push('Renta Corta');
        if (radioVal('immediate_delivery') === 'Si') perks.push('Entrega Inmediata');
        if (radioVal('negotiable') === 'Si') perks.push('Negociable');

        // Top 1-2 atributos destacados (Internos / Externos / Sector)
        const priorityMatchers = [
            'piscina', 'jacuzzi', 'terraza', 'vista panoram', 'domotica', 'panel solar',
            'balcon', 'gimnasio', 'ascensor', 'zona bbq', 'bbq', 'aire acondicionado',
            'conjunto cerrado', 'jardin', 'zonas verdes', 'parqueadero cubierto', 'doble garaje',
            'estudio', 'cocina integral', 'porteria', 'vigilancia', 'salon comunal', 'cancha'
        ];
        const rawAttrNames = (typeof window.cmiGetSelectedAttributeNames === 'function')
            ? window.cmiGetSelectedAttributeNames()
            : [];
        const uniqueAttrs = Array.from(new Set(rawAttrNames.filter(function (n) { return n && n.length <= 28; })));
        const scoredAttrs = uniqueAttrs.map(function (name) {
            const norm = stripAccentsLower(name);
            let rank = 999;
            for (let i = 0; i < priorityMatchers.length; i++) {
                if (norm.indexOf(priorityMatchers[i]) !== -1) { rank = i; break; }
            }
            return { name: name, rank: rank };
        }).sort(function (a, b) { return a.rank - b.rank; });
        const topAttrs = scoredAttrs.slice(0, 2).map(function (x) { return x.name; });
        const attrHighlight = topAttrs.length >= 2
            ? ('con ' + topAttrs[0] + ' y ' + topAttrs[1])
            : (topAttrs.length === 1 ? ('con ' + topAttrs[0]) : '');

        let adjMain = '';
        let hookEmotion = '';
        if (isBrandNew) {
            adjMain = isFem ? 'Moderna' : 'Moderno';
            hookEmotion = '¡Para Estrenar!';
        } else if (isRemodeled) {
            adjMain = isFem ? 'Remodelada' : 'Remodelado';
            hookEmotion = '¡Impecable!';
        } else if (radioVal('exclusive') === 'Si') {
            adjMain = isFem ? 'Exclusiva' : 'Exclusivo';
            hookEmotion = '¡Exclusivo!';
        } else if (isDiscounted) {
            adjMain = isFem ? 'Amplia' : 'Amplio';
            hookEmotion = '¡Precio Rebajado!';
        } else if (isLand) {
            adjMain = 'Excelente';
            hookEmotion = mode === 'both' ? '¡Doble Oportunidad!' : '¡Inversión con Proyección!';
        } else if (isCommercial) {
            adjMain = isFem ? 'Estratégica' : 'Estratégico';
            hookEmotion = mode === 'rental' ? '¡Impulsa tu Negocio!' : (mode === 'both' ? '¡Doble Oportunidad!' : '¡Alta Rentabilidad!');
        } else if (isCampestre) {
            adjMain = isFem ? 'Encantadora' : 'Encantador';
            hookEmotion = '¡Refugio Ideal!';
        } else if (radioVal('featured') === 'Si') {
            adjMain = 'Espectacular';
            hookEmotion = mode === 'both' ? '¡Doble Oportunidad!' : '¡Oportunidad Destacada!';
        } else {
            adjMain = (totalArea >= 140 || beds >= 3)
                ? (isFem ? 'Amplia' : 'Amplio')
                : (isFem ? 'Acogedora' : 'Acogedor');
            if (mode === 'both') hookEmotion = '¡Doble Oportunidad!';
            else if (mode === 'rental') hookEmotion = isCommercial ? '¡Impulsa tu Negocio!' : '¡Tu Nuevo Espacio!';
            else hookEmotion = isCommercial ? '¡Inversión Inteligente!' : '¡Excelente Oportunidad!';
        }

        let catWithTag = catName;
        if (isCampestre && stripAccentsLower(catName).indexOf('campestre') === -1 && stripAccentsLower(catName).indexOf('finca') === -1) {
            catWithTag += ' Campestre';
        }

        const topTwoPerks = perks.slice(0, 2).join(' y ');
        const topOnePerk = perks[0] || '';

        const persuasiveCore = [hookEmotion, adjMain, catWithTag, opPhrase, locationPhrase].filter(Boolean).join(' ');
        const persuasive = fitTitleSegments([
            persuasiveCore,
            [specsCompact, attrHighlight].filter(Boolean).join(' '),
            topTwoPerks
        ], 175);

        const premAdj = radioVal('exclusive') === 'Si'
            ? (isFem ? 'Exclusiva' : 'Exclusivo')
            : (isBrandNew ? (isFem ? 'Sofisticada' : 'Sofisticado') : 'Espectacular');
        const premCore = [premAdj, catWithTag, attrHighlight, opPhrase, locationPhrase].filter(Boolean).join(' ');
        const premium = fitTitleSegments([
            premCore,
            specsCompact,
            stratumTxt ? ('Estrato ' + stratumTxt) : '',
            topOnePerk
        ], 175);

        const oppPrefix = isDiscounted
            ? '¡Precio Rebajado!'
            : (mode === 'both'
                ? '¡Disponible en Venta y Arriendo!'
                : (radioVal('immediate_delivery') === 'Si'
                    ? '¡Entrega Inmediata!'
                    : (radioVal('negotiable') === 'Si' ? '¡Negociable!' : '¡Oportunidad Única!')));
        const oppCore = [oppPrefix, catWithTag, mode === 'both' ? '' : opPhrase, locationPhrase].filter(Boolean).join(' ');
        const opportunity = fitTitleSegments([
            oppCore,
            specsCompact,
            topTwoPerks || attrHighlight
        ], 175);

        const seoCore = [opLead + ':', catWithTag, locationPhrase].filter(Boolean).join(' ');
        const seo = fitTitleSegments([
            seoCore,
            [specsCompact, attrHighlight].filter(Boolean).join(' '),
            topTwoPerks
        ], 175);

        const signals = [];
        if (statusTxt) signals.push({ label: statusTxt, cls: mode === 'both' ? 'is-dual' : '' });
        if (catTxt) signals.push({ label: catWithTag, cls: '' });
        if (nbTxt || cityTxt) signals.push({ label: [nbTxt, cityTxt].filter(Boolean).join(', '), cls: '' });
        if (specsCompact) signals.push({ label: specsCompact, cls: '' });
        perks.slice(0, 3).forEach(function (p) { signals.push({ label: p, cls: 'is-perk' }); });
        topAttrs.forEach(function (a) { signals.push({ label: a, cls: 'is-attr' }); });

        return {
            hasCoreData: hasCoreData,
            variants: {
                persuasive: persuasive,
                premium: premium,
                opportunity: opportunity,
                seo: seo
            },
            signals: signals
        };
    }

    function updateCustomTitleCounter() {
        const titleInput = document.getElementById('title');
        const counter = document.getElementById('customTitleCounter');
        if (!titleInput || !counter) return;
        const len = (titleInput.value || '').trim().length;
        counter.textContent = len + ' / 180 caracteres';
        counter.classList.toggle('is-warn', len > 180 || (len > 0 && len < 25));
    }

    function renderCustomTitleSuggestions(variants) {
        const container = document.getElementById('customTitleSuggestions');
        if (!container || !variants) return;
        const defs = [
            { key: 'persuasive', label: 'Persuasivo Comercial' },
            { key: 'premium', label: 'Premium / Exclusivo' },
            { key: 'opportunity', label: 'Oportunidad / Urgencia' },
            { key: 'seo', label: 'SEO / Directo' }
        ];
        container.innerHTML = defs.map(function (d) {
            const text = variants[d.key] || '';
            const safe = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            return '<button type="button" class="prop-title-sugg-item" data-apply-title="' + safe + '">' +
                '<span class="prop-title-sugg-tag">' + d.label + '</span>' +
                '<span class="prop-title-sugg-text">' + safe + '</span>' +
                '</button>';
        }).join('');
    }

    function updateLivePreviews() {
        const nbTxt = selectedText('neighborhood_code');
        const cityTxt = selectedText('city_code');
        const stateTxt = selectedText('state_code');
        const countryTxt = selectedText('country_code');
        const cityState = [cityTxt, stateTxt].filter(Boolean).join(', ');

        // 1. Motor de Título Automático Persuasivo
        const titleData = buildPersuasiveTitleData();
        lastGeneratedVariants = titleData.variants;
        const styleInput = document.getElementById('auto_title_style');
        const activeStyle = (styleInput && titleData.variants[styleInput.value]) ? styleInput.value : 'persuasive';
        const activeTitle = titleData.hasCoreData
            ? titleData.variants[activeStyle]
            : 'Selecciona Estado, Categoría, Ubicación y características para generar un título persuasivo en vivo.';

        const titleEl = document.getElementById('autoTitlePreviewText');
        if (titleEl) {
            titleEl.textContent = activeTitle;
        }
        const autoCounter = document.getElementById('autoTitleCounter');
        if (autoCounter) {
            const len = titleData.hasCoreData ? activeTitle.length : 0;
            autoCounter.textContent = len + ' / 175 caracteres';
            autoCounter.classList.toggle('is-warn', len > 170);
        }
        const sigBox = document.getElementById('autoTitleSignals');
        if (sigBox) {
            sigBox.innerHTML = titleData.signals.map(function (s) {
                const safe = String(s.label).replace(/&/g, '&amp;').replace(/</g, '&lt;');
                return '<span class="prop-title-sig ' + (s.cls || '') + '">' + safe + '</span>';
            }).join('');
        }
        renderCustomTitleSuggestions(titleData.variants);
        updateCustomTitleCounter();

        // 2. Dirección en vivo
        const dirType = selectedText('type_direction_id');
        const comp = (document.getElementById('complement')?.value || '').trim();
        const num = (document.getElementById('numeral')?.value || '').trim();
        const stripe = (document.getElementById('stripe')?.value || '').trim();
        const add = (document.getElementById('additional')?.value || '').trim();

        const streetParts = [];
        if (dirType) streetParts.push(dirType);
        if (comp) streetParts.push(comp);
        if (num && stripe) streetParts.push('# ' + num + ' - ' + stripe);
        else if (num) streetParts.push('# ' + num);
        if (add) streetParts.push(add);
        if (nbTxt) streetParts.push('Barrio ' + nbTxt);
        if (cityState) streetParts.push((nbTxt ? 'en ' : '') + cityState);
        if (countryTxt) streetParts.push('- ' + countryTxt);

        const addrEl = document.getElementById('liveAddressPreview');
        if (addrEl) {
            addrEl.textContent = streetParts.length
                ? streetParts.join(' ')
                : 'Se armará automáticamente a medida que diligencies los campos de ubicación.';
        }

        // 3. Antigüedad
        const antVal = parseInt(document.getElementById('antiquity')?.value || '', 10);
        const antHint = document.getElementById('antiquityHint');
        if (antHint) {
            if (!isNaN(antVal) && antVal >= 1000 && antVal <= CURRENT_YEAR + 5) {
                const diff = CURRENT_YEAR - antVal;
                if (diff < 0) antHint.textContent = 'Proyecto / Sobre planos (' + antVal + ')';
                else if (diff === 0) antHint.textContent = 'Para estrenar (menos de 1 año)';
                else antHint.textContent = 'Antigüedad aproximada: ' + diff + (diff === 1 ? ' año' : ' años');
            } else {
                antHint.textContent = '';
            }
        }
    }

    function toggleCustomTitle() {
        const isCustom = document.getElementById('title_flag_si')?.checked;
        const customBox = document.getElementById('oculta_tf');
        const previewBox = document.getElementById('autoTitlePreviewBox');
        const titleInput = document.getElementById('title');
        if (customBox) customBox.classList.toggle('oculta_tf', !isCustom);
        if (previewBox) previewBox.classList.toggle('oculta_tf', !!isCustom);
        if (titleInput) {
            titleInput.required = !!isCustom;
            if (isCustom && !titleInput.value.trim() && lastGeneratedVariants) {
                const activeStyle = document.getElementById('auto_title_style')?.value || 'persuasive';
                const suggested = lastGeneratedVariants[activeStyle] || lastGeneratedVariants.persuasive || '';
                if (suggested) {
                    titleInput.value = suggested;
                }
            }
        }
        updateCustomTitleCounter();
    }

    // ==================== 4. UBICACIÓN EN CASCADA ====================
    function populateSelect($sel, items, valueKey, labelKey, placeholder) {
        let html = '<option value="">' + placeholder + '</option>';
        (items || []).forEach(function (item) {
            const val = item[valueKey] != null ? String(item[valueKey]) : '';
            const lbl = item[labelKey] != null ? String(item[labelKey]) : '';
            html += '<option value="' + val.replace(/"/g, '&quot;') + '">' + lbl.replace(/</g, '&lt;') + '</option>';
        });
        $sel.html(html).val('').trigger('change.select2');
    }

    function initLocationCascades() {
        if (!window.jQuery) return;
        const $country = jQuery('#country_code');
        const $state = jQuery('#state_code');
        const $city = jQuery('#city_code');
        const $neighborhood = jQuery('#neighborhood_code');
        const $complex = jQuery('#complex_code');

        $country.on('change', function () {
            const code = jQuery(this).val();
            populateSelect($state, [], 'state_code', 'state_name', code ? 'Cargando departamentos...' : 'Selecciona departamento...');
            populateSelect($city, [], 'city_code', 'city_name', 'Selecciona ciudad...');
            populateSelect($neighborhood, [], 'neighborhood_code', 'neighborhood_name', 'Opcional / Selecciona barrio...');
            updateLivePreviews();
            if (!code) return;

            jQuery.getJSON(LOC_URLS.states + '/' + encodeURIComponent(code), function (data) {
                populateSelect($state, data, 'state_code', 'state_name', 'Selecciona departamento...');
                updateLivePreviews();
            });
        });

        $state.on('change', function () {
            const code = jQuery(this).val();
            populateSelect($city, [], 'city_code', 'city_name', code ? 'Cargando ciudades...' : 'Selecciona ciudad...');
            populateSelect($neighborhood, [], 'neighborhood_code', 'neighborhood_name', 'Opcional / Selecciona barrio...');
            updateLivePreviews();
            if (!code) return;

            jQuery.getJSON(LOC_URLS.cities + '/' + encodeURIComponent(code), function (data) {
                populateSelect($city, data, 'city_code', 'city_name', 'Selecciona ciudad...');
                updateLivePreviews();
            });
        });

        $city.on('change', function () {
            const code = jQuery(this).val();
            populateSelect($neighborhood, [], 'neighborhood_code', 'neighborhood_name', code ? 'Cargando barrios...' : 'Opcional / Selecciona barrio...');
            updateLivePreviews();
            if (!code) return;

            jQuery.getJSON(LOC_URLS.neighborhoods + '/' + encodeURIComponent(code), function (data) {
                populateSelect($neighborhood, data, 'neighborhood_code', 'neighborhood_name', 'Opcional / Selecciona barrio...');
                updateLivePreviews();
            });
        });

        $neighborhood.on('change', function () {
            updateLivePreviews();
        });

        // ==================== COPROPIEDAD / PROPIEDAD HORIZONTAL (LEY 675/2001) ====================
        const COPROPIEDADES_MAP = @json($copropiedadesMap ?? []);

        function renderPhPreview() {
            const $cSel = jQuery('#complex_code');
            const code = $cSel.val() || '';
            const card = document.getElementById('propPhPreviewCard');
            const hiddenId = document.getElementById('copropiedad_id');
            const snap = code ? COPROPIEDADES_MAP[code] : null;

            if (!card) return;
            if (!snap) {
                card.style.display = 'none';
                if (hiddenId && !code) hiddenId.value = '';
                return;
            }
            if (hiddenId) hiddenId.value = snap.id || '';
            const isPhSel = document.getElementById('is_ph');
            if (isPhSel && isPhSel.value !== 'Si') {
                isPhSel.value = 'Si';
            }
            if (snap.type_complex_id && !jQuery('#type_complex_id').val()) {
                jQuery('#type_complex_id').val(String(snap.type_complex_id)).trigger('change.select2');
            }
            document.getElementById('phPrevName').textContent = snap.name || '';
            const nitEl = document.getElementById('phPrevNit');
            nitEl.textContent = snap.nit ? ('NIT ' + snap.nit) : 'NIT pendiente';
            document.getElementById('phPrevRegime').textContent = snap.ph_regime || 'Residencial';
            const addrParts = [snap.address, snap.neighborhood, snap.city, snap.state].filter(Boolean);
            document.getElementById('phPrevAddr').textContent = addrParts.length ? ('Ubicación: ' + addrParts.join(' · ')) : '';
            const admParts = [];
            if (snap.admin_name) admParts.push('Administrador(a): ' + snap.admin_name);
            if (snap.admin_phone) admParts.push('Tel: ' + snap.admin_phone);
            if (snap.admin_email) admParts.push(snap.admin_email);
            document.getElementById('phPrevAdmin').textContent = admParts.length
                ? admParts.join(' · ')
                : 'Administrador(a) P.H.: Por actualizar en el expediente de la copropiedad';
            const linkEl = document.getElementById('phPrevLink');
            if (linkEl && snap.show_url) linkEl.href = snap.show_url;
            card.style.display = 'block';
        }

        function syncPhCategoryHint() {
            const catSel = document.getElementById('category_id');
            const isPhSel = document.getElementById('is_ph');
            if (!catSel || !isPhSel) return;
            const txt = (catSel.options[catSel.selectedIndex]?.text || '').toLowerCase();
            const isLikelyPh = /(apartamento|apartaestudio|penthouse|duplex|dúplex|condominio|conjunto|oficina|consultorio|local)/.test(txt);
            if (isLikelyPh && !jQuery('#complex_code').val() && isPhSel.value === 'No') {
                isPhSel.value = 'Si';
            }
        }

        jQuery('#complex_code').on('change', function () {
            renderPhPreview();
            updateLivePreviews();
        });
        jQuery('#category_id').on('change', syncPhCategoryHint);
        jQuery('#is_ph').on('change', function () {
            if (this.value === 'No') {
                jQuery('#complex_code').val('').trigger('change');
            }
        });

        window.__cmiCopropiedadesMap = COPROPIEDADES_MAP;
        window.__cmiRenderPhPreview = renderPhPreview;
        renderPhPreview();
    }

    // ==================== 5. MODALES RÁPIDOS BARRIO Y COMPLEJO ====================
    function openModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.add('is-open');
            el.setAttribute('aria-hidden', 'false');
        }
    }
    function closeModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('is-open');
            el.setAttribute('aria-hidden', 'true');
        }
    }

    function initQuickModals() {
        document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                closeModal(btn.getAttribute('data-close-modal'));
            });
        });

        document.querySelectorAll('.prop-custom-modal').forEach(function (overlay) {
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) closeModal(overlay.id);
            });
        });

        // Nuevo Barrio
        document.getElementById('openQuickNeighborhoodModal')?.addEventListener('click', function () {
            const c = jQuery('#country_code').val();
            const s = jQuery('#state_code').val();
            const ci = jQuery('#city_code').val();
            if (!c || !s || !ci) {
                if (window.Swal) {
                    Swal.fire({ icon: 'info', title: 'Selecciona ubicación primero', text: 'Elige primero País, Departamento y Ciudad antes de crear un barrio.' });
                } else {
                    alert('Elige primero País, Departamento y Ciudad antes de crear un barrio.');
                }
                return;
            }
            const fb = document.getElementById('quickNeighborhoodFeedback');
            if (fb) { fb.textContent = ''; fb.className = 'prop-modal-feedback'; }
            document.getElementById('quick_neighborhood_name').value = '';
            openModal('quickNeighborhoodModal');
            setTimeout(function () { document.getElementById('quick_neighborhood_name')?.focus(); }, 60);
        });

        document.getElementById('saveQuickNeighborhoodBtn')?.addEventListener('click', function () {
            const btn = this;
            const name = (document.getElementById('quick_neighborhood_name')?.value || '').trim();
            const fb = document.getElementById('quickNeighborhoodFeedback');
            if (!name) {
                fb.textContent = 'Escribe el nombre del barrio.';
                fb.className = 'prop-modal-feedback is-error';
                return;
            }
            btn.disabled = true;
            fb.textContent = 'Guardando...';
            fb.className = 'prop-modal-feedback';

            jQuery.ajax({
                url: LOC_URLS.quickNeighborhood,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                data: {
                    neighborhood_name: name,
                    country_code: jQuery('#country_code').val(),
                    state_code: jQuery('#state_code').val(),
                    city_code: jQuery('#city_code').val()
                },
                success: function (resp) {
                    btn.disabled = false;
                    if (resp && resp.success && resp.neighborhood) {
                        const nb = resp.neighborhood;
                        const $sel = jQuery('#neighborhood_code');
                        if ($sel.find('option[value="' + nb.neighborhood_code + '"]').length === 0) {
                            $sel.append(new Option(nb.neighborhood_name, nb.neighborhood_code, true, true));
                        }
                        $sel.val(nb.neighborhood_code).trigger('change');
                        closeModal('quickNeighborhoodModal');
                        updateLivePreviews();
                    }
                },
                error: function (xhr) {
                    btn.disabled = false;
                    const msg = xhr.responseJSON?.message || 'No se pudo crear el barrio.';
                    fb.textContent = msg;
                    fb.className = 'prop-modal-feedback is-error';
                }
            });
        });

        // Nueva Copropiedad / Propiedad Horizontal
        document.getElementById('openQuickComplexModal')?.addEventListener('click', function () {
            const c = jQuery('#country_code').val();
            const s = jQuery('#state_code').val();
            const ci = jQuery('#city_code').val();
            if (!c || !s || !ci) {
                if (window.Swal) {
                    Swal.fire({ icon: 'info', title: 'Selecciona la ciudad primero', text: 'Elige primero País, Departamento y Ciudad antes de registrar una nueva copropiedad P.H.' });
                } else {
                    alert('Elige primero País, Departamento y Ciudad antes de registrar una nueva copropiedad P.H.');
                }
                return;
            }
            const fb = document.getElementById('quickComplexFeedback');
            if (fb) { fb.textContent = ''; fb.className = 'prop-modal-feedback'; }
            ['quick_complex_name', 'quick_complex_nit', 'quick_complex_address', 'quick_complex_admin', 'quick_complex_phone', 'quick_complex_email'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.value = '';
            });
            openModal('quickComplexModal');
            setTimeout(function () { document.getElementById('quick_complex_name')?.focus(); }, 60);
        });

        document.getElementById('saveQuickComplexBtn')?.addEventListener('click', function () {
            const btn = this;
            const name = (document.getElementById('quick_complex_name')?.value || '').trim();
            const fb = document.getElementById('quickComplexFeedback');
            if (!name) {
                fb.textContent = 'Escribe el nombre oficial de la copropiedad o conjunto.';
                fb.className = 'prop-modal-feedback is-error';
                return;
            }
            btn.disabled = true;
            fb.textContent = 'Guardando copropiedad...';
            fb.className = 'prop-modal-feedback';

            jQuery.ajax({
                url: LOC_URLS.quickComplex,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                data: {
                    complex_name: name,
                    type_complex_id: jQuery('#type_complex_id').val() || null,
                    country_code: jQuery('#country_code').val(),
                    state_code: jQuery('#state_code').val(),
                    city_code: jQuery('#city_code').val(),
                    neighborhood_code: jQuery('#neighborhood_code').val() || '',
                    nit: (document.getElementById('quick_complex_nit')?.value || '').trim(),
                    ph_regime: (document.getElementById('quick_complex_regime')?.value || 'Residencial'),
                    address: (document.getElementById('quick_complex_address')?.value || '').trim(),
                    admin_name: (document.getElementById('quick_complex_admin')?.value || '').trim(),
                    admin_phone: (document.getElementById('quick_complex_phone')?.value || '').trim(),
                    admin_email: (document.getElementById('quick_complex_email')?.value || '').trim()
                },
                success: function (resp) {
                    btn.disabled = false;
                    if (resp && resp.success && resp.complex) {
                        const cmp = resp.complex;
                        const snap = resp.snapshot || cmp;
                        if (window.__cmiCopropiedadesMap && cmp.complex_code) {
                            window.__cmiCopropiedadesMap[cmp.complex_code] = snap;
                        }
                        const $sel = jQuery('#complex_code');
                        const lbl = cmp.complex_name + (snap.city ? ' (' + snap.city + ')' : '') + (snap.nit ? ' · NIT ' + snap.nit : '');
                        if ($sel.find('option[value="' + cmp.complex_code + '"]').length === 0) {
                            $sel.append(new Option(lbl, cmp.complex_code, true, true));
                        }
                        const isPhEl = document.getElementById('is_ph');
                        if (isPhEl) isPhEl.value = 'Si';
                        const copIdEl = document.getElementById('copropiedad_id');
                        if (copIdEl) copIdEl.value = cmp.id || '';
                        $sel.val(cmp.complex_code).trigger('change');
                        if (typeof window.__cmiRenderPhPreview === 'function') window.__cmiRenderPhPreview();
                        closeModal('quickComplexModal');
                        updateLivePreviews();
                    }
                },
                error: function (xhr) {
                    btn.disabled = false;
                    const msg = xhr.responseJSON?.message || 'No se pudo crear la copropiedad.';
                    fb.textContent = msg;
                    fb.className = 'prop-modal-feedback is-error';
                }
            });
        });
    }

        // 6. Tabs de editores de texto (los bloques de atributos y entidades los gestiona catalog-scripts.blade.php)
    function initEditorTabs() {
        document.querySelectorAll('.prop-etab').forEach(function (tab) {
            tab.addEventListener('click', function () {
                const target = tab.getAttribute('data-target');
                document.querySelectorAll('.prop-etab').forEach(function (t) { t.classList.remove('active'); });
                document.querySelectorAll('.prop-etab-panel').forEach(function (p) { p.classList.remove('active'); });
                tab.classList.add('active');
                document.getElementById(target)?.classList.add('active');
            });
        });
    }

    function initAttributesTools() {
        // Gestionado por catalog-scripts.blade.php
    }

    // ==================== 7. FOTO PRINCIPAL Y GALERÍA SORTABLE (CON SOPORTE .DNG Y OPTIMIZACIÓN RÁPIDA) ====================
    let galleryItems = [];
    let activeFormXhr = null;
    let isSubmittingProperty = false;

    const IMAGE_EXT_REGEX = /\.(jpe?g|png|gif|webp|bmp|svg|jfif|tiff?|wbmp|avif|heic|heif|dng)$/i;

    function isAllowedImageFile(file) {
        if (!file) return false;
        if (file.type && file.type.startsWith('image/')) return true;
        return IMAGE_EXT_REGEX.test(file.name || '');
    }

    function isDngFile(file) {
        return Boolean(file && /\.dng$/i.test(file.name || ''));
    }

    // Extrae el frame JPEG embebido de mayor resolución de un archivo RAW .DNG directamente en el navegador
    async function extractBestJpegBlobFromDng(file) {
        try {
            const buf = await file.arrayBuffer();
            const bytes = new Uint8Array(buf);
            const len = bytes.length;
            let bestBlob = null;
            let bestSize = 0;
            let i = 0;
            let found = 0;

            while (i + 3 < len && found < 12) {
                if (bytes[i] === 0xFF && bytes[i + 1] === 0xD8 && bytes[i + 2] === 0xFF) {
                    const m = bytes[i + 3];
                    if (m === 0xE0 || m === 0xE1 || m === 0xE2 || m === 0xDB || m === 0xC0 || m === 0xC2 || m === 0xC4 || m === 0xEE || m === 0xFE) {
                        // Recorrer segmentos JPEG hasta EOI (FF D9)
                        let p = i + 2;
                        let endPos = -1;
                        const maxEnd = Math.min(len, i + 25000000);
                        while (p + 1 < maxEnd) {
                            if (bytes[p] !== 0xFF) break;
                            while (p < maxEnd && bytes[p] === 0xFF) p++;
                            if (p >= maxEnd) break;
                            const mk = bytes[p++];
                            if (mk === 0xD9) { endPos = p; break; }
                            if (mk === 0x00 || (mk >= 0xD0 && mk <= 0xD8) || mk === 0x01) continue;
                            if (mk === 0xDA) {
                                while (p + 1 < maxEnd) {
                                    if (bytes[p] === 0xFF) {
                                        const nx = bytes[p + 1];
                                        if (nx === 0xD9) { endPos = p + 2; break; }
                                        if (nx === 0x00 || (nx >= 0xD0 && nx <= 0xD7) || nx === 0xFF) { p += 2; continue; }
                                    }
                                    p++;
                                }
                                break;
                            }
                            if (p + 1 >= maxEnd) break;
                            const segLen = (bytes[p] << 8) | bytes[p + 1];
                            if (segLen < 2) break;
                            p += segLen;
                        }

                        if (endPos > i + 1024) {
                            const sliceLen = endPos - i;
                            if (sliceLen > bestSize) {
                                bestSize = sliceLen;
                                bestBlob = new Blob([bytes.subarray(i, endPos)], { type: 'image/jpeg' });
                            }
                            found++;
                            i = endPos;
                            continue;
                        }
                    }
                }
                i++;
            }
            return bestBlob;
        } catch (err) {
            return null;
        }
    }

    // Optimiza en el cliente fotos muy pesadas (>1.8MB) o convierte previews .DNG a JPG nítido (máx 1920px)
    // para que subir una foto de 15–45MB tarde <1s y nunca exceda límites ni bloquee el servidor
    async function optimizeImageForUpload(file) {
        if (!file) return file;
        const origName = file.name || 'foto.jpg';
        const baseName = origName.replace(/\.[^.]+$/, '') || 'foto';

        let sourceBlob = file;
        let forceJpg = false;

        if (isDngFile(file)) {
            const extracted = await extractBestJpegBlobFromDng(file);
            if (!extracted) {
                // Si el DNG no trae preview embebido, enviarlo al servidor para que PHP/Imagick lo procese
                return file;
            }
            sourceBlob = extracted;
            forceJpg = true;
        } else if (!file.type || !/^image\/(jpeg|png|webp|bmp)$/i.test(file.type)) {
            return file;
        } else if (file.size <= 1800000) {
            return file; // Ya es liviana (< 1.8 MB), no tocar
        }

        try {
            const objUrl = URL.createObjectURL(sourceBlob);
            const img = await new Promise(function (resolve, reject) {
                const el = new Image();
                el.onload = function () { resolve(el); };
                el.onerror = function (err) { reject(err); };
                el.src = objUrl;
            });
            URL.revokeObjectURL(objUrl);

            // Si un DNG solo trajo un miniatura muy pequeña (< 400px), subir el DNG original al servidor
            if (forceJpg && Math.max(img.naturalWidth, img.naturalHeight) < 400) {
                return file;
            }

            const MAX_DIM = 1920;
            let w = img.naturalWidth || img.width;
            let h = img.naturalHeight || img.height;
            if (w > MAX_DIM || h > MAX_DIM) {
                const ratio = Math.min(MAX_DIM / w, MAX_DIM / h);
                w = Math.round(w * ratio);
                h = Math.round(h * ratio);
            }

            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, w, h);
            ctx.drawImage(img, 0, 0, w, h);

            const outBlob = await new Promise(function (resolve) {
                canvas.toBlob(resolve, 'image/jpeg', 0.88);
            });
            if (!outBlob) return file;

            return new File([outBlob], baseName + '.jpg', { type: 'image/jpeg', lastModified: Date.now() });
        } catch (err) {
            return file;
        }
    }

    function setOverlayState(show, title, text, pct) {
        const loadingOverlay = document.getElementById('super-loading-overlay');
        const submitBtn = document.getElementById('btnSubmitProperty');
        const titleEl = document.getElementById('propLoaderTitle');
        const textEl = document.getElementById('propLoaderText');
        const barFill = document.getElementById('propLoaderBarFill');
        const pctEl = document.getElementById('propLoaderPct');

        if (loadingOverlay) loadingOverlay.style.display = show ? 'flex' : 'none';
        if (submitBtn) submitBtn.disabled = !!show;
        if (title && titleEl) titleEl.textContent = title;
        if (text && textEl) textEl.textContent = text;
        if (typeof pct === 'number') {
            const safePct = Math.max(4, Math.min(100, Math.round(pct)));
            if (barFill) barFill.style.width = safePct + '%';
            if (pctEl) pctEl.textContent = safePct + '%';
        } else if (typeof pct === 'string' && pctEl) {
            pctEl.textContent = pct;
        }
    }

    function showFormErrors(messages, title) {
        const list = Array.isArray(messages) ? messages.filter(Boolean) : [String(messages || 'No se pudieron guardar los cambios.')];
        let banner = document.querySelector('.prop-error-banner');
        const form = document.getElementById('formProperty');
        if (!banner && form) {
            banner = document.createElement('div');
            banner.className = 'prop-error-banner';
            form.parentNode.insertBefore(banner, form);
        }
        if (banner) {
            banner.innerHTML =
                '<div class="prop-error-banner-head">' +
                    '<i class="material-icons">error_outline</i>' +
                    '<strong>' + escHtml(title || ('Revisa los siguientes puntos antes de guardar (' + list.length + '):')) + '</strong>' +
                '</div>' +
                '<ul>' + list.map(function (m) { return '<li>' + escHtml(m) + '</li>'; }).join('') + '</ul>';
            banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        if (window.Swal) {
            Swal.fire({
                icon: 'error',
                title: title || 'No se pudo guardar el inmueble',
                html: '<ul style="text-align:left;margin:0;padding-left:18px;font-size:13.5px;">' +
                    list.map(function (m) { return '<li style="margin-bottom:4px;">' + escHtml(m) + '</li>'; }).join('') +
                    '</ul>',
                confirmButtonColor: '#15803d',
                confirmButtonText: 'Entendido'
            });
        }
    }

    // Evitar que al volver atrás (bfcache) el overlay quede visible
    window.addEventListener('pageshow', function () {
        isSubmittingProperty = false;
        setOverlayState(false);
    });

    function initMediaManager() {
        // Foto Principal vista previa (soporta JPG/PNG/WEBP/HEIC y preview instantáneo de .DNG)
        const mainInput = document.getElementById('main_photo');
        const mainImg = document.getElementById('mainPhotoPreviewImg');
        const mainEmpty = document.getElementById('mainPhotoEmpty');
        const mainName = document.getElementById('mainPhotoFileName');
        let lastMainObjUrl = null;

        mainInput?.addEventListener('change', async function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const mb = (file.size / (1024 * 1024)).toFixed(2);
            if (mainName) {
                mainName.textContent = 'Seleccionada: ' + file.name + ' (' + mb + ' MB)' + (isDngFile(file) ? ' · RAW DNG (se convertirá a JPG)' : '');
            }
            if (lastMainObjUrl) {
                try { URL.revokeObjectURL(lastMainObjUrl); } catch (e) {}
                lastMainObjUrl = null;
            }
            if (isDngFile(file)) {
                const previewBlob = await extractBestJpegBlobFromDng(file);
                if (previewBlob && mainImg) {
                    lastMainObjUrl = URL.createObjectURL(previewBlob);
                    mainImg.src = lastMainObjUrl;
                    mainImg.style.display = 'block';
                    if (mainEmpty) mainEmpty.style.display = 'none';
                }
            } else if (mainImg) {
                lastMainObjUrl = URL.createObjectURL(file);
                mainImg.src = lastMainObjUrl;
                mainImg.style.display = 'block';
                if (mainEmpty) mainEmpty.style.display = 'none';
            }
        });

        // Galería múltiple con Drag & Drop + Rotación + Zoom
        const photosInput = document.getElementById('photos');
        const preview = document.getElementById('preview');
        const countBadge = document.getElementById('galleryCountBadge');
        const clearAllBtn = document.getElementById('clearAllGalleryBtn');
        const form = document.getElementById('formProperty');

        if (!photosInput || !preview || !form) return;

        // Botón cancelar envío dentro del overlay
        document.getElementById('propLoaderCancelBtn')?.addEventListener('click', function () {
            if (activeFormXhr) {
                try { activeFormXhr.abort(); } catch (err) {}
                activeFormXhr = null;
            }
            isSubmittingProperty = false;
            setOverlayState(false);
        });

        if (Array.isArray(INITIAL_PHOTOS)) {
            INITIAL_PHOTOS.forEach(function (photo, idx) {
                if (photo && photo.filename && photo.path) {
                    galleryItems.push({
                        type: 'existing',
                        id: photo.id || (idx + 1),
                        path: photo.path,
                        filename: photo.filename,
                        rotation: photo.rotation || 0
                    });
                }
            });
        }

        function renderGallery() {
            preview.innerHTML = '';
            if (countBadge) countBadge.textContent = String(galleryItems.length);
            if (clearAllBtn) clearAllBtn.style.display = galleryItems.length > 0 ? 'inline-flex' : 'none';

            galleryItems.forEach(function (item, index) {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.dataset.index = String(index);
                div.dataset.rotation = String(item.rotation || 0);

                div.innerHTML =
                    '<span class="preview-number">' + (index + 1) + '</span>' +
                    '<button type="button" class="remove" title="Quitar foto">&times;</button>' +
                    '<span class="rotate-left" title="Rotar izquierda">&#10226;</span>' +
                    '<span class="rotate-right" title="Rotar derecha">&#10227;</span>' +
                    '<img alt="Foto ' + (index + 1) + '" />';

                const img = div.querySelector('img');
                if (item.type === 'existing') {
                    img.src = item.path;
                } else if (item.previewUrl) {
                    img.src = item.previewUrl;
                } else if (item.file) {
                    if (isDngFile(item.file)) {
                        extractBestJpegBlobFromDng(item.file).then(function (blob) {
                            if (blob) {
                                item.previewUrl = URL.createObjectURL(blob);
                                img.src = item.previewUrl;
                            }
                        });
                    } else {
                        item.previewUrl = URL.createObjectURL(item.file);
                        img.src = item.previewUrl;
                    }
                }

                img.style.transform = 'rotate(' + (item.rotation || 0) + 'deg)';
                img.addEventListener('click', function () { div.classList.toggle('zoom'); });

                div.querySelector('.remove').addEventListener('click', function (ev) {
                    ev.stopPropagation();
                    galleryItems.splice(index, 1);
                    renderGallery();
                });

                div.querySelector('.rotate-left').addEventListener('click', function (ev) {
                    ev.stopPropagation();
                    item.rotation = (item.rotation || 0) - 90;
                    div.dataset.rotation = String(item.rotation);
                    img.style.transform = 'rotate(' + item.rotation + 'deg)';
                });

                div.querySelector('.rotate-right').addEventListener('click', function (ev) {
                    ev.stopPropagation();
                    item.rotation = (item.rotation || 0) + 90;
                    div.dataset.rotation = String(item.rotation);
                    img.style.transform = 'rotate(' + item.rotation + 'deg)';
                });

                preview.appendChild(div);
            });
        }

        photosInput.addEventListener('change', function () {
            Array.from(this.files || []).forEach(function (file) {
                if (!isAllowedImageFile(file)) return;
                if (galleryItems.length >= 200) return;
                galleryItems.push({ type: 'new', file: file, rotation: 0 });
            });
            renderGallery();
            this.value = '';
        });

        clearAllBtn?.addEventListener('click', function () {
            if (!galleryItems.length) return;
            galleryItems = [];
            renderGallery();
        });

        if (window.Sortable) {
            Sortable.create(preview, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: function () {
                    const reordered = [];
                    preview.querySelectorAll('.preview-item').forEach(function (el) {
                        const idx = parseInt(el.dataset.index, 10);
                        if (!isNaN(idx) && galleryItems[idx]) {
                            reordered.push(galleryItems[idx]);
                        }
                    });
                    galleryItems = reordered;
                    renderGallery();
                }
            });
        }

        renderGallery();

        // Envío unificado con optimización de fotos (.dng/grandes), progreso en vivo y recuperación ante errores
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (isSubmittingProperty) return;

            // 1. Sincronizar editores CKEditor
            if (window.CKEDITOR && CKEDITOR.instances) {
                Object.keys(CKEDITOR.instances).forEach(function (key) {
                    try { CKEDITOR.instances[key].updateElement(); } catch (err) {}
                });
            }

            // 2. Validar foto principal si es obligatoria (creación) y campos obligatorios antes de mostrar el loader
            if (mainInput && mainInput.hasAttribute('required') && (!mainInput.files || !mainInput.files.length)) {
                showFormErrors(['Debes seleccionar la Foto Principal (Portada) antes de registrar el inmueble.'], 'Foto Principal requerida');
                document.getElementById('mainPhotoPreviewWrap')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            if (!form.checkValidity()) {
                form.reportValidity();
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            isSubmittingProperty = true;
            setOverlayState(true, 'Optimizando imágenes y preparando envío...', 'Comprimiendo fotos grandes o archivos .DNG para una subida rápida y segura...', 8);

            try {
                // 3. Guardar montos formateados para restaurarlos si hubiera error de validación
                const moneyBackups = [];
                document.querySelectorAll('.prop-money').forEach(function (el) {
                    moneyBackups.push({ el: el, raw: el.value });
                    el.value = String(el.value || '').replace(/[^\d]/g, '');
                });

                // 4. Armar JSON de orden + rotaciones
                const order = [];
                const newGalleryFiles = [];
                galleryItems.forEach(function (item) {
                    order.push({
                        type: item.type,
                        id: item.id || null,
                        filename: item.filename || null,
                        rotation: item.rotation || 0
                    });
                    if (item.type === 'new' && item.file) {
                        newGalleryFiles.push(item.file);
                    }
                });

                const orderInput = document.getElementById('order');
                if (orderInput) {
                    orderInput.value = JSON.stringify(order);
                }

                // 5. Construir FormData y optimizar main_photo / photos[] / main_plan / plans[]
                const formData = new FormData(form);
                formData.delete('photos[]');

                // Foto principal (fachada)
                const rawMain = mainInput && mainInput.files && mainInput.files[0] ? mainInput.files[0] : null;
                if (rawMain) {
                    setOverlayState(true, 'Optimizando foto fachada...', 'Procesando ' + rawMain.name + '...', 14);
                    const optMain = await optimizeImageForUpload(rawMain);
                    formData.delete('main_photo');
                    formData.append('main_photo', optMain, optMain.name);
                }

                // Fotos de galería nuevas
                for (let gi = 0; gi < newGalleryFiles.length; gi++) {
                    setOverlayState(true, 'Optimizando galería (' + (gi + 1) + '/' + newGalleryFiles.length + ')...', newGalleryFiles[gi].name, 15 + Math.round((gi / Math.max(1, newGalleryFiles.length)) * 15));
                    const optGal = await optimizeImageForUpload(newGalleryFiles[gi]);
                    formData.append('photos[]', optGal, optGal.name);
                }

                // Plano principal si se seleccionó
                const mainPlanInput = document.getElementById('main_plan');
                if (mainPlanInput && mainPlanInput.files && mainPlanInput.files[0]) {
                    const optPlan = await optimizeImageForUpload(mainPlanInput.files[0]);
                    formData.delete('main_plan');
                    formData.append('main_plan', optPlan, optPlan.name);
                }

                // Planos adicionales
                const plansInput = document.getElementById('plans');
                if (plansInput && plansInput.files && plansInput.files.length) {
                    formData.delete('plans[]');
                    for (let pi = 0; pi < plansInput.files.length; pi++) {
                        const optP = await optimizeImageForUpload(plansInput.files[pi]);
                        formData.append('plans[]', optP, optP.name);
                    }
                }

                // Restaurar formato visual de dinero en los inputs del DOM (en FormData ya van limpios)
                moneyBackups.forEach(function (b) { b.el.value = b.raw; });

                // 6. Enviar por XMLHttpRequest con progreso real, timeout seguro y manejo exacto de errores
                setOverlayState(true, 'Guardando cambios y subiendo archivos...', 'Enviando datos al servidor. Por favor espera un momento...', 30);

                const xhr = new XMLHttpRequest();
                activeFormXhr = xhr;
                xhr.open('POST', form.getAttribute('action'), true);
                xhr.timeout = 180000;
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('X-CMI-Ajax-Form', '1');
                xhr.setRequestHeader('Accept', 'application/json');
                if (CSRF_TOKEN) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', CSRF_TOKEN);
                }

                xhr.upload.onprogress = function (ev) {
                    if (ev.lengthComputable && ev.total > 0) {
                        const uploadPct = Math.round((ev.loaded / ev.total) * 100);
                        const barPct = 30 + Math.round(uploadPct * 0.62);
                        const sentMb = (ev.loaded / (1024 * 1024)).toFixed(2);
                        const totalMb = (ev.total / (1024 * 1024)).toFixed(2);
                        if (uploadPct >= 100) {
                            setOverlayState(true, 'Procesando imágenes y guardando en base de datos...', 'Archivos subidos (' + totalMb + ' MB). Aplicando marca de agua y cerrando registro...', 95);
                        } else {
                            setOverlayState(true, 'Subiendo archivos al servidor...', sentMb + ' MB de ' + totalMb + ' MB (' + uploadPct + '%)', barPct);
                        }
                    }
                };

                xhr.onload = function () {
                    activeFormXhr = null;
                    isSubmittingProperty = false;

                    let resp = null;
                    try { resp = JSON.parse(xhr.responseText || '{}'); } catch (parseErr) {}

                    if (xhr.status >= 200 && xhr.status < 300) {
                        if (resp && resp.success && resp.redirect) {
                            setOverlayState(true, '¡Cambios guardados exitosamente!', 'Redirigiendo a la ficha del inmueble...', 100);
                            window.location.href = resp.redirect;
                            return;
                        }
                        if (xhr.responseURL && xhr.responseURL !== window.location.href) {
                            setOverlayState(true, '¡Cambios guardados exitosamente!', 'Redirigiendo...', 100);
                            window.location.href = xhr.responseURL;
                            return;
                        }
                        setOverlayState(false);
                        window.location.reload();
                        return;
                    }

                    setOverlayState(false);

                    if (xhr.status === 422 && resp && resp.errors) {
                        const errs = [];
                        Object.keys(resp.errors).forEach(function (k) {
                            (resp.errors[k] || []).forEach(function (m) { errs.push(m); });
                        });
                        showFormErrors(errs, 'Por favor corrige los campos señalados');
                        return;
                    }

                    if (xhr.status === 413) {
                        showFormErrors(['El tamaño total de los archivos adjuntos supera el límite permitido por el servidor. Intenta subir menos archivos a la vez o comprimir videos/documentos pesados.'], 'Archivos demasiado pesados (HTTP 413)');
                        return;
                    }

                    if (xhr.status === 419) {
                        showFormErrors(['Tu sesión de seguridad expiró por inactividad. Recarga la página e intenta guardar nuevamente.'], 'Sesión expirada (HTTP 419)');
                        return;
                    }

                    const errMsg = (resp && resp.message) ? resp.message : ('Error del servidor (HTTP ' + xhr.status + '). Intenta nuevamente.');
                    showFormErrors([errMsg], 'No se pudieron guardar los cambios');
                };

                xhr.onerror = function () {
                    activeFormXhr = null;
                    isSubmittingProperty = false;
                    setOverlayState(false);
                    showFormErrors(['Se perdió la conexión con el servidor durante la subida. Verifica tu conexión a internet e intenta guardar nuevamente.'], 'Error de conexión');
                };

                xhr.ontimeout = function () {
                    activeFormXhr = null;
                    isSubmittingProperty = false;
                    setOverlayState(false);
                    showFormErrors(['El servidor tardó demasiado en responder (tiempo agotado). Intenta subir las fotos en lotes más pequeños o verifica tu conexión.'], 'Tiempo de espera agotado');
                };

                xhr.onabort = function () {
                    activeFormXhr = null;
                    isSubmittingProperty = false;
                    setOverlayState(false);
                };

                xhr.send(formData);
            } catch (err) {
                activeFormXhr = null;
                isSubmittingProperty = false;
                setOverlayState(false);
                showFormErrors(['Error preparando el formulario: ' + (err && err.message ? err.message : String(err))], 'Error al enviar');
            }
        });
    }

    // ==================== 8. NAVEGACIÓN SUAVE ENTRE SECCIONES ====================
    function initStickyNav() {
        const pills = document.querySelectorAll('.prop-nav-pill');
        pills.forEach(function (pill) {
            pill.addEventListener('click', function (e) {
                const href = pill.getAttribute('href');
                if (href && href.startsWith('#')) {
                    const target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        pills.forEach(function (p) { p.classList.remove('active'); });
                        pill.classList.add('active');
                    }
                }
            });
        });
    }

    // ==================== 9. LÓGICA INTELIGENTE DE ESTADO DE GESTIÓN (ARRIENDO / VENTA / DUAL) ====================
    function classifyStatusTextJS(text, id) {
        const norm = String(text || '').toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
        if (/\b(vendid[oa]s?|arrendad[oa]s?|alquilad[oa]s?|permutad[oa]s?|reservad[oa]s?|retirad[oa]s?|suspendid[oa]s?|cancelad[oa]s?|inactiv[oa]s?)\b/.test(norm)) {
            return 'other';
        }
        const hasSale = /\b(vend\w*|vent\w*|compr\w*)\b/.test(norm);
        const hasRent = /\b(arriend\w*|arrend\w*|alquil\w*|rent\w*)\b/.test(norm);
        const hasSwap = /\b(permut\w*)\b/.test(norm);
        if (hasSale && hasRent) return 'both';
        if (hasRent || (String(id) === '1' && !hasSale && !hasSwap)) return 'rental';
        if (hasSale || (String(id) === '2' && !hasRent && !hasSwap)) return 'sale';
        if (hasSwap) return 'swap';
        return 'other';
    }

    function applyOperationMode() {
        const sel = document.getElementById('status_id');
        if (!sel) return;
        const opt = sel.options[sel.selectedIndex];
        let mode = opt ? (opt.getAttribute('data-op-mode') || '') : '';
        if (!mode && sel.value) {
            mode = classifyStatusTextJS(opt ? opt.text : '', sel.value);
        }
        if (!sel.value) {
            mode = 'both';
        }

        const allowSale = (mode === 'sale' || mode === 'both' || mode === 'swap' || mode === 'other');
        const allowRental = (mode === 'rental' || mode === 'both' || mode === 'other');
        const reqSale = (mode === 'sale' || mode === 'both');
        const reqRental = (mode === 'rental' || mode === 'both');

        document.querySelectorAll('[data-op-scope="sale"]').forEach(function (box) {
            const isSwapBox = box.getAttribute('data-swap-field') === '1';
            const show = allowSale || (isSwapBox && mode === 'swap');
            box.classList.toggle('prop-op-hidden', !show);
            box.querySelectorAll('input, select, textarea').forEach(function (inp) {
                inp.disabled = !show;
            });
        });

        document.querySelectorAll('[data-op-scope="rental"]').forEach(function (box) {
            const show = allowRental;
            box.classList.toggle('prop-op-hidden', !show);
            box.querySelectorAll('input, select, textarea').forEach(function (inp) {
                inp.disabled = !show;
                if (window.jQuery && jQuery(inp).hasClass('select2-hidden-accessible')) {
                    jQuery(inp).trigger('change.select2');
                }
            });
        });

        const saleInput = document.getElementById('sale_price');
        const rentalInput = document.getElementById('rental_price');
        if (saleInput) saleInput.required = reqSale && !saleInput.disabled;
        if (rentalInput) rentalInput.required = reqRental && !rentalInput.disabled;

        document.querySelectorAll('.op-req-sale').forEach(function (el) { el.style.display = reqSale ? 'inline' : 'none'; });
        document.querySelectorAll('.op-req-rental').forEach(function (el) { el.style.display = reqRental ? 'inline' : 'none'; });

        // Banner informativo contextual
        const banner = document.getElementById('opModeBanner');
        const bIcon = document.getElementById('opModeBannerIcon');
        const bTitle = document.getElementById('opModeBannerTitle');
        const bDesc = document.getElementById('opModeBannerDesc');
        const reqHint = document.getElementById('reqModeHint');

        if (banner && sel.value) {
            banner.style.display = 'flex';
            banner.className = 'prop-op-banner prop-mt-12 is-' + (mode === 'swap' ? 'other' : mode);
            if (mode === 'both') {
                bIcon.textContent = 'swap_horiz';
                bTitle.textContent = 'Gestión Dual Activa: Venta y Arriendo a la vez';
                bDesc.textContent = 'Se habilitaron ambos bloques de precios (Venta y Arriendo obligatorios), todas las condiciones comerciales/convivencia de ambos servicios y Arrendatarios/Codeudores. El inmueble se publicará simultáneamente en Arriendos, Ventas, Mapa y ambos Catálogos 3D.';
                if (reqHint) reqHint.textContent = 'Requisitos Manuales (indica tanto requisitos de arrendamiento como condiciones para compra/venta)';
            } else if (mode === 'rental') {
                bIcon.textContent = 'vpn_key';
                bTitle.textContent = 'Modo Arriendo: campos exclusivos de Venta ocultos e inactivos';
                bDesc.textContent = 'Se habilitaron Precio de Arriendo (obligatorio), Administración, Admon Incluida, Servicios Incluidos, Renta Corta y Arrendatarios/Codeudores. Los campos exclusivos de Venta quedan ocultos para evitar inconsistencias.';
                if (reqHint) reqHint.textContent = 'Requisitos Manuales para Arrendamiento (codeudores, ingresos, póliza, etc.)';
            } else if (mode === 'sale') {
                bIcon.textContent = 'home';
                bTitle.textContent = 'Modo Venta: campos exclusivos de Arriendo ocultos e inactivos';
                bDesc.textContent = 'Se habilitaron Precio de Venta (obligatorio), Permuta, Crédito/Subsidio, Escrituras al día, Para Estrenar y Avalúo Vigente. Los campos exclusivos de Arriendo y Arrendatarios/Codeudores quedan ocultos e inactivos.';
                if (reqHint) reqHint.textContent = 'Requisitos / Condiciones Comerciales para Compra (crédito, forma de pago, separación, etc.)';
            } else {
                bIcon.textContent = 'info';
                bTitle.textContent = 'Estado: ' + (opt ? opt.text.trim() : '');
                bDesc.textContent = 'Todos los campos de referencia permanecen disponibles para consulta y registro administrativo.';
                if (reqHint) reqHint.textContent = 'Requisitos Manuales (documentos para arriendo/venta)';
            }
        } else if (banner) {
            banner.style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        initSelect2();
        initMoneyInputs();
        toggleCustomTitle();
        applyOperationMode();
        updateLivePreviews();
        initLocationCascades();
        initQuickModals();
        initEditorTabs();
        initAttributesTools();
        initMediaManager();
        initStickyNav();

        document.getElementById('title_flag_si')?.addEventListener('change', toggleCustomTitle);
        document.getElementById('title_flag_no')?.addEventListener('change', toggleCustomTitle);
        document.getElementById('title')?.addEventListener('input', updateCustomTitleCounter);

        // Tabs de estilo para Título Automático Persuasivo
        document.querySelectorAll('#autoTitleStyleTabs .prop-title-tab').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const style = this.getAttribute('data-title-style') || 'persuasive';
                const hidden = document.getElementById('auto_title_style');
                if (hidden) hidden.value = style;
                document.querySelectorAll('#autoTitleStyleTabs .prop-title-tab').forEach(function (b) {
                    b.classList.toggle('is-active', b === btn);
                });
                updateLivePreviews();
            });
        });

        // Botón "Editar manualmente": copia el título persuasivo generado y pasa a Personalizado
        document.getElementById('btnUseAutoAsCustom')?.addEventListener('click', function () {
            const siRadio = document.getElementById('title_flag_si');
            const titleInput = document.getElementById('title');
            const activeStyle = document.getElementById('auto_title_style')?.value || 'persuasive';
            const suggested = (lastGeneratedVariants && lastGeneratedVariants[activeStyle])
                ? lastGeneratedVariants[activeStyle]
                : (document.getElementById('autoTitlePreviewText')?.textContent || '');
            if (titleInput && suggested) {
                titleInput.value = suggested;
            }
            if (siRadio) {
                siRadio.checked = true;
            }
            toggleCustomTitle();
            if (titleInput) {
                titleInput.focus();
            }
        });

        // Clic en sugerencia rápida dentro del modo Personalizado
        document.getElementById('customTitleSuggestions')?.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-apply-title]');
            if (!btn) return;
            const titleInput = document.getElementById('title');
            if (titleInput) {
                titleInput.value = btn.getAttribute('data-apply-title') || '';
                updateCustomTitleCounter();
                titleInput.focus();
            }
        });

        const statusEl = document.getElementById('status_id');
        if (statusEl) {
            statusEl.addEventListener('change', function () {
                applyOperationMode();
                updateLivePreviews();
            });
        }
        if (window.jQuery) {
            jQuery('#status_id').on('change', function () {
                applyOperationMode();
                updateLivePreviews();
            });
        }

        const previewTriggers = [
            'status_id', 'category_id', 'condition_id', 'zone_id', 'stratum_id',
            'country_code', 'state_code', 'city_code', 'neighborhood_code',
            'type_complex_id', 'complex_code', 'type_area_id',
            'type_direction_id', 'complement', 'numeral', 'stripe', 'additional',
            'sale_price', 'sale_price_old', 'rental_price', 'rental_price_old',
            'total_area', 'built_area', 'bedrooms', 'bathrooms', 'garages', 'floors', 'antiquity'
        ];
        previewTriggers.forEach(function (id) {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', updateLivePreviews);
                el.addEventListener('change', updateLivePreviews);
            }
            if (window.jQuery) {
                jQuery('#' + id).on('change', updateLivePreviews);
            }
        });

        // Reaccionar a todos los radios de Sección 4 (Opciones Comerciales y Convivencia)
        document.querySelectorAll('#sec-opciones input[type="radio"]').forEach(function (radio) {
            radio.addEventListener('change', updateLivePreviews);
        });

        // Reaccionar a cambios en Atributos de Sección 6 (Internos, Externos, Sector)
        document.addEventListener('cmi:attributes-changed', updateLivePreviews);
        setTimeout(updateLivePreviews, 250);
    });
})();
</script>
@include('theme.backoffice.pages.property.partials.catalog-scripts')
