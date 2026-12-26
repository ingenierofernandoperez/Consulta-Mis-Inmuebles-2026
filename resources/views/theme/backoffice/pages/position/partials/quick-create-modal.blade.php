<style>
    .cmi-qpos-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.56);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .cmi-qpos-backdrop.is-open { display: flex; }
    .cmi-qpos-dialog {
        width: 100%;
        max-width: 470px;
        background: #ffffff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.3);
    }
    .cmi-qpos-head {
        background: linear-gradient(135deg, #14532d 0%, #1b5e20 100%);
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .cmi-qpos-head h6 { margin: 0; font-size: 14.5px; font-weight: 800; color: #ffffff !important; }
    .cmi-qpos-body { padding: 16px 18px; }
    .cmi-qpos-foot {
        padding: 12px 18px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
</style>

<div id="cmiQuickPosBackdrop" class="cmi-qpos-backdrop" role="dialog" aria-modal="true" aria-labelledby="cmiQuickPosTitle">
    <div class="cmi-qpos-dialog">
        <div class="cmi-qpos-head">
            <h6 id="cmiQuickPosTitle">+ Crear Nuevo Cargo sin Salir</h6>
            <button type="button" onclick="cmiCloseQuickPosModal()" style="background:none;border:none;color:#ffffff;font-size:18px;cursor:pointer;font-weight:700;">✕</button>
        </div>
        <div class="cmi-qpos-body">
            <div id="cmiQuickPosErr" style="display:none;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;border-radius:8px;padding:8px 11px;font-size:12px;margin-bottom:10px;"></div>
            <div class="cmi-field" style="margin-bottom:10px;">
                <label class="cmi-lbl" for="qpos_name">Nombre del Cargo <span class="req">*</span></label>
                <input id="qpos_name" type="text" class="cmi-input browser-default" placeholder="Ej. Agente Inmobiliario Superior (Senior)" maxlength="255">
            </div>
            <div class="cmi-field" style="margin-bottom:10px;">
                <label class="cmi-lbl" for="qpos_area">Área Organizacional</label>
                <select id="qpos_area" class="cmi-select browser-default">
                    @foreach(\App\Models\Position::areaOptions() as $ak => $albl)
                        <option value="{{ $ak }}">{{ $albl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-field">
                <label class="cmi-lbl" for="qpos_desc">Descripción breve (opcional)</label>
                <textarea id="qpos_desc" class="cmi-textarea browser-default" rows="3" placeholder="Funciones o responsabilidades del cargo..."></textarea>
            </div>
        </div>
        <div class="cmi-qpos-foot">
            <button type="button" class="btn btn-small grey lighten-3 black-text" style="border-radius:8px;" onclick="cmiCloseQuickPosModal()">Cancelar</button>
            <button type="button" id="cmiQuickPosSaveBtn" class="btn btn-small green darken-3 white-text" style="border-radius:8px;" onclick="cmiSaveQuickPosition()">Guardar Cargo</button>
        </div>
    </div>
</div>

<script>
(function () {
    if (window.__cmiQuickPosInit) return;
    window.__cmiQuickPosInit = true;

    var QUICK_URL = @json(route('backoffice.position.quick_store'));
    var CSRF = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : @json(csrf_token());

    window.cmiOpenQuickPosModal = function () {
        var el = document.getElementById('cmiQuickPosBackdrop');
        var err = document.getElementById('cmiQuickPosErr');
        if (err) { err.style.display = 'none'; err.textContent = ''; }
        var nm = document.getElementById('qpos_name');
        var ds = document.getElementById('qpos_desc');
        if (nm) nm.value = '';
        if (ds) ds.value = '';
        if (el) el.classList.add('is-open');
        if (nm) setTimeout(function () { nm.focus(); }, 60);
    };

    window.cmiCloseQuickPosModal = function () {
        var el = document.getElementById('cmiQuickPosBackdrop');
        if (el) el.classList.remove('is-open');
    };

    window.cmiSaveQuickPosition = function () {
        var nm = document.getElementById('qpos_name');
        var ar = document.getElementById('qpos_area');
        var ds = document.getElementById('qpos_desc');
        var err = document.getElementById('cmiQuickPosErr');
        var btn = document.getElementById('cmiQuickPosSaveBtn');

        var nameVal = nm ? nm.value.trim() : '';
        if (!nameVal) {
            if (err) { err.textContent = 'Ingresa el nombre del cargo.'; err.style.display = 'block'; }
            if (nm) nm.focus();
            return;
        }
        if (err) err.style.display = 'none';
        if (btn) { btn.disabled = true; btn.textContent = 'Guardando...'; }

        fetch(QUICK_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({
                name: nameVal,
                area: ar ? ar.value : 'Comercial e Inmobiliaria',
                description: ds ? ds.value.trim() : ''
            })
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            if (btn) { btn.disabled = false; btn.textContent = 'Guardar Cargo'; }
            if (!res.ok || !res.data || !res.data.ok) {
                var msg = (res.data && res.data.errors && res.data.errors.name)
                    ? res.data.errors.name[0]
                    : ((res.data && res.data.message) ? res.data.message : 'No se pudo crear el cargo.');
                if (err) { err.textContent = msg; err.style.display = 'block'; }
                return;
            }
            var pos = res.data.position;

            // 1) Si existe select #positions (user/create o user/edit), añadir y seleccionar automáticamente
            var sel = document.getElementById('positions');
            if (sel) {
                var opt = new Option(pos.name, String(pos.id), true, true);
                sel.add(opt);
                if (window.jQuery && jQuery(sel).data('select2')) {
                    jQuery(sel).trigger('change');
                }
            }

            // 2) Si existe #posCardsGrid (user/assign_position), añadir tarjeta marcada automáticamente
            var grid = document.getElementById('posCardsGrid');
            if (grid) {
                var lbl = document.createElement('label');
                lbl.className = 'cmi-check-card is-checked';
                lbl.setAttribute('data-search', pos.name.toLowerCase());
                lbl.innerHTML = '<input type="checkbox" class="pos-chk" name="positions[]" value="' + pos.id + '" checked>'
                    + '<div class="cmi-check-card-body"><strong>' + pos.name.replace(/</g, '&lt;') + '</strong><small>' + (pos.area || '') + '</small></div>';
                grid.prepend(lbl);
                if (window.jQuery) {
                    jQuery(lbl).find('.pos-chk').on('change', function () {
                        jQuery(this).closest('.cmi-check-card').toggleClass('is-checked', this.checked);
                        var cnt = jQuery('.pos-chk:checked').length;
                        jQuery('#posCounter').text(cnt + (cnt === 1 ? ' seleccionado' : ' seleccionados'));
                    }).trigger('change');
                }
            }

            window.cmiCloseQuickPosModal();
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'success', title: 'Cargo creado', text: res.data.message, timer: 1800, showConfirmButton: false });
            }
        })
        .catch(function () {
            if (btn) { btn.disabled = false; btn.textContent = 'Guardar Cargo'; }
            if (err) { err.textContent = 'Error de conexión al crear el cargo.'; err.style.display = 'block'; }
        });
    };
})();
</script>
