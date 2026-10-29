@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Usuarios')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Listar usuarios</a></li>
    <li class="breadcrumb-item active">Mostrar usuario</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.create') }}">Crear usuario</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.edit', $user) }}">Editar usuario</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.import') }}">Importar usuarios</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.export') }}">Exportar usuarios</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Generar PDF</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar usuarios</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <fieldset class="border p-1">
                            <legend class="w-auto"><h6>&nbsp;&nbsp;&nbsp;{{ __(' Datos de usuario ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                            <div class="row">
                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Foto Pública:</strong>
                                    <br />
                                    @if ($user->photo != NULL)
                                        <img src="{{ url('images/users/photos/'.$user->photo) }}" data-caption="{{ $user->name.' '.$user->last_name }}" class="responsive-img" height="80" style="width: auto !important; height: 80px !important;" border="1" />
                                    @else
                                        <img src="{{ url('images/users/photos/photo_default.jpg') }}" data-caption="{{ $user->name.' '.$user->last_name }}" class="responsive-img" height="80" style="width: auto !important; height: 80px !important;" border="1" />
                                    @endif
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Tipo Persona:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->typepeople->name }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Celular:</strong>
                                    <br />
                                    <span style="font-size:14px;"><a href="tel:{{ $user->phone }}" style="color:black;" target="_blank">{{ $user->phone }}</a></span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Email:</strong>
                                    <br />
                                    <span style="font-size:14px;"><a href="mailto:{{ $user->email }}" style="color:black;" target="_blank">{{ $user->email }}</a></span>
                                </div>
                            </div>
                        </fieldset>
                        <p>&nbsp;</p>
                        <fieldset class="border p-1">
                            <legend class="w-auto"><h6>&nbsp;&nbsp;&nbsp;{{ __(' Información básica ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                            <div class="row">
                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Nombres:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->name }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Apellidos:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->last_name }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Fecha Nacimiento:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->happy() }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Edad Actual:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->age() }}</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Género:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->gender->name }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Tipo Documento:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->typedocument->name }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Número Documento:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->document }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">País Documento:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->countrydocument->name }}</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Departamento Documento:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->statedocument->name }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Ciudad Documento:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->citydocument->name }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Dirección Domicilio:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->address }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">País Domicilio:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->country->name }}</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Departamento Domicilio:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->state->name }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Ciudad Domicilio:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->city->name }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Código Postal:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->zipcode }}</span>
                                </div>

                                <div class="input-field col s12 m10 l3">
                                    <strong style="font-size:16px; font-weight:bold;">Descripción:</strong>
                                    <br />
                                    <span style="font-size:14px;">{{ $user->description }}</span>
                                </div>
                            </div>
                        </fieldset>
	              	</div>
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
