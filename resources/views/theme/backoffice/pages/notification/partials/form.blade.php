@php
    $isEdit = isset($notification) && $notification;
    $currentType = old('type', $isEdit ? $notification->type : 'announcement');
    $currentPriority = old('priority', $isEdit ? $notification->priority : 'normal');
    $currentTarget = old('target_type', $isEdit ? $notification->target_type : 'all');
    $currentRoles = old('target_role_ids', $isEdit ? ($selectedRoleIds ?? []) : []);
    $currentRoles = is_array($currentRoles) ? array_map('intval', $currentRoles) : [];
    $currentUsers = old('target_user_ids', $isEdit ? ($selectedUserIds ?? []) : []);
    $currentUsers = is_array($currentUsers) ? array_map('intval', $currentUsers) : [];
    $showDashboard = old('show_on_dashboard', $isEdit ? ($notification->show_on_dashboard ? '1' : '0') : '1');
    $showLoginModal = old('show_on_login_modal', $isEdit ? ($notification->show_on_login_modal ? '1' : '0') : '1');
    $requireConfirm = old('require_read_confirmation', $isEdit ? ($notification->require_read_confirmation ? '1' : '0') : '1');
    $currentActive = old('active', $isEdit ? $notification->active : 'Si');
    $startsAtVal = old('starts_at', ($isEdit && $notification->starts_at) ? $notification->starts_at->format('Y-m-d\TH:i') : '');
    $expiresAtVal = old('expires_at', ($isEdit && $notification->expires_at) ? $notification->expires_at->format('Y-m-d\TH:i') : '');
@endphp

<style>
    .nf-card {
        border-radius: 12px !important;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06) !important;
        border: 1px solid #edf2f7;
    }
    .nf-section-title {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0 0 14px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .nf-section-title i { color: #6EB04F; font-size: 20px; }
    .nf-type-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 18px;
    }
    @media (max-width: 992px) {
        .nf-type-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    .nf-type-option {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.18s ease;
        background: #ffffff;
        user-select: none;
    }
    .nf-type-option:hover { border-color: #94a3b8; transform: translateY(-1px); }
    .nf-type-option.selected {
        border-color: var(--nf-color, #6EB04F);
        background: var(--nf-bg, #e8f5e9);
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }
    .nf-type-option i { display: block; font-size: 26px; margin-bottom: 4px; color: var(--nf-color, #475569); }
    .nf-type-option span { font-size: 12px; font-weight: 600; color: #1e293b; }

    .nf-target-modes {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }
    @media (max-width: 768px) {
        .nf-target-modes { grid-template-columns: 1fr; }
    }
    .nf-target-card {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #ffffff;
    }
    .nf-target-card.selected {
        border-color: #6EB04F;
        background: #f0fdf4;
        box-shadow: 0 3px 10px rgba(110, 176, 79, 0.16);
    }
    .nf-target-card .nf-tc-title {
        font-weight: 700;
        font-size: 13px;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .nf-target-card .nf-tc-desc {
        font-size: 11px;
        color: #64748b;
        margin-top: 4px;
    }

    .nf-role-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
        gap: 10px;
        padding: 14px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }
    .nf-role-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
    }
    .nf-role-item label { width: 100%; cursor: pointer; display: flex; align-items: center; justify-content: space-between; }
    .nf-role-count {
        font-size: 11px;
        font-weight: 700;
        background: #e2e8f0;
        color: #334155;
        border-radius: 99px;
        padding: 1px 7px;
    }

    .nf-user-picker {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
    }
    .nf-user-list {
        max-height: 290px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-top: 10px;
    }
    .nf-user-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 12px;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }
    .nf-user-row:hover { background: #f8fafc; }
    .nf-user-row:last-child { border-bottom: none; }
    .nf-user-role-tag {
        font-size: 10px;
        font-weight: 600;
        background: #e2e8f0;
        color: #334155;
        padding: 2px 7px;
        border-radius: 12px;
        margin-left: 4px;
    }

    /* Vista previa en vivo */
    .nf-preview-sticky {
        position: sticky;
        top: 85px;
    }
    .nf-preview-modal {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.16);
        border: 1px solid #e2e8f0;
    }
    .nf-preview-top {
        padding: 18px 20px;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: background 0.2s ease;
    }
    .nf-preview-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.22);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .nf-preview-icon i { color: #ffffff; font-size: 24px; }
    .nf-preview-body {
        padding: 18px 20px;
        color: #334155;
        font-size: 13.5px;
        line-height: 1.55;
        min-height: 95px;
        max-height: 240px;
        overflow-y: auto;
    }
    .nf-preview-footer {
        padding: 14px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .nf-switch-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #edf2f7;
        margin-bottom: 10px;
    }
    .nf-native-input {
        width: 100%;
        height: 40px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 0 12px !important;
        box-sizing: border-box !important;
        background: #ffffff !important;
        margin-bottom: 0 !important;
        box-shadow: none !important;
    }
    .nf-native-input:focus {
        border-color: #6EB04F !important;
        box-shadow: 0 0 0 2px rgba(110, 176, 79, 0.2) !important;
    }
    .nf-native-select {
        display: block !important;
        width: 100%;
        height: 40px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0 10px;
        background: #ffffff;
        color: #1e293b;
        font-size: 13px;
    }
    .nf-field-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }
</style>

@if ($errors->any())
    <div class="card red lighten-5" style="border-radius: 10px; border-left: 4px solid #c62828; margin-bottom: 18px;">
        <div class="card-content" style="padding: 14px 18px;">
            <strong class="red-text text-darken-3">Por favor corrige los siguientes campos:</strong>
            <ul style="margin: 6px 0 0 18px; list-style: disc;">
                @foreach ($errors->all() as $error)
                    <li class="red-text text-darken-2" style="list-style: disc; font-size: 13px;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="row">
    <!-- Columna Izquierda: Formulario -->
    <div class="col s12 l8">
        <div class="card nf-card">
            <div class="card-content" style="padding: 24px;">
                <h6 class="nf-section-title">
                    <i class="material-icons">notifications_active</i>
                    1. Contenido y Estilo de la Notificación
                </h6>

                <label class="nf-field-label">Tipo visual de notificación *</label>
                <input type="hidden" name="type" id="nf_type" value="{{ $currentType }}">
                <div class="nf-type-grid">
                    @foreach($typeOptions as $tKey => $tMeta)
                        <div class="nf-type-option {{ $currentType === $tKey ? 'selected' : '' }}"
                             data-type="{{ $tKey }}"
                             data-color="{{ $tMeta['color'] }}"
                             data-bg="{{ $tMeta['bg'] }}"
                             data-icon="{{ $tMeta['icon'] }}"
                             data-label="{{ $tMeta['label'] }}"
                             style="--nf-color: {{ $tMeta['color'] }}; --nf-bg: {{ $tMeta['bg'] }};">
                            <i class="material-icons">{{ $tMeta['icon'] }}</i>
                            <span>{{ $tMeta['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="row" style="margin-bottom: 12px;">
                    <div class="col s12 m8" style="margin-bottom: 12px;">
                        <label class="nf-field-label" for="nf_title">Título / Asunto *</label>
                        <input type="text"
                               id="nf_title"
                               name="title"
                               class="nf-native-input"
                               maxlength="180"
                               required
                               placeholder="Ej: Actualización importante de metas comerciales"
                               value="{{ old('title', $isEdit ? $notification->title : '') }}">
                    </div>
                    <div class="col s12 m4" style="margin-bottom: 12px;">
                        <label class="nf-field-label" for="nf_priority">Prioridad *</label>
                        <select id="nf_priority" name="priority" class="nf-native-select browser-default" required>
                            @foreach($priorityOptions as $pKey => $pMeta)
                                <option value="{{ $pKey }}" {{ $currentPriority === $pKey ? 'selected' : '' }}>
                                    {{ $pMeta['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 18px;">
                    <label class="nf-field-label" for="nf_message">Mensaje / Comunicado *</label>
                    <textarea id="nf_message"
                              name="message"
                              rows="6"
                              class="materialize-textarea"
                              required
                              placeholder="Escribe aquí el mensaje claro y puntual para los destinatarios..."
                              style="border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; min-height: 130px; background: #fff;">{{ old('message', $isEdit ? $notification->message : '') }}</textarea>
                    <small style="color: #64748b;">Puedes incluir saltos de línea y enlaces. Se mostrará formateado en el Dashboard y en el Modal.</small>
                </div>

                <div class="row" style="margin-bottom: 6px;">
                    <div class="col s12 m5" style="margin-bottom: 12px;">
                        <label class="nf-field-label" for="nf_action_label">Botón de acción (Opcional)</label>
                        <input type="text"
                               id="nf_action_label"
                               name="action_label"
                               class="nf-native-input"
                               maxlength="80"
                               placeholder="Ej: Ver inmuebles"
                               value="{{ old('action_label', $isEdit ? $notification->action_label : '') }}">
                    </div>
                    <div class="col s12 m7" style="margin-bottom: 12px;">
                        <label class="nf-field-label" for="nf_action_url">Enlace del botón (Opcional)</label>
                        <input type="url"
                               id="nf_action_url"
                               name="action_url"
                               class="nf-native-input"
                               maxlength="500"
                               placeholder="https://consultamisinmuebles.com/..."
                               value="{{ old('action_url', $isEdit ? $notification->action_url : '') }}">
                    </div>
                </div>

                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">

                <!-- Destinatarios -->
                <h6 class="nf-section-title">
                    <i class="material-icons">group</i>
                    2. Destinatarios (Segmentación)
                </h6>

                <input type="hidden" name="target_type" id="nf_target_type" value="{{ $currentTarget }}">
                <div class="nf-target-modes">
                    <div class="nf-target-card {{ $currentTarget === 'all' ? 'selected' : '' }}" data-target="all">
                        <div class="nf-tc-title">
                            <i class="material-icons" style="color: #2e7d32;">public</i>
                            Masivo (Todos)
                        </div>
                        <div class="nf-tc-desc">
                            Llega a todos los usuarios activos de todos los roles ({{ $totalActiveUsers }} usuarios).
                        </div>
                    </div>
                    <div class="nf-target-card {{ $currentTarget === 'roles' ? 'selected' : '' }}" data-target="roles">
                        <div class="nf-tc-title">
                            <i class="material-icons" style="color: #1565c0;">contact_mail</i>
                            Personalizado por Rol
                        </div>
                        <div class="nf-tc-desc">
                            Elige uno o varios roles específicos (ej. Agentes, Secretarios, Propietarios).
                        </div>
                    </div>
                    <div class="nf-target-card {{ $currentTarget === 'users' ? 'selected' : '' }}" data-target="users">
                        <div class="nf-tc-title">
                            <i class="material-icons" style="color: #ef6c00;">person_pin</i>
                            Usuarios / Agentes Específicos
                        </div>
                        <div class="nf-tc-desc">
                            Selecciona manualmente uno o varios destinatarios puntuales con buscador.
                        </div>
                    </div>
                </div>

                <!-- Panel: Todos -->
                <div id="panel-target-all" style="{{ $currentTarget === 'all' ? '' : 'display:none;' }}">
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 14px 16px; display: flex; align-items: center; gap: 10px;">
                        <i class="material-icons green-text text-darken-2">check_circle</i>
                        <div style="font-size: 13px; color: #166534;">
                            <strong>Envío masivo activado:</strong> Esta notificación se entregará a los <strong>{{ $totalActiveUsers }}</strong> usuarios activos registrados en la plataforma (incluye nuevos usuarios mientras siga vigente).
                        </div>
                    </div>
                </div>

                <!-- Panel: Por Roles -->
                <div id="panel-target-roles" style="{{ $currentTarget === 'roles' ? '' : 'display:none;' }}">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span style="font-size: 12px; font-weight: 600; color: #475569;">Selecciona los roles destinatarios:</span>
                        <div>
                            <button type="button" id="btn-select-all-roles" class="btn-flat btn-small" style="color: #2e7d32; font-weight: 600; text-transform: none;">Seleccionar todos</button>
                            <button type="button" id="btn-clear-roles" class="btn-flat btn-small" style="color: #64748b; text-transform: none;">Limpiar</button>
                        </div>
                    </div>
                    <div class="nf-role-grid">
                        @foreach($roles as $role)
                            <div class="nf-role-item">
                                <label>
                                    <span>
                                        <input type="checkbox"
                                               class="filled-in nf-role-checkbox"
                                               name="target_role_ids[]"
                                               value="{{ $role->id }}"
                                               data-count="{{ $role->users_count }}"
                                               {{ in_array((int) $role->id, $currentRoles, true) ? 'checked' : '' }}>
                                        <span style="font-size: 13px; color: #1e293b; font-weight: 500; padding-left: 26px;">{{ $role->name }}</span>
                                    </span>
                                    <span class="nf-role-count" title="Usuarios activos con este rol">{{ $role->users_count }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Panel: Usuarios / Agentes específicos -->
                <div id="panel-target-users" style="{{ $currentTarget === 'users' ? '' : 'display:none;' }}">
                    <div class="nf-user-picker">
                        <div class="row" style="margin-bottom: 8px;">
                            <div class="col s12 m6" style="margin-bottom: 8px;">
                                <input type="text"
                                       id="nf-user-search"
                                       class="nf-native-input"
                                       placeholder="Buscar por nombre, correo o código...">
                            </div>
                            <div class="col s12 m4" style="margin-bottom: 8px;">
                                <select id="nf-user-role-filter" class="nf-native-select browser-default">
                                    <option value="">Todos los roles</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }} ({{ $role->users_count }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col s12 m2" style="display: flex; align-items: center; justify-content: flex-end; height: 40px;">
                                <span id="nf-selected-users-badge" class="notif-pill" style="background: #dcfce7; color: #15803d; padding: 5px 10px; font-size: 12px;">
                                    {{ count($currentUsers) }} sel.
                                </span>
                            </div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <span style="font-size: 11px; color: #64748b;">Filtra por rol (ej. Agente) o busca por nombre para elegir destinatarios puntuales.</span>
                            <div>
                                <button type="button" id="btn-select-visible-users" class="btn-flat btn-small" style="color: #2e7d32; font-weight: 600; text-transform: none;">Marcar visibles</button>
                                <button type="button" id="btn-clear-users" class="btn-flat btn-small" style="color: #64748b; text-transform: none;">Limpiar</button>
                            </div>
                        </div>
                        <div class="nf-user-list" id="nf-user-list">
                            @foreach($users as $u)
                                @php
                                    $uRoleIds = $u->roles->pluck('id')->map(function($rid){ return (string) $rid; })->toArray();
                                    $uRoleNames = $u->roles->pluck('name')->toArray();
                                    $uSearchText = mb_strtolower(trim($u->fullname . ' ' . $u->email . ' ' . $u->code . ' ' . implode(' ', $uRoleNames)));
                                @endphp
                                <div class="nf-user-row"
                                     data-search="{{ $uSearchText }}"
                                     data-roles="{{ implode(',', $uRoleIds) }}">
                                    <label style="display: flex; align-items: center; width: 100%; cursor: pointer; justify-content: space-between;">
                                        <span style="display: flex; align-items: center;">
                                            <input type="checkbox"
                                                   class="filled-in nf-user-checkbox"
                                                   name="target_user_ids[]"
                                                   value="{{ $u->id }}"
                                                   {{ in_array((int) $u->id, $currentUsers, true) ? 'checked' : '' }}>
                                            <span style="padding-left: 28px; color: #0f172a; font-size: 13px;">
                                                <strong>{{ $u->fullname ?: $u->name }}</strong>
                                                <small style="color: #64748b; display: block; line-height: 1.2;">{{ $u->email }}{{ $u->code ? ' · Cód. ' . $u->code : '' }}</small>
                                            </span>
                                        </span>
                                        <span style="text-align: right;">
                                            @foreach($uRoleNames as $rn)
                                                <span class="nf-user-role-tag">{{ $rn }}</span>
                                            @endforeach
                                        </span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">

                <!-- Opciones de Entrega y Vigencia -->
                <h6 class="nf-section-title">
                    <i class="material-icons">tune</i>
                    3. Canales de Visualización, Confirmación y Vigencia
                </h6>

                <div class="row" style="margin-bottom: 10px;">
                    <div class="col s12 m6">
                        <div class="nf-switch-row">
                            <div>
                                <div style="font-size: 13px; font-weight: 600; color: #0f172a;">Mostrar en el Dashboard</div>
                                <div style="font-size: 11px; color: #64748b;">Visible en el panel de /administracion</div>
                            </div>
                            <div class="switch">
                                <label>
                                    <input type="hidden" name="show_on_dashboard" value="0">
                                    <input type="checkbox" name="show_on_dashboard" value="1" {{ $showDashboard == '1' ? 'checked' : '' }}>
                                    <span class="lever"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col s12 m6">
                        <div class="nf-switch-row">
                            <div>
                                <div style="font-size: 13px; font-weight: 600; color: #0f172a;">Modal al iniciar sesión</div>
                                <div style="font-size: 11px; color: #64748b;">Se abre automáticamente al ingresar</div>
                            </div>
                            <div class="switch">
                                <label>
                                    <input type="hidden" name="show_on_login_modal" value="0">
                                    <input type="checkbox" name="show_on_login_modal" value="1" {{ $showLoginModal == '1' ? 'checked' : '' }}>
                                    <span class="lever"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col s12 m6">
                        <div class="nf-switch-row">
                            <div>
                                <div style="font-size: 13px; font-weight: 600; color: #0f172a;">Exigir confirmación de lectura</div>
                                <div style="font-size: 11px; color: #64748b;">El usuario debe hacer clic en "Confirmar lectura"</div>
                            </div>
                            <div class="switch">
                                <label>
                                    <input type="hidden" name="require_read_confirmation" value="0">
                                    <input type="checkbox" id="nf_require_confirm" name="require_read_confirmation" value="1" {{ $requireConfirm == '1' ? 'checked' : '' }}>
                                    <span class="lever"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col s12 m6">
                        <div class="nf-switch-row">
                            <div>
                                <div style="font-size: 13px; font-weight: 600; color: #0f172a;">Notificación Activa</div>
                                <div style="font-size: 11px; color: #64748b;">Desactívala para pausarla sin eliminarla</div>
                            </div>
                            <div class="switch">
                                <label>
                                    <input type="hidden" name="active" value="No">
                                    <input type="checkbox" name="active" value="Si" {{ $currentActive === 'Si' ? 'checked' : '' }}>
                                    <span class="lever"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row" style="margin-bottom: 6px;">
                    <div class="col s12 m6" style="margin-bottom: 12px;">
                        <label class="nf-field-label" for="nf_starts_at">Mostrar desde (Opcional - inmediato si está vacío)</label>
                        <input type="datetime-local" id="nf_starts_at" name="starts_at" class="nf-native-input" value="{{ $startsAtVal }}">
                    </div>
                    <div class="col s12 m6" style="margin-bottom: 12px;">
                        <label class="nf-field-label" for="nf_expires_at">Vence el (Opcional - sin vencimiento si está vacío)</label>
                        <input type="datetime-local" id="nf_expires_at" name="expires_at" class="nf-native-input" value="{{ $expiresAtVal }}">
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #edf2f7;">
                    <a href="{{ route('backoffice.notification.index') }}" class="btn waves-effect waves-light white black-text" style="border: 1px solid #cbd5e1; box-shadow: none; text-transform: none; border-radius: 8px;">
                        Cancelar
                    </a>
                    <button type="submit" class="btn waves-effect waves-light" style="background: #6EB04F; text-transform: none; border-radius: 8px; font-weight: 600; padding: 0 24px;">
                        <i class="material-icons left">{{ $isEdit ? 'save' : 'send' }}</i>
                        {{ $isEdit ? 'Guardar Cambios' : 'Publicar y Enviar Notificación' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Vista Previa en Vivo -->
    <div class="col s12 l4">
        <div class="nf-preview-sticky">
            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">
                <i class="material-icons tiny" style="vertical-align: middle;">visibility</i> Vista Previa del Modal
            </div>
            <div class="nf-preview-modal">
                <div class="nf-preview-top" id="preview-header" style="background: {{ ($typeOptions[$currentType] ?? $typeOptions['info'])['color'] }};">
                    <div class="nf-preview-icon">
                        <i class="material-icons" id="preview-icon">{{ ($typeOptions[$currentType] ?? $typeOptions['info'])['icon'] }}</i>
                    </div>
                    <div style="min-width: 0;">
                        <div id="preview-type-badge" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.6px; opacity: 0.9; font-weight: 700;">
                            {{ ($typeOptions[$currentType] ?? $typeOptions['info'])['label'] }} · Prioridad {{ ($priorityOptions[$currentPriority] ?? $priorityOptions['normal'])['label'] }}
                        </div>
                        <div id="preview-title" style="font-size: 16px; font-weight: 700; line-height: 1.25; margin-top: 2px; word-break: break-word;">
                            {{ old('title', $isEdit ? $notification->title : 'Título de la notificación') }}
                        </div>
                    </div>
                </div>
                <div class="nf-preview-body" id="preview-body">
                    {!! nl2br(e(old('message', $isEdit ? $notification->message : 'Aquí verás cómo aparecerá tu mensaje al usuario cuando inicie sesión o ingrese al panel de administración.'))) !!}
                </div>
                <div class="nf-preview-footer">
                    <span id="preview-action-btn" style="{{ old('action_label', $isEdit ? $notification->action_label : '') ? '' : 'display:none;' }} font-size: 12px; font-weight: 600; color: #1976d2;">
                        <i class="material-icons tiny" style="vertical-align: middle;">open_in_new</i>
                        <span id="preview-action-text">{{ old('action_label', $isEdit ? $notification->action_label : '') }}</span>
                    </span>
                    <div style="margin-left: auto; display: flex; gap: 6px; align-items: center;">
                        <span id="preview-later-btn" style="font-size: 11px; color: #64748b; padding: 6px 10px; {{ $requireConfirm == '1' ? 'display:none;' : '' }}">
                            Recordar luego
                        </span>
                        <span style="background: #6EB04F; color: #fff; font-size: 12px; font-weight: 600; padding: 7px 14px; border-radius: 8px; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="material-icons" style="font-size: 15px;">done_all</i> Confirmar lectura
                        </span>
                    </div>
                </div>
            </div>

            <div class="card nf-card" style="margin-top: 14px;">
                <div class="card-content" style="padding: 14px 16px;">
                    <div style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">Resumen de alcance</div>
                    <div id="preview-reach-summary" style="font-size: 13px; color: #0f172a; font-weight: 600;"></div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 6px;">
                        Cada destinatario registrará fecha, hora e IP exacta al confirmar que leyó el mensaje.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
