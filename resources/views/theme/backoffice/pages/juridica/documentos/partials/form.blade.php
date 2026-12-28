@php
    $isEdit = isset($template) && $template->exists;
    $currentBody = old('body_html', $template->body_html ?? '');
@endphp

<style>
    .jur-form-section { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px; margin-bottom: 18px; }
    .jur-sec-title { font-size: 15px; font-weight: 800; color: #0f291e; margin: 0 0 14px; display: flex; align-items: center; gap: 8px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; }
    .jur-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .jur-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
    .jur-grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    @media (max-width: 991px) { .jur-grid-3, .jur-grid-4 { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .jur-grid-2, .jur-grid-3, .jur-grid-4 { grid-template-columns: 1fr; } }

    .jur-field label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; }
    .jur-field input[type="text"], .jur-field input[type="number"], .jur-field select, .jur-field textarea {
        width: 100% !important; box-sizing: border-box !important; border: 1px solid #cbd5e1 !important; border-radius: 10px !important;
        padding: 9px 12px !important; height: auto !important; margin: 0 !important; font-size: 13.5px !important; color: #0f172a !important; background: #fff !important;
    }
    .jur-field input:focus, .jur-field select:focus, .jur-field textarea:focus { border-color: #16a34a !important; box-shadow: 0 0 0 3px rgba(22,163,74,.14) !important; outline: none; }

    .jur-studio { display: grid; grid-template-columns: minmax(0, 1fr) 330px; gap: 16px; align-items: start; }
    @media (max-width: 1100px) { .jur-studio { grid-template-columns: 1fr; } }

    .jur-toolbar { display: flex; flex-wrap: wrap; gap: 6px; padding: 10px 12px; background: #f8fafc; border: 1px solid #cbd5e1; border-bottom: none; border-radius: 12px 12px 0 0; align-items: center; }
    .jur-tb-btn { border: 1px solid #cbd5e1; background: #fff; color: #0f172a; border-radius: 7px; padding: 5px 9px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; }
    .jur-tb-btn:hover { background: #f0fdf4; border-color: #16a34a; color: #166534; }
    .jur-tb-btn.active { background: #14532d; border-color: #14532d; color: #fff; }

    .jur-editor-visual {
        min-height: 440px; max-height: 680px; overflow-y: auto; padding: 24px 28px; background: #fff;
        border: 1px solid #cbd5e1; border-radius: 0 0 12px 12px; font-family: Georgia, "Times New Roman", serif;
        font-size: 14.5px; line-height: 1.65; color: #111827; outline: none;
    }
    .jur-editor-visual h2, .jur-editor-visual h3 { font-family: Arial, sans-serif; color: #0f291e; }
    .jur-editor-code {
        width: 100%; min-height: 440px; font-family: Consolas, monospace !important; font-size: 12.5px !important;
        padding: 14px !important; border: 1px solid #cbd5e1 !important; border-radius: 0 0 12px 12px !important;
        background: #0f172a !important; color: #e2e8f0 !important; display: none; box-sizing: border-box;
    }

    .jur-vars-panel { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; padding: 14px; max-height: 730px; overflow-y: auto; }
    .jur-var-group { margin-bottom: 10px; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; overflow: hidden; }
    .jur-var-group-hdr { padding: 8px 11px; font-size: 12px; font-weight: 800; color: #0f291e; background: #f0fdf4; cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
    .jur-var-group-body { padding: 8px; display: flex; flex-wrap: wrap; gap: 5px; }
    .jur-var-pill { border: 1px solid #bbf7d0; background: #f0fdf4; color: #166534; font-family: monospace; font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 7px; cursor: pointer; text-align: left; transition: all .12s; }
    .jur-var-pill:hover { background: #166534; color: #fff; border-color: #166534; }

    .jur-detected-box { margin-top: 12px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 10px 12px; }
    .jur-det-tag { display: inline-block; background: #fff; border: 1px solid #93c5fd; color: #1e40af; font-family: monospace; font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 6px; margin: 2px; }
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

<div class="jur-form-section">
    <h6 class="jur-sec-title"><i class="material-icons green-text text-darken-3">info</i> 1. Clasificación en el Índice Jurídico</h6>

    <div class="jur-grid-3" style="margin-bottom:14px;">
        <div class="jur-field" style="grid-column: span 2;">
            <label for="jur_title">Título del Documento / Modelo Jurídico *</label>
            <input type="text" id="jur_title" name="title" value="{{ old('title', $template->title) }}" required placeholder="Ej: Promesa de compraventa de bien inmueble">
        </div>
        <div class="jur-field">
            <label for="jur_code">Código de Biblioteca</label>
            <input type="text" id="jur_code" name="code" value="{{ old('code', $template->code) }}" placeholder="Automático (JUR-XXXX)">
        </div>
    </div>

    <div class="jur-grid-3" style="margin-bottom:14px;">
        <div class="jur-field">
            <label for="jur_part_number">Parte del Índice General *</label>
            <select id="jur_part_number" name="part_number" class="browser-default" required>
                @foreach($parts as $pNum => $pName)
                    <option value="{{ $pNum }}" {{ (int) old('part_number', $template->part_number ?: 1) === $pNum ? 'selected' : '' }}>{{ $pName }}</option>
                @endforeach
            </select>
        </div>
        <div class="jur-field">
            <label for="jur_title_section">Título / Capítulo del Índice</label>
            <input type="text" id="jur_title_section" name="title_section" value="{{ old('title_section', $template->title_section) }}" placeholder="Ej: Título I · Contratos Civiles">
        </div>
        <div class="jur-field">
            <label for="jur_sub_section">Subsección</label>
            <input type="text" id="jur_sub_section" name="sub_section" value="{{ old('sub_section', $template->sub_section) }}" placeholder="Ej: De la compraventa">
        </div>
    </div>

    <div class="jur-grid-4" style="margin-bottom:14px;">
        <div class="jur-field">
            <label for="jur_item_number">Numeral</label>
            <input type="text" id="jur_item_number" name="item_number" value="{{ old('item_number', $template->item_number) }}" placeholder="Ej: 1.1">
        </div>
        <div class="jur-field">
            <label for="jur_source_page">Página PDF Referencia</label>
            <input type="number" id="jur_source_page" name="source_page" value="{{ old('source_page', $template->source_page) }}" min="1" placeholder="Ej: 19">
        </div>
        <div class="jur-field">
            <label for="jur_area_tag">Área Jurídica</label>
            <input type="text" id="jur_area_tag" name="area_tag" value="{{ old('area_tag', $template->area_tag) }}" placeholder="Civil, Comercial, Notarial...">
        </div>
        <div class="jur-field">
            <label for="jur_contracting_category">Pilar de Contratación</label>
            <select id="jur_contracting_category" name="contracting_category" class="browser-default">
                <option value="">General (Todos / Libre)</option>
                @foreach($contractTypes as $tKey => $meta)
                    <option value="{{ $tKey }}" {{ old('contracting_category', $template->contracting_category) === $tKey ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="jur-grid-3">
        <div class="jur-field">
            <label for="jur_status">Estado de Parametrización *</label>
            <select id="jur_status" name="status" class="browser-default" required>
                @foreach($statusMeta as $stKey => $st)
                    <option value="{{ $stKey }}" {{ old('status', $template->status ?: 'pendiente_modelo') === $stKey ? 'selected' : '' }}>{{ $st['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="jur-field">
            <label for="jur_legal_basis">Fundamento Legal / Normativa Colombiana</label>
            <input type="text" id="jur_legal_basis" name="legal_basis" value="{{ old('legal_basis', $template->legal_basis) }}" placeholder="Ej: Ley 820 de 2003 · Código Civil Art. 1611">
        </div>
        <div class="jur-field" style="display:flex;align-items:center;gap:16px;padding-top:22px;">
            <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;margin:0;">
                <input type="checkbox" name="is_real_estate_core" value="1" {{ old('is_real_estate_core', $template->is_real_estate_core) ? 'checked' : '' }} style="position:static;opacity:1;pointer-events:auto;width:18px;height:18px;">
                <span style="font-size:13px;font-weight:800;color:#92400e;">★ Destacar en Inmobiliarios / Notariales</span>
            </label>
        </div>
    </div>
</div>

<div class="jur-form-section">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">
        <h6 style="margin:0;font-size:15px;font-weight:800;color:#0f291e;display:flex;align-items:center;gap:8px;">
            <i class="material-icons green-text text-darken-3">tune</i> 2. Estudio de Redacción Dinámica y Parametrización
        </h6>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" id="btnInsertStarterBoilerplate" class="jur-tb-btn" style="background:#fef3c7;border-color:#fcd34d;color:#92400e;">
                <i class="material-icons" style="font-size:15px;">build</i> Insertar Estructura Jurídica Base
            </button>
            <button type="button" id="btnInsertCustomVar" class="jur-tb-btn" style="background:#eff6ff;border-color:#93c5fd;color:#1d4ed8;">
                <i class="material-icons" style="font-size:15px;">code</i> + Nueva Variable Permanente
            </button>
            <a href="{{ route('backoffice.sistemas.variables') }}" target="_blank" class="jur-tb-btn" style="background:#14532d;border-color:#14532d;color:#ffffff !important;text-decoration:none;">
                <i class="material-icons" style="font-size:15px;">tune</i> Administrar Todas las Variables
            </a>
        </div>
    </div>

    <div class="jur-studio">
        <div>
            <div class="jur-toolbar">
                <button type="button" class="jur-tb-btn" data-cmd="bold" title="Negrita"><b>B</b></button>
                <button type="button" class="jur-tb-btn" data-cmd="italic" title="Cursiva"><i>I</i></button>
                <button type="button" class="jur-tb-btn" data-cmd="underline" title="Subrayado"><u>U</u></button>
                <button type="button" class="jur-tb-btn" data-block="H2" title="Título principal">H2</button>
                <button type="button" class="jur-tb-btn" data-block="H3" title="Subtítulo">H3</button>
                <button type="button" class="jur-tb-btn" data-block="P" title="Párrafo normal">P</button>
                <button type="button" class="jur-tb-btn" data-cmd="justifyCenter" title="Centrar"><i class="material-icons" style="font-size:15px;">format_align_center</i></button>
                <button type="button" class="jur-tb-btn" data-cmd="justifyFull" title="Justificar"><i class="material-icons" style="font-size:15px;">format_align_justify</i></button>
                <button type="button" class="jur-tb-btn" data-cmd="insertOrderedList" title="Lista numerada"><i class="material-icons" style="font-size:15px;">format_list_numbered</i></button>
                <button type="button" class="jur-tb-btn" data-cmd="insertUnorderedList" title="Viñetas"><i class="material-icons" style="font-size:15px;">format_list_bulleted</i></button>
                <button type="button" class="jur-tb-btn" id="btnAddClause" title="Insertar nueva cláusula"><i class="material-icons" style="font-size:15px;">playlist_add</i> Cláusula</button>
                <span style="flex:1;"></span>
                <button type="button" class="jur-tb-btn active" id="btnModeVisual">Visual</button>
                <button type="button" class="jur-tb-btn" id="btnModeHtml">&lt;/&gt; HTML</button>
            </div>

            <div id="jurVisualEditor" class="jur-editor-visual" contenteditable="true">{!! $currentBody !!}</div>
            <textarea id="jurHtmlTextarea" name="body_html" class="jur-editor-code">{{ $currentBody }}</textarea>

            <div class="jur-detected-box">
                <div style="font-size:12px;font-weight:800;color:#1e3a8a;margin-bottom:6px;display:flex;align-items:center;justify-content:space-between;">
                    <span><i class="material-icons tiny" style="vertical-align:middle;">track_changes</i> Variables detectadas automáticamente en este modelo:</span>
                    <span id="jurDetectedCount" style="background:#1d4ed8;color:#fff;padding:1px 8px;border-radius:999px;font-size:11px;">0</span>
                </div>
                <div id="jurDetectedList" style="font-size:12px;color:#475569;">Escribe o inserta variables del panel derecho con doble llave, ej: <code>@{{parte1.nombre}}</code>.</div>
            </div>
        </div>

        <div class="jur-vars-panel">
            <div style="font-size:13px;font-weight:800;color:#0f291e;margin-bottom:4px;display:flex;align-items:center;gap:6px;">
                <i class="material-icons green-text text-darken-3" style="font-size:18px;">code</i> Variables Clic-e-Insertar
            </div>
            <div style="font-size:11.5px;color:#64748b;margin-bottom:10px;">Haz clic en cualquier variable para insertarla en la posición del cursor.</div>

            <input type="text" id="jurVarSearch" placeholder="Filtrar variables (ej: matricula, valor)..." style="width:100%;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:8px;padding:7px 10px;font-size:12px;margin-bottom:10px;background:#fff;">

            @foreach($variableGroups as $groupName => $items)
                <div class="jur-var-group">
                    <div class="jur-var-group-hdr" onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display === 'none' ? 'flex' : 'none';">
                        <span>{{ $groupName }}</span>
                        <span style="font-size:10.5px;color:#166534;">{{ count($items) }}</span>
                    </div>
                    <div class="jur-var-group-body">
                        @foreach($items as $var)
                            <button type="button" class="jur-var-pill" data-var="{{ $var['key'] }}" title="{{ $var['label'] }}">
                                &#123;&#123;{{ $var['key'] }}&#125;&#125;
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="jur-form-section">
    <h6 class="jur-sec-title"><i class="material-icons green-text text-darken-3">note</i> 3. Notas Jurídicas y Control</h6>
    <div class="jur-grid-2">
        <div class="jur-field">
            <label for="jur_notes">Notas internas / Instrucciones de diligenciamiento</label>
            <textarea id="jur_notes" name="notes" rows="3" placeholder="Indicaciones para el abogado, anexos requeridos (certificado de tradición, paz y salvo predial, cédulas)...">{{ old('notes', $template->notes) }}</textarea>
        </div>
        <div class="jur-field">
            <label for="jur_active">Disponibilidad en Catálogo</label>
            <select id="jur_active" name="active" class="browser-default">
                <option value="Si" {{ old('active', $template->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activo (visible en selectores de Contrataciones)</option>
                <option value="No" {{ old('active', $template->active) === 'No' ? 'selected' : '' }}>Inactivo (oculto temporalmente)</option>
            </select>
        </div>
    </div>
</div>

<div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:10px;">
    <a href="{{ route('backoffice.juridica.documentos.index') }}" class="btn-flat waves-effect" style="border:1px solid #cbd5e1;border-radius:10px;text-transform:none;font-weight:700;color:#334155;">Cancelar</a>
    <button type="submit" class="btn waves-effect waves-light green darken-3 white-text" style="border-radius:10px;text-transform:none;font-weight:800;padding:0 24px;">
        <i class="material-icons left">save</i>{{ $submitLabel ?? 'Guardar Modelo Dinámico' }}
    </button>
</div>

<script>
(function () {
    var visual = document.getElementById('jurVisualEditor');
    var codeArea = document.getElementById('jurHtmlTextarea');
    var mode = 'visual';
    var savedRange = null;

    function syncToTextarea() {
        if (mode === 'visual') {
            codeArea.value = visual.innerHTML;
        } else {
            visual.innerHTML = codeArea.value;
        }
        refreshDetectedVariables();
    }

    function refreshDetectedVariables() {
        var html = mode === 'visual' ? visual.innerHTML : codeArea.value;
        var re = /\{\{\s*([a-zA-Z0-9_.\-]+)\s*\}\}/g;
        var found = [];
        var m;
        while ((m = re.exec(html)) !== null) {
            if (found.indexOf(m[1]) === -1) found.push(m[1]);
        }
        document.getElementById('jurDetectedCount').textContent = found.length;
        var container = document.getElementById('jurDetectedList');
        if (found.length === 0) {
            container.innerHTML = 'Aún no hay variables detectadas. Haz clic en las etiquetas del panel derecho para insertar variables dinámicas.';
        } else {
            container.innerHTML = found.map(function (k) {
                return '<span class="jur-det-tag">&#123;&#123;' + k + '&#125;&#125;</span>';
            }).join(' ');
        }
    }

    function saveSelection() {
        var sel = window.getSelection();
        if (sel && sel.rangeCount > 0 && visual.contains(sel.anchorNode)) {
            savedRange = sel.getRangeAt(0).cloneRange();
        }
    }

    function insertTextAtCursor(text) {
        if (mode === 'html') {
            var start = codeArea.selectionStart || 0;
            var end = codeArea.selectionEnd || 0;
            codeArea.value = codeArea.value.substring(0, start) + text + codeArea.value.substring(end);
            codeArea.selectionStart = codeArea.selectionEnd = start + text.length;
            codeArea.focus();
            syncToTextarea();
            return;
        }
        visual.focus();
        var sel = window.getSelection();
        if (savedRange) {
            sel.removeAllRanges();
            sel.addRange(savedRange);
        }
        if (document.queryCommandSupported && document.queryCommandSupported('insertText')) {
            document.execCommand('insertText', false, text);
        } else {
            visual.innerHTML += text;
        }
        saveSelection();
        syncToTextarea();
    }

    visual.addEventListener('keyup', function () { saveSelection(); syncToTextarea(); });
    visual.addEventListener('mouseup', saveSelection);
    visual.addEventListener('input', syncToTextarea);
    codeArea.addEventListener('input', syncToTextarea);

    document.querySelectorAll('.jur-tb-btn[data-cmd]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (mode !== 'visual') return;
            visual.focus();
            document.execCommand(btn.getAttribute('data-cmd'), false, null);
            syncToTextarea();
        });
    });

    document.querySelectorAll('.jur-tb-btn[data-block]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (mode !== 'visual') return;
            visual.focus();
            document.execCommand('formatBlock', false, btn.getAttribute('data-block'));
            syncToTextarea();
        });
    });

    document.getElementById('btnAddClause').addEventListener('click', function () {
        var clauseHtml = '<p><strong>CLÁUSULA. TÍTULO DE LA CLÁUSULA:</strong> Redacta aquí las obligaciones y condiciones...</p>';
        if (mode === 'html') {
            codeArea.value += '\n' + clauseHtml;
        } else {
            visual.innerHTML += clauseHtml;
        }
        syncToTextarea();
    });

    document.getElementById('btnModeVisual').addEventListener('click', function () {
        if (mode === 'visual') return;
        visual.innerHTML = codeArea.value;
        codeArea.style.display = 'none';
        visual.style.display = 'block';
        mode = 'visual';
        this.classList.add('active');
        document.getElementById('btnModeHtml').classList.remove('active');
        refreshDetectedVariables();
    });

    document.getElementById('btnModeHtml').addEventListener('click', function () {
        if (mode === 'html') return;
        codeArea.value = visual.innerHTML;
        visual.style.display = 'none';
        codeArea.style.display = 'block';
        mode = 'html';
        this.classList.add('active');
        document.getElementById('btnModeVisual').classList.remove('active');
        refreshDetectedVariables();
    });

    document.querySelectorAll('.jur-var-pill').forEach(function (pill) {
        pill.addEventListener('click', function () {
            var token = '\u007B\u007B' + pill.getAttribute('data-var') + '\u007D\u007D';
            insertTextAtCursor(token);
        });
    });

    document.getElementById('jurVarSearch').addEventListener('input', function () {
        var q = this.value.toLowerCase().trim();
        document.querySelectorAll('.jur-var-pill').forEach(function (p) {
            var txt = (p.getAttribute('data-var') + ' ' + p.getAttribute('title')).toLowerCase();
            p.style.display = (!q || txt.indexOf(q) !== -1) ? '' : 'none';
        });
    });

    document.getElementById('btnInsertCustomVar').addEventListener('click', function () {
        var name = prompt('Clave de la variable personalizada (sin espacios, ej: clausula.penal o testigo.nombre):');
        if (!name) return;
        var clean = name.trim().toLowerCase().replace(/[^a-z0-9_.\-]/g, '_').replace(/^[._-]+|[._-]+$/g, '');
        if (!clean) return;
        var label = prompt('Nombre descriptivo para guardarla en el Centro de Variables (todos los módulos):', clean.replace(/[._-]/g, ' ')) || clean;
        var token = '\u007B\u007B' + clean + '\u007D\u007D';
        insertTextAtCursor(token);

        var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        var fd = new FormData();
        fd.append('_token', csrf);
        fd.append('var_key', clean);
        fd.append('label', label);
        fd.append('module_key', 'personalizada');
        fd.append('value_type', 'text');
        fd.append('applicable_modules[]', 'todos');
        fetch('{{ route("backoffice.sistemas.variables.store") }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        }).catch(function () {});
    });

    document.getElementById('btnInsertStarterBoilerplate').addEventListener('click', function () {
        var title = (document.getElementById('jur_title').value || 'DOCUMENTO JURÍDICO').toUpperCase();
        var tpl = '<h2 style="text-align:center;">' + title + '</h2>'
            + '<p style="text-align:center;"><strong>Radicado: @{{contrato.codigo}}</strong></p>'
            + '<p>Entre los suscritos a saber: <strong>@{{parte1.nombre}}</strong>, mayor de edad, identificado(a) con @{{parte1.tipo_documento}} No. <strong>@{{parte1.documento}}</strong> expedida en @{{parte1.expedicion}}, domiciliado(a) en @{{parte1.direccion}}, correo @{{parte1.email}} y celular @{{parte1.telefono}}; y por otra parte <strong>@{{parte2.nombre}}</strong>, identificado(a) con @{{parte2.tipo_documento}} No. <strong>@{{parte2.documento}}</strong>, domiciliado(a) en @{{parte2.direccion}}, correo @{{parte2.email}} y celular @{{parte2.telefono}}; con el acompañamiento de <strong>@{{agencia.nombre}}</strong> (NIT @{{agencia.nit}}), hemos acordado celebrar el presente documento regido por las siguientes cláusulas:</p>'
            + '<p><strong>PRIMERA. OBJETO:</strong> Respecto del bien inmueble ubicado en <strong>@{{inmueble.direccion}}</strong>, barrio @{{inmueble.barrio}}, @{{inmueble.ciudad}} (@{{inmueble.departamento}}), identificado con Matrícula Inmobiliaria No. <strong>@{{inmueble.matricula}}</strong>...</p>'
            + '<p><strong>SEGUNDA. VALOR Y FORMA DE PAGO:</strong> La suma acordada es de <strong>@{{contrato.valor_letras}}</strong> (<strong>@{{contrato.valor}}</strong>), pagadera mediante @{{contrato.forma_pago}}.</p>'
            + '<p><strong>TERCERA. VIGENCIA Y OBLIGACIONES:</strong> Desde el @{{contrato.fecha_inicio}} hasta el @{{contrato.fecha_fin}}.</p>'
            + '<p>En constancia se firma en la ciudad de @{{agencia.ciudad}}, @{{fecha.hoy_letras}}.</p>';

        if (visual.innerHTML.trim() !== '' && !confirm('El editor ya tiene texto. ¿Deseas agregar esta estructura al final?')) {
            return;
        }
        visual.innerHTML = (visual.innerHTML.trim() ? visual.innerHTML + '<hr>' : '') + tpl;
        codeArea.value = visual.innerHTML;
        var st = document.getElementById('jur_status');
        if (st && st.value === 'pendiente_modelo') st.value = 'parametrizado';
        refreshDetectedVariables();
    });

    var form = visual.closest('form');
    if (form) {
        form.addEventListener('submit', function () {
            syncToTextarea();
        });
    }

    refreshDetectedVariables();
})();
</script>
