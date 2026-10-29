@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Permisos')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.permission.index') }}" class="black-text">Permisos</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.edit', $permission) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.permission.export') }}">Exportar</a></li>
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
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $permission->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $permission->description }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;ID:</span>
                        <span class="users-view-id black-text">{{ $permission->id }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="app-email.html" class="btn-small btn-light-green"><i class="material-icons">mail_outline</i></a>
                <a href="{{ route('backoffice.permission.edit', $permission) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $permission->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $permission->updated_at }}</td>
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
                                <th class="green-text">Permiso Módulo</th>
                                <th>Listar Registros</th>
                                <th>Mostrar Registros</th>
                                <th>Crear Registros</th>
                                <th>Editar Registros</th>
                                <th>Importar Registros</th>
                                <th>Exportar Registros</th>
                                <th>Imprimir Registros</th>
                                <th>Generar PDF</th>
                                <th>Eliminar Registros</th>
                                <th>Restaurar Registros</th>
                                <th>Forzar Eliminar</th>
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
            <div class="row">
                <div class="col s12">
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información del Permiso</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Permiso:</td>
                                <td>{{ $permission->name }}</td>
                            </tr>
                            <tr>
                                <td>Prefijo:</td>
                                <td>{{ $permission->slug }}</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $permission->description }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<form method="post" action="{{ route('backoffice.permission.destroy', $permission) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este permiso?",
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
