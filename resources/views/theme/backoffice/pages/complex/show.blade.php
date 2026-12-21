@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Complejos')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.complex.index') }}" class="black-text">Complejos</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.edit', $complex) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m7">
                <div class="display-flex media">
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $complex->type_complex->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $complex->complex_name }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;ID:</span>
                        <span class="users-view-id black-text">{{ $complex->id }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="{{ route('backoffice.complex.edit', $complex) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $complex->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $complex->updated_at }}</td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información del Complejo</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td><strong>Tipo Complejo:</strong></td>
                                <td>{{ $complex->type_complex->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</strong></td>
                                <td>{{ $complex->type_complex_id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nombre Complejo:</strong></td>
                                <td>{{ $complex->complex_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Barrio:</strong></td>
                                <td>{{ $complex->neighborhood->neighborhood_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</strong></td>
                                <td>{{ $complex->neighborhood_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Ciudad:</strong></td>
                                <td>{{ $complex->city->city_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</strong></td>
                                <td>{{ $complex->city->city_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Departamento:</strong></td>
                                <td>{{ $complex->state->state_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</strong></td>
                                <td>{{ $complex->city->state_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Bandera</strong></td>
                                <td>
                                    @if ($complex->city->state->flag != NULL)
                                    <img src="{{ url('images/states/flags/'.$complex->state->flag) }}" class="z-depth-2" width="35" height="20" />
                                    @else
                                    <img src="{{ url('images/states/flags/image_default.png') }}" class="z-depth-2" width="35" height="20" />
                                    @endif</td>
                            </tr>
                            <tr>
                                <td><strong>País:</strong></td>
                                <td>{{ $complex->country->country_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Código:</td>
                                <td>{{ $complex->country_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Bandera</strong></td>
                                <td>
                                    @if ($complex->country->flag != NULL)
                                    <img src="{{ url('images/countries/flags/'.$complex->country->flag) }}" class="z-depth-2" width="35" height="20" />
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
<form method="post" action="{{ route('backoffice.complex.destroy', $complex) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function enviar_formulario()
        {
            Swal.fire({
                title: "Deseas eliminar este barrio?",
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
