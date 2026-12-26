@extends('theme.backoffice.layouts.admin')

@section('title', 'Categoría: ' . $typeentity->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeentity.index') }}" style="color:black;">Tipos de Entidades</a></li>
    <li class="breadcrumb-item active">{{ $typeentity->name }}</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => $typeentity->resolvedIcon(),
        'title' => $typeentity->name,
        'subtitle' => $typeentity->description ?: 'Categoría de entidades registradas en la plataforma.',
        'actions' => [
            ['url' => route('backoffice.typeentity.edit', $typeentity), 'label' => 'Editar Categoría', 'icon' => 'edit', 'primary' => true],
            ['url' => route('backoffice.entity.index', ['type_entity_id' => $typeentity->id]), 'label' => 'Ver Entidades', 'icon' => 'place'],
            ['url' => route('backoffice.typeentity.index'), 'label' => 'Listado', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">tag</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $typeentity->prefix ?: '—' }}</div>
                <div class="cmi-kpi-lbl">Prefijo</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">public</i></div>
            <div>
                <div class="cmi-kpi-val">{{ ($typeentity->show_in_frontend ?? 'No') === 'Si' ? 'Sí' : 'No' }}</div>
                <div class="cmi-kpi-lbl">Visible en Frontend</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">account_balance</i></div>
            <div>
                <div class="cmi-kpi-val">{{ ($typeentity->is_real_estate ?? 'No') === 'Si' ? 'Inmobiliaria' : 'Entorno' }}</div>
                <div class="cmi-kpi-lbl">Clasificación</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">place</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $typeentity->entities_count ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Entidades Vinculadas</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <h6 style="font-weight:800;color:#0f3d21;margin-top:0;margin-bottom:14px;">Entidades en esta categoría (hasta 25)</h6>
            @if(isset($sampleEntities) && $sampleEntities->isNotEmpty())
                <div class="responsive-table" style="overflow-x:auto;">
                    <table class="striped">
                        <thead>
                            <tr>
                                <th>Entidad</th>
                                <th>Representante / Titular</th>
                                <th>Ubicación</th>
                                <th>Teléfono</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sampleEntities as $ent)
                                <tr>
                                    <td><strong>{{ $ent->name }}</strong></td>
                                    <td>
                                        {{ $ent->representative_name ?: '—' }}
                                        @if($ent->representative_title)
                                            <br><small style="color:#64748b;">{{ $ent->representative_title }}</small>
                                        @endif
                                    </td>
                                    <td>{{ optional($ent->city)->city_name ?: '—' }}{{ optional($ent->state)->state_name ? ', ' . $ent->state->state_name : '' }}</td>
                                    <td>{{ $ent->phone ?: '—' }}</td>
                                    <td>
                                        <a href="{{ route('backoffice.entity.show', $ent) }}" class="btn-small" style="background:#15803d;color:#ffffff !important;border-radius:8px;text-transform:none;">Ver</a>
                                        <a href="{{ route('backoffice.entity.edit', $ent) }}" class="btn-small" style="background:#0284c7;color:#ffffff !important;border-radius:8px;text-transform:none;">Editar</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p style="color:#64748b;">No hay entidades registradas aún en esta categoría.</p>
            @endif
        </div>
    </div>
</div>
@endsection
