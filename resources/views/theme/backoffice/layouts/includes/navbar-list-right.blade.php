@php
    $__navUnreadCount = 0;
    if (auth()->check() && \App\Models\SystemNotification::tablesReady()) {
        $__navUnreadCount = \App\Models\SystemNotification::unreadCountForUser(auth()->user());
    }
@endphp
<ul class="navbar-list right black">
    <li class="dropdown-language"><a class="waves-effect waves-block waves-light translation-button" href="#" data-target="translation-dropdown"><span class="flag-icon flag-icon-co"></span></a></li>
    <li class="hide-on-med-and-down"><a class="waves-effect waves-block waves-light toggle-fullscreen" href="javascript:void(0);"><i class="material-icons">settings_overscan</i></a></li>
    <li class="hide-on-large-only search-input-wrapper"><a class="waves-effect waves-block waves-light search-button" href="javascript:void(0);"><i class="material-icons">search</i></a></li>
    <li>
        <a class="waves-effect waves-block waves-light notification-button" href="javascript:void(0);" data-target="notifications-dropdown" title="Notificaciones">
            <i class="material-icons">notifications_none<small class="notification-badge cmi-notif-unread-badge" style="{{ $__navUnreadCount > 0 ? '' : 'display:none;' }}">{{ $__navUnreadCount }}</small></i>
        </a>
    </li>
    <li><a class="waves-effect waves-block waves-light profile-button" href="javascript:void(0);" data-target="profile-dropdown"><span class="avatar-status avatar-online">
    @if(@Auth::user()->photo != NULL)
        <img src="{{ url('images/users/photos/'.@Auth::user()->photo) }}" alt="{{ @Auth::user()->fullname }}" title="{{ @Auth::user()->fullname }}" class="z-depth-2 circle" height="80" width="80" />
    @else
        <img src="{{ url('images/users/photos/photo_default.jpg') }}" alt="{{ @Auth::user()->fullname }}" title="{{ @Auth::user()->fullname }}" class="z-depth-2 circle" height="80" width="80" />
    @endif
    <i></i></span></a></li>
    <li><a class="waves-effect waves-block waves-light sidenav-trigger" href="#" data-target="slide-out-right"><i class="material-icons">format_indent_increase</i></a></li>
</ul>
