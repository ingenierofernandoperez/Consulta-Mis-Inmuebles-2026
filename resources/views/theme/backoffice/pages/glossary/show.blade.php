@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Glosario')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.glossary.index') }}" class="black-text">Glosario</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.glossary.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.glossary.edit', $glossary) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.glossary.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.glossary.export') }}">Exportar</a></li>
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
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{!! $glossary->name !!} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{!! $glossary->description !!}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;ID:</span>
                        <span class="users-view-id black-text">{{ $glossary->id }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="app-email.html" class="btn-small btn-light-green"><i class="material-icons">mail_outline</i></a>
                <a href="{{ route('backoffice.glossary.edit', $glossary) }}" class="btn-small green">Editar</a>
                <a href="javascript:void(0);" onclick="glossaryDelete();" class="btn-small red">Eliminar</a>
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
                                <td>{{ $glossary->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $glossary->updated_at }}</td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información del Término</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Término:</td>
                                <td>{!! $glossary->name !!}</td>
                            </tr>
                            <tr>
                                <td>Categoría:</td>
                                <td>{{ $glossary->type_glossary->name }}</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{!! $glossary->description !!}</td>
                            </tr>
                            <tr>
                                <td>Fuente:</td>
                                <td>{{ $glossary->font }}</td>
                            </tr>
                            <tr>
                                <td>Link:</td>
                                <td><a href="{{ $glossary->link }}" target="_blank">{{ $glossary->link }}</a></td>
                            </tr>
                            <tr>
                                <td>Útil:</td>
                                <td>{{ $glossary->useful }}</td>
                            </tr>
                            <tr>
                                <td>Activo:</td>
                                <td>{{ $glossary->active }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<form id="glossary_form" name="glossary_form" method="post" action="{{ route('backoffice.glossary.destroy', $glossary) }}">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function glossaryDelete()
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
                    document.glossary_form.submit();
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
