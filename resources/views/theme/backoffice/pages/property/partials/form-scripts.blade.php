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
            const code = jQuery(this).val();
            updateLivePreviews();
            if (!code) return;

            jQuery.getJSON(LOC_URLS.complexes + '/' + encodeURIComponent(code), function (data) {
                if (Array.isArray(data) && data.length > 0) {
                    populateSelect($complex, data, 'complex_code', 'complex_name', 'Opcional / Selecciona complejo...');
                }
                updateLivePreviews();
            });
        });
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

        // Nuevo Complejo
        document.getElementById('openQuickComplexModal')?.addEventListener('click', function () {
            const c = jQuery('#country_code').val();
            const s = jQuery('#state_code').val();
            const ci = jQuery('#city_code').val();
            const nb = jQuery('#neighborhood_code').val();
            if (!c || !s || !ci || !nb) {
                if (window.Swal) {
                    Swal.fire({ icon: 'info', title: 'Selecciona el barrio primero', text: 'Elige primero País, Departamento, Ciudad y Barrio antes de crear un complejo.' });
                } else {
                    alert('Elige primero País, Departamento, Ciudad y Barrio antes de crear un complejo.');
                }
                return;
            }
            const fb = document.getElementById('quickComplexFeedback');
            if (fb) { fb.textContent = ''; fb.className = 'prop-modal-feedback'; }
            document.getElementById('quick_complex_name').value = '';
            openModal('quickComplexModal');
            setTimeout(function () { document.getElementById('quick_complex_name')?.focus(); }, 60);
        });

        document.getElementById('saveQuickComplexBtn')?.addEventListener('click', function () {
            const btn = this;
            const name = (document.getElementById('quick_complex_name')?.value || '').trim();
            const fb = document.getElementById('quickComplexFeedback');
            if (!name) {
                fb.textContent = 'Escribe el nombre del complejo o conjunto.';
                fb.className = 'prop-modal-feedback is-error';
                return;
            }
            btn.disabled = true;
            fb.textContent = 'Guardando...';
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
                    neighborhood_code: jQuery('#neighborhood_code').val()
                },
                success: function (resp) {
                    btn.disabled = false;
                    if (resp && resp.success && resp.complex) {
                        const cmp = resp.complex;
                        const $sel = jQuery('#complex_code');
                        if ($sel.find('option[value="' + cmp.complex_code + '"]').length === 0) {
                            $sel.append(new Option(cmp.complex_name, cmp.complex_code, true, true));
                        }
                        $sel.val(cmp.complex_code).trigger('change');
                        closeModal('quickComplexModal');
                        updateLivePreviews();
                    }
                },
                error: function (xhr) {
                    btn.disabled = false;
                    const msg = xhr.responseJSON?.message || 'No se pudo crear el complejo.';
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

    // ==================== 7. FOTO PRINCIPAL Y GALERÍA SORTABLE ====================
    let galleryItems = [];

    function initMediaManager() {
        // Foto Principal vista previa
        const mainInput = document.getElementById('main_photo');
        const mainImg = document.getElementById('mainPhotoPreviewImg');
        const mainEmpty = document.getElementById('mainPhotoEmpty');
        const mainName = document.getElementById('mainPhotoFileName');

        mainInput?.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            if (mainName) mainName.textContent = 'Seleccionada: ' + file.name;
            const reader = new FileReader();
            reader.onload = function (ev) {
                if (mainImg) {
                    mainImg.src = ev.target.result;
                    mainImg.style.display = 'block';
                }
                if (mainEmpty) mainEmpty.style.display = 'none';
            };
            reader.readAsDataURL(file);
        });

        // Galería múltiple con Drag & Drop + Rotación + Zoom
        const photosInput = document.getElementById('photos');
        const preview = document.getElementById('preview');
        const countBadge = document.getElementById('galleryCountBadge');
        const clearAllBtn = document.getElementById('clearAllGalleryBtn');
        const form = document.getElementById('formProperty');

        if (!photosInput || !preview || !form) return;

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
                } else {
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        item.previewUrl = ev.target.result;
                        img.src = ev.target.result;
                    };
                    reader.readAsDataURL(item.file);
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
                if (!file.type || !file.type.startsWith('image/')) return;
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

        // Envío unificado (sincroniza CKEditor, limpia montos, valida, adjunta fotos + orden/rotación)
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            // 1. Sincronizar editores CKEditor
            if (window.CKEDITOR && CKEDITOR.instances) {
                Object.keys(CKEDITOR.instances).forEach(function (key) {
                    try { CKEDITOR.instances[key].updateElement(); } catch (err) {}
                });
            }

            // 2. Validar campos obligatorios antes de mostrar el loader
            if (!form.checkValidity()) {
                form.reportValidity();
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            // 3. Limpiar formato visual de montos (dejar solo dígitos)
            document.querySelectorAll('.prop-money').forEach(function (el) {
                el.value = String(el.value || '').replace(/[^\d]/g, '');
            });

            // 4. Armar DataTransfer y JSON de orden + rotaciones
            const dt = new DataTransfer();
            const order = [];
            galleryItems.forEach(function (item) {
                order.push({
                    type: item.type,
                    id: item.id || null,
                    filename: item.filename || null,
                    rotation: item.rotation || 0
                });
                if (item.type === 'new' && item.file) {
                    dt.items.add(item.file);
                }
            });

            photosInput.files = dt.files;

            const orderInput = document.getElementById('order');
            if (orderInput) {
                orderInput.value = JSON.stringify(order);
            }

            // 5. Mostrar pantalla de carga y enviar
            const loadingOverlay = document.getElementById('super-loading-overlay');
            if (loadingOverlay) loadingOverlay.style.display = 'flex';

            const submitBtn = document.getElementById('btnSubmitProperty');
            if (submitBtn) submitBtn.disabled = true;

            setTimeout(function () {
                HTMLFormElement.prototype.submit.call(form);
            }, 80);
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
                bIcon.textContent = 'sync_alt';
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
