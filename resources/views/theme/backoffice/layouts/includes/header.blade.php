<div id="fb-root"></div>
<div id="fb-customer-chat" class="fb-customerchat">
</div>
<header class="page-topbar" id="header">
    <div class="navbar navbar-fixed black">
        <nav class="navbar-main navbar-color nav-collapsible sideNav-lock navbar-dark gradient-shadow black">
            <div class="nav-wrapper">
                <div class="header-search-wrapper hide-on-med-and-down"><i class="material-icons">search</i>
                    <input class="header-search-input z-depth-2" type="text" name="Search" placeholder="{{ __('Consultar Aquí') }}" data-search="template-list">
                    <ul class="search-list collection display-none"></ul>
                </div>
                @include('theme.backoffice.layouts.includes.navbar-list-right')
                @include('theme.backoffice.layouts.includes.translation-dropdown')
                @include('theme.backoffice.layouts.includes.notifications-dropdown')
                @include('theme.backoffice.layouts.includes.profile-dropdown')
            </div>
            @include('theme.backoffice.layouts.includes.nav-wrapper')
        </nav>
    </div>
</header>
