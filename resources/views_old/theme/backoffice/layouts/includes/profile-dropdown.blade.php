<ul class="dropdown-content" id="profile-dropdown">
    <li><a class="grey-text text-darken-1" href="{{ route('backoffice.user.profile') }}"><i class="material-icons">person_outline</i> Perfíl</a></li>
    <li><a class="grey-text text-darken-1" href="app-chat.html"><i class="material-icons">chat_bubble_outline</i> Chat</a></li>
    <li><a class="grey-text text-darken-1" href="page-faq.html"><i class="material-icons">help_outline</i> Ayuda</a></li>
    <li class="divider"></li>
    <li><a class="grey-text text-darken-1" href="user-lock-screen.html"><i class="material-icons">lock_outline</i> Bloquear</a></li>
    <li><a class="grey-text text-darken-1" href="{{ route('logout') }}" onclick ="event.preventDefault(); document.getElementById('logout').submit();"><i class="material-icons">keyboard_tab</i> {{ __('Salir') }}</a></li>
</ul>
<form id="logout" method="POST" action="{{ route('logout') }}" style="display: none;">
    @csrf
</form>
