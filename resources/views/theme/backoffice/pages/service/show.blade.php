@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Servicios')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.service.index') }}" class="black-text">Servicios</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.edit', $service) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'visibility',
        'title' => 'Detalle del Servicio',
        'subtitle' => 'Revisión completa del servicio registrado en el catálogo administrativo.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.service.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m7">
                <div class="display-flex media">
                    <a href="javascript:void(0);" class="avatar">
                        @if ($service->image != NULL)
                            <img src="{{ url('images/services/image/'.$service->image) }}" class="z-depth-2" style="width:auto; height:100px;"/>
                        @else
                            <img src="{{ url('images/services/image/image_default.png') }}" class="z-depth-2" style="width:auto; height:100px;"/>
                        @endif
                    </a>
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $service->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $service->code }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;Tipo&nbsp;de&nbsp;Servicio:</span>
                        <span class="users-view-id black-text">{{ $service->type_service->name }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="{{ route('backoffice.service.edit', $service) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $service->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $service->updated_at }}</td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información del Servicio</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Servicio:</td>
                                <td>{{ $service->name }}</td>
                            </tr>
                            <tr>
                                <td>Tipo:</td>
                                <td>{{ $service->type_service->name }}</td>
                            </tr>
                            <tr>
                                <td>Período:</td>
                                <td>{{ $service->type_period->name }}</td>
                            </tr>
                            <tr>
                                <td>Seo:</td>
                                <td>{{ $service->slug }}</td>
                            </tr>
                            <tr>
                                <td>Código:</td>
                                <td>{{ $service->code }}</td>
                            </tr>
                            <tr>
                                <td>Precio:</td>
                                <td>{{ $service->sale_price() }}</td>
                            </tr>
                            <tr>
                                <td>Stock:</td>
                                <td>{{ $service->stock }}</td>
                            </tr>
                            <tr>
                                <td>Activo:</td>
                                <td>{{ $service->active }}</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $service->description }}</td>
                            </tr>
                            <tr>
                                <td>Archivo:</td>
                                <td>
                                    <iframe width="400" height="400" src="https://docs.google.com/viewer?url={{ url('archives/services/archives/file/'.$service->file.'&embedded=true') }}"  frameborder="0"></iframe><br />
                                    @if ($service->file != NULL)
                                    <a href="{{ url('archives/services/archives/file/'.$service->file) }}" target="_blank">Abrir archivo en otra página</a>
                                    @else
                                    <span>No se cargo archivo</span>
                                    @endif</td>
                            </tr>
                            <tr>
                                <td>Imagen:</td>
                                <td>
                                    @if ($service->image != NULL)
                                    <img src="{{ url('images/services/image/'.$service->image) }}" class="z-depth-2" style="width:auto; height:300px;" />
                                    @else
                                    <img src="{{ url('images/services/image/image_default.png') }}" class="z-depth-2" style="width:auto; height:300px;" />
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Código de Barras:</td>
                                <td>
                                    @if ($service->barcode != NULL)
                                    <img src="{{ url('images/services/image/barcode/'.$service->barcode) }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @else
                                    <img src="{{ url('images/services/image/image_default.png') }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Código Qr:</td>
                                <td>
                                    @if ($service->qrcode != NULL)
                                    <img src="{{ url('images/services/image/qrcode/'.$service->qrcode) }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @else
                                    <img src="{{ url('images/services/image/image_default.png') }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
@endsection

@section('foot')
@endsection
