@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Usuarios')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" class="black-text">Usuarios</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.edit', $user) }}">Editar</a></li>
    @if(auth()->check() && Auth::user()->has_role(config('app.administrador_role')))
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_role', $user) }}">Asignar roles</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_permission', $user) }}">Asignar permisos</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_speciality', $user) }}">Asignar especialidades</a></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_position', $user) }}">Asignar cargos</a></li>
    <li tabindex="7"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.import') }}">Importar</a></li>
    @endif
    <li tabindex="8"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.export') }}">Exportar</a></li>
    <li tabindex="9"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="10"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m7">
                <div class="display-flex media">
                    <a href="javascript:void(0);" class="avatar">
                        @if ($user->photo != NULL)
                            <img src="{{ url('images/users/photos/'.$user->photo) }}" class="z-depth-2 circle" data-caption="{{ $user->fullname }}" alt="{{ $user->fullname }}" title="{{ $user->fullname }}" height="80" width="80" />
                        @else
                            <img src="{{ url('images/users/photos/photo_default.jpg') }}" class="z-depth-2 circle" data-caption="{{ $user->fullname }}" alt="{{ $user->fullname }}" title="{{ $user->fullname }}" height="80" width="80" />
                        @endif
                    </a>
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $user->fullname }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $user->document }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;ID:</span>
                        <span class="users-view-id black-text">{{ $user->id }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="app-email.html" class="btn-small btn-light-green"><i class="material-icons">mail_outline</i></a>
                <a href="{{ route('backoffice.user.profile', $user) }}" style="background-color: black; color:white !important;" class="btn-small btn-light-green">Perfíl</a>
                <a href="{{ route('backoffice.user.edit', $user) }}" class="btn-small green">Editar</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="row">
                <div class="col s12 m3">
                    <table class="striped">
                        <tbody class="black-text">
                            <tr>
                                <td>Registrado:</td>
                                <td title="{{ $user->createdData() }}">{{ $user->createdData() }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td title="{{ $user->updatedData() }}" class="users-view-latest-activity black-text">{{ $user->updatedData() }}</td>
                            </tr>
                            <tr>
                                <td>Eliminado:</td>
                                <td title="{{ $user->deletedData() }}" class="users-view-latest-activity black-text">{{ $user->deletedData() }}</td>
                            </tr>
                            <tr>
                                <td>Verificado:</td>
                                <td class="users-view-verified black-text">Si</td>
                            </tr>
                            <tr>
                                <td>Activo:</td>
                                <td class="users-view-verified black-text">Si</td>
                            </tr>
                            <tr>
                                <td>Roles:</td>
                                <td class="users-view-role black-text">{{ $user->list_roles() }}</td>
                            </tr>
                            <tr>
                                <td>Estado:</td>
                                <td><span class=" users-view-status chip green lighten-5 green-text">Activo</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col s12 m9">
                    <table class="responsive-table striped">
                        <thead>
                            <tr class="black-text">
                                <th class="green-text">Permiso</th>
                                <th>Listar</th>
                                <th>Mostrar</th>
                                <th>Crear</th>
                                <th>Editar</th>
                                <th>Importar</th>
                                <th>Exportar</th>
                                <th>Imprimir</th>
                                <th>Generar</th>
                                <th>Inactivar</th>
                                <th>Restaurar</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="black-text">
                                <td>Usuarios</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                            </tr>
                            <tr class="black-text">
                                <td>Roles</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                            </tr>
                            <tr class="black-text">
                                <td>Permisos</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                                <td>Si</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="row green lighten-5 border-radius-4 mb-2">
                <div class="col s12 m3 users-view-timeline">
                    <h6 class="green-text m-3">Inmuebles: <span class="black-text">684</span></h6>
                </div>

                <div class="col s12 m3 users-view-timeline">
                    <h6 class="green-text m-3">Publicaciones: <span class="black-text">125</span></h6>
                </div>
                <div class="col s12 m3 users-view-timeline">
                    <h6 class="green-text m-3">Seguidores: <span class="black-text">534</span></h6>
                </div>
                <div class="col s12 m3 users-view-timeline">
                    <h6 class="green-text m-3">Siguiendo: <span class="black-text">256</span></h6>
                </div>
            </div>
            <div class="row">
                <div class="col s12">
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información Personal</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Tipo Persona:</td>
                                <td>{{ $user->typepeople->name }}</td>
                            </tr>
                            <tr>
                                <td>Nombres:</td>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <td>Apellidos:</td>
                                <td>{{ $user->last_name }}</td>
                            </tr>
                            <tr>
                                <td>Género:</td>
                                <td>{{ $user->gender->name }}</td>
                            </tr>
                            <tr>
                                <td>Cumpleaños:</td>
                                <td>{{ $user->happy() }}</td>
                            </tr>
                            <tr>
                                <td>Edad:</td>
                                <td>{{ $user->age() }}</td>
                            </tr>
                            <tr>
                                <td>Email Particular:</td>
                                <td><a href="mailto:{{ $user->email }}" class="green-text" target="_blank">{{ $user->email }}</a></td>
                            </tr>
                            <tr>
                                <td>Celular Particular:</td>
                                <td><a href="tel:{{ $user->phone }}" class="green-text" target="_blank">{{ $user->phone }}</a></td>
                            </tr>
                            <tr>
                                <td>Es WhatsApp:</td>
                                <td>{{ $user->is_whatsapp }}</td>
                            </tr>
                            <tr>
                                <td>Email Corporativo:</td>
                                <td><a href="mailto:{{ $user->email_two }}" class="green-text" target="_blank">{{ $user->email_two }}</a></td>
                            </tr>
                            <tr>
                                <td>Celular Corporativo:</td>
                                <td><a href="tel:{{ $user->phone_two }}" class="green-text" target="_blank">{{ $user->phone_two }}</a></td>
                            </tr>
                            <tr>
                                <td>Es WhatsApp:</td>
                                <td>{{ $user->is_whatsapp_two }}</td>
                            </tr>
                            <tr>
                                <td>Tipo Documento:</td>
                                <td>{{ $user->typedocument->name }}</td>
                            </tr>
                            <tr>
                                <td>Número Documento:</td>
                                <td>{{ $user->document }}</td>
                            </tr>
                            <tr>
                                <td>Dirección Domicilio:</td>
                                <td>{{ $user->address }}</td>
                            </tr>
                            <tr>
                                <td>País Domicilio:</td>
                                <td>{{ $user->country->country_name }}</td>
                            </tr>
                            <tr>
                                <td>Departamento Domicilio:</td>
                                <td>{{ $user->state->state_name }}</td>
                            </tr>
                            <tr>
                                <td>Ciudad Domicilio:</td>
                                <td>{{ $user->city->city_name }}</td>
                            </tr>
                            <tr>
                                <td>Código Postal:</td>
                                <td>{{ $user->zipcode }}</td>
                            </tr>
                            <tr>
                                <td>Tu mejor frase:</td>
                                <td>{{ $user->description }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">link</i> Redes Sociales</h6>
                    <table class="striped">
                        <tbody class="black-text">
                            <tr>
                                <td>Facebook:</td>
                                <td><a href="https://www.facebook.com/consultamisinmuebles" class="black-text">@consultamisinmuebles</a></td>
                            </tr>
                            <tr>
                                <td>Instagram:</td>
                                <td><a href="https://www.instagram.com/consultamisinmuebles" class="black-text">@consultamisinmuebles</a></td>
                            </tr>
                            <tr>
                                <td>Google:</td>
                                <td><a href="#" class="black-text">https://www.google.com/</a></td>
                            </tr>
                            <tr>
                                <td>Youtube:</td>
                                <td><a href="#" class="black-text">https://www.youtube.com/</a></td>
                            </tr>
                            <tr>
                                <td>Twitter:</td>
                                <td><a href="#" class="black-text">https://www.twitter.com/</a></td>
                            </tr>
                        </tbody>
                    </table>
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">center_focus_strong</i> Cargos</h6>
                    <table class="striped">
                        <tbody class="black-text">
                            <tr>
                                <td><a href="#" class="black-text">{{ $user->list_positions() }}</a></td>
                            </tr>
                        </tbody>
                    </table>
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">center_focus_strong</i> Especialidades</h6>
                    <table class="striped">
                        <tbody class="black-text">
                            <tr>
                                <td><a href="#" class="black-text">{{ $user->list_specialities() }}</a></td>
                            </tr>
                        </tbody>
                    </table>
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">language</i> Lenguajes</h6>
                    <table class="striped">
                        <tbody class="black-text">
                            <tr>
                                <td><a href="#" class="black-text">Español</a></td>
                            </tr>
                            <tr>
                                <td><a href="#" class="black-text">Inglés</a></td>
                            </tr>
                            <tr>
                                <td><a href="#" class="black-text">Fránces</a></td>
                            </tr>
                            <tr>
                                <td><a href="#" class="black-text">Alemán</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
    <script type="text/javascript" src="{{ asset('states_document/states_document.js') }}"></script>
    <script type="text/javascript" src="{{ asset('states/states.js') }}"></script>
    <script type="text/javascript" src="{{ asset('cities_document/cities_document.js') }}"></script>
    <script type="text/javascript" src="{{ asset('cities/cities.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $('.datepicker').datepicker();
            $('input#address, textarea#address').characterCounter();
            $('input#description, textarea#description').characterCounter();
        });
    </script>
@endsection
