@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Entidad: ' . $entity->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .cmi-ent-sec {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 20px 22px; margin-bottom: 18px;
        }
        .cmi-ent-sec-title {
            display: flex; align-items: center; gap: 8px;
            font-size: 15px; font-weight: 800; color: #0f3d21;
            margin: 0 0 16px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0;
        }
        .cmi-ent-sec-title i { color: #15803d; font-size: 20px; }
        .cmi-field-lbl { display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px; }
        .cmi-field-inp {
            width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 10px;
            padding: 0 12px; font-size: 13.5px; color: #0f172a; background: #ffffff;
        }
        .cmi-field-inp:focus { outline: none; border-color: #15803d; box-shadow: 0 0 0 3px rgba(21, 128, 61, 0.12); }
        textarea.cmi-field-inp { height: auto; padding: 10px 12px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.entity.index') }}" style="color:black;">Entidades</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit_location_alt',
        'title' => 'Editar Entidad: ' . $entity->name,
        'subtitle' => 'Actualiza datos institucionales, representante/notario/curador, ubicación GPS, contacto y visibilidad en Frontend.',
        'actions' => [
            ['url' => route('backoffice.entity.show', $entity), 'label' => 'Ver Ficha', 'icon' => 'visibility'],
            ['url' => route('backoffice.entity.index'), 'label' => 'Volver al Listado', 'icon' => 'arrow_back'],
        ],
    ])

    @if($errors->any())
        <div class="card-panel red lighten-5" style="border:1px solid #fecaca;border-radius:12px;color:#991b1b;">
            <strong>Por favor revisa los siguientes campos:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('backoffice.entity.update', $entity) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- SECCIÓN 1 --}}
        <div class="cmi-ent-sec">
            <h6 class="cmi-ent-sec-title"><i class="material-icons">account_balance</i> 1. Identificación, Categoría y Visibilidad Web</h6>
            <div class="row">
                <div class="col s12 m5">
                    <label class="cmi-field-lbl">Nombre de la Entidad *</label>
                    <input type="text" name="name" value="{{ old('name', $entity->name) }}" required class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">Categoría / Tipo de Entidad *</label>
                    <select name="type_entity_id" required class="cmi-field-inp browser-default">
                        <option value="">Selecciona categoría...</option>
                        @foreach($type_entities as $te)
                            <option value="{{ $te->id }}" {{ old('type_entity_id', $entity->type_entity_id) == $te->id ? 'selected' : '' }}>
                                {{ ($te->is_real_estate === 'Si' ? '🏛 ' : '📍 ') . $te->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">NIT (Opcional)</label>
                    <input type="text" name="nit" value="{{ old('nit', $entity->nit) }}" class="cmi-field-inp browser-default">
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">¿Mostrar en Directorio Público Frontend?</label>
                    <select name="show_in_frontend" class="cmi-field-inp browser-default">
                        <option value="Si" {{ old('show_in_frontend', $entity->show_in_frontend ?? 'Si') === 'Si' ? 'selected' : '' }}>Sí — Visible en Frontend (si su categoría está activa)</option>
                        <option value="No" {{ old('show_in_frontend', $entity->show_in_frontend ?? 'Si') === 'No' ? 'selected' : '' }}>No — Ocultar del Frontend público</option>
                    </select>
                </div>
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">Estado en Plataforma</label>
                    <select name="active" class="cmi-field-inp browser-default">
                        <option value="Si" {{ old('active', $entity->active ?? 'Si') === 'Si' ? 'selected' : '' }}>Activa</option>
                        <option value="No" {{ old('active', $entity->active ?? 'Si') === 'No' ? 'selected' : '' }}>Inactiva</option>
                    </select>
                </div>
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">Logo / Escudo (Reemplazar opcional)</label>
                    <input type="file" name="logo" accept="image/*,.dng,.DNG" class="cmi-field-inp browser-default" style="padding-top:7px;">
                    @if($entity->logo)
                        <small style="color:#15803d;font-weight:700;">Actual: {{ $entity->logo }}</small>
                    @endif
                </div>
            </div>
        </div>

        {{-- SECCIÓN 2 --}}
        <div class="cmi-ent-sec">
            <h6 class="cmi-ent-sec-title"><i class="material-icons">badge</i> 2. Representante, Notario, Curador o Director Titular</h6>
            <div class="row">
                <div class="col s12 m5">
                    <label class="cmi-field-lbl">Nombre del Representante / Notario / Curador</label>
                    <input type="text" name="representative_name" value="{{ old('representative_name', $entity->representative_name) }}" placeholder="Ej: Doris Mora Orrego / Arq. Manuel Medina Espinosa" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">Cargo del Representante</label>
                    <input type="text" name="representative_title" list="repTitlesList" value="{{ old('representative_title', $entity->representative_title) }}" placeholder="Ej: Notario Primero Titular" class="cmi-field-inp browser-default">
                    <datalist id="repTitlesList">
                        <option value="Notario Primero Titular">
                        <option value="Notaria Titular">
                        <option value="Curador Urbano N.° 1">
                        <option value="Curadora Urbana N.° 2">
                        <option value="Registrador Principal ORIP">
                        <option value="Director Territorial">
                        <option value="Presidente Ejecutivo">
                        <option value="Gerente General">
                        <option value="Coordinador Casa de Justicia">
                        <option value="Representante Legal">
                    </datalist>
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Contacto Interno (Opcional)</label>
                    <select name="contact_id" class="cmi-field-inp browser-default">
                        <option value="">Ninguno</option>
                        @foreach($contacts as $ct)
                            <option value="{{ $ct->id }}" {{ old('contact_id', $entity->contact_id) == $ct->id ? 'selected' : '' }}>{{ $ct->fullname }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- SECCIÓN 3 --}}
        <div class="cmi-ent-sec">
            <h6 class="cmi-ent-sec-title"><i class="material-icons">location_on</i> 3. Ubicación Geográfica y Coordenadas GPS</h6>
            <div class="row">
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">País</label>
                    <select id="entCountryCode" name="country_code" class="cmi-field-inp browser-default">
                        <option value="">Selecciona país...</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->country_code }}" {{ old('country_code', $entity->country_code ?: 'COL') == $country->country_code ? 'selected' : '' }}>{{ $country->country_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Departamento</label>
                    <select id="entStateCode" name="state_code" class="cmi-field-inp browser-default">
                        <option value="">Selecciona departamento...</option>
                        @foreach($states as $state)
                            <option value="{{ $state->state_code }}" {{ old('state_code', $entity->state_code) == $state->state_code ? 'selected' : '' }}>{{ $state->state_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Ciudad / Municipio</label>
                    <select id="entCityCode" name="city_code" class="cmi-field-inp browser-default">
                        <option value="">Selecciona ciudad...</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->city_code }}" {{ old('city_code', $entity->city_code) == $city->city_code ? 'selected' : '' }}>{{ $city->city_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Barrio / Sector (Opcional)</label>
                    <select id="entNeighborhoodCode" name="neighborhood_code" class="cmi-field-inp browser-default">
                        <option value="">Opcional...</option>
                        @foreach($neighborhoods as $nb)
                            <option value="{{ $nb->neighborhood_code }}" {{ old('neighborhood_code', $entity->neighborhood_code) == $nb->neighborhood_code ? 'selected' : '' }}>{{ $nb->neighborhood_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12 m6">
                    <label class="cmi-field-lbl">Dirección Completa</label>
                    <input type="text" name="address" value="{{ old('address', $entity->plain_address) }}" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m2">
                    <label class="cmi-field-lbl">Latitud</label>
                    <input type="text" name="latitude" value="{{ old('latitude', $entity->latitude) }}" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m2">
                    <label class="cmi-field-lbl">Longitud</label>
                    <input type="text" name="longitude" value="{{ old('longitude', $entity->longitude_value) }}" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m2">
                    <label class="cmi-field-lbl">Código Postal</label>
                    <input type="text" name="zipcode" value="{{ old('zipcode', $entity->zipcode) }}" class="cmi-field-inp browser-default">
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12">
                    <label class="cmi-field-lbl">Enlace directo Google Maps (Opcional)</label>
                    <input type="text" name="map_link" value="{{ old('map_link', $entity->map_link) }}" class="cmi-field-inp browser-default">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 4 --}}
        <div class="cmi-ent-sec">
            <h6 class="cmi-ent-sec-title"><i class="material-icons">contact_phone</i> 4. Canales de Atención, Horario y Descripción</h6>
            <div class="row">
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Teléfono / PBX</label>
                    <input type="text" name="phone" value="{{ old('phone', $entity->phone) }}" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">WhatsApp / Celular</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $entity->whatsapp) }}" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Correo Electrónico</label>
                    <input type="email" name="email" value="{{ old('email', $entity->email) }}" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Sitio Web Oficial</label>
                    <input type="text" name="url" value="{{ old('url', $entity->url) }}" class="cmi-field-inp browser-default">
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12">
                    <label class="cmi-field-lbl">Horario de Atención</label>
                    <input type="text" name="schedule" value="{{ old('schedule', $entity->schedule) }}" class="cmi-field-inp browser-default">
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12">
                    <label class="cmi-field-lbl">Descripción / Trámites y Servicios</label>
                    <textarea name="description" rows="4" class="cmi-field-inp browser-default">{{ old('description', $entity->plain_description) }}</textarea>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:12px;margin-bottom:24px;">
            <a href="{{ route('backoffice.entity.index') }}" class="btn" style="background:#f1f5f9;color:#1e293b !important;box-shadow:none;border-radius:10px;text-transform:none;font-weight:700;">Cancelar</a>
            <button type="submit" class="btn" style="background:#15803d;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">
                <i class="material-icons left">save</i> Guardar Cambios
            </button>
        </div>
    </form>
</div>
@endsection

@section('foot')
<script>
$(function () {
    $('#entCountryCode').on('change', function () {
        var c = $(this).val();
        $('#entStateCode').html('<option value="">Cargando...</option>');
        $('#entCityCode').html('<option value="">Selecciona ciudad...</option>');
        $('#entNeighborhoodCode').html('<option value="">Opcional...</option>');
        if (!c) { $('#entStateCode').html('<option value="">Selecciona departamento...</option>'); return; }
        $.get('/entity/geo/states/' + encodeURIComponent(c), function (rows) {
            var html = '<option value="">Selecciona departamento...</option>';
            (rows || []).forEach(function (r) { html += '<option value="' + r.state_code + '">' + r.state_name + '</option>'; });
            $('#entStateCode').html(html);
        });
    });

    $('#entStateCode').on('change', function () {
        var s = $(this).val();
        $('#entCityCode').html('<option value="">Cargando...</option>');
        $('#entNeighborhoodCode').html('<option value="">Opcional...</option>');
        if (!s) { $('#entCityCode').html('<option value="">Selecciona ciudad...</option>'); return; }
        $.get('/entity/geo/cities/' + encodeURIComponent(s), function (rows) {
            var html = '<option value="">Selecciona ciudad...</option>';
            (rows || []).forEach(function (r) { html += '<option value="' + r.city_code + '">' + r.city_name + '</option>'; });
            $('#entCityCode').html(html);
        });
    });

    $('#entCityCode').on('change', function () {
        var ct = $(this).val();
        $('#entNeighborhoodCode').html('<option value="">Cargando...</option>');
        if (!ct) { $('#entNeighborhoodCode').html('<option value="">Opcional...</option>'); return; }
        $.get('/entity/geo/neighborhoods/' + encodeURIComponent(ct), function (rows) {
            var html = '<option value="">Opcional...</option>';
            (rows || []).forEach(function (r) { html += '<option value="' + r.neighborhood_code + '">' + r.neighborhood_name + '</option>'; });
            $('#entNeighborhoodCode').html(html);
        });
    });
});
</script>
@endsection
