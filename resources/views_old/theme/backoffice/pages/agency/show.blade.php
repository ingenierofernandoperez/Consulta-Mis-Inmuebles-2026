@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Agencias')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.agency.index') }}" class="black-text">Agencias</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.edit', $agency) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.export') }}">Exportar</a></li>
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
                        @if ($agency->short_logo != NULL)
                            <img src="{{ url('images/agencies/short_logo/'.$agency->short_logo) }}" alt="{{ config('app.name') }}" class="z-depth-2" style="width:auto; height:100px;"/>
                        @else
                            <img src="{{ url('images/agencies/image_default.png') }}" class="z-depth-2" style="width:auto; height:100px;"/>
                        @endif
                    </a>
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $agency->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $agency->description }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;Nit:</span>
                        <span class="users-view-id black-text">{{ $agency->nit }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="{{ route('backoffice.agency.edit', $agency) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $agency->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $agency->updated_at }}</td>
                            </tr>
                            <tr>
                                <td>Estado:</td>
                                <td>
                                    @if($agency->active == 'Si')
                                        <span class="users-view-status chip green lighten-5 green-text">Activo</span>
                                    @else
                                        <span class="users-view-status chip red lighten-5 red-text">Inactivo</span>
                                    @endif
                                </td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información de la Agencia</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Código:</td>
                                <td>{{ $agency->code }}</td>
                            </tr>
                            <tr>
                                <td>Agencia:</td>
                                <td>{{ $agency->name }}</td>
                            </tr>
                            <tr>
                                <td>Tipo Agencia:</td>
                                <td>{{ $agency->type_agency->name }}</td>
                            </tr>
                            <tr>
                                <td>Prefijo:</td>
                                <td>{{ $agency->slug }}</td>
                            </tr>
                            <tr>
                                <td>Nit:</td>
                                <td>{{ $agency->nit }}</td>
                            </tr>
                            <tr>
                                <td>Eslogan:</td>
                                <td>{{ $agency->slogan }}</td>
                            </tr>
                            <tr>
                                <td>Gerente:</td>
                                <td>{{ $agency->ceo->fullname }}</td>
                            </tr>
                            <tr>
                                <td>Sede:</td>
                                <td>{{ $agency->type_agency->name }}</td>
                            </tr>
                            <tr>
                                <td>Sede Principal:</td>
                                <td>{{ $agency->headquarters }}</td>
                            </tr>
                            <tr>
                                <td>Banco:</td>
                                <td>{{ $agency->bank ? $agency->bank->name : '' }}</td>
                            </tr>
                            <tr>
                                <td>Tipo de Cuenta:</td>
                                <td>{{ $agency->type_account_bank ? $agency->type_account_bank->name : '' }}</td>
                            </tr>
                            <tr>
                                <td>Número de Cuenta:</td>
                                <td>{{ $agency->account_number }}</td>
                            </tr>
                            <tr>
                                <td>Contacto:</td>
                                <td>{{ $agency->contact_user->fullname }}</td>
                            </tr>
                            <tr>
                                <td>País:</td>
                                <td>{{ $agency->country->country_name }}</td>
                            </tr>
                            <tr>
                                <td>Departamento:</td>
                                <td>{{ $agency->state->state_name }}</td>
                            </tr>
                            <tr>
                                <td>Ciudad:</td>
                                <td>{{ $agency->city->city_name }}</td>
                            </tr>
                            <tr>
                                <td>Dirección Completa:</td>
                                <td>{{ $agency->type_direction->name.' '.$agency->complemento.' '.$agency->numeral.' '.$agency->stripe.' '.$agency->address }}</td>
                            </tr>
                            <tr>
                                <td>Latitud:</td>
                                <td>{{ $agency->latitude }}</td>
                            </tr>
                            <tr>
                                <td>Longitud:</td>
                                <td>{{ $agency->longitude }}</td>
                            </tr>
                            <tr>
                                <td>Link Mapa:</td>
                                <td><a href="{{ $agency->map_link }}" target="_blank">{{ $agency->map_link }}</a></td>
                            </tr>
                            <tr>
                                <td>Código Mapa:</td>
                                <td>{{ $agency->map_code }}</td>
                            </tr>
                            <tr>
                                <td>Mapa:</td>
                                <td>{!! $agency->map_code !!}</td>
                            </tr>
                            <tr>
                                <td>Celular:</td>
                                <td><a href="tel:57{{ $agency->phone }}" target="_blank">{{ $agency->phone }}</a></td>
                            </tr>
                            <tr>
                                <td>Email:</td>
                                <td><a href="mailto:{{ $agency->email }}" target="_blank">{{ $agency->email }}</a></td>
                            </tr>
                            <tr>
                                <td>Sitio Web:</td>
                                <td><a href="https://{{ $agency->url }}" target="_blank">{{ $agency->url }}</a></td>
                            </tr>
                            <tr>
                                <td>Código Postal:</td>
                                <td>{{ $agency->zipcode }}</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $agency->description }}</td>
                            </tr>
                            <tr>
                                <td>Rut</td>
                                <td>
                                    <iframe width="400" height="400" src="https://docs.google.com/viewer?url={{ url('archives/agencies/rut/'.$agency->rut.'&embedded=true') }}"  frameborder="0"></iframe><br />
                                    @if ($agency->rut != NULL)
                                    <a href="{{ url('archives/agencies/rut/'.$agency->rut) }}" target="_blank">Abrir Rut en otra página</a>
                                    @else
                                    <span>No se cargo Rut</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $agency->description }}</td>
                            </tr>
                            <tr>
                                <td>Logo1</td>
                                <td>
                                    @if ($agency->long_logo != NULL)
                                    <img src="{{ url('images/agencies/long_logo/'.$agency->long_logo) }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @else
                                    <img src="{{ url('images/agencies/image_default.png') }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @endif</td>
                            </tr>
                            <tr>
                                <td>Logo2</td>
                                <td>
                                    @if ($agency->short_logo != NULL)
                                    <img src="{{ url('images/agencies/short_logo/'.$agency->short_logo) }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @else
                                    <img src="{{ url('images/agencies/image_default.png') }}" class="z-depth-2" style="width:auto; height:200px;" />
                                    @endif</td>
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
