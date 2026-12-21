@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Categorías de Noticias')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.categorypost.index') }}" class="black-text">Categorías de Noticias</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.edit', $categorypost) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.categorypost.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m7">
                <div class="display-flex media">
                    <a href="javascript:void(0);" class="avatar">
                        @if ($categorypost->image != NULL)
                            <img src="{{ url('images/categories/images/'.$categorypost->image) }}" class="z-depth-2 circle" height="80" width="80" />
                        @else
                            <img src="{{ url('images/categories/images/image_default.png') }}" class="z-depth-2 circle" height="80" width="80" />
                        @endif
                    </a>
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $categorypost->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $categorypost->description }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;ID:</span>
                        <span class="users-view-id black-text">{{ $categorypost->id }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="{{ route('backoffice.categorypost.edit', $categorypost) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $categorypost->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $categorypost->updated_at }}</td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información de la Categoría de Noticias</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Categoría:</td>
                                <td>{{ $categorypost->name }}</td>
                            </tr>
                            <tr>
                                <td>Prefijo:</td>
                                <td>{{ $categorypost->slug }}</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $categorypost->description }}</td>
                            </tr>
                            <tr>
                                <td>Imagen</td>
                                <td>
                                    @if ($categorypost->image != NULL)
                                    <img src="{{ url('images/categories/images/'.$categorypost->image) }}" class="z-depth-2 circle" height="80" width="80" />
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
<form method="post" action="{{ route('backoffice.categorypost.destroy', $categorypost) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function enviar_formulario()
        {
            Swal.fire({
                title: "Deseas eliminar este categoría?",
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
