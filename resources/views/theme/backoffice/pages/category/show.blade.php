@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Categorías de Inmuebles')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.category.index') }}" class="black-text">Categorías</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.category.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.category.edit', $category) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.category.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.category.export') }}">Exportar</a></li>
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
                        @if ($category->image != NULL)
                            <img src="{{ url('images/categories/images/'.$category->image) }}" class="z-depth-2 circle" height="80" width="80" />
                        @else
                            <img src="{{ url('images/categories/images/image_default.png') }}" class="z-depth-2 circle" height="80" width="80" />
                        @endif
                    </a>
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $category->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $category->description }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;ID:</span>
                        <span class="users-view-id black-text">{{ $category->id }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="app-email.html" class="btn-small btn-light-green"><i class="material-icons">mail_outline</i></a>
                <a href="{{ route('backoffice.category.edit', $category) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $category->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $category->updated_at }}</td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información de la Categoría</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Categoría:</td>
                                <td>{{ $category->name }}</td>
                            </tr>
                            <tr>
                                <td>Prefijo:</td>
                                <td>{{ $category->slug }}</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $category->description }}</td>
                            </tr>
                            <tr>
                                <td>Imagen</td>
                                <td>
                                    @if ($category->image != NULL)
                                    <img src="{{ url('images/categories/images/'.$category->image) }}" class="z-depth-2 circle" height="80" width="80" />
                                    @else
                                    <img src="{{ url('images/categories/images/image_default.png') }}" class="z-depth-2 circle" height="80" width="80" />
                                    @endif</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<form method="post" action="{{ route('backoffice.category.destroy', $category) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este categoría?",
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
