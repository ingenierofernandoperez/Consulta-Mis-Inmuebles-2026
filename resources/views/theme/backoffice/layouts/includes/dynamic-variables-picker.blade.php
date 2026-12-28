@if(auth()->check() && (auth()->user()->has_role(config('app.administrador_role')) || auth()->user()->has_role(config('app.secretario_role'))))
<style>
    #cmiDynVarFab {
        position: fixed; right: 18px; bottom: 20px; z-index: 1200;
        display: none; align-items: center; gap: 6px;
        background: linear-gradient(135deg, #14532d, #15803d); color: #ffffff !important;
        border: 1px solid rgba(255,255,255,.28); border-radius: 999px;
        padding: 9px 15px; font-size: 12.5px; font-weight: 800; cursor: pointer;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.25); transition: transform .15s;
    }
    #cmiDynVarFab:hover { transform: translateY(-2px); }
    #cmiDynVarDrawer {
        position: fixed; top: 0; right: -420px; width: 390px; max-width: 94vw; height: 100vh;
        background: #ffffff; z-index: 9995; box-shadow: -8px 0 32px rgba(15,23,42,.22);
        transition: right .22s ease; display: flex; flex-direction: column;
    }
    #cmiDynVarDrawer.is-open { right: 0; }
    .cmi-dvd-head {
        background: linear-gradient(135deg, #0f172a, #14532d); color: #fff;
        padding: 14px 16px; display: flex; justify-content: space-between; align-items: center;
    }
    .cmi-dvd-body { flex: 1; overflow-y: auto; padding: 12px 14px; background: #f8fafc; }
    .cmi-dvd-grp { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 9px; overflow: hidden; }
    .cmi-dvd-grp-h {
        background: #f0fdf4; color: #14532d; padding: 7px 10px; font-size: 12px; font-weight: 800;
        display: flex; justify-content: space-between; align-items: center; cursor: pointer;
    }
    .cmi-dvd-grp-b { padding: 7px; display: flex; flex-wrap: wrap; gap: 5px; }
    .cmi-dvd-pill {
        border: 1px solid #86efac; background: #f0fdf4; color: #14532d;
        font-family: Consolas, monospace; font-size: 11px; font-weight: 800;
        padding: 4px 8px; border-radius: 7px; cursor: pointer;
    }
    .cmi-dvd-pill:hover { background: #15803d; color: #ffffff; border-color: #15803d; }
    .cmi-dvd-quick-add {
        background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px; margin-bottom: 10px;
    }
    .cmi-dvd-quick-add input, .cmi-dvd-quick-add select {
        width: 100% !important; box-sizing: border-box !important; border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important; padding: 6px 9px !important; height: auto !important;
        margin: 0 0 7px 0 !important; font-size: 12px !important; background: #fff !important; color: #0f172a !important;
    }
</style>

<button type="button" id="cmiDynVarFab" title="Insertar variables dinámicas de cualquier módulo en el campo o editor activo">
    <i class="material-icons" style="font-size:17px;">code</i>
    <span>&#123;&#123; &#125;&#125; Variables</span>
</button>

<div id="cmiDynVarDrawer" aria-hidden="true">
    <div class="cmi-dvd-head">
        <div>
            <div style="font-size:13.5px;font-weight:800;display:flex;align-items:center;gap:6px;">
                <i class="material-icons" style="font-size:18px;color:#86efac;">code</i>
                <span>Variables Dinámicas Multi-Módulo</span>
            </div>
            <div style="font-size:11px;color:#bbf7d0;">Clic para insertar en el editor o campo activo</div>
        </div>
        <button type="button" id="cmiDynVarClose" style="background:rgba(255,255,255,.18);border:none;color:#fff;border-radius:8px;padding:4px 9px;cursor:pointer;font-weight:800;">✕</button>
    </div>

    <div style="padding:10px 14px;background:#fff;border-bottom:1px solid #e2e8f0;display:flex;flex-direction:column;gap:8px;">
        <input type="text" id="cmiDynVarSearch" class="browser-default" placeholder="Buscar variable (ej: inmueble, smmlv, rrhh, agencia, recibo)..."
            style="width:100%;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:9px;padding:7px 10px;font-size:12.5px;margin:0;">
        <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <button type="button" id="cmiDynVarToggleQuickAdd" style="flex:1;background:#eff6ff;color:#1d4ed8;border:1px solid #93c5fd;border-radius:8px;padding:6px 8px;font-size:11.5px;font-weight:800;cursor:pointer;">
                + Crear Nueva Variable
            </button>
            <a href="{{ route('backoffice.sistemas.variables') }}" style="flex:1;text-align:center;background:#14532d;color:#ffffff !important;border-radius:8px;padding:6px 8px;font-size:11.5px;font-weight:800;text-decoration:none;">
                Centro de Variables
            </a>
        </div>
    </div>

    <div class="cmi-dvd-body">
        <div id="cmiDynVarQuickAddBox" class="cmi-dvd-quick-add" style="display:none;">
            <div style="font-size:12px;font-weight:800;color:#0f172a;margin-bottom:6px;">Alimentar nueva variable permanente</div>
            <input type="text" id="cmiQuickVarKey" class="browser-default" placeholder="Clave (ej: custom.clausula_mascota)">
            <input type="text" id="cmiQuickVarLabel" class="browser-default" placeholder="Nombre (ej: Cláusula de Mascotas)">
            <select id="cmiQuickVarMod" class="browser-default">
                <option value="personalizada">Variables Personalizadas</option>
                <option value="inmueble">Inmuebles / Propiedades</option>
                <option value="juridica">Jurídica y Contratos</option>
                <option value="rrhh">Nómina y RRHH 2026</option>
                <option value="contabilidad">Contabilidad PUC y Tesorería</option>
                <option value="inventario">Inventarios y Actas</option>
                <option value="servicio">Servicios y Enseres</option>
                <option value="crm">CRM, Noticias y Portal</option>
                <option value="agencia">Agencias / Inmobiliaria</option>
            </select>
            <input type="text" id="cmiQuickVarDefault" class="browser-default" placeholder="Valor por defecto (opcional)">
            <button type="button" id="cmiQuickVarSaveBtn" style="width:100%;background:#15803d;color:#fff;border:none;border-radius:8px;padding:7px;font-size:12px;font-weight:800;cursor:pointer;">
                Guardar e Insertar
            </button>
            <div id="cmiQuickVarMsg" style="font-size:11px;margin-top:5px;"></div>
        </div>

        <div id="cmiDynVarGroupsWrap">
            <div style="text-align:center;color:#64748b;font-size:12px;padding:24px;">Cargando catálogo de variables...</div>
        </div>
    </div>
</div>

<script>
(function () {
    // Mostrar solo en páginas con formularios/editores de texto (evita ruido en tablas y en el propio Centro de Variables)
    var path = window.location.pathname || '';
    if (path.indexOf('/sistemas/variables') !== -1) return;

    var hasEditor = document.querySelector('textarea.ckeditor, textarea[name="description"], textarea[name="body"], textarea[name="body_html"], textarea[name="message"], textarea[name="content"], textarea[name="requirements"], textarea[data-dynamic-vars]');
    if (!hasEditor) return;

    var fab = document.getElementById('cmiDynVarFab');
    var drawer = document.getElementById('cmiDynVarDrawer');
    var closeBtn = document.getElementById('cmiDynVarClose');
    var searchInp = document.getElementById('cmiDynVarSearch');
    var wrap = document.getElementById('cmiDynVarGroupsWrap');
    var quickToggle = document.getElementById('cmiDynVarToggleQuickAdd');
    var quickBox = document.getElementById('cmiDynVarQuickAddBox');
    var quickSave = document.getElementById('cmiQuickVarSaveBtn');
    if (!fab || !drawer) return;

    fab.style.display = 'inline-flex';

    var lastFocusedInput = hasEditor;
    var lastCkInstance = null;

    document.addEventListener('focusin', function (e) {
        var t = e.target;
        if (!t || drawer.contains(t)) return;
        if (t.tagName === 'TEXTAREA' || (t.tagName === 'INPUT' && (!t.type || t.type === 'text')) || t.isContentEditable) {
            lastFocusedInput = t;
            lastCkInstance = null;
        }
    });

    if (typeof CKEDITOR !== 'undefined') {
        CKEDITOR.on('instanceReady', function (ev) {
            ev.editor.on('focus', function () {
                lastCkInstance = ev.editor;
            });
        });
    }

    function insertToken(token) {
        // 1. Si hay un CKEditor activo o único en página
        if (typeof CKEDITOR !== 'undefined') {
            var ed = lastCkInstance;
            if (!ed && lastFocusedInput && lastFocusedInput.id && CKEDITOR.instances[lastFocusedInput.id]) {
                ed = CKEDITOR.instances[lastFocusedInput.id];
            }
            if (!ed) {
                var names = Object.keys(CKEDITOR.instances || {});
                if (names.length === 1) ed = CKEDITOR.instances[names[0]];
            }
            if (ed) {
                ed.insertText(token);
                ed.focus();
                return true;
            }
        }
        // 2. Editor visual de Jurídica o contenteditable
        var target = lastFocusedInput || hasEditor;
        if (target && target.isContentEditable) {
            target.focus();
            document.execCommand('insertText', false, token);
            return true;
        }
        // 3. Textarea / Input estándar
        if (target && (target.tagName === 'TEXTAREA' || target.tagName === 'INPUT')) {
            var s = target.selectionStart || target.value.length;
            var e = target.selectionEnd || target.value.length;
            target.value = target.value.substring(0, s) + token + target.value.substring(e);
            target.selectionStart = target.selectionEnd = s + token.length;
            target.focus();
            target.dispatchEvent(new Event('input', { bubbles: true }));
            return true;
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(token);
        }
        return false;
    }

    var catalogLoaded = false;

    function renderCatalog(groups) {
        var html = '';
        Object.keys(groups || {}).forEach(function (gName) {
            var items = groups[gName] || [];
            if (!items.length) return;
            html += '<div class="cmi-dvd-grp"><div class="cmi-dvd-grp-h" onclick="this.nextElementSibling.style.display=this.nextElementSibling.style.display===\'none\'?\'flex\':\'none\'">'
                + '<span>' + gName + '</span><span>' + items.length + '</span></div><div class="cmi-dvd-grp-b">';
            items.forEach(function (it) {
                var tok = '\u007B\u007B' + it.key + '\u007D\u007D';
                html += '<button type="button" class="cmi-dvd-pill" data-var="' + it.key + '" title="' + (it.label || it.key).replace(/"/g, '&quot;') + '">' + tok + '</button>';
            });
            html += '</div></div>';
        });
        wrap.innerHTML = html || '<div style="text-align:center;color:#64748b;font-size:12px;padding:18px;">Sin variables disponibles.</div>';

        wrap.querySelectorAll('.cmi-dvd-pill').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var tok = '\u007B\u007B' + this.getAttribute('data-var') + '\u007D\u007D';
                insertToken(tok);
                var prev = this.textContent;
                this.textContent = '✓ Insertada';
                var self = this;
                setTimeout(function () { self.textContent = prev; }, 800);
            });
        });
    }

    function loadCatalog(force) {
        if (catalogLoaded && !force) return;
        fetch('{{ route("backoffice.sistemas.variables.catalog_json") }}', {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data && data.ok) {
                catalogLoaded = true;
                renderCatalog(data.groups);
            }
        })
        .catch(function () {
            wrap.innerHTML = '<div style="color:#b91c1c;font-size:12px;padding:12px;">No se pudo cargar el catálogo.</div>';
        });
    }

    fab.addEventListener('click', function () {
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        loadCatalog(false);
    });
    closeBtn.addEventListener('click', function () {
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
    });

    if (searchInp) {
        searchInp.addEventListener('input', function () {
            var q = (this.value || '').toLowerCase().trim();
            wrap.querySelectorAll('.cmi-dvd-grp').forEach(function (grp) {
                var any = false;
                grp.querySelectorAll('.cmi-dvd-pill').forEach(function (p) {
                    var txt = (p.getAttribute('data-var') + ' ' + p.getAttribute('title')).toLowerCase();
                    var ok = !q || txt.indexOf(q) !== -1;
                    p.style.display = ok ? '' : 'none';
                    if (ok) any = true;
                });
                grp.style.display = (!q || any) ? '' : 'none';
            });
        });
    }

    if (quickToggle && quickBox) {
        quickToggle.addEventListener('click', function () {
            quickBox.style.display = quickBox.style.display === 'none' ? 'block' : 'none';
        });
    }

    if (quickSave) {
        quickSave.addEventListener('click', function () {
            var key = (document.getElementById('cmiQuickVarKey').value || '').trim();
            var label = (document.getElementById('cmiQuickVarLabel').value || '').trim();
            var mod = document.getElementById('cmiQuickVarMod').value || 'personalizada';
            var defVal = (document.getElementById('cmiQuickVarDefault').value || '').trim();
            var msgEl = document.getElementById('cmiQuickVarMsg');
            if (!key || !label) {
                msgEl.style.color = '#b91c1c';
                msgEl.textContent = 'Ingresa clave y nombre.';
                return;
            }
            var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
            var fd = new FormData();
            fd.append('_token', csrf);
            fd.append('var_key', key);
            fd.append('label', label);
            fd.append('module_key', mod);
            fd.append('value_type', 'text');
            fd.append('default_value', defVal);
            fd.append('applicable_modules[]', 'todos');

            fetch('{{ route("backoffice.sistemas.variables.store") }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.ok && data.variable) {
                    msgEl.style.color = '#15803d';
                    msgEl.textContent = 'Guardada ' + data.variable.token + ' e insertada.';
                    insertToken(data.variable.token);
                    document.getElementById('cmiQuickVarKey').value = '';
                    document.getElementById('cmiQuickVarLabel').value = '';
                    document.getElementById('cmiQuickVarDefault').value = '';
                    loadCatalog(true);
                } else {
                    msgEl.style.color = '#b91c1c';
                    msgEl.textContent = (data && data.message) ? data.message : 'No se pudo guardar.';
                }
            })
            .catch(function () {
                msgEl.style.color = '#b91c1c';
                msgEl.textContent = 'Error de red al guardar.';
            });
        });
    }
})();
</script>
@endif
