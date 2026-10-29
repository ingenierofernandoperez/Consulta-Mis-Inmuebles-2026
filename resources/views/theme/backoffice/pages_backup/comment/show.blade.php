@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Entidades')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.entity.index') }}" class="black-text">Entidades</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.edit', $entity) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.export') }}">Exportar</a></li>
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
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $entity->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $entity->description }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;ID:</span>
                        <span class="users-view-id black-text">{{ $entity->id }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="app-email.html" class="btn-small btn-light-green"><i class="material-icons">mail_outline</i></a>
                <a href="{{ route('backoffice.entity.edit', $entity) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $entity->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $entity->updated_at }}</td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información de la Entidad</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Entidad:</td>
                                <td>{{ $entity->name }}</td>
                            </tr>
                            <tr>
                                <td>Código:</td>
                                <td>{{ $entity->entity_code }}</td>
                            </tr>
                            <tr>
                                <td>País:</td>
                                <td>{{ $entity->country->country_name }}</td>
                            </tr>
                            <tr>
                                <td>Departamento:</td>
                                <td>{{ $entity->state->state_name }}</td>
                            </tr>
                            <tr>
                                <td>Ciudad:</td>
                                <td>{{ $entity->city->city_name }}</td>
                            </tr>
                            <tr>
                                <td>Corregimiento:</td>
                                <td>{{ $entity->inspection->inspection_name }}</td>
                            </tr>
                            <tr>
                                <td>Barrio:</td>
                                <td>{{ $entity->neighborhood->neighborhood_name }}</td>
                            </tr>
                            <tr>
                                <td>Dirección:</td>
                                <td>{{ $entity->address }}</td>
                            </tr>
                            <tr>
                                <td>Teléfono:</td>
                                <td>{{ $entity->phone }}</td>
                            </tr>
                            <tr>
                                <td>Sitio Web:</td>
                                <td><a href="https://{{ $entity->url }}" rel="follow">{{ $entity->url }}</a></td>
                            </tr>
                            <tr>
                                <td>Latitud:</td>
                                <td>{{ $entity->latitude }}</td>
                            </tr>
                            <tr>
                                <td>Longitud:</td>
                                <td>{{ $entity->length }}</td>
                            </tr>
                            <tr>
                                <td>Código Mapa:</td>
                                <td><iframe width="650" height="500" style="border:0;" allowfullscreen="" loading="lazy" srcdoc="{{ $entity->map_code }}">{{ $entity->map_code }}</iframe></td>
                            </tr>
                            <tr>
                                <td>Link Map:</td>
                                <td><a href="https://{{ $entity->map_link }}" rel="follow">{{ $entity->map_link }}</a></td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $entity->description }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<form method="post" action="{{ route('backoffice.entity.destroy', $entity) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar esta entidad?",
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
