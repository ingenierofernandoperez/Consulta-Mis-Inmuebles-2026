@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Inmuebles')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/custom/custom.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/magnific-popup/magnific-popup.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" class="black-text">Inmuebles</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.edit', @$property) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.catalog', $property) }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view black-text">
    <div class="card">
        <div class="row container d-flex justify-content-center">
            <div class="col s12 m12 l2">
                <div class="card">
                    <div class="display-flex media container d-flex justify-content-center">
                        <a href="javascript:void(0);" class="avatar">
                            <img src="{{ url('properties/photos/'.$property->code.'/'.'main/'.$property->main_photo) }}" class="thumbnail zoom" style="width:100% !important; height:135px !important;" />
                        </a>
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l8">
                <div class="card">
					<div class="card-content">
                        <h7>
                            <p><span class="green-text">Título Inmueble:</span> <span class="users-view-name black-text">{{ $property->title }}</span></p>
                            <p><span class="green-text">Código Inmueble:</span> <span class="users-view-id black-text">{{ $property->code }}</span></p>
                            <p><span class="green-text">Link de Inmueble:</span> <span class="users-view-id black-text"><a href="{{ url('detalle-de-inmueble', $property) }}" rel="follow" target="_blank">{{ url('detalle-de-inmueble', $property) }}</a></span></p>
                            <p><span class="green-text">Agente Inmobiliario:</span> <span class="users-view-id black-text">{{ optional($property->agent)->fullname }}</span></p>

                        </h7>
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l2">
                <div class="card">
                    <div class="display-flex media container d-flex justify-content-center">
                        <a href="javascript:void(0);" class="avatar">
                            @if (optional($property->agent)->photo != NULL)
                                <img src="{{ url('/images/users/photos/'.optional($property->agent)->photo) }}" class="thumbnail zoom" style="width:100% !important; height:135px !important;" />
                            @else
                                <img src="{{ url('properties/images/main_photo/image_default.png') }}" class="thumbnail zoom" style="width:100% !important; height:135px !important;" />
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="section users-view black-text">
    <div class="users-view">
        <div class="card">
            <div class="row container d-flex justify-content-center">
                @if(!is_null($property->map_code))
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">map</i> Geolocalización de Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <tr>
                                            <td class="green-text">Mapa Google:</td>
                                            <td>{!! $property->map_code !!}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                @endif
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">security</i> Información de Privacidad&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l4">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <tr>
                                            <td class="green-text">País:</td>
                                            <td>{{ optional($property->country)->country_name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Departamento:</td>
                                            <td>{{ optional($property->state)->state_name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Ciudad:</td>
                                            <td>{{ optional($property->city)->city_name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Barrio:</td>
                                            <td>{{ optional($property->neighborhood)->neighborhood_name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Link Mapa:</td>
                                            <td><a class="dt-button" href="{{ $property->map_link }}" target="_blank"><button> Abrir </button></a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col s12 m12 l8">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <tr>
                                            <td class="green-text">Dirección:</td>
                                            <td>{{ $property->address }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Código Postal:</td>
                                            <td>{{ $property->zipcode }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Latitud:</td>
                                            <td>{{ $property->latitude }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Longitud:</td>
                                            <td>{{ $property->longitude }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Código Mapa:</td>
                                            <td><span id="enlace" style="display: none !important;">{{ $property->map_code }}</span>
                                                <button id="copiador"> Copiar </button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">home</i> Información de Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l4">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <tr>
                                            <td class="green-text">Código:</td>
                                            <td>{{ $property->code }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Categoría:</td>
                                            <td>{{ optional($property->category)->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Matrícula Inmobiliaria:</td>
                                            <td>{{ $property->enrollment }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Pisos:</td>
                                            <td>{{ $property->floors }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Cuartos:</td>
                                            <td>{{ $property->bedrooms }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Baños:</td>
                                            <td>{{ $property->bathrooms }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Garajes:</td>
                                            <td>{{ $property->garages }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col s12 m12 l4">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <tr>
                                            <td class="green-text">Exclusivo:</td>
                                            <td>{{ $property->exclusive }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Destacado:</td>
                                            <td>{{ $property->featured }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Amoblado:</td>
                                            <td>{{ $property->furnished }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Negociable:</td>
                                            <td>{{ $property->furnished }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Zona:</td>
                                            <td>{{ optional($property->zone)->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Estrato:</td>
                                            <td>{{ optional($property->stratum)->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Estado:</td>
                                            <td>{{ optional($property->status)->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Condición:</td>
                                            <td>{{ optional($property->condition)->name }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col s12 m12 l4">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <tr>
                                            <td class="green-text">Área Terreno:</td>
                                            <td>{{ $property->area.' '.optional($property->type_area)->symbol }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Área Construida:</td>
                                            <td>{{ $property->built_area.' '.optional($property->type_area)->symbol }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Área Total:</td>
                                            <td>{{ $property->total_area.' '.optional($property->type_area)->symbol }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Precio Venta Anterior:</td>
                                            <td><strike>{{ optional($property->currency)->symbol.' '.$property->money_sale_price_old().' '.optional($property->currency)->iso }}</strike></td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Precio Venta:</td>
                                            <td>{{ optional($property->currency)->symbol.' '.$property->money_sale_price().' '.optional($property->currency)->iso }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Precio Arriendo Anterior:</td>
                                            <td><strike>{{ optional($property->currency)->symbol.' '.$property->money_rental_price_old().' '.optional($property->currency)->iso }}</strike></td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Rango de Precio Arriendo:</td>
                                            <td>{{ optional($property->currency)->symbol.' '.$property->money_rental_price_range().' '.optional($property->currency)->iso }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Precio Arriendo:</td>
                                            <td>{{ optional($property->currency)->symbol.' '.$property->money_rental_price().' '.optional($property->currency)->iso }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Precio Administración:</td>
                                            <td>{{ optional($property->currency)->symbol.' '.$property->money_administration_price().' '.optional($property->currency)->iso }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Precio Permuta:</td>
                                            <td>{{ optional($property->currency)->symbol.' '.$property->money_swap_price().' '.optional($property->currency)->iso }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                @if(!is_null($property->description))
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">edit</i> Descripción del Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l6">
                                <table class="striped responsive">
                                    <tbody class="black-text" style="text-align: justify !important;">
                                        <tr>
                                            <td class="green-text">Por el Usuario:</td>
                                            <td id="short-text-description" style="text-align: justify !important;">
                                                {!! $property->description !!}<br />
                                                <a href="javascript:void(0)" id="view-more-description" style="cursor:pointer;"><span class="highlight"> [Mostrar más]</span></a>
                                            </td>
                                            <td id="full-text-description" style="display: none !important; text-align: justify !important;">
                                                {!! $property->description !!}<br />
                                                <a href="javascript:void(0)" id="view-less-description" style="cursor:pointer;"><span class="highlight"> [Mostrar menos]</span></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Por el Sistema:</td>
                                            <td style="text-align: justify !important;">
                                                <span class="users-view-id black-text">El inmueble con código {{ $property->code }}</span>
                                                <span class="users-view-name black-text">fue publicado el {{ $property->createdData() }} como {{ optional($property->status)->name.' '.optional($property->category)->name.' en el Barrio '.optional($property->neighborhood)->neighborhood_name.' en '.optional($property->city)->city_name.', '.optional($property->state)->state_name.' - '.optional($property->country)->country_name; }}.</span><br />
                                                <span class="users-view-id black-text">Por el Agente Inmobiliario {{ optional($property->agent)->fullname }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col s12 m12 l6">
                                <table class="striped responsive">
                                    <tbody class="black-text" style="text-align: justify !important;">
                                        <tr>
                                            <td class="green-text">Inventario Manual:</td>
                                            <td id="short-text-inventory" style="text-align: justify !important;">
                                                {!! $property->inventory !!}<br />
                                                <a href="javascript:void(0)" id="view-more-inventory" style="cursor:pointer;"><span class="highlight"> [Mostrar más]</span></a>
                                            </td>
                                            <td id="full-text-inventory" style="display: none !important; text-align: justify !important;">
                                                {!! $property->inventory !!}<br />
                                                <a href="javascript:void(0)" id="view-less-inventory" style="cursor:pointer;"><span class="highlight"> [Mostrar menos]</span></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                @endif
                @if(!is_null($property->private_notes))
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">security</i> Notas Privadas del Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text" style="text-align: justify !important;">
                                        <tr>
                                            <td class="green-text">Por el Agente:</td>
                                            <td id="short-text-private_notes" style="text-align: justify !important;">
                                                {!! $property->private_notes !!}<br />
                                                <a href="javascript:void(0)" id="view-more-private_notes" style="cursor:pointer;"><span class="highlight"> [Mostrar más]</span></a>
                                            </td>
                                            <td id="full-text-private_notes" style="display: none !important; text-align: justify !important;">
                                                {!! $property->private_notes !!}<br />
                                                <a href="javascript:void(0)" id="view-less-private_notes" style="cursor:pointer;"><span class="highlight"> [Mostrar menos]</span></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                @endif
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">file_download</i> Atributos Internos&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <span class="list-order-by-asc-vertical">
                                            @if (is_array($property->internal_attributes))
                                                @foreach ($internal_attributes as $internal_attribute)
                                                    @if (in_array($internal_attribute->id, $property->internal_attributes))
                                                        <tr class="col s12 m10 l4 listOrderByAscVertical">
                                                            <td class="green-text"><input type="checkbox" class="filled-in" checked="checked" /><span class="black-text">{{ $internal_attribute->name }}</span></td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @else
                                                    <tr class="col s12 m10 l4 listOrderByAscVertical">
                                                        <td class="green-text"><strong class="data-forced">No se seleccionaron atributos del sector</strong></td>
                                                    </tr>
                                            @endif
                                        </span>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">file_upload</i> Atributos Externos&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <span class="list-order-by-asc-vertical">
                                            @if (is_array($property->external_attributes))
                                                @foreach ($external_attributes as $external_attribute)
                                                    @if (in_array($external_attribute->id, $property->external_attributes))
                                                        <tr class="col s12 m10 l4 listOrderByAscVertical">
                                                            <td class="green-text"><input type="checkbox" class="filled-in" checked="checked" /><span class="black-text">{{ $external_attribute->name }}</span></td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @else
                                                    <tr class="col s12 m10 l4 listOrderByAscVertical">
                                                        <td class="green-text"><strong class="data-forced">No se seleccionaron atributos del sector</strong></td>
                                                    </tr>
                                            @endif
                                        </span>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">filter_center_focus</i> Atributos del Sector&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <span class="list-order-by-asc-vertical">
                                            @if (is_array($property->industry_attributes))
                                                @foreach ($industry_attributes as $industry_attribute)
                                                    @if (in_array($industry_attribute->id, $property->industry_attributes))
                                                        <tr class="col s12 m10 l4 listOrderByAscVertical">
                                                            <td class="green-text"><input type="checkbox" class="filled-in" checked="checked" /><span class="black-text">{{ $industry_attribute->name }}</span></td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @else
                                                    <tr class="col s12 m10 l4 listOrderByAscVertical">
                                                        <td class="green-text"><strong class="data-forced">No se seleccionaron atributos del sector</strong></td>
                                                    </tr>
                                            @endif
                                        </span>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">home</i> Entidades Cercanas&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <span class="list-order-by-asc-vertical">
                                            @if (is_array($property->entities))
                                            @foreach ($entities as $entity)
                                                @if (in_array($entity->id, $property->entities))
                                                    <tr class="col s12 m10 l4 listOrderByAscVertical">
                                                        <td class="green-text"><input type="checkbox" class="filled-in" checked="checked" /><span class="black-text">{{ $entity->name }}</span></td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                            @else
                                                    <tr class="col s12 m10 l4 listOrderByAscVertical">
                                                        <td class="green-text"><strong class="data-forced">No se seleccionaron entidades cercanas del inmueble</strong></td>
                                                    </tr>
                                            @endif
                                        </span>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">attach_file</i> Documento Principal&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l12" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if ($property->main_document != NULL)
                                            <iframe  src="{{ url('properties/documents/'.$property->code.'/'.$property->main_document) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">attachment</i> Documentos Adjuntos&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <div class="masonry-gallery-wrapper">
                                            <div class="popup-gallery">
                                                <div class="gallery-sizer"></div>
                                                    <div class="row">
                                                        <div class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                            @php $count = 1; @endphp
                                                                @foreach (glob('properties/documents/'.$property->code.'/*') as $document)
                                                                    <iframe  src="{{ url('properties/documents/'.$property->code.'/'.$property->document) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                                                @php $count = $count + 1; @endphp
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">image</i> Foto Principal&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l12" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if ($property->main_photo != NULL)
                                        <img src="{{ url('properties/photos/'.$property->code.'/'.'main/'.$property->main_photo) }}" class="img-fluid" style="width:100% !important; height:auto !important; text-align: center !important;" />
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">image</i> Fotos Adjuntas&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <div class="masonry-gallery-wrapper">
                                            <div class="popup-gallery">
                                                <div class="gallery-sizer"></div>
                                                    <div class="row">
                                                        <div class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                            @php
                                                                $photos = [];
                                                                if (!empty($property->photos)) {
                                                                    if (is_array($property->photos)) {
                                                                        $photos = $property->photos;
                                                                    } elseif (is_string($property->photos)) {
                                                                        $decoded = json_decode($property->photos, true);
                                                                        $photos = is_array($decoded) ? $decoded : explode(',', $property->photos);
                                                                    }
                                                                }
                                                            @endphp

                                                            @if(!empty($photos))
                                                                @foreach ($photos as $photo)
                                                                    @if (!empty($photo))
                                                                        <a href="{{ asset('properties/photos/'.$property->code.'/others/'.$photo) }}" class="listOrderByAscVertical" alt="{{ $property->title }}" title="{{ $property->title }}">
                                                                            <img src="{{ asset('properties/photos/'.$property->code.'/others/'.$photo) }}" class="img-fluid" alt="{{ $property->code.' - '.pathinfo($photo, PATHINFO_FILENAME) }}" style="margin-left: 10px; margin-right: 10px; margin-top: 10px; margin-bottom: 10px; width:100px !important; height:100px !important;">
                                                                        </a>
                                                                    @endif
                                                                @endforeach
                                                            @else
                                                                <strong style="text-align:left !important;" class="data-forced">No se adjuntaron fotos del inmueble</strong>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">image</i> Plano Principal&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l12" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if ($property->main_plan != NULL)
                                        <img src="{{ url('properties/plans/'.$property->code.'/'.'main/'.$property->main_plan) }}" class="img-fluid" style="width:100% !important; height:600px !important; text-align: center !important;" />
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">image</i> Planos Adjuntos&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <div class="masonry-gallery-wrapper">
                                            <div class="popup-gallery">
                                                <div class="gallery-sizer"></div>
                                                    <div class="row">
                                                        <div class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                            @if(!is_null($property->plans))
                                                                @php $count = 1; @endphp
                                                                    @foreach (glob('properties/plans/'.$property->code.'/others'.'/*') as $plan)
                                                                        <a href="{{ url('properties/plans/'.$property->code.'/'.'others/'.$property->code.'-'.$count.'.jpg') }}" class="listOrderByAscVertical" alt="{{ $property->title }}" title="{{ $property->title }}">
                                                                            <img src="{{ url('properties/plans/'.$property->code.'/'.'others/'.$property->code.'-'.$count.'.jpg') }}" class="img-fluid" alt="{{ $property->code.'('.$count.')' }}" style="margin-left: 10px; margin-right: 10px; margin-top: 10px; margin-bottom: 10px; width:100px !important; height:100px !important;" />
                                                                        </a>
                                                                    @php $count = $count + 1; @endphp
                                                                @endforeach
                                                            @else
                                                                <strong style="text-align:left !important;" class="data-forced">No se adjuntaron planos del inmueble</strong>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">ondemand_video</i> Video Principal&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l6" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if (!is_null($property->main_video))
                                        <video controls muted autoplay preload="auto" poster="{{ url('properties/photos/'.$property->code.'/'.'main/'.$property->main_photo) }}" style="width:100%; height:360px;" height="360" title="{{ $property->title.' | '.config('app.name') }}">
                                            <source src="{{ url('properties/videos/'.$property->code.'/'.'main/'.$property->main_video) }}" type="video/mp4" />
                                            {{--<source src="{{ $inmueble->main_video }}" type="video/webm" />
                                            <source src="{{ $inmueble->main_video }}" type="video/ogg" />--}}
                                            Tu navegador no soporta HTML5 Video
                                        </video>
                                        @elseif (is_null($property->main_video))
                                            <strong style="text-align:left !important;" class="data-forced">No se adjuntó el video prinicpal del inmueble</strong>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="col s12 m12 l6" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if (!is_null($property->link_facebook))
                                            <iframe  src="{{ url('properties/videos/'.$property->code.'/'.$property->main_video) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                        @else
                                            <strong style="text-align:left !important;" class="data-forced">No se adjuntó el video prinicpal del inmueble</strong>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">ondemand_video</i> Videos Adjuntos&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <div class="masonry-gallery-wrapper">
                                            <div class="popup-gallery">
                                                <div class="gallery-sizer"></div>
                                                    <div class="row">
                                                        <div class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                            @if(!is_null($property->videos))
                                                                @php $count = 1; @endphp
                                                                    @foreach (glob('properties/videos/'.$property->code.'/*') as $video)
                                                                        <iframe src="{{ url('properties/videos/'.$property->code.'/'.$property->video) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                                                    @php $count = $count + 1; @endphp
                                                                @endforeach
                                                            @else
                                                                <strong style="text-align:left !important;" class="data-forced">No se adjuntaron videos del inmueble</strong>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">audiotrack</i> Audio Principal&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l12" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if (!is_null($property->main_audio))
                                            <iframe  src="{{ url('properties/audios/'.$property->code.'/'.$property->main_audio) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                        @else
                                            <strong style="text-align:left !important;" class="data-forced">No se adjuntó el audio prinicpal del inmueble</strong>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">audiotrack</i> Audios Adjuntos&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <div class="masonry-gallery-wrapper">
                                            <div class="popup-gallery">
                                                <div class="gallery-sizer"></div>
                                                    <div class="row">
                                                        <div class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                            @php $count = 1; @endphp
                                                                @foreach (glob('properties/audios/'.$property->code.'/*') as $audio)
                                                                    <iframe  src="{{ url('properties/audios/'.$property->code.'/'.$property->audio) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                                                @php $count = $count + 1; @endphp
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">code</i> Códigos Qr/Barra&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l2" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if (!is_null($property->qrcode))
                                            <img src="{{ url('properties/codes/qrcodes/'.$property->qrcode) }}" style="width:auto !important; height:200px !important; text-align: center !important;" />
                                        @else
                                            <strong style="text-align:left !important;" class="data-forced">No se generó el código qr del inmueble</strong>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="col s12 m12 l10" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if (!is_null($property->barcode))
                                            <img src="{{ url('properties/codes/barcodes/'.$property->barcode) }}" style="width:60% !important; height:auto !important; text-align: center !important;" />
                                        @else
                                            <strong style="text-align:left !important;" class="data-forced">No se generó el códgio de barras del inmueble</strong>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <p>&nbsp;</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/custom-cmi.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/js/clipboard.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/vendors/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/vendors/imagesloaded.pkgd.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/js/scripts/media-gallery-page.min.js') }}"></script>
<script type="text/javascript" charset="utf8">
    var boton = document.getElementById("copiador");
    boton.addEventListener("click", copiarAlPortapapeles, false);
    function copiarAlPortapapeles()
    {
        var enlace = document.getElementById("enlace");
        var inputFalso = document.createElement("input");
        inputFalso.setAttribute("value", enlace.innerHTML);
        document.body.appendChild(inputFalso);
        inputFalso.select();
        document.execCommand("copy");
        document.body.removeChild(inputFalso);
        alert("Copiado al portapapeles!");
    }
</script>
@endsection
