<!-- ADMINISTRADOR -->
@if(auth()->check() && auth()->user()->has_role(config('app.administrador_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li class="active bold"><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">settings_input_svideo</i><span class="menu-title" data-i18n="Administración">Administración</span></a>
            <div class="collapsible-body">
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li><a href="{{ route('backoffice.agency.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Agencias">Agencias</span></a></li>
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">person</i><span data-i18n="Personas">Personas</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
                                <li><a href="{{ route('backoffice.role.index') }}"><i class="material-icons iconosGrandes">security</i><span data-i18n="Roles">Roles</span></a></li>
                                <li><a href="{{ route('backoffice.permission.index') }}"><i class="material-icons iconosGrandes">rowing</i><span data-i18n="Permisos">Permisos</span></a></li>
                                <li><a href="{{ Route::has('backoffice.position.index') ? route('backoffice.position.index') : url('/administracion/position') }}"><i class="material-icons iconosGrandes">lightbulb_outline</i><span data-i18n="Cargos">Cargos</span></a></li>
                                <li><a href="{{ route('backoffice.speciality.index') }}"><i class="material-icons iconosGrandes">lightbulb_outline</i><span data-i18n="Especialidades">Especialidades</span></a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="bold"><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">home</i><span class="menu-title" data-i18n="Inmobiliaria">Inmobiliaria</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                                <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">settings</i><span data-i18n="Acción">Acción</span></a>
                                    <div class="collapsible-body">
                                        <ul class="collapsible" data-collapsible="accordion">
                                            <li><a href="{{-- route('backoffice.advertising.index') --}}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Publicidad">Publicidad</span></a></li>
                                            <li><a href="{{ route('backoffice.management.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Gestión">Gestión</span></a></li>
                                            <li><a href="{{ route('backoffice.lease.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Arrendamientos">Arrendamientos</span></a></li>
                                            <li><a href="{{ route('backoffice.sale.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Ventas">Ventas</span></a></li>
                                            <li><a href="{{ route('backoffice.swap.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Permutas">Permutas</span></a></li>
                                            <li><a href="{{-- route('backoffice.brokerage.index') --}}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Corretajes">Corretajes</span></a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
                                <li><a href="{{ route('backoffice.survey.index') }}"><i class="material-icons iconosGrandes">assignment</i><span data-i18n="encuestas">Encuestas</span></a></li>
                                <li><a href="{{ route('backoffice.category.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="categorías">Categorías</span></a></li>
                                <li><a href="{{ route('backoffice.status.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Estados">Estados</span></a></li>
                                <li><a href="{{ route('backoffice.bank.index') }}"><i class="material-icons iconosGrandes">account_balance</i><span data-i18n="Bancos">Bancos</span></a></li>
                                <li><a href="{{ route('backoffice.stratum.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Estratos">Estratos</span></a></li>
                                <li><a href="{{ route('backoffice.condition.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Condiciones">Condiciones</span></a></li>
                                <li><a href="{{ route('backoffice.tag.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Etiquetas">Etiquetas</span></a></li>
                                <li><a href="{{ route('backoffice.zone.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Zonas">Zonas</span></a></li>
                                <li><a href="{{ route('backoffice.currency.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Monedas">Monedas</span></a></li>
                                <li><a href="{{ route('backoffice.typearea.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo Áreas">Tipo Áreas</span></a></li>
                                <li><a href="{{ route('backoffice.socialnetwork.index') }}"><i class="material-icons iconosGrandes">network_wifi</i><span data-i18n="Redes Sociales">Redes Sociales</span></a></li>
                                <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Atributos">Atributos</span></a>
                                    <div class="collapsible-body">
                                        <ul class="collapsible" data-collapsible="accordion">
                                            <li><a href="{{ route('backoffice.internalattribute.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Internos">Internos</span></a></li>
                                            <li><a href="{{ route('backoffice.externalattribute.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Externos">Externos</span></a></li>
                                            <li><a href="{{ route('backoffice.industryattribute.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Sectores">Sectores</span></a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo y Inventarios">Tipos e Inventarios</span></a>
                                    <div class="collapsible-body">
                                        <ul class="collapsible" data-collapsible="accordion">
                                            <li><a href="{{ route('backoffice.typeinventory.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo de Inventarios">Tipo de Inventarios</span></a></li>
                                            <li><a href="{{ route('backoffice.inventory.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Inventarios">Inventarios</span></a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo y Comisiones">Tipo y Comisiones</span></a>
                                    <div class="collapsible-body">
                                        <ul class="collapsible" data-collapsible="accordion">
                                            <li><a href="{{ route('backoffice.typecommission.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo Comisiones">Tipo Comisiones</span></a></li>
                                            <li><a href="{{ route('backoffice.commission.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Comisiones">Comisiones</span></a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo y Publicaciones">Tipo y Publicaciones</span></a>
                                    <div class="collapsible-body">
                                        <ul class="collapsible" data-collapsible="accordion">
                                            <li><a href="{{ route('backoffice.typepublication.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo de Publicaciones">Tipo Publicaciones</span></a></li>
                                            <li><a href="{{ route('backoffice.publication.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Publicaciones">Publicaciones</span></a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo y Notificaciones">Tipo y Notificaciones</span></a>
                                    <div class="collapsible-body">
                                        <ul class="collapsible" data-collapsible="accordion">
                                            <li><a href="{{ route('backoffice.typenotification.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo Notificaciones">Tipo Notificaciones</span></a></li>
                                            <li><a href="{{ route('backoffice.notification.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Notificaciones">Notificaciones</span></a></li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">star</i><span data-i18n="Servicios">Servicios</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.typeservice.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipos de Servicios">Tipos</span></a></li>
                                <li><a href="{{ route('backoffice.service.index') }}"><i class="material-icons iconosGrandes">star</i><span data-i18n="Servicios">Servicios</span></a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">store</i><span data-i18n="Agencias">Agencias</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.typeagency.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipos de Agencias">Tipos</span></a></li>
                                <li><a href="{{ route('backoffice.agency.index') }}"><i class="material-icons iconosGrandes">store</i><span data-i18n="Agencias">Agencias</span></a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">store</i><span data-i18n="Banner">Glosario</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.typeglossary.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipos de Glosario">Tipos</span></a></li>
                                <li><a href="{{ route('backoffice.glossary.index') }}"><i class="material-icons iconosGrandes">store</i><span data-i18n="Glosario">Glosario</span></a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">help_outline</i><span data-i18n="FAQ">FAQ</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.faq.index') }}"><i class="material-icons iconosGrandes">format_list_bulleted</i><span data-i18n="FAQ">FAQ</span></a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">mail_outline</i><span data-i18n="Suscripciones">Suscripciones</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.subscription.index') }}"><i class="material-icons iconosGrandes">format_list_bulleted</i><span data-i18n="Suscripciones">Suscripciones</span></a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">attach_money</i><span data-i18n="Financiero">Financiero</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.cashreceipt.index') }}"><i class="material-icons iconosGrandes">receipt</i><span data-i18n="Recibos de Caja">Recibos de Caja</span></a></li>
                                <li><a href="{{ route('backoffice.paymentgateway.index') }}"><i class="material-icons iconosGrandes">payment</i><span data-i18n="Pasarelas de Pago">Pasarelas de Pago</span></a></li>
                                <li><a href="{{ route('backoffice.payment.index') }}"><i class="material-icons iconosGrandes">account_balance_wallet</i><span data-i18n="Recaudos">Recaudos</span></a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">store</i><span data-i18n="Banner">Banner</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.typebanner.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipos de Banner">Tipos</span></a></li>
                                <li><a href="{{ route('backoffice.banner.index') }}"><i class="material-icons iconosGrandes">store</i><span data-i18n="Banner">Banner</span></a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </li>
        <li class="bold"><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">store</i><span class="menu-title" data-i18n="Tienda">Tienda</span></a>
            <div class="collapsible-body">
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li><a href="{{ route('backoffice.product.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Productos">Productos</span></a>
                    </li>
                    <li><a href="{{ route('backoffice.typeproduct.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Categorías">Categorías</span></a>
                    </li>
                    <li><a href=""><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Atributos">Atributos</span></a>
                    </li>
                    <li><a href=""><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Etiquetas">Etiquetas</span></a>
                    </li>
                    <li><a href=""><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Comentarios">Comentarios</span></a>
                    </li>
                </ul>
            </div>
        </li>
        <li class="bold"><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">settings</i><span class="menu-title" data-i18n="Parámetros">Parámetros</span></a>
            <div class="collapsible-body">
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo y Entidades">Tipo y Formularios</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.typeform.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo Formularios">Tipo Formularios</span></a></li>
                                <li><a href="{{ route('backoffice.form.index') }}"><i class="material-icons iconosGrandes">storage</i><span data-i18n="Formularios">Formularios</span></a></li>
                            </ul>
                        </div>
                    </li>
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">location_on</i><span data-i18n="Localides">Localides</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.country.index') }}"><i class="material-icons iconosGrandes">flag</i><span data-i18n="Países">Países</span></a></li>
                                <li><a href="{{ route('backoffice.state.index') }}"><i class="material-icons iconosGrandes">flag</i><span data-i18n="Departamentos">Departamentos</span></a></li>
                                <li><a href="{{ route('backoffice.city.index') }}"><i class="material-icons iconosGrandes">flag</i><span data-i18n="Ciudades">Ciudades</span></a></li>
                                <li><a href="{{ route('backoffice.inspection.index') }}"><i class="material-icons iconosGrandes">flag</i><span data-i18n="Corregimientos">Corregimientos</span></a></li>
                                <li><a href="{{ route('backoffice.neighborhood.index') }}"><i class="material-icons iconosGrandes">explore</i><span data-i18n="Barrios">Barrios</span></a></li>
                                <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo y Entidades">Tipo y Complejos</span></a>
                                    <div class="collapsible-body">
                                        <ul class="collapsible" data-collapsible="accordion">
                                            <li><a href="{{ route('backoffice.typecomplex.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo Complejos">Tipo Complejos</span></a></li>
                                            <li><a href="{{ route('backoffice.complex.index') }}"><i class="material-icons iconosGrandes">storage</i><span data-i18n="Complejos">Complejos</span></a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li><a href="{{ route('backoffice.typedirection.index') }}"><i class="material-icons iconosGrandes">location_searching</i><span data-i18n="Tipo Dirección">Tipo Dirección</span></a></li>
                            </ul>
                        </div>
                    </li>
                    <li><a href="{{ route('backoffice.gender.index') }}"><i class="material-icons iconosGrandes">wc</i><span data-i18n="Géneros">Géneros</span></a></li>
                    <li><a href="{{ route('backoffice.typeperiod.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo de Períodos">Tipo de Períodos</span></a></li>
                    <li><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo y Entidades">Tipo y Entidades</span></a>
                        <div class="collapsible-body">
                            <ul class="collapsible" data-collapsible="accordion">
                                <li><a href="{{ route('backoffice.typeentity.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Tipo Entidades">Tipo Entidades</span></a></li>
                                <li><a href="{{ route('backoffice.entity.index') }}"><i class="material-icons iconosGrandes">storage</i><span data-i18n="Entidades">Entidades</span></a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </li>
        <li class="bold"><a class="collapsible-header waves-effect waves-green" href="JavaScript:void(0)"><i class="material-icons iconosGrandes">dvr</i><span class="menu-title" data-i18n="Noticias">Noticias</span></a>
            <div class="collapsible-body">
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li class="{!! url()->current() == (route('backoffice.post.index')) ? 'active' : '' !!}"><a href="{{ route('backoffice.post.index') }}" class="{!! url()->current() == (route('backoffice.post.index')) ? 'active' : '' !!}"><i class="material-icons">more_vert</i><span data-i18n="Noticias">Noticias</span></a></li>
                    <li><a href="{{ route('backoffice.categorypost.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Categorías">Categorías</span></a></li>
                    <li><a href="{{ route('backoffice.attributepost.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Atributos">Atributos</span></a></li>
                    <li><a href="{{ route('backoffice.tagpost.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Etiquetas">Etiquetas</span></a></li>
                    <li><a href="{{ route('backoffice.commentpost.index') }}"><i class="material-icons iconosGrandes">more_vert</i><span data-i18n="Comentarios">Comentarios</span></a></li>
                </ul>
            </div>
        </li>
        <li class="bold"><a class="waves-effect waves-green" href="{{ route('backoffice.pqrsf.index') }}"><i class="material-icons iconosGrandes">support_agent</i><span class="menu-title" data-i18n="PQRSF">Atención al Cliente</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
        <li class="{!! url()->current() == (url('https://consultamisinmuebles.com')) ? 'active' : '' !!}"><a href="{{ url('https://consultamisinmuebles.com') }}" class="{!! url()->current() == (url('https://consultamisinmuebles.com')) ? 'active' : '' !!}"><i class="material-icons">web</i><span data-i18n="Sitio&nbsp;Web">Sitio&nbsp;Web</span></a></li>
        <li class="{!! url()->current() == (url('https://consultamisinmuebles.com/depurar')) ? 'active' : '' !!}"><a href="{{ url('https://consultamisinmuebles.com/depurar') }}" class="{!! url()->current() == (url('https://consultamisinmuebles.com/depurar')) ? 'active' : '' !!}"><i class="material-icons">cached</i><span data-i18n="Depurar">Depurar</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- SECRETARIO -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.secretario_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- AGENTE -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.agente_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- CLIENTE -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.cliente_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- REFERENTE -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.referente_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- PROPIETARIO -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.propietario_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- VENDEDOR -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.vendedor_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- COMPRADOR -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.comprador_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- PROFESIONAL -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.profesional_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- AGENCIA -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.agencia_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- CONSTRUCTORA -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.constructora_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
<!-- VISITANTE -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.vsitante_role')))
<aside class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark navbar-full sidenav-active-rounded black">
    <div class="brand-sidebar black">
        <h1 class="logo-wrapper black"><a class="brand-logo darken-1" href="{{ route('backoffice.administracion.show') }}"><img class="hide-on-med-and-down " src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><img class="show-on-medium-and-down hide-on-med-and-up" src="{{ asset('assets/logo.png') }}" style="width:30px; height:30px;" alt="Consulta Mis Inmuebles" title="Consulta Mis Inmuebles"><span class="logo-text hide-on-med-and-down" title="Consulta Mis Inmuebles">Inmobiliaria</span></a><a class="navbar-toggler" href="#"><i class="material-icons iconosGrandes">radio_button_checked</i></a></h1>
      </div>
    <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out" data-menu="menu-navigation" data-collapsible="menu-accordion">
        <li><a href="{{ route('backoffice.user.index') }}"><i class="material-icons iconosGrandes">face</i><span data-i18n="Usuarios">Usuarios</span></a></li>
        <li><a href="{{ route('backoffice.property.index') }}"><i class="material-icons iconosGrandes">location_city</i><span data-i18n="Inmuebles">Inmuebles</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">import_contacts</i><span class="menu-title" data-i18n="Documentación">Documentación</span></a></li>
        <li class="bold"><a class="waves-effect waves-green " href="#" target="_blank"><i class="material-icons iconosGrandes">help_outline</i><span class="menu-title" data-i18n="Soporte">Soporte</span></a></li>
    </ul>
    <div class="navigation-background"></div><a class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only" href="#" data-target="slide-out"><i class="material-icons iconosGrandes">menu</i></a>
</aside>
@endif
