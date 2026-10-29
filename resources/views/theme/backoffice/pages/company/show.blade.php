@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Compañías')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.company.index') }}" class="black-text">Compañías</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.company.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.company.edit', $company) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.company.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.company.export') }}">Exportar</a></li>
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
                        @if ($company->short_logo != NULL)
                            <img src="{{ url('images/companies/images/short_logo/'.$company->short_logo) }}" class="z-depth-2" style="width:auto; height:100px;"/>
                        @else
                            <img src="{{ url('images/companies/images/image_default.png') }}" class="z-depth-2" style="width:auto; height:100px;"/>
                        @endif
                    </a>
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $company->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $company->description }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;Nit:</span>
                        <span class="users-view-id black-text">{{ $company->nit }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="app-email.html" class="btn-small btn-light-green"><i class="material-icons">mail_outline</i></a>
                <a href="{{ route('backoffice.company.edit', $company) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $company->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $company->updated_at }}</td>
                            </tr>
                            <tr>
                                <td>Estado:</td>
                                <td><span class=" users-view-status chip green lighten-5 green-text">Activo</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="row">
                <div class="col s12">
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información de la Compañía</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Compañía:</td>
                                <td>{{ $company->name }}</td>
                            </tr>
                            <tr>
                                <td>Prefijo:</td>
                                <td>{{ $company->slug }}</td>
                            </tr>
                            <tr>
                                <td>Nit:</td>
                                <td>{{ $company->nit }}</td>
                            </tr>
                            <tr>
                                <td>Eslogan:</td>
                                <td>{{ $company->slogan }}</td>
                            </tr>
                            <tr>
                                <td>Sede:</td>
                                <td>{{ $company->type_company->name }}</td>
                            </tr>
                            <tr>
                                <td>Contacto:</td>
                                <td>{{ $company->contact_user->fullname }}</td>
                            </tr>
                            <tr>
                                <td>País:</td>
                                <td>{{ $company->country->country_name }}</td>
                            </tr>
                            <tr>
                                <td>Departamento:</td>
                                <td>{{ $company->state->state_name }}</td>
                            </tr>
                            <tr>
                                <td>Ciudad:</td>
                                <td>{{ $company->city->city_name }}</td>
                            </tr>
                            <tr>
                                <td>Dirección Completa:</td>
                                <td>{{ $company->type_direction->name.' '.$company->complemento.' '.$company->numeral.' '.$company->stripe.' '.$company->address }}</td>
                            </tr>
                            <tr>
                                <td>Latitud:</td>
                                <td>{{ $company->latitude }}</td>
                            </tr>
                            <tr>
                                <td>Longitud:</td>
                                <td>{{ $company->longitude }}</td>
                            </tr>
                            <tr>
                                <td>Link Mapa:</td>
                                <td><a href="{{ $company->map_link }}" target="_blank">{{ $company->map_link }}</a></td>
                            </tr>
                            <tr>
                                <td>Código Mapa:</td>
                                <td>{{ $company->map_code }}</td>
                            </tr>
                            <tr>
                                <td>Mapa:</td>
                                <td>{!! $company->map_code !!}</td>
                            </tr>
                            <tr>
                                <td>Celular:</td>
                                <td><a href="tel:57{{ $company->phone }}" target="_blank">{{ $company->phone }}</a></td>
                            </tr>
                            <tr>
                                <td>Email:</td>
                                <td><a href="mailto:{{ $company->email }}" target="_blank">{{ $company->email }}</a></td>
                            </tr>
                            <tr>
                                <td>Sitio Web:</td>
                                <td><a href="https://{{ $company->url }}" target="_blank">{{ $company->url }}</a></td>
                            </tr>
                            <tr>
                                <td>Código Postal:</td>
                                <td>{{ $company->zipcode }}</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $company->description }}</td>
                            </tr>
                            <tr>
                                <td>Rut</td>
                                <td>
                                    <iframe width="400" height="400" src="https://docs.google.com/viewer?url={{ url('archives/companies/archives/rut/'.$company->rut.'&embedded=true') }}"  frameborder="0"></iframe><br />
                                    @if ($company->rut != NULL)
                                    <a href="{{ url('archives/companies/archives/rut/'.$company->rut) }}" target="_blank">Abrir Rut en otra página</a>
                                    @else
                                    <span>No se cargo Rut</span>
                                    @endif</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $company->description }}</td>
                            </tr>
                            <tr>
                                <td>Logo1</td>
                                <td>
                                    @if ($company->long_logo != NULL)
                                    <img src="{{ url('images/companies/images/long_logo/'.$company->long_logo) }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @else
                                    <img src="{{ url('images/companies/images/image_default.png') }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @endif</td>
                            </tr>
                            <tr>
                                <td>Logo2</td>
                                <td>
                                    @if ($company->short_logo != NULL)
                                    <img src="{{ url('images/companies/images/short_logo/'.$company->short_logo) }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @else
                                    <img src="{{ url('images/companies/images/image_default.png') }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @endif</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<form method="post" action="{{ route('backoffice.company.destroy', $company) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este compañía?",
                text: "Esta acción no se puede deshacer",
                type: "warning",
                showCancelButton: true,
                closeOnConfirm: false,
                showLoaderOnConfirm: true,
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
