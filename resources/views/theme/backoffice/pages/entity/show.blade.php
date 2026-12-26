@extends('theme.backoffice.layouts.admin')

@section('title', 'Entidad: ' . $entity->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.entity.index') }}" class="black-text">Entidades</a></li>
    <li class="breadcrumb-item active">{{ $entity->name }}</li>
@endsection

@section('content')
@php
    $isPublic = ($entity->active ?? 'Si') === 'Si'
        && ($entity->show_in_frontend ?? 'Si') === 'Si'
        && optional($entity->type_entity)->show_in_frontend === 'Si';
    $mapsUrl = $entity->google_maps_url;
    $cleanUrl = $entity->clean_url;
    $waUrl = $entity->whatsapp_url;
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => optional($entity->type_entity)->resolvedIcon() ?: 'account_balance',
        'title' => $entity->name,
        'subtitle' => trim((optional($entity->type_entity)->name ?: 'Entidad') . ' · ' . (optional($entity->city)->city_name ?: 'Colombia') . (optional($entity->state)->state_name ? ', ' . $entity->state->state_name : '')),
        'actions' => [
            ['url' => route('backoffice.entity.edit', $entity), 'label' => 'Editar', 'icon' => 'edit', 'primary' => true],
            ['url' => route('frontoffice.entidades.index'), 'label' => 'Directorio Web', 'icon' => 'public'],
            ['url' => route('backoffice.entity.index'), 'label' => 'Listado', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="row">
        <div class="col s12 l8">
            <div class="card">
                <div class="card-content">
                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
                        <span style="padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;background:#ecfdf5;color:#166534;border:1px solid #86efac;">
                            {{ optional($entity->type_entity)->name ?: 'Sin categoría' }}
                        </span>
                        <span style="padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;background:{{ $isPublic ? '#15803d' : '#f1f5f9' }};color:{{ $isPublic ? '#ffffff' : '#475569' }};">
                            {{ $isPublic ? '✓ Publicada en Frontend Web' : 'Solo Panel Interno' }}
                        </span>
                        @if($entity->nit)
                            <span style="padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;background:#eff6ff;color:#1d4ed8;">
                                NIT {{ $entity->nit }}
                            </span>
                        @endif
                    </div>

                    @if($entity->representative_name)
                        <div style="padding:14px 16px;border-radius:12px;background:#f0fdf4;border:1px solid #bbf7d0;margin-bottom:18px;display:flex;align-items:center;gap:12px;">
                            <span style="width:42px;height:42px;border-radius:12px;background:#15803d;color:#ffffff;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="material-icons">badge</i>
                            </span>
                            <div>
                                <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:0.05em;color:#166534;">
                                    {{ $entity->representative_title ?: 'Representante / Titular' }}
                                </div>
                                <div style="font-size:16px;font-weight:800;color:#0f172a;">{{ $entity->representative_name }}</div>
                            </div>
                        </div>
                    @endif

                    <table class="striped">
                        <tbody>
                            <tr>
                                <td style="font-weight:700;width:210px;">Código Interno:</td>
                                <td>{{ $entity->entity_code ?: 'ID #' . $entity->id }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:700;">Ubicación:</td>
                                <td>
                                    {{ optional($entity->city)->city_name ?: '—' }}
                                    @if(optional($entity->state)->state_name), {{ $entity->state->state_name }}@endif
                                    @if(optional($entity->country)->country_name) — {{ $entity->country->country_name }}@endif
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight:700;">Dirección:</td>
                                <td>{{ $entity->plain_address ?: 'Sin dirección registrada' }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:700;">Horario de Atención:</td>
                                <td>{{ $entity->schedule ?: 'No registrado' }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:700;">Teléfono / PBX:</td>
                                <td>{{ $entity->phone ?: 'No registrado' }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:700;">WhatsApp / Celular:</td>
                                <td>
                                    @if($waUrl)
                                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" style="color:#15803d;font-weight:700;">{{ $entity->whatsapp }} (Abrir WhatsApp)</a>
                                    @else
                                        {{ $entity->whatsapp ?: 'No registrado' }}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight:700;">Correo Electrónico:</td>
                                <td>
                                    @if($entity->email)
                                        <a href="mailto:{{ $entity->email }}" style="color:#0369a1;font-weight:700;">{{ $entity->email }}</a>
                                    @else
                                        No registrado
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight:700;">Sitio Web Oficial:</td>
                                <td>
                                    @if($cleanUrl)
                                        <a href="{{ $cleanUrl }}" target="_blank" rel="noopener" style="color:#15803d;font-weight:700;">{{ $cleanUrl }}</a>
                                    @else
                                        No registrado
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight:700;">Coordenadas GPS:</td>
                                <td>
                                    @if($entity->latitude && $entity->longitude_value)
                                        {{ $entity->latitude }}, {{ $entity->longitude_value }}
                                    @else
                                        No registradas
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight:700;">Descripción:</td>
                                <td style="line-height:1.6;">{{ $entity->plain_description ?: 'Sin descripción' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col s12 l4">
            <div class="card">
                <div class="card-content">
                    <h6 style="font-weight:800;color:#0f3d21;margin-top:0;margin-bottom:14px;">Acciones y Ubicación</h6>

                    @if($entity->logo && file_exists(public_path('images/entities/images/logo/' . $entity->logo)))
                        <div style="text-align:center;margin-bottom:14px;">
                            <img src="{{ asset('images/entities/images/logo/' . $entity->logo) }}" alt="{{ $entity->name }}" style="max-height:110px;border-radius:10px;border:1px solid #e2e8f0;padding:6px;">
                        </div>
                    @endif

                    <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:16px;">
                        @if($mapsUrl)
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn" style="background:#0369a1;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">
                                <i class="material-icons left">map</i> Abrir en Google Maps
                            </a>
                        @endif
                        @if($waUrl)
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn" style="background:#16a34a;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">
                                <i class="material-icons left">chat</i> Contactar por WhatsApp
                            </a>
                        @endif
                        @if($cleanUrl)
                            <a href="{{ $cleanUrl }}" target="_blank" rel="noopener" class="btn" style="background:#0f3d21;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">
                                <i class="material-icons left">language</i> Visitar Sitio Web
                            </a>
                        @endif
                        <a href="{{ route('backoffice.entity.edit', $entity) }}" class="btn" style="background:#d97706;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">
                            <i class="material-icons left">edit</i> Editar Entidad
                        </a>
                        <button type="button" onclick="entityDelete();" class="btn" style="background:#dc2626;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">
                            <i class="material-icons left">delete</i> Eliminar Entidad
                        </button>
                    </div>

                    @if($entity->latitude && $entity->longitude_value && is_numeric($entity->latitude) && is_numeric($entity->longitude_value))
                        <div style="border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
                            <iframe
                                width="100%"
                                height="220"
                                style="border:0;display:block;"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                src="https://maps.google.com/maps?q={{ $entity->latitude }},{{ $entity->longitude_value }}&z=15&output=embed">
                            </iframe>
                        </div>
                    @endif

                    <div style="margin-top:14px;font-size:12px;color:#64748b;line-height:1.6;">
                        <div><strong>Registrado:</strong> {{ $entity->createdData() }}</div>
                        <div><strong>Actualizado:</strong> {{ $entity->updatedData() }}</div>
                        @if($entity->verified_at)
                            <div><strong>Verificado:</strong> {{ $entity->verified_at->format('Y-m-d H:i') }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="entity_form" name="entity_form" method="post" action="{{ route('backoffice.entity.destroy', $entity) }}">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('foot')
<script>
function entityDelete() {
    Swal.fire({
        title: '¿Deseas eliminar esta entidad?',
        text: 'Se enviará a la papelera de reciclaje y podrás restaurarla luego.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then(function (result) {
        if (result.isConfirmed || result.value) {
            $.ajax({
                url: "{{ route('backoffice.entity.destroy', $entity) }}",
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function () {
                    window.location.href = "{{ route('backoffice.entity.index') }}";
                },
                error: function () {
                    document.entity_form.submit();
                }
            });
        }
    });
}
</script>
@endsection
