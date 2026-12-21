@php
    $__navUnreadCount = 0;
    if (auth()->check() && \App\Models\SystemNotification::tablesReady()) {
        $__navUnreadCount = \App\Models\SystemNotification::unreadCountForUser(auth()->user());
    }
    $__authUser = auth()->user();
    $__firstName = $__authUser ? trim(explode(' ', (string) ($__authUser->fullname ?: $__authUser->name))[0]) : 'Usuario';
@endphp
<ul class="navbar-list right">
    <li class="hide-on-med-and-down">
        <a class="waves-effect waves-light toggle-fullscreen" href="javascript:void(0);" title="Pantalla completa">
            <i class="material-icons">fullscreen</i>
        </a>
    </li>
    <li>
        <a class="waves-effect waves-light notification-button" href="javascript:void(0);" data-target="notifications-dropdown" title="Notificaciones">
            <i class="material-icons">notifications_none<small class="notification-badge cmi-notif-unread-badge" style="{{ $__navUnreadCount > 0 ? '' : 'display:none;' }}">{{ $__navUnreadCount }}</small></i>
        </a>
    </li>
    <li>
        <a class="waves-effect waves-light profile-button" href="javascript:void(0);" data-target="profile-dropdown" title="{{ optional($__authUser)->fullname }}">
            <span class="avatar-status avatar-online">
                @if(optional($__authUser)->photo)
                    <img src="{{ url('images/users/photos/' . $__authUser->photo) }}" alt="{{ $__authUser->fullname }}" class="circle" />
                @else
                    <img src="{{ url('images/users/photos/photo_default.jpg') }}" alt="{{ optional($__authUser)->fullname }}" class="circle" />
                @endif
                <i></i>
            </span>
            <span class="cmi-profile-name-chip hide-on-med-and-down">{{ $__firstName }}</span>
            <i class="material-icons hide-on-med-and-down" style="font-size:16px !important;margin-left:-4px;">expand_more</i>
        </a>
    </li>
    <li>
        <a class="waves-effect waves-light sidenav-trigger" href="javascript:void(0);" data-target="slide-out-right" title="Centro de accesos rápidos">
            <i class="material-icons">widgets</i>
        </a>
    </li>
</ul>
