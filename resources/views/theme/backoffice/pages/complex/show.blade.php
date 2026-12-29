@extends('theme.backoffice.layouts.admin')

@section('title', 'Copropiedad P.H.: ' . $complex->complex_name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .ph-show-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-bottom: 18px; }
        @media (max-width: 960px) { .ph-show-grid { grid-template-columns: minmax(0, 1fr); } }
        .ph-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .ph-card-h {
            margin: 0 0 12px;
            font-size: 14px;
            font-weight: 800;
            color: #0f291e;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 9px;
            border-bottom: 1px solid #e2e8f0;
        }
        .ph-card-h i { font-size: 19px; color: #1b5e20; }
        .ph-kv { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-bottom: 1px dashed #e2e8f0; font-size: 13px; }
        .ph-kv:last-child { border-bottom: none; }
        .ph-kv dt { color: #64748b; font-weight: 600; flex-shrink: 0; }
        .ph-kv dd { color: #0f172a; font-weight: 700; text-align: right; margin: 0; word-break: break-word; }
        .ph-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            background: #dcfce7;
            color: #166534;
            margin: 0 6px 6px 0;
        }
        .ph-admin-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #1b5e20;
            border-radius: 11px;
            padding: 14px 16px;
            margin-bottom: 14px;
        }
        .ph-cta-sm {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }
        .ph-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        .ph-table th { background: #f8fafc; color: #334155; font-weight: 800; padding: 9px 10px; text-align: left; border-bottom: 2px solid #e2e8f0; }
        .ph-table td { padding: 9px 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; vertical-align: middle; }
        .ph-table tr:hover td { background: #f8fafc; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.complex.index') }}" style="color:#0f172a;">Copropiedades P.H.</a></li>
    <li class="breadcrumb-item active">{{ \Illuminate\Support\Str::limit($complex->complex_name, 36) }}</li>
@endsection

@section('content')
@php
    $waAdminUrl = $complex->adminWhatsappUrl();
    $amenities = $complex->amenitiesList();
    $propsCount = $linkedProperties->count();
@endphp

<div class="section cmi-bo-wrap">
    @if(session('success'))
        <div style="background:#dcfce7;border:1px solid #86efac;border-left:4px solid #15803d;border-radius:10px;padding:12px 16px;margin-bottom:16px;color:#14532d;font-weight:600;font-size:13px;">
            {{ session('success') }}
        </div>
    @endif

    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'domain',
        'title' => $complex->complex_name,
        'subtitle' => ($complex->nit ? 'NIT ' . $complex->nit . ' · ' : '') . ($complex->ph_regime ?: 'Residencial') . ' · ' . $complex->formattedLocation() . ($complex->address ? ' · ' . $complex->address : ''),
        'actions' => [
            ['url' => route('backoffice.complex.edit', $complex->id), 'label' => 'Editar Copropiedad', 'icon' => 'edit', 'primary' => true],
            ['url' => route('backoffice.property.create', ['copropiedad_id' => $complex->id]), 'label' => 'Registrar Inmueble Aquí', 'icon' => 'add_home'],
            ['url' => route('backoffice.juridica.constancias.create', ['type' => 'paz_salvo_arriendo_con_ph', 'copropiedad_id' => $complex->id]), 'label' => 'Emitir Paz y Salvo P.H.', 'icon' => 'verified_user'],
            ['url' => route('backoffice.complex.index'), 'label' => 'Directorio P.H.', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="ph-show-grid">
        {{-- ADMINISTRADOR ACTUAL Y ÓRGANOS DE GOBIERNO --}}
        <div class="ph-card">
            <h6 class="ph-card-h"><i class="material-icons">manage_accounts</i> Administrador(a) Actual y Gobierno (Ley 675/2001)</h6>

            <div class="ph-admin-box">
                <div style="font-size:11px;font-weight:800;color:#15803d;text-transform:uppercase;letter-spacing:0.04em;">Representante Legal / Administrador(a) Vigente</div>
                <div style="font-size:16px;font-weight:800;color:#0f291e;margin:3px 0 4px;">
                    {{ $complex->admin_name ?: 'Sin administrador registrado aún' }}
                </div>
                <div style="font-size:12px;color:#334155;">
                    {{ $complex->admin_type ?: 'Persona Natural' }}
                    @if($complex->admin_document) · Doc/NIT: <strong>{{ $complex->admin_document }}</strong>@endif
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;">
                    @if($waAdminUrl)
                        <a href="{{ $waAdminUrl }}" target="_blank" rel="noopener" class="ph-cta-sm" style="background:#16a34a;color:#ffffff;">
                            <i class="material-icons" style="font-size:15px;">chat</i> WhatsApp {{ $complex->admin_phone }}
                        </a>
                    @elseif($complex->admin_phone)
                        <span class="ph-cta-sm" style="background:#ffffff;color:#0f172a;border:1px solid #cbd5e1;">
                            <i class="material-icons" style="font-size:15px;">call</i> {{ $complex->admin_phone }}
                        </span>
                    @endif
                    @if($complex->admin_email)
                        <a href="mailto:{{ $complex->admin_email }}" class="ph-cta-sm" style="background:#0369a1;color:#ffffff;">
                            <i class="material-icons" style="font-size:15px;">mail</i> {{ $complex->admin_email }}
                        </a>
                    @endif
                    @if(!$complex->admin_name)
                        <a href="{{ route('backoffice.complex.edit', $complex->id) }}#admin_name" class="ph-cta-sm" style="background:#fef3c7;color:#92400e;border:1px solid #fcd34d;">
                            <i class="material-icons" style="font-size:15px;">edit</i> Registrar administrador actual
                        </a>
                    @endif
                </div>
            </div>

            <dl style="margin:0;">
                <div class="ph-kv"><dt>Horario de Atención</dt><dd>{{ $complex->admin_office_hours ?: 'No especificado' }}</dd></div>
                <div class="ph-kv"><dt>Vigencia Nombramiento</dt><dd>{{ $complex->admin_term_end ?: 'No registrada' }}</dd></div>
                <div class="ph-kv"><dt>Presidente Consejo Admon.</dt><dd>{{ $complex->council_president ?: 'No registrado' }}</dd></div>
                <div class="ph-kv"><dt>Revisor Fiscal / Contador</dt><dd>{{ $complex->fiscal_reviewer ?: 'No registrado' }}</dd></div>
                <div class="ph-kv"><dt>Cuenta Bancaria Cuotas</dt><dd>{{ $complex->bank_info ?: 'No registrada' }}</dd></div>
                @if($complex->website)
                    <div class="ph-kv"><dt>Portal Web / PSE</dt><dd><a href="{{ $complex->website }}" target="_blank" rel="noopener" style="color:#1b5e20;">{{ $complex->website }}</a></dd></div>
                @endif
            </dl>
        </div>

        {{-- FICHA LEGAL Y TÉCNICA DE LA COPROPIEDAD --}}
        <div class="ph-card">
            <h6 class="ph-card-h"><i class="material-icons">gavel</i> Ficha Jurídica y Técnica de la Copropiedad</h6>
            <dl style="margin:0;">
                <div class="ph-kv"><dt>Código Interno</dt><dd>{{ $complex->complex_code ?: ('#' . $complex->id) }}</dd></div>
                <div class="ph-kv"><dt>NIT Oficial P.H.</dt><dd>{{ $complex->nit ?: 'Pendiente por registrar' }}</dd></div>
                <div class="ph-kv"><dt>Tipo de Copropiedad</dt><dd>{{ optional($complex->type_complex)->name ?: 'Conjunto Residencial' }}</dd></div>
                <div class="ph-kv"><dt>Régimen / Uso (Ley 675)</dt><dd>{{ $complex->ph_regime ?: 'Residencial' }} ({{ ($complex->is_ph ?: 'Si') === 'Si' ? 'Bajo P.H.' : 'Abierta' }})</dd></div>
                <div class="ph-kv"><dt>Ubicación</dt><dd>{{ $complex->formattedLocation() }}</dd></div>
                <div class="ph-kv"><dt>Dirección Oficial</dt><dd>{{ $complex->address ?: 'Sin dirección registrada' }}</dd></div>
                <div class="ph-kv"><dt>Estrato / Unidades</dt><dd>{{ $complex->stratum ? 'Estrato ' . $complex->stratum : 'N/D' }} · {{ $complex->total_units ? $complex->total_units . ' unidades' : 'Unidades N/D' }}</dd></div>
                <div class="ph-kv"><dt>Torres / Bloques</dt><dd>{{ $complex->towers_blocks ?: 'N/D' }}</dd></div>
                <div class="ph-kv"><dt>Cuota Admon. Promedio</dt><dd>{{ $complex->admin_fee_approx ? '$ ' . number_format((float) $complex->admin_fee_approx, 0, ',', '.') . ' COP' : 'No registrada' }}</dd></div>
                <div class="ph-kv"><dt>Personería / Registro</dt><dd>{{ trim(($complex->legal_personhood_number ?: '') . ' ' . ($complex->legal_personhood_date ? '(' . $complex->legal_personhood_date . ')' : '')) ?: 'N/D' }}</dd></div>
                <div class="ph-kv"><dt>Política de Mascotas</dt><dd>{{ $complex->pets_policy ?: 'No especificada' }}</dd></div>
                <div class="ph-kv"><dt>Fuente de Verificación</dt><dd style="color:#15803d;">{{ $complex->source_origin ?: 'Registro Backoffice' }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- ZONAS COMUNES Y REGLAS DE MUDANZA --}}
    @if(!empty($amenities) || !empty($complex->moving_rules) || !empty($complex->description))
        <div class="ph-card" style="margin-bottom:18px;">
            <h6 class="ph-card-h"><i class="material-icons">pool</i> Zonas Comunes, Normas de Mudanza y Observaciones</h6>
            @if(!empty($amenities))
                <div style="margin-bottom:12px;">
                    @foreach($amenities as $am)
                        <span class="ph-pill"><i class="material-icons" style="font-size:14px;">check_circle</i> {{ $am }}</span>
                    @endforeach
                </div>
            @endif
            @if(!empty($complex->moving_rules))
                <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:10px 14px;margin-bottom:10px;font-size:13px;color:#78350f;">
                    <strong>Reglas de Mudanza / Paz y Salvo P.H.:</strong><br>{{ $complex->moving_rules }}
                </div>
            @endif
            @if(!empty($complex->description))
                <div style="font-size:13px;color:#334155;">
                    <strong>Observaciones:</strong> {{ $complex->description }}
                </div>
            @endif
        </div>
    @endif

    {{-- INMUEBLES VINCULADOS A ESTA COPROPIEDAD --}}
    <div class="ph-card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;padding-bottom:9px;border-bottom:1px solid #e2e8f0;">
            <h6 style="margin:0;font-size:14px;font-weight:800;color:#0f291e;display:flex;align-items:center;gap:8px;">
                <i class="material-icons" style="font-size:19px;color:#1b5e20;">apartment</i>
                Inmuebles Vinculados a esta Copropiedad ({{ $propsCount }})
            </h6>
            <a href="{{ route('backoffice.property.create', ['copropiedad_id' => $complex->id]) }}" class="ph-cta-sm" style="background:#1b5e20;color:#ffffff;">
                <i class="material-icons" style="font-size:15px;">add</i> Asociar Nuevo Inmueble
            </a>
        </div>

        @if($linkedProperties->isEmpty())
            <p style="color:#64748b;font-size:13px;margin:6px 0;">
                Aún no hay inmuebles del portafolio asociados a esta copropiedad. Al crear o editar cualquier apartamento, casa en conjunto, local u oficina, selecciónala en la sección <strong>Propiedad Horizontal / Copropiedad</strong>.
            </p>
        @else
            <div style="overflow-x:auto;">
                <table class="ph-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Inmueble</th>
                            <th>Categoría</th>
                            <th>Gestión</th>
                            <th>Agente(s)</th>
                            <th>Estado</th>
                            <th style="text-align:right;">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($linkedProperties as $p)
                            <tr>
                                <td><strong>{{ $p->code }}</strong></td>
                                <td>
                                    <a href="{{ route('backoffice.property.show', $p->slug ?: $p->id) }}" style="font-weight:700;color:#0f291e;text-decoration:none;">
                                        {{ \Illuminate\Support\Str::limit($p->title, 58) }}
                                    </a>
                                </td>
                                <td>{{ optional($p->category)->name ?: '—' }}</td>
                                <td>{{ optional($p->status)->name ?: '—' }}</td>
                                <td>{{ method_exists($p, 'resolvedAgentNames') ? $p->resolvedAgentNames(', ') : (optional($p->agent)->fullname ?: 'Sin asignar') }}</td>
                                <td>
                                    <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;background:{{ ($p->active ?? 'Si') === 'Si' ? '#dcfce7' : '#fee2e2' }};color:{{ ($p->active ?? 'Si') === 'Si' ? '#166534' : '#991b1b' }};">
                                        {{ ($p->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td style="text-align:right;">
                                    <a href="{{ route('backoffice.property.show', $p->slug ?: $p->id) }}" class="ph-cta-sm" style="background:#f1f5f9;color:#0f172a;border:1px solid #cbd5e1;">Ver ficha</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
