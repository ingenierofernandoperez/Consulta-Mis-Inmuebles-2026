@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Entidades')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.comment.index') }}" class="black-text">Entidades</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.comment.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.comment.edit', $comment) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.comment.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.comment.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.comment.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m7">
                <div class="display-flex media">
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $comment->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $comment->description }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;ID:</span>
                        <span class="users-view-id black-text">{{ $comment->id }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="{{ route('backoffice.comment.edit', $comment) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $comment->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $comment->updated_at }}</td>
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
                                <td>{{ $comment->name }}</td>
                            </tr>
                            <tr>
                                <td>Código:</td>
                                <td>{{ $comment->entity_code }}</td>
                            </tr>
                            <tr>
                                <td>País:</td>
                                <td>{{ $comment->country->country_name }}</td>
                            </tr>
                            <tr>
                                <td>Departamento:</td>
                                <td>{{ $comment->state->state_name }}</td>
                            </tr>
                            <tr>
                                <td>Ciudad:</td>
                                <td>{{ $comment->city->city_name }}</td>
                            </tr>
                            <tr>
                                <td>Corregimiento:</td>
                                <td>{{ $comment->inspection->inspection_name }}</td>
                            </tr>
                            <tr>
                                <td>Barrio:</td>
                                <td>{{ $comment->neighborhood->neighborhood_name }}</td>
                            </tr>
                            <tr>
                                <td>Dirección:</td>
                                <td>{{ $comment->address }}</td>
                            </tr>
                            <tr>
                                <td>Teléfono:</td>
                                <td>{{ $comment->phone }}</td>
                            </tr>
                            <tr>
                                <td>Sitio Web:</td>
                                <td><a href="https://{{ $comment->url }}" rel="follow">{{ $comment->url }}</a></td>
                            </tr>
                            <tr>
                                <td>Latitud:</td>
                                <td>{{ $comment->latitude }}</td>
                            </tr>
                            <tr>
                                <td>Longitud:</td>
                                <td>{{ $comment->length }}</td>
                            </tr>
                            <tr>
                                <td>Código Mapa:</td>
                                <td><iframe width="650" height="500" style="border:0;" allowfullscreen="" loading="lazy" srcdoc="{{ $comment->map_code }}">{{ $comment->map_code }}</iframe></td>
                            </tr>
                            <tr>
                                <td>Link Map:</td>
                                <td><a href="https://{{ $comment->map_link }}" rel="follow">{{ $comment->map_link }}</a></td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $comment->description }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<form method="post" action="{{ route('backoffice.comment.destroy', $comment) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function enviar_formulario()
        {
            Swal.fire({
                title: "Deseas eliminar esta entidad?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                closeOnConfirm: false,
                showLoaderOnConfirm: true,
                confirmButtonText: "Si, continuar",
                cancelButtonText: "No, cancelar",
            }).then((result) => {
                if (result.isConfirmed || result.value) {
                    document.delete_form.submit();
                }else{
                    Swal.fire({ title: 'Operación cancelada', text: 'Registro no eliminado', icon: 'error', confirmButtonColor: '#15803d' })
                }
            });
        }
    </script>
@endsection
