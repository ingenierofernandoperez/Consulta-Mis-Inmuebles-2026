<div class="breadcrumbs-inline pt-3 pb-1" id="breadcrumbs-wrapper">
    <div class="container">
      <div class="row">
        <div class="col s10 m6 l6 breadcrumbs-left">
          <h5 class="breadcrumbs-title mt-0 mb-0 display-inline hide-on-small-and-down"><span>@yield('title')</span></h5>
          <ol class="breadcrumbs mb-0">
            @yield('breadcrumbs-inline')
          </ol>
        </div>
        <div class="col s2 m6 l6"><a class="btn btn-floating dropdown-settings waves-effect waves-light breadcrumbs-btn right" href="#!" data-target="dropdown1"><i class="material-icons green">expand_more</i><i class="material-icons right">arrow_drop_down</i></a>
          <ul class="dropdown-content" id="dropdown1" tabindex="0">
            @yield('dropdowns')
          </ul>
        </div>
      </div>
    </div>
</div>
