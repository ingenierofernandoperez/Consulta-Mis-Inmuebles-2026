@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Barrios')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.neighborhood.index') }}" class="black-text">Barrios</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.neighborhood.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.neighborhood.edit', $neighborhood) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.neighborhood.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.neighborhood.export') }}">Exportar</a></li>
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
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $neighborhood->neighborhood_name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $neighborhood->neighborhood_code }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;ID:</span>
                        <span class="users-view-id black-text">{{ $neighborhood->id }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="app-email.html" class="btn-small btn-light-green"><i class="material-icons">mail_outline</i></a>
                <a href="{{ route('backoffice.neighborhood.edit', $neighborhood) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $neighborhood->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $neighborhood->updated_at }}</td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información de la Ciudad</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td><strong>Barrio:</strong></td>
                                <td>{{ $neighborhood->neighborhood_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</strong></td>
                                <td>{{ $neighborhood->neighborhood_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Corregimiento:</strong></td>
                                <td>{{ $neighborhood->inspection->inspection_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</strong></td>
                                <td>{{ $neighborhood->inspection->inspection_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Ciudad:</strong></td>
                                <td>{{ $neighborhood->city->city_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</strong></td>
                                <td>{{ $neighborhood->city->city_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Departamento:</strong></td>
                                <td>{{ $neighborhood->state->state_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</strong></td>
                                <td>{{ $neighborhood->city->state_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Bandera</strong></td>
                                <td>
                                    @if ($neighborhood->city->state->flag != NULL)
                                    <img src="{{ url('images/states/flags/'.$neighborhood->state->flag) }}" class="z-depth-2" width="35" height="20" />
                                    @else
                                    <img src="{{ url('images/states/flags/image_default.png') }}" class="z-depth-2" width="35" height="20" />
                                    @endif</td>
                            </tr>
                            <tr>
                                <td><strong>País:</strong></td>
                                <td>{{ $neighborhood->country->country_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</td>
                                <td>{{ $neighborhood->country_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Bandera</strong></td>
                                <td>
                                    @if ($neighborhood->country->flag != NULL)
                                    <img src="{{ url('images/countries/flags/'.$neighborhood->country->flag) }}" class="z-depth-2" width="35" height="20" />
                                    @else
                                    <img src="{{ url('images/countries/flags/image_default.png') }}" class="z-depth-2" width="35" height="20" />
                                    @endif</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<form method="post" action="{{ route('backoffice.neighborhood.destroy', $neighborhood) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este barrio?",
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
