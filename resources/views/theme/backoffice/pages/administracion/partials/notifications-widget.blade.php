@php
    $__isManager = auth()->check() && auth()->user()->has_any_role([
        config('app.administrador_role'),
        config('app.secretario_role'),
    ]);
    $__dashNotifs = $dashboardNotifications ?? collect();
    $__dashUnread = $unreadNotificationsCount ?? 0;
    $__dashStats = $notificationAdminStats ?? ['total' => 0, 'active' => 0, 'deliveries' => 0, 'read' => 0, 'read_rate' => 0];
@endphp

<div class="cmi-dash-card" id="dashboard-notifications-section" style="margin-bottom: 22px;">
    <div class="cmi-dash-card-header">
        <div class="cmi-dash-card-title-group">
            <div class="cmi-dash-icon-pill" style="background: #e8f5e9; color: #2e7d32;">
                <i class="material-icons">notifications_active</i>
            </div>
            <div>
                <h6 class="cmi-dash-card-title">
                    Centro de Notificaciones y Comunicados
                    <span class="cmi-badge-pill cmi-notif-unread-badge"
                          style="background: #ef4444; color: #ffffff; margin-left: 6px; {{ $__dashUnread > 0 ? '' : 'display:none;' }}">
                        {{ $__dashUnread }}
                    </span>
                </h6>
                <p class="cmi-dash-card-subtitle">
                    Mensajes importantes dirigidos a tu usuario o rol con confirmación de lectura.
                </p>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            @if($__isManager)
                <span class="cmi-mini-stat" title="Notificaciones activas">
                    <i class="material-icons">announcement</i> {{ $__dashStats['active'] }} activas
                </span>
                <span class="cmi-mini-stat" title="Tasa promedio de lectura confirmada" style="background: #f0fdf4; color: #166534;">
                    <i class="material-icons">done_all</i> {{ $__dashStats['read_rate'] }}% leídas
                </span>
                <a href="{{ route('backoffice.notification.create') }}" class="btn btn-small waves-effect waves-light" style="background: #6EB04F; text-transform: none; border-radius: 8px; font-weight: 600;">
                    <i class="material-icons left">add_alert</i>Nueva
                </a>
                <a href="{{ route('backoffice.notification.index') }}" class="btn btn-small waves-effect waves-light white black-text" style="border: 1px solid #cbd5e1; box-shadow: none; text-transform: none; border-radius: 8px;">
                    <i class="material-icons left">settings</i>Gestionar
                </a>
            @endif
            <a href="{{ route('backoffice.notification.inbox') }}" class="btn btn-small waves-effect waves-light white black-text" style="border: 1px solid #cbd5e1; box-shadow: none; text-transform: none; border-radius: 8px;">
                <i class="material-icons left">inbox</i>Ver todas
            </a>
        </div>
    </div>

    <div style="padding: 16px 20px;">
        @if($__dashNotifs->isEmpty())
            <div style="text-align: center; padding: 24px 12px; color: #64748b;">
                <i class="material-icons" style="font-size: 40px; color: #cbd5e1;">notifications_none</i>
                <p style="margin: 6px 0 0 0; font-size: 13.5px;">No tienes notificaciones activas en el panel por el momento.</p>
            </div>
        @else
            <div class="cmi-dash-notif-list">
                @foreach($__dashNotifs as $rec)
                    @php
                        $n = $rec->notification;
                        if (!$n) continue;
                        $tm = $n->typeMeta();
                        $pm = $n->priorityMeta();
                    @endphp
                    <div id="dash-notif-item-{{ $n->id }}"
                         class="cmi-dash-notif-item {{ $rec->is_read ? 'read' : 'unread' }}"
                         style="border-left-color: {{ $rec->is_read ? '#cbd5e1' : $tm['color'] }};">
                        <div class="cmi-dash-notif-left">
                            <div class="cmi-dash-notif-icon" style="background: {{ $tm['bg'] }}; color: {{ $tm['color'] }};">
                                <i class="material-icons">{{ $n->resolvedIcon() }}</i>
                            </div>
                            <div style="min-width: 0; flex: 1;">
                                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 3px;">
                                    <span class="cmi-badge-pill" style="background: {{ $tm['bg'] }}; color: {{ $tm['color'] }};">{{ $tm['label'] }}</span>
                                    @if(in_array($n->priority, ['high', 'urgent'], true))
                                        <span class="cmi-badge-pill" style="background: {{ $pm['bg'] }}; color: {{ $pm['color'] }};">Prioridad {{ $pm['label'] }}</span>
                                    @endif
                                    <span class="cmi-badge-pill dash-notif-status" style="background: {{ $rec->is_read ? '#dcfce7' : '#fff3e0' }}; color: {{ $rec->is_read ? '#15803d' : '#c2410c' }};">
                                        {{ $rec->is_read ? '✓ Confirmada' : '● Pendiente de lectura' }}
                                    </span>
                                </div>
                                <div style="font-weight: 700; color: #0f172a; font-size: 14px;">
                                    <a href="{{ route('backoffice.notification.show', $n->id) }}" style="color: #0f172a;">{{ $n->title }}</a>
                                </div>
                                <div style="font-size: 13px; color: #475569; margin-top: 3px; line-height: 1.45;">
                                    {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($n->message)), 150) }}
                                </div>
                                <div style="font-size: 11px; color: #94a3b8; margin-top: 5px;">
                                    De: <strong>{{ optional($n->sender)->fullname ?: 'Administración' }}</strong>
                                    · {{ $n->created_at ? $n->created_at->diffForHumans() : '' }}
                                    @if($rec->is_read && $rec->read_at)
                                        · Confirmada: {{ $rec->formattedReadAt() }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="cmi-dash-notif-actions">
                            @if(!$rec->is_read)
                                <button type="button"
                                        class="btn btn-small waves-effect waves-light btn-dash-confirm-read"
                                        data-id="{{ $n->id }}"
                                        data-url="{{ route('backoffice.notification.read', $n->id) }}"
                                        style="background: #6EB04F; border-radius: 8px; text-transform: none; font-weight: 600;">
                                    <i class="material-icons left">done_all</i>Confirmar lectura
                                </button>
                            @endif
                            <a href="{{ route('backoffice.notification.show', $n->id) }}"
                               class="btn-flat btn-small"
                               style="color: #334155; font-weight: 600; text-transform: none;">
                                Ver detalle
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
