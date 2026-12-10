@php
    $__dropUnread = 0;
    $__dropItems = collect();
    $__dropCanManage = false;
    if (auth()->check()) {
        $__dropCanManage = auth()->user()->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
        ]);
        if (\App\Models\SystemNotification::tablesReady()) {
            $__dropUnread = \App\Models\SystemNotification::unreadCountForUser(auth()->user());
            $__dropItems = \App\Models\SystemNotificationRecipient::with('notification')
                ->where('user_id', auth()->id())
                ->whereHas('notification', function ($q) {
                    $q->published();
                })
                ->orderBy('is_read', 'ASC')
                ->orderBy('created_at', 'DESC')
                ->take(5)
                ->get();
        }
    }
@endphp
<ul class="dropdown-content" id="notifications-dropdown" style="min-width: 320px;">
    <li>
        <h6>
            {{ __('NOTIFICACIONES') }}
            <span class="new badge cmi-notif-unread-badge" data-badge-caption="nuevas" style="background-color: #6EB04F; {{ $__dropUnread > 0 ? '' : 'display:none;' }}">{{ $__dropUnread }}</span>
        </h6>
    </li>
    <li class="divider"></li>
    @forelse($__dropItems as $__rec)
        @php
            $__n = $__rec->notification;
            if (!$__n) continue;
            $__tm = $__n->typeMeta();
        @endphp
        <li style="{{ !$__rec->is_read ? 'background: #f0fdf4;' : '' }}">
            <a class="black-text" href="{{ route('backoffice.notification.show', $__n->id) }}" style="white-space: normal; line-height: 1.35;">
                <span class="material-icons icon-bg-circle small" style="background: {{ $__tm['color'] }}; color: #fff;">{{ $__n->resolvedIcon() }}</span>
                <strong style="font-weight: {{ !$__rec->is_read ? '700' : '500' }};">{{ \Illuminate\Support\Str::limit($__n->title, 42) }}</strong>
                @if(!$__rec->is_read)
                    <span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:#6EB04F;margin-left:4px;"></span>
                @endif
            </a>
            <time class="media-meta grey-text darken-2">{{ $__n->created_at ? $__n->created_at->diffForHumans() : '' }}</time>
        </li>
    @empty
        <li style="padding: 14px 16px; text-align: center;">
            <span class="grey-text" style="font-size: 13px;">No tienes notificaciones pendientes</span>
        </li>
    @endforelse
    <li class="divider"></li>
    <li>
        <a class="green-text text-darken-2 center-align" href="{{ route('backoffice.notification.inbox') }}" style="font-weight: 600;">
            Ver todas mis notificaciones
        </a>
    </li>
    @if($__dropCanManage)
        <li>
            <a class="blue-text text-darken-2 center-align" href="{{ route('backoffice.notification.index') }}" style="font-weight: 600;">
                Gestionar / Crear Notificaciones
            </a>
        </li>
    @endif
</ul>
