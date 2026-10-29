@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Asignación de Especialidades')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" class="black-text">Asignación de Especialidades</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.edit', $user) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m7">
                <div class="display-flex media">
                    <a href="javascript:void(0);" class="avatar">
                        @if ($user->photo != NULL)
                            <img src="{{ url('images/users/photos/'.$user->photo) }}" class="z-depth-6 circle" height="80" width="80" />
                        @else
                            <img src="{{ url('images/users/photos/photo_default.jpg') }}" class="z-depth-6 circle" height="80" width="80" />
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
            @if(auth()->check() && Auth::user()->has_role(config('app.administrador_role')))
                <a href="{{ route('backoffice.user.assign_role', $user) }}" style="background-color: black; color:white !important;" class="btn-small btn-light-green">Roles</a>
                <a href="{{ route('backoffice.user.assign_permission', $user) }}" style="background-color: green; color:white !important;" class="btn-small btn-light-green">Permisos</a>
            @endif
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
                                <td title="{{ $user->created_at->diffForHumans() }}">{{ $user->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td title="{{ $user->updated_at->diffForHumans() }}" class="users-view-latest-activity black-text">{{ $user->updated_at }}</td>
                            </tr>
                            <tr>
                                <td>Verificado:</td>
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
                    <h6 class="green-text"><strong>{{ __('Roles de Usuarios') }}</strong></h6><br />
                    <form method="post" action="{{ route('backoffice.user.speciality_assignment', $user) }}">
                        {{ csrf_field() }}
                        @foreach($specialities as $speciality)
                        <p>
                          <label for="{{ $speciality->id }}">
                            <input type="checkbox" class="filled-in" id="{{ $speciality->id }}" name="specialities[]" value="{{ $speciality->id }}" @if(isset($user) && $user->has_role($speciality->id)) checked @endif />
                            <span>{{ $speciality->name }}</span>
                          </label>
                        </p>
                        @endforeach
                        <div class="row" align="right">
                            <div class="input-field col x12 s10 m6 l4">
                                <button class="btn waves-effect waves-light right" type="submit">Asignar
                                    <i class="material-icons right">send</i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<form method="post" action="{{ route('backoffice.user.destroy', $user) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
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
    <script type="text/javascript">
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este usuario?",
                text: "Esta acción no se puede deshacer",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                cancelButtonText: "No, cancelar",
            }).then((result) => {
                if(result.value) {
                    document.delete_form.submit();
                }else{
                    swal(
                        'Operación cancelada',
                        'Registro no eliminado',
                        'error'
                    )
                }
            });
        }
        </script>
@endsection
