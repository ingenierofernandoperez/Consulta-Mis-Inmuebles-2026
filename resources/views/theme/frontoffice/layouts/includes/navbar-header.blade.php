@php
    $brandCmi = (isset($navCmi) && is_object($navCmi)) ? $navCmi : ((isset($cmi) && is_object($cmi)) ? $cmi : null);
    $brandLogo = optional($brandCmi)->long_logo;
    $brandName = optional($brandCmi)->name ?: config('app.name', 'Consulta Mis Inmuebles S.A.S.');
@endphp
<div class="navbar-header">
    <div class="navbar-brand nav" id="brand">
        <a href="{{ url('/') }}" title="{{ $brandName }}">
            @if($brandLogo)
                <img src="{{ url('images/agencies/long_logo/' . $brandLogo) }}" class="img-responsive" alt="{{ $brandName }}" title="{{ $brandName }}" />
            @else
                <span style="font-size:18px;font-weight:900;color:#14532d;letter-spacing:-0.01em;">{{ $brandName }}</span>
            @endif
        </a>
    </div>
    <button class="navbar-toggle cmi-nav-toggle" type="button" data-toggle="collapse" data-target=".bs-navbar-collapse" aria-label="Abrir menú de navegación">
        <span class="sr-only">Abrir menú</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
    </button>
</div>
