@extends('theme.backoffice.layouts.admin')

@section('title', 'Mis Notificaciones')

@section('head')
    <style>
        .inbox-card {
            border-radius: 12px !important;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06) !important;
            border: 1px solid #edf2f7;
            overflow: hidden;
        }
        .inbox-header {
            padding: 18px 22px;
            border-bottom: 1px solid #edf2f7;
            background: #fafbfc;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .inbox-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            padding: 14px 22px 0 22px;
        }
        .inbox-tab-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .inbox-tab-btn.active {
            background: #6EB04F;
            color: #ffffff;
            border-color: #6EB04F;
        }
        .inbox-list {
            padding: 16px 22px 22px 22px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .inbox-item {
            border: 1px solid #e2e8f0;
            border-left: 4px solid #cbd5e1;
            border-radius: 10px;
            padding: 16px 18px;
            background: #ffffff;
            transition: box-shadow 0.2s ease, transform 0.15s ease;
        }
        .inbox-item.unread {
            background: #f8fff9;
            box-shadow: 0 2px 8px rgba(110, 176, 79, 0.12);
        }
        .inbox-item:hover {
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
        }
        .inbox-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 600;
        }
        .inbox-badge i { font-size: 13px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Mis Notificaciones</li>
@endsection

@section('dropdowns')
    @if($canManage)
        <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.index') }}">Gestionar Notificaciones</a></li>
        <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.create') }}">Nueva Notificación</a></li>
    @endif
@endsection

@section('content')
<div class="section">
    <div class="card inbox-card">
        <div class="inbox-header">
            <div>
                <h5 style="margin: 0; font-weight: 700; color: #0f172a; font-size: 1.25rem;">
                    <i class="material-icons left" style="color: #6EB04F; margin-right: 8px;">notifications_active</i>
                    Mis Notificaciones y Comunicados
                </h5>
                <span style="font-size: 12px; color: #64748b;">
                    Tienes <strong id="inbox-unread-counter">{{ $unreadCount }}</strong> notificación(es) pendiente(s) de confirmar lectura.
                </span>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                @if($unreadCount > 0)
                    <button type="button" id="btn-inbox-mark-all" data-url="{{ route('backoffice.notification.mark_all_read') }}" class="btn waves-effect waves-light white black-text" style="border: 1px solid #cbd5e1; box-shadow: none; text-transform: none; border-radius: 8px;">
                        <i class="material-icons left" style="color: #6EB04F;">done_all</i>Confirmar todas
                    </button>
                @endif
                @if($canManage)
                    <a href="{{ route('backoffice.notification.index') }}" class="btn waves-effect waves-light" style="background: #1e293b; color: #ffffff !important; text-transform: none; border-radius: 8px;">
                        <i class="material-icons left">settings</i>Gestionar CRUD
                    </a>
                    <a href="{{ route('backoffice.notification.create') }}" class="btn waves-effect waves-light" style="background: #6EB04F; text-transform: none; border-radius: 8px; font-weight: 600;">
                        <i class="material-icons left">add_alert</i>Nueva
                    </a>
                @endif
            </div>
        </div>

        @if(!$tablesReady)
            <div class="card-content">
                <p class="grey-text">El módulo de notificaciones estará disponible una vez ejecutadas las migraciones.</p>
            </div>
        @else
            <div class="inbox-tabs">
                <button type="button" class="inbox-tab-btn active" data-filter="all">Todas ({{ $items->count() }})</button>
                <button type="button" class="inbox-tab-btn" data-filter="unread">Pendientes ({{ $unreadCount }})</button>
                <button type="button" class="inbox-tab-btn" data-filter="read">Confirmadas ({{ $readCount }})</button>
            </div>

            <div class="inbox-list" id="inbox-list">
                @forelse($items as $rec)
                    @php
                        $notif = $rec->notification;
                        if (!$notif) continue;
                        $tMeta = $notif->typeMeta();
                        $pMeta = $notif->priorityMeta();
                    @endphp
                    <div class="inbox-item {{ $rec->is_read ? 'read' : 'unread' }}"
                         data-state="{{ $rec->is_read ? 'read' : 'unread' }}"
                         style="border-left-color: {{ $rec->is_read ? '#cbd5e1' : $tMeta['color'] }};">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap;">
                            <div style="display: flex; gap: 12px; align-items: flex-start; flex: 1; min-width: 240px;">
                                <div style="width: 42px; height: 42px; border-radius: 10px; background: {{ $tMeta['bg'] }}; color: {{ $tMeta['color'] }}; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="material-icons">{{ $notif->resolvedIcon() }}</i>
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 4px;">
                                        <span class="inbox-badge" style="background: {{ $tMeta['bg'] }}; color: {{ $tMeta['color'] }};">{{ $tMeta['label'] }}</span>
                                        <span class="inbox-badge" style="background: {{ $pMeta['bg'] }}; color: {{ $pMeta['color'] }};">{{ $pMeta['label'] }}</span>
                                        <span class="inbox-state-pill inbox-badge" style="background: {{ $rec->is_read ? '#dcfce7' : '#fff3e0' }}; color: {{ $rec->is_read ? '#15803d' : '#c2410c' }};">
                                            <i class="material-icons">{{ $rec->is_read ? 'verified_user' : 'mail_outline' }}</i>
                                            <span class="inbox-state-text">{{ $rec->is_read ? 'Leída (' . $rec->formattedReadAt() . ')' : 'Sin confirmar' }}</span>
                                        </span>
                                    </div>
                                    <h6 style="margin: 2px 0 6px 0; font-weight: 700; color: #0f172a; font-size: 15px;">
                                        <a href="{{ route('backoffice.notification.show', $notif->id) }}" style="color: #0f172a;">{{ $notif->title }}</a>
                                    </h6>
                                    <div style="font-size: 13.5px; color: #334155; line-height: 1.55;">
                                        {!! nl2br(e($notif->message)) !!}
                                    </div>
                                    <div style="font-size: 11.5px; color: #94a3b8; margin-top: 8px;">
                                        De: <strong>{{ optional($notif->sender)->fullname ?: 'Administración' }}</strong>
                                        · {{ $notif->created_at ? $notif->created_at->diffForHumans() : '' }}
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 6px; align-items: flex-end;">
                                @if(!$rec->is_read)
                                    <button type="button"
                                            class="btn btn-small waves-effect waves-light btn-inbox-confirm"
                                            data-url="{{ route('backoffice.notification.read', $notif->id) }}"
                                            style="background: #6EB04F; border-radius: 8px; text-transform: none; font-weight: 600;">
                                        <i class="material-icons left">done_all</i>Confirmar lectura
                                    </button>
                                @endif
                                @if($notif->action_url)
                                    <a href="{{ $notif->action_url }}" target="_blank" rel="noopener noreferrer" class="btn-flat btn-small" style="color: {{ $tMeta['color'] }}; font-weight: 600; text-transform: none;">
                                        <i class="material-icons right tiny">open_in_new</i>{{ $notif->action_label ?: 'Abrir enlace' }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="center-align" style="padding: 45px 20px; color: #64748b;">
                        <i class="material-icons" style="font-size: 54px; color: #cbd5e1;">notifications_none</i>
                        <h6 style="color: #475569; font-weight: 600;">No tienes notificaciones registradas</h6>
                        <p style="font-size: 13px; margin: 4px 0 0 0;">Cuando recibas comunicados o avisos aparecerán aquí.</p>
                    </div>
                @endforelse
            </div>
        @endif
    </div>
</div>
@endsection

@section('foot')
<script>
    $(document).ready(function () {
        $('.inbox-tab-btn').on('click', function () {
            $('.inbox-tab-btn').removeClass('active');
            $(this).addClass('active');
            var filter = $(this).data('filter');
            $('#inbox-list .inbox-item').each(function () {
                var st = $(this).data('state');
                $(this).toggle(filter === 'all' || st === filter);
            });
        });

        $('body').on('click', '.btn-inbox-confirm', function () {
            var btn = $(this);
            var item = btn.closest('.inbox-item');
            btn.prop('disabled', true);
            $.ajax({
                url: btn.data('url'),
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (resp) {
                    if (resp.success) {
                        item.removeClass('unread').addClass('read').attr('data-state', 'read').data('state', 'read');
                        item.css('border-left-color', '#cbd5e1');
                        item.find('.inbox-state-pill').css({ background: '#dcfce7', color: '#15803d' });
                        item.find('.inbox-state-pill i').text('verified_user');
                        item.find('.inbox-state-text').text('Leída (' + resp.read_at + ')');
                        btn.remove();
                        $('#inbox-unread-counter').text(resp.unread_count);
                        if (typeof window.cmiUpdateNotificationBadges === 'function') {
                            window.cmiUpdateNotificationBadges(resp.unread_count);
                        }
                        M.toast({ html: 'Lectura confirmada', classes: 'green darken-1' });
                    }
                },
                error: function () {
                    btn.prop('disabled', false);
                    M.toast({ html: 'No se pudo confirmar la lectura', classes: 'red darken-1' });
                }
            });
        });

        $('#btn-inbox-mark-all').on('click', function () {
            var btn = $(this);
            btn.prop('disabled', true);
            $.ajax({
                url: btn.data('url'),
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (resp) {
                    if (resp.success) {
                        window.location.reload();
                    }
                },
                error: function () {
                    btn.prop('disabled', false);
                }
            });
        });
    });
</script>
@endsection
