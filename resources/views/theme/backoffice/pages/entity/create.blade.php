@extends('theme.backoffice.layouts.admin')

@section('title', 'Crear Entidad')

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
    <li class="breadcrumb-item active">Crear</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_location_alt',
        'title' => 'Registrar Nueva Entidad',
        'subtitle' => 'Ingresa notarías, curadurías, oficinas de registro, casas de justicia, entidades públicas o puntos de entorno urbano.',
        'actions' => [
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

    <form method="POST" action="{{ route('backoffice.entity.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- SECCIÓN 1: IDENTIFICACIÓN Y VISIBILIDAD --}}
        <div class="cmi-ent-sec">
            <h6 class="cmi-ent-sec-title"><i class="material-icons">account_balance</i> 1. Identificación, Categoría y Visibilidad Web</h6>
            <div class="row">
                <div class="col s12 m5">
                    <label class="cmi-field-lbl">Nombre de la Entidad *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ej: Notaría Primera de Ibagué / Curaduría Urbana N.° 1..." class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">Categoría / Tipo de Entidad *</label>
                    <select name="type_entity_id" required class="cmi-field-inp browser-default">
                        <option value="">Selecciona categoría...</option>
                        @foreach($type_entities as $te)
                            <option value="{{ $te->id }}" {{ old('type_entity_id') == $te->id ? 'selected' : '' }}>
                                {{ ($te->is_real_estate === 'Si' ? '🏛 ' : '📍 ') . $te->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">NIT (Opcional)</label>
                    <input type="text" name="nit" value="{{ old('nit') }}" placeholder="Ej: 899999007-0" class="cmi-field-inp browser-default">
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">¿Mostrar en Directorio Público Frontend?</label>
                    <select name="show_in_frontend" class="cmi-field-inp browser-default">
                        <option value="Si" {{ old('show_in_frontend', 'Si') === 'Si' ? 'selected' : '' }}>Sí — Visible en Frontend (si su categoría está activa)</option>
                        <option value="No" {{ old('show_in_frontend') === 'No' ? 'selected' : '' }}>No — Ocultar del Frontend público</option>
                    </select>
                </div>
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">Estado en Plataforma</label>
                    <select name="active" class="cmi-field-inp browser-default">
                        <option value="Si" {{ old('active', 'Si') === 'Si' ? 'selected' : '' }}>Activa</option>
                        <option value="No" {{ old('active') === 'No' ? 'selected' : '' }}>Inactiva</option>
                    </select>
                </div>
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">Logo / Escudo (Opcional, soporta .dng)</label>
                    <input type="file" name="logo" accept="image/*,.dng,.DNG" class="cmi-field-inp browser-default" style="padding-top:7px;">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 2: REPRESENTANTE / NOTARIO / CURADOR --}}
        <div class="cmi-ent-sec">
            <h6 class="cmi-ent-sec-title"><i class="material-icons">badge</i> 2. Representante, Notario, Curador o Director Titular</h6>
            <div class="row">
                <div class="col s12 m5">
                    <label class="cmi-field-lbl">Nombre del Representante / Notario / Curador</label>
                    <input type="text" name="representative_name" value="{{ old('representative_name') }}" placeholder="Ej: Doris Mora Orrego / Arq. Manuel Medina Espinosa" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m4">
                    <label class="cmi-field-lbl">Cargo del Representante</label>
                    <input type="text" name="representative_title" list="repTitlesList" value="{{ old('representative_title') }}" placeholder="Ej: Notario Primero Titular / Curador Urbano N.° 1" class="cmi-field-inp browser-default">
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
                            <option value="{{ $ct->id }}" {{ old('contact_id') == $ct->id ? 'selected' : '' }}>{{ $ct->fullname }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- SECCIÓN 3: UBICACIÓN GEOGRÁFICA Y GPS --}}
        <div class="cmi-ent-sec">
            <h6 class="cmi-ent-sec-title"><i class="material-icons">location_on</i> 3. Ubicación Geográfica y Coordenadas GPS</h6>
            <div class="row">
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">País</label>
                    <select id="entCountryCode" name="country_code" class="cmi-field-inp browser-default">
                        <option value="">Selecciona país...</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->country_code }}" {{ old('country_code', $defaultCountryCode ?? 'COL') == $country->country_code ? 'selected' : '' }}>{{ $country->country_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Departamento</label>
                    <select id="entStateCode" name="state_code" class="cmi-field-inp browser-default">
                        <option value="">Selecciona departamento...</option>
                        @foreach($states as $state)
                            <option value="{{ $state->state_code }}" {{ old('state_code', $defaultStateCode ?? '') == $state->state_code ? 'selected' : '' }}>{{ $state->state_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Ciudad / Municipio</label>
                    <select id="entCityCode" name="city_code" class="cmi-field-inp browser-default">
                        <option value="">Selecciona ciudad...</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->city_code }}" {{ old('city_code', $defaultCityCode ?? '') == $city->city_code ? 'selected' : '' }}>{{ $city->city_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Barrio / Sector (Opcional)</label>
                    <select id="entNeighborhoodCode" name="neighborhood_code" class="cmi-field-inp browser-default">
                        <option value="">Opcional...</option>
                        @foreach($neighborhoods as $nb)
                            <option value="{{ $nb->neighborhood_code }}" {{ old('neighborhood_code') == $nb->neighborhood_code ? 'selected' : '' }}>{{ $nb->neighborhood_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12 m6">
                    <label class="cmi-field-lbl">Dirección Completa</label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="Ej: Calle 10A # 3-19, Barrio Centro, Ibagué, Tolima" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m2">
                    <label class="cmi-field-lbl">Latitud</label>
                    <input type="text" name="latitude" value="{{ old('latitude') }}" placeholder="Ej: 4.4446" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m2">
                    <label class="cmi-field-lbl">Longitud</label>
                    <input type="text" name="longitude" value="{{ old('longitude') }}" placeholder="Ej: -75.2422" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m2">
                    <label class="cmi-field-lbl">Código Postal</label>
                    <input type="text" name="zipcode" value="{{ old('zipcode') }}" placeholder="Ej: 730001" class="cmi-field-inp browser-default">
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12">
                    <label class="cmi-field-lbl">Enlace directo Google Maps (Opcional — si lo dejas vacío se genera automáticamente)</label>
                    <input type="text" name="map_link" value="{{ old('map_link') }}" placeholder="https://maps.google.com/..." class="cmi-field-inp browser-default">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 4: CANALES DE CONTACTO, HORARIO Y DESCRIPCIÓN --}}
        <div class="cmi-ent-sec">
            <h6 class="cmi-ent-sec-title"><i class="material-icons">contact_phone</i> 4. Canales de Atención, Horario y Descripción</h6>
            <div class="row">
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Teléfono / PBX</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Ej: (608) 2553016" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">WhatsApp / Celular</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="Ej: 3134096020" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Correo Electrónico</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="entidad@dominio.gov.co" class="cmi-field-inp browser-default">
                </div>
                <div class="col s12 m3">
                    <label class="cmi-field-lbl">Sitio Web Oficial</label>
                    <input type="text" name="url" value="{{ old('url') }}" placeholder="https://www.entidad.gov.co" class="cmi-field-inp browser-default">
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12">
                    <label class="cmi-field-lbl">Horario de Atención</label>
                    <input type="text" name="schedule" value="{{ old('schedule') }}" placeholder="Ej: Lunes a Viernes 7:30 a.m. - 5:00 p.m. · Sábados 8:00 a.m. - 12:00 m." class="cmi-field-inp browser-default">
                </div>
            </div>

            <div class="row" style="margin-top:12px;">
                <div class="col s12">
                    <label class="cmi-field-lbl">Descripción / Trámites y Servicios</label>
                    <textarea name="description" rows="4" placeholder="Detalla los trámites inmobiliarios, jurisdicción, recomendaciones o servicios clave de esta entidad..." class="cmi-field-inp browser-default">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:12px;margin-bottom:24px;">
            <a href="{{ route('backoffice.entity.index') }}" class="btn" style="background:#f1f5f9;color:#1e293b !important;box-shadow:none;border-radius:10px;text-transform:none;font-weight:700;">Cancelar</a>
            <button type="submit" class="btn" style="background:#15803d;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">
                <i class="material-icons left">save</i> Guardar Entidad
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
