<div class="breadcrumbs-inline cmi-breadcrumbs-bar" id="breadcrumbs-wrapper">
    <div class="cmi-bc-inner">
        <div class="cmi-bc-left">
            <h5 class="cmi-bc-title">@yield('title')</h5>
            <ol class="breadcrumbs">
                @yield('breadcrumbs-inline')
            </ol>
        </div>
        @hasSection('dropdowns')
            <div>
                <a class="dropdown-settings btn-flat cmi-bc-dropdown-btn" href="#!" data-target="dropdown1">
                    <i class="material-icons" style="font-size:17px;">flash_on</i>
                    <span>Acciones</span>
                    <i class="material-icons" style="font-size:17px;">expand_more</i>
                </a>
                <ul class="dropdown-content" id="dropdown1" tabindex="0">
                    @yield('dropdowns')
                </ul>
            </div>
        @endif
    </div>
</div>
