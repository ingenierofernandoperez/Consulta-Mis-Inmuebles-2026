{{-- Modal Reutilizable de Delegación / Transferencia de Autoría (al Eliminar o Transferir Activos/Eliminados) --}}
@php
    $cmiDefaultAuthId = \App\Services\UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID;
    $cmiDelegatesInit = $eligibleDelegates ?? \App\Services\UserAuthorityTransferService::eligibleDelegates();
@endphp

<style>
    .cmi-auth-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(3px);
        z-index: 99990;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .cmi-auth-overlay.is-open { display: flex; }
    .cmi-auth-dialog {
        width: 100%;
        max-width: 640px;
        max-height: 92vh;
        overflow-y: auto;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        border: 1px solid #e2e8f0;
        animation: cmiAuthFadeIn .16s ease-out;
    }
    @keyframes cmiAuthFadeIn {
        from { opacity: 0; transform: translateY(10px) scale(.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    .cmi-auth-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 22px;
        color: #ffffff;
        background: linear-gradient(135deg, #14532d 0%, #1b5e20 100%);
    }
    .cmi-auth-head.is-danger {
        background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);
    }
    .cmi-auth-head h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .cmi-auth-head p {
        margin: 4px 0 0;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.9);
    }
    .cmi-auth-close {
        background: rgba(255, 255, 255, 0.18);
        border: none;
        color: #ffffff;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .cmi-auth-close:hover { background: rgba(255, 255, 255, 0.3); }
    .cmi-auth-body { padding: 20px 22px; color: #0f172a; }
    .cmi-auth-user-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 14px;
        border-radius: 11px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-bottom: 14px;
    }
    .cmi-auth-user-pill strong { font-size: 13.5px; color: #0f172a; }
    .cmi-auth-user-pill small { display: block; font-size: 12px; color: #475569; }
    .cmi-auth-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 800;
        background: #dcfce7;
        color: #166534;
        white-space: nowrap;
    }
    .cmi-auth-badge.is-red { background: #fee2e2; color: #991b1b; }
    .cmi-auth-groups {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin: 10px 0 14px;
    }
    @media (max-width: 600px) { .cmi-auth-groups { grid-template-columns: minmax(0, 1fr); } }
    .cmi-auth-grp-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 9px 11px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
    }
    .cmi-auth-grp-item.has-rows { border-color: #bbf7d0; background: #f0fdf4; }
    .cmi-auth-chk {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        width: 16px !important;
        height: 16px !important;
        margin: 2px 0 0 !important;
        flex-shrink: 0;
        accent-color: #1b5e20;
    }
    .cmi-auth-grp-txt { font-size: 12px; line-height: 1.35; color: #0f172a; font-weight: 600; flex: 1; }
    .cmi-auth-grp-cnt {
        display: inline-block;
        padding: 1px 7px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        background: #e2e8f0;
        color: #334155;
        margin-left: 4px;
    }
    .cmi-auth-grp-item.has-rows .cmi-auth-grp-cnt { background: #15803d; color: #ffffff; }
    .cmi-auth-label {
        display: block;
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }
    select.cmi-auth-select {
        display: block !important;
        width: 100% !important;
        height: 42px !important;
        padding: 6px 12px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }
    select.cmi-auth-select:focus { border-color: #1b5e20 !important; outline: none; }
    .cmi-auth-opt-box {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 10px 12px;
        border-radius: 10px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        margin-top: 12px;
        font-size: 12px;
        color: #78350f;
        line-height: 1.45;
        cursor: pointer;
    }
    .cmi-auth-foot {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 22px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
        border-bottom-left-radius: 16px;
        border-bottom-right-radius: 16px;
    }
    .cmi-auth-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        border-radius: 10px;
        border: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .cmi-auth-btn-cancel { background: #e2e8f0; color: #1e293b; }
    .cmi-auth-btn-cancel:hover { background: #cbd5e1; }
    .cmi-auth-btn-primary { background: #1b5e20; color: #ffffff; }
    .cmi-auth-btn-primary:hover { background: #14532d; }
    .cmi-auth-btn-danger { background: #dc2626; color: #ffffff; }
    .cmi-auth-btn-danger:hover { background: #b91c1c; }
    .cmi-auth-btn:disabled { opacity: .6; cursor: not-allowed; }
    .cmi-auth-loading {
        text-align: center;
        padding: 20px 10px;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
    }
</style>

<div id="cmiAuthorityModal" class="cmi-auth-overlay" role="dialog" aria-modal="true" aria-labelledby="cmiAuthTitle">
    <div class="cmi-auth-dialog">
        <div id="cmiAuthHead" class="cmi-auth-head">
            <div>
                <h5 id="cmiAuthTitle"><i class="material-icons" aria-hidden="true">swap_horiz</i> <span>Delegar Autoría</span></h5>
                <p id="cmiAuthSubtitle">Reasigna inmuebles, noticias, servicios, cursos y demás registros a un usuario activo.</p>
            </div>
            <button type="button" class="cmi-auth-close" id="cmiAuthCloseBtn" title="Cerrar">
                <i class="material-icons" style="font-size:19px;">close</i>
            </button>
        </div>

        <div class="cmi-auth-body">
            <div id="cmiAuthSourceBox" class="cmi-auth-user-pill">
                <div>
                    <strong id="cmiAuthSourceName">Cargando...</strong>
                    <small id="cmiAuthSourceMeta"></small>
                </div>
                <span id="cmiAuthTotalBadge" class="cmi-auth-badge">...</span>
            </div>

            <div id="cmiAuthLoading" class="cmi-auth-loading">
                Consultando inmuebles, noticias, servicios, cursos y registros asociados...
            </div>

            <div id="cmiAuthGroupsWrap" style="display:none;">
                <span class="cmi-auth-label" id="cmiAuthGroupsTitle">Módulos con registros atribuidos a este usuario:</span>
                <div id="cmiAuthGroupsGrid" class="cmi-auth-groups"></div>
            </div>

            <div style="margin-top:8px;">
                <label class="cmi-auth-label" for="cmiAuthDelegateSelect">
                    Usuario que asumirá la autoridad / autoría de los registros:
                </label>
                <select id="cmiAuthDelegateSelect" class="cmi-auth-select browser-default">
                    @foreach($cmiDelegatesInit as $del)
                        <option value="{{ $del['id'] }}" {{ (int) $del['id'] === $cmiDefaultAuthId ? 'selected' : '' }}>
                            {{ $del['label'] }}
                        </option>
                    @endforeach
                </select>
                <small style="display:block;margin-top:5px;font-size:11.5px;color:#475569;">
                    Por defecto se asigna al <strong>ID #{{ $cmiDefaultAuthId }} (Fernando Andrés Pérez Alarcón)</strong>. Puedes elegir otro usuario activo si lo deseas.
                </small>
            </div>

            <label class="cmi-auth-opt-box" id="cmiAuthPartiesWrap">
                <input type="checkbox" id="cmiAuthIncludeParties" class="cmi-auth-chk">
                <span>
                    <strong>Opcional:</strong> Incluir también roles contractuales en inmuebles (<em>Propietario, Arrendatario o Deudor</em>). Déjalo desmarcado para transferir únicamente autoría comercial, publicación y gestión administrativa (Agente, Autor, Creador, Editor, Instructor).
                </span>
            </label>
        </div>

        <div class="cmi-auth-foot">
            <button type="button" class="cmi-auth-btn cmi-auth-btn-cancel" id="cmiAuthCancelBtn">Cancelar</button>
            <button type="button" class="cmi-auth-btn cmi-auth-btn-primary" id="cmiAuthConfirmBtn">
                <i class="material-icons" style="font-size:17px;">check_circle</i> <span>Confirmar</span>
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    var baseUserUrl = "{{ url('user') }}";
    var reassignAllUrl = "{{ route('backoffice.user.authority_reassign_deleted') }}";
    var defaultAuthId = {{ $cmiDefaultAuthId }};
    var initialDelegates = @json($cmiDelegatesInit);
    var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    var modal = document.getElementById('cmiAuthorityModal');
    var head = document.getElementById('cmiAuthHead');
    var titleEl = document.querySelector('#cmiAuthTitle span');
    var titleIco = document.querySelector('#cmiAuthTitle i');
    var subEl = document.getElementById('cmiAuthSubtitle');
    var srcNameEl = document.getElementById('cmiAuthSourceName');
    var srcMetaEl = document.getElementById('cmiAuthSourceMeta');
    var totalBadge = document.getElementById('cmiAuthTotalBadge');
    var loadingEl = document.getElementById('cmiAuthLoading');
    var groupsWrap = document.getElementById('cmiAuthGroupsWrap');
    var groupsGrid = document.getElementById('cmiAuthGroupsGrid');
    var delegateSel = document.getElementById('cmiAuthDelegateSelect');
    var partiesWrap = document.getElementById('cmiAuthPartiesWrap');
    var partiesChk = document.getElementById('cmiAuthIncludeParties');
    var confirmBtn = document.getElementById('cmiAuthConfirmBtn');
    var confirmTxt = confirmBtn.querySelector('span');

    var state = { mode: 'transfer', userId: null, slug: null, fullname: '', isDeleted: false };

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }

    function populateDelegates(list, excludeId) {
        var html = '';
        var selectedSet = false;
        (list || initialDelegates).forEach(function (d) {
            if (excludeId && Number(d.id) === Number(excludeId)) return;
            var isSel = Number(d.id) === Number(defaultAuthId);
            if (isSel) selectedSet = true;
            html += '<option value="' + esc(d.id) + '"' + (isSel ? ' selected' : '') + '>' + esc(d.label) + '</option>';
        });
        delegateSel.innerHTML = html;
        if (!selectedSet && delegateSel.options.length > 0) {
            delegateSel.selectedIndex = 0;
        }
    }

    function openModal() {
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    document.getElementById('cmiAuthCloseBtn').addEventListener('click', closeModal);
    document.getElementById('cmiAuthCancelBtn').addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });

    function loadSummary(userIdOrSlug, includeParties) {
        loadingEl.style.display = 'block';
        groupsWrap.style.display = 'none';
        totalBadge.textContent = 'Consultando...';
        confirmBtn.disabled = true;

        fetch(baseUserUrl + '/' + encodeURIComponent(userIdOrSlug) + '/authority-summary?include_property_parties=' + (includeParties ? '1' : '0'), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (resp) {
            loadingEl.style.display = 'none';
            confirmBtn.disabled = false;
            if (!resp || !resp.success || !resp.data) {
                totalBadge.textContent = 'Sin datos';
                return;
            }
            var d = resp.data;
            srcNameEl.textContent = (d.fullname || state.fullname) + ' (ID #' + d.user_id + ')';
            srcMetaEl.textContent = (d.email || '') + (d.is_deleted ? ' · En Papelera' : ' · Activo');
            totalBadge.textContent = d.total_records + ' registro(s)';
            totalBadge.className = 'cmi-auth-badge' + (d.total_records > 0 ? ' is-red' : '');

            if (d.delegates && d.delegates.length) {
                populateDelegates(d.delegates, d.user_id);
            }

            var html = '';
            (d.groups || []).forEach(function (g) {
                var hasRows = Number(g.count) > 0;
                html += '<label class="cmi-auth-grp-item' + (hasRows ? ' has-rows' : '') + '">'
                    + '<input type="checkbox" class="cmi-auth-chk cmi-auth-grp-chk" value="' + esc(g.key) + '" checked>'
                    + '<span class="cmi-auth-grp-txt">' + esc(g.label)
                    + '<span class="cmi-auth-grp-cnt">' + Number(g.count) + '</span></span>'
                    + '</label>';
            });
            groupsGrid.innerHTML = html;
            groupsWrap.style.display = 'block';
        })
        .catch(function () {
            loadingEl.style.display = 'none';
            confirmBtn.disabled = false;
            totalBadge.textContent = 'Listo para delegar';
        });
    }

    partiesChk.addEventListener('change', function () {
        if (state.mode !== 'bulk_deleted' && state.userId) {
            loadSummary(state.userId, partiesChk.checked);
        }
    });

    window.cmiOpenAuthorityModal = function (opts) {
        state = {
            mode: opts.mode || 'transfer',
            userId: opts.userId || null,
            slug: opts.slug || opts.userId || null,
            fullname: opts.fullname || '',
            isDeleted: !!opts.isDeleted,
            redirectAfterDelete: opts.redirectAfterDelete || null
        };
        partiesChk.checked = false;

        if (state.mode === 'delete') {
            head.className = 'cmi-auth-head is-danger';
            titleIco.textContent = 'delete_forever';
            titleEl.textContent = 'Delegar Autoría y Eliminar Usuario';
            subEl.textContent = 'Antes de enviar a la papelera, selecciona quién heredará todos sus inmuebles, noticias, servicios y gestiones.';
            confirmBtn.className = 'cmi-auth-btn cmi-auth-btn-danger';
            confirmTxt.textContent = 'Delegar Autoría y Eliminar';
            partiesWrap.style.display = 'flex';
            populateDelegates(initialDelegates, state.userId);
            srcNameEl.textContent = state.fullname;
            srcMetaEl.textContent = 'Se transferirán sus registros antes de desactivar la cuenta.';
            openModal();
            loadSummary(state.userId || state.slug, false);
        } else if (state.mode === 'bulk_deleted') {
            head.className = 'cmi-auth-head';
            titleIco.textContent = 'auto_fix_high';
            titleEl.textContent = 'Reasignar Autoría de Todos los Usuarios Eliminados y Huérfanos';
            subEl.textContent = 'Escanea toda la base de datos (inmuebles, noticias, servicios, cursos, contratos, agenda y más) y transfiere la autoría al usuario elegido.';
            confirmBtn.className = 'cmi-auth-btn cmi-auth-btn-primary';
            confirmTxt.textContent = 'Ejecutar Reasignación Masiva';
            loadingEl.style.display = 'none';
            groupsWrap.style.display = 'none';
            partiesWrap.style.display = 'none';
            confirmBtn.disabled = false;
            populateDelegates(initialDelegates, null);
            srcNameEl.textContent = 'Todos los usuarios en Papelera y registros huérfanos';
            srcMetaEl.textContent = 'Operación segura e idempotente (respeta nómina personal y clientes).';
            totalBadge.textContent = 'Escaneo global';
            totalBadge.className = 'cmi-auth-badge';
            openModal();
        } else {
            head.className = 'cmi-auth-head';
            titleIco.textContent = 'swap_horiz';
            titleEl.textContent = 'Delegar / Transferir Autoría de Registros';
            subEl.textContent = 'Atribuye los inmuebles, noticias, servicios, cursos y gestiones de este usuario al usuario seleccionado sin eliminarlo.';
            confirmBtn.className = 'cmi-auth-btn cmi-auth-btn-primary';
            confirmTxt.textContent = 'Transferir Autoría Ahora';
            partiesWrap.style.display = 'flex';
            populateDelegates(initialDelegates, state.userId);
            srcNameEl.textContent = state.fullname;
            srcMetaEl.textContent = state.isDeleted ? 'Usuario en Papelera' : 'Usuario Activo';
            openModal();
            loadSummary(state.userId || state.slug, false);
        }
    };

    confirmBtn.addEventListener('click', function () {
        var delegateToId = Number(delegateSel.value || defaultAuthId);
        var selectedGroups = [];
        document.querySelectorAll('.cmi-auth-grp-chk:checked').forEach(function (cb) {
            selectedGroups.push(cb.value);
        });

        confirmBtn.disabled = true;
        var prevLabel = confirmTxt.textContent;
        confirmTxt.textContent = 'Procesando...';

        var url = '';
        var method = 'POST';
        var payload = {
            delegate_to_user_id: delegateToId,
            include_property_parties: partiesChk.checked ? 1 : 0,
            groups: selectedGroups
        };

        if (state.mode === 'delete') {
            url = baseUserUrl + '/' + encodeURIComponent(state.slug) + '/destroy';
            method = 'DELETE';
        } else if (state.mode === 'bulk_deleted') {
            url = reassignAllUrl;
            method = 'POST';
        } else {
            url = baseUserUrl + '/' + encodeURIComponent(state.userId || state.slug) + '/authority-transfer';
            method = 'POST';
        }

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        })
        .then(function (r) { return r.json().then(function (j) { return { status: r.status, body: j }; }); })
        .then(function (res) {
            confirmBtn.disabled = false;
            confirmTxt.textContent = prevLabel;
            if (res.status >= 200 && res.status < 300 && res.body && res.body.success) {
                closeModal();
                Swal.fire({
                    title: 'Operación completada',
                    text: res.body.message || 'Autoría delegada correctamente.',
                    icon: 'success',
                    confirmButtonColor: '#1b5e20'
                }).then(function () {
                    if (state.mode === 'delete' && state.redirectAfterDelete) {
                        window.location.href = state.redirectAfterDelete;
                    } else {
                        window.location.reload();
                    }
                });
            } else {
                var errMsg = (res.body && res.body.message) ? res.body.message : 'No se pudo completar la operación.';
                Swal.fire({ title: 'Aviso', text: errMsg, icon: 'error', confirmButtonColor: '#1b5e20' });
            }
        })
        .catch(function () {
            confirmBtn.disabled = false;
            confirmTxt.textContent = prevLabel;
            Swal.fire({ title: 'Error', text: 'Error de conexión al delegar autoría.', icon: 'error', confirmButtonColor: '#1b5e20' });
        });
    });

    document.addEventListener('click', function (e) {
        var delBtn = e.target.closest('.botonEliminar');
        if (delBtn) {
            e.preventDefault();
            e.stopImmediatePropagation();
            window.cmiOpenAuthorityModal({
                mode: 'delete',
                userId: delBtn.getAttribute('data-id'),
                slug: delBtn.getAttribute('data-slug'),
                fullname: delBtn.getAttribute('data-fullname') || '',
                redirectAfterDelete: delBtn.getAttribute('data-redirect') || null
            });
            return;
        }
        var trBtn = e.target.closest('.botonTransferirAutoria');
        if (trBtn) {
            e.preventDefault();
            window.cmiOpenAuthorityModal({
                mode: 'transfer',
                userId: trBtn.getAttribute('data-id'),
                slug: trBtn.getAttribute('data-slug'),
                fullname: trBtn.getAttribute('data-fullname') || '',
                isDeleted: trBtn.getAttribute('data-deleted') === '1'
            });
            return;
        }
        var bulkBtn = e.target.closest('.botonReasignarEliminados');
        if (bulkBtn) {
            e.preventDefault();
            window.cmiOpenAuthorityModal({ mode: 'bulk_deleted' });
        }
    }, true);
})();
</script>
