@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Productos')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.product.index') }}" class="black-text">Productos</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.product.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.product.edit', $product) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.product.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.product.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.product.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m7">
                <div class="display-flex media">
                    <a href="javascript:void(0);" class="avatar">
                        @if ($product->image != NULL)
                            <img src="{{ url('images/products/image/'.$product->image) }}" class="z-depth-2" style="width:auto; height:100px;"/>
                        @else
                            <img src="{{ url('images/products/image/image_default.png') }}" class="z-depth-2" style="width:auto; height:100px;"/>
                        @endif
                    </a>
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $product->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $product->code }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;Tipo&nbsp;de&nbsp;Producto:</span>
                        <span class="users-view-id black-text">{{ optional($product->type_product)->name ?: 'Sin tipo' }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="{{ route('backoffice.product.edit', $product) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $product->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $product->updated_at }}</td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información del Producto</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Producto:</td>
                                <td>{{ $product->name }}</td>
                            </tr>
                            <tr>
                                <td>Tipo:</td>
                                <td>{{ optional($product->type_product)->name ?: 'Sin tipo' }}</td>
                            </tr>
                            <tr>
                                <td>Seo:</td>
                                <td>{{ $product->slug }}</td>
                            </tr>
                            <tr>
                                <td>Código:</td>
                                <td>{{ $product->code }}</td>
                            </tr>
                            <tr>
                                <td>Precio:</td>
                                <td>{{ $product->sale_price() }}</td>
                            </tr>
                            <tr>
                                <td>Stock:</td>
                                <td>{{ $product->stock }}</td>
                            </tr>
                            <tr>
                                <td>Activo:</td>
                                <td>{{ $product->active }}</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $product->description }}</td>
                            </tr>
                            <tr>
                                <td>Archivo:</td>
                                <td>
                                    <iframe width="400" height="400" src="https://docs.google.com/viewer?url={{ url('archives/products/archives/file/'.$product->file.'&embedded=true') }}"  frameborder="0"></iframe><br />
                                    @if ($product->file != NULL)
                                    <a href="{{ url('archives/products/archives/file/'.$product->file) }}" target="_blank">Abrir archivo en otra página</a>
                                    @else
                                    <span>No se cargo archivo</span>
                                    @endif</td>
                            </tr>
                            <tr>
                                <td>Imagen:</td>
                                <td>
                                    @if ($product->image != NULL)
                                    <img src="{{ url('images/products/image/'.$product->image) }}" class="z-depth-2" style="width:auto; height:300px;" />
                                    @else
                                    <img src="{{ url('images/products/image/image_default.png') }}" class="z-depth-2" style="width:auto; height:300px;" />
                                    @endif
                                </td>
                            </tr>
                            @php
                                $productBarcodeData = \App\Support\BarcodeService::resolveForProduct($product);
                                $productQrSrc = (!empty($product->qrcode) && is_file(public_path('images/products/image/qrcode/' . $product->qrcode)))
                                    ? url('images/products/image/qrcode/' . $product->qrcode)
                                    : \App\Support\BarcodeService::makeQrDataUri(url('detalle-de-enser/' . ($product->slug ?: $product->id)), 180);
                            @endphp
                            <tr>
                                <td>Código de Barras ({{ $productBarcodeData['code'] }}):</td>
                                <td>
                                    @if(!empty($productBarcodeData['src']))
                                        <div style="display:inline-block;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:10px 14px;">
                                            <img src="{{ $productBarcodeData['src'] }}" style="max-width:280px;height:auto;display:block;" alt="Código de barras {{ $productBarcodeData['code'] }}" />
                                        </div>
                                        @if(!empty($productBarcodeData['url']))
                                            <div style="margin-top:6px;">
                                                <a href="{{ $productBarcodeData['url'] }}" download="codigo-barras-{{ $productBarcodeData['code'] }}.png" style="font-weight:700;color:#15803d;">
                                                    <i class="material-icons" style="font-size:15px;vertical-align:middle;">download</i> Descargar PNG
                                                </a>
                                            </div>
                                        @endif
                                    @else
                                        <span class="grey-text">No disponible</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Código QR:</td>
                                <td>
                                    @if(!empty($productQrSrc))
                                        <img src="{{ $productQrSrc }}" style="width:160px;height:160px;border:1px solid #e2e8f0;border-radius:10px;padding:6px;background:#ffffff;" alt="QR {{ $product->name }}" />
                                    @else
                                        <span class="grey-text">No disponible</span>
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
@endsection

@section('foot')
@endsection
