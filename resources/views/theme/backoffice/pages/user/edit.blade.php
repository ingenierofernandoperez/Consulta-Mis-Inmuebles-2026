@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Usuario: ' . $user->fullname)

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->has_role(config('app.administrador_role'));
    $dobFormatted = '';
    if (!empty($user->dob)) {
        try {
            $dobFormatted = \Carbon\Carbon::parse($user->dob)->format('Y-m-d');
        } catch (\Throwable $e) {
            $dobFormatted = '';
        }
    }
    $photoUrl = !empty($user->photo) ? url('images/users/photos/' . $user->photo) : url('images/users/photos/photo_default.jpg');
    $fallbackPhoto = url('images/users/photos/photo_default.jpg');
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'supervisor_account',
        'title' => 'Editar Usuario: ' . ($user->fullname ?: trim($user->name . ' ' . $user->last_name)),
        'subtitle' => 'Actualiza datos personales, contacto, ubicación, foto o contraseña.',
        'actions' => [
            ['url' => route('backoffice.user.show', $user), 'label' => 'Ver Ficha', 'icon' => 'visibility'],
            ['url' => route('backoffice.user.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    @if($isAdmin)
    <div class="cmi-subnav-tabs">
        <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-subnav-tab"><i class="material-icons">person</i> Ficha General</a>
        <a href="{{ route('backoffice.user.edit', $user) }}" class="cmi-subnav-tab is-active"><i class="material-icons">edit</i> Editar Datos</a>
        <a href="{{ route('backoffice.user.assign_role', $user) }}" class="cmi-subnav-tab"><i class="material-icons">security</i> Roles</a>
        <a href="{{ route('backoffice.user.assign_permission', $user) }}" class="cmi-subnav-tab"><i class="material-icons">vpn_key</i> Permisos</a>
        <a href="{{ route('backoffice.user.assign_position', $user) }}" class="cmi-subnav-tab"><i class="material-icons">work</i> Cargos</a>
        <a href="{{ route('backoffice.user.assign_speciality', $user) }}" class="cmi-subnav-tab"><i class="material-icons">school</i> Especialidades</a>
    </div>
    @endif

    @if($errors->any())
        <div class="card-panel" style="background:#fef2f2 !important;border:1px solid #fecaca !important;color:#991b1b !important;margin-bottom:16px;padding:14px 18px !important;">
            <strong style="display:block;margin-bottom:6px;">Por favor revisa los siguientes campos:</strong>
            <ul style="margin:0;padding-left:18px;list-style:disc;">
                @foreach($errors->all() as $err)
                    <li style="font-size:0.85rem;">{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('backoffice.user.update', $user) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- 1. Información Personal y Contacto --}}
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">contact_mail</i>
                <div>
                    <h6>1. Información Personal y Contacto</h6>
                    <p>Nombres, documento, teléfonos y correos electrónicos.</p>
                </div>
            </div>
            <div class="cmi-form-grid">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="code">Código de Usuario / Carnet</label>
                    <input id="code" type="text" name="code" class="cmi-input browser-default" value="{{ old('code', $user->code) }}" maxlength="50" placeholder="Ej. CMI-{{ str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) }}">
                    @error('code')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombres <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name', $user->name) }}" required maxlength="60">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="last_name">Apellidos <span class="req">*</span></label>
                    <input id="last_name" type="text" name="last_name" class="cmi-input browser-default" value="{{ old('last_name', $user->last_name) }}" required maxlength="60">
                    @error('last_name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="type_people_id">Tipo de Persona</label>
                    <select id="type_people_id" name="type_people_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($type_peoples as $tp)
                            <option value="{{ $tp->id }}" {{ old('type_people_id', $user->type_people_id) == $tp->id ? 'selected' : '' }}>{{ $tp->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="type_document_id">Tipo de Documento</label>
                    <select id="type_document_id" name="type_document_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($type_documents as $td)
                            <option value="{{ $td->id }}" {{ old('type_document_id', $user->type_document_id) == $td->id ? 'selected' : '' }}>{{ $td->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="document">Número de Documento <span class="req">*</span></label>
                    <input id="document" type="text" name="document" class="cmi-input browser-default" value="{{ old('document', $user->document) }}" required maxlength="30">
                    @error('document')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="gender_id">Género</label>
                    <select id="gender_id" name="gender_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($genders as $g)
                            <option value="{{ $g->id }}" {{ old('gender_id', $user->gender_id) == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="dob">Fecha de Nacimiento</label>
                    <input id="dob" type="date" name="dob" class="cmi-input browser-default" value="{{ old('dob', $dobFormatted) }}">
                    @error('dob')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="email">Email Particular <span class="req">*</span></label>
                    <input id="email" type="email" name="email" class="cmi-input browser-default" value="{{ old('email', $user->email) }}" required>
                    @error('email')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="email_two">Email Corporativo (visible en Carnet)</label>
                    <input id="email_two" type="email" name="email_two" class="cmi-input browser-default" value="{{ old('email_two', $user->email_two) }}" placeholder="colaborador@consultamisinmuebles.com">
                    @error('email_two')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="phone">Celular Particular <span class="req">*</span></label>
                    <input id="phone" type="tel" name="phone" class="cmi-input browser-default" value="{{ old('phone', $user->phone) }}" required maxlength="20">
                    @error('phone')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl">¿Celular Particular tiene WhatsApp?</label>
                    <div class="cmi-radio-row">
                        <label><input type="radio" class="with-gap" name="is_whatsapp" value="Si" {{ old('is_whatsapp', $user->is_whatsapp ?: 'Si') === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label><input type="radio" class="with-gap" name="is_whatsapp" value="No" {{ old('is_whatsapp', $user->is_whatsapp) === 'No' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="phone_two">Celular Corporativo (visible en Carnet)</label>
                    <input id="phone_two" type="tel" name="phone_two" class="cmi-input browser-default" value="{{ old('phone_two', $user->phone_two) }}" maxlength="20" placeholder="Ej. 3203052255">
                    @error('phone_two')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl">¿Celular Corporativo tiene WhatsApp?</label>
                    <div class="cmi-radio-row">
                        <label><input type="radio" class="with-gap" name="is_whatsapp_two" value="Si" {{ old('is_whatsapp_two', $user->is_whatsapp_two) === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label><input type="radio" class="with-gap" name="is_whatsapp_two" value="No" {{ old('is_whatsapp_two', $user->is_whatsapp_two ?: 'No') === 'No' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="currency_id">Moneda</label>
                    <select id="currency_id" name="currency_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($currencies as $cur)
                            <option value="{{ $cur->id }}" {{ old('currency_id', $user->currency_id) == $cur->id ? 'selected' : '' }}>{{ $cur->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl">¿Activo? <span class="req">*</span></label>
                    <div class="cmi-radio-row">
                        <label><input type="radio" class="with-gap" name="active" value="Si" {{ old('active', $user->active ?: 'Si') === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label><input type="radio" class="with-gap" name="active" value="No" {{ old('active', $user->active) === 'No' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl">¿Vivo?</label>
                    <div class="cmi-radio-row">
                        <label><input type="radio" class="with-gap" name="alive" value="Si" {{ old('alive', $user->alive ?: 'Si') === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label><input type="radio" class="with-gap" name="alive" value="No" {{ old('alive', $user->alive) === 'No' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                </div>

                @if($isAdmin)
                @php
                    $userPosIds = old('sync_positions_flag')
                        ? array_map('intval', (array) old('positions', []))
                        : ($user->positions ? $user->positions->pluck('id')->all() : []);
                @endphp
                <div class="cmi-field span-full">
                    <input type="hidden" name="sync_positions_flag" value="1">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:4px;">
                        <label class="cmi-lbl" for="positions" style="margin:0;">Cargos Organizacionales (Carnet y Perfil)</label>
                        <button type="button" class="btn btn-small green darken-3 white-text" style="height:26px;line-height:26px;padding:0 10px;font-size:11px;border-radius:7px;" onclick="cmiOpenQuickPosModal()">+ Nuevo Cargo</button>
                    </div>
                    <select id="positions" name="positions[]" class="cmi-select select2 browser-default" multiple data-placeholder="Selecciona uno o varios cargos...">
                        @foreach($positions ?? [] as $pos)
                            <option value="{{ $pos->id }}" {{ in_array((int) $pos->id, $userPosIds, true) ? 'selected' : '' }}>{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
        </div>

        {{-- 2. Ubicación --}}
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">location_on</i>
                <div>
                    <h6>2. Ubicación y Domicilio</h6>
                    <p>País, departamento, ciudad, barrio y dirección completa.</p>
                </div>
            </div>
            <div class="cmi-form-grid">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="country_id">País</label>
                    <select id="country_id" name="country_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona país...</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->country_code }}" {{ old('country_id', $user->country_id) == $country->country_code ? 'selected' : '' }}>{{ $country->country_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="state_id">Departamento</label>
                    <select id="state_id" name="state_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona departamento...</option>
                        @foreach($states as $st)
                            <option value="{{ $st->state_code }}" {{ old('state_id', $user->state_id) == $st->state_code ? 'selected' : '' }}>{{ $st->state_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="city_id">Ciudad</label>
                    <select id="city_id" name="city_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona ciudad...</option>
                        @foreach($cities as $ct)
                            <option value="{{ $ct->city_code }}" {{ old('city_id', $user->city_id) == $ct->city_code ? 'selected' : '' }}>{{ $ct->city_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="neighborhood_id">Barrio / Sector</label>
                    <select id="neighborhood_id" name="neighborhood_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona barrio...</option>
                        @foreach($neighborhoods as $nb)
                            <option value="{{ $nb->id }}" {{ old('neighborhood_id', $user->neighborhood_id) == $nb->id ? 'selected' : '' }}>{{ $nb->neighborhood_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="type_direction_id">Tipo de Vía</label>
                    <select id="type_direction_id" name="type_direction_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($type_directions as $td)
                            <option value="{{ $td->id }}" {{ old('type_direction_id', $user->type_direction_id) == $td->id ? 'selected' : '' }}>{{ $td->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="complement">Vía / Complemento</label>
                    <input id="complement" type="text" name="complement" class="cmi-input browser-default" value="{{ old('complement', $user->complement) }}">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="numeral">Número (#)</label>
                    <input id="numeral" type="text" name="numeral" class="cmi-input browser-default" value="{{ old('numeral', $user->numeral) }}">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="stripe">Placa (-)</label>
                    <input id="stripe" type="text" name="stripe" class="cmi-input browser-default" value="{{ old('stripe', $user->getAttributes()['stripe'] ?? '') }}">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="additional">Referencia Adicional</label>
                    <input id="additional" type="text" name="additional" class="cmi-input browser-default" value="{{ old('additional', $user->additional) }}">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="zipcode">Código Postal</label>
                    <input id="zipcode" type="text" name="zipcode" class="cmi-input browser-default" value="{{ old('zipcode', $user->zipcode) }}" maxlength="20">
                </div>
            </div>
        </div>

        {{-- 3. Cuentas Bancarias Múltiples --}}
        <div id="cmi-bank-accounts" class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">account_balance</i>
                <div>
                    <h6>3. Cuentas Bancarias (Múltiples y Predeterminada)</h6>
                    <p>Registra todas las cuentas bancarias o billeteras del usuario y marca la cuenta predeterminada para pagos y liquidaciones.</p>
                </div>
            </div>
            @include('theme.backoffice.layouts.includes.bank-accounts-repeater', [
                'repeaterId' => 'cmiUserEditBankRepeater',
                'bankAccounts' => $bankAccounts ?? collect(),
                'banks' => $banks ?? collect(),
                'type_accounts_banks' => $type_accounts_banks ?? collect(),
                'defaultHolderName' => $user->fullname ?: trim($user->name . ' ' . $user->last_name),
                'defaultHolderDocument' => $user->document ?: '',
            ])
        </div>

        {{-- 4. Contraseña Opcional, Foto y Biografía --}}
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">lock_open</i>
                <div>
                    <h6>4. Foto, Biografía y Cambio de Contraseña (Opcional)</h6>
                    <p>Deja los campos de contraseña vacíos si deseas conservar la clave actual.</p>
                </div>
            </div>
            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="password">Nueva Contraseña (opcional)</label>
                    <input id="password" type="password" name="password" class="cmi-input browser-default" minlength="8" autocomplete="new-password" placeholder="Dejar vacío para no cambiar">
                    @error('password')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="password_confirmation">Confirmar Nueva Contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="cmi-input browser-default" minlength="8" autocomplete="new-password" placeholder="Repite solo si cambias clave">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="photo">Cambiar Foto de Perfil</label>
                    <input type="file" id="photo" name="photo" class="cmi-input browser-default" style="padding-top:8px !important;" accept="image/*,.dng,.DNG">
                    @error('photo')<span class="cmi-err">{{ $message }}</span>@enderror
                    <div style="display:flex;align-items:center;gap:14px;margin-top:10px;flex-wrap:wrap;">
                        <img id="photoPreview" src="{{ $photoUrl }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';" alt="{{ $user->fullname }}" class="cmi-avatar-lg">
                        @php
                            $editQrSrc = (!empty($user->qrcode) && is_file(public_path('images/users/qrcodes/' . $user->qrcode)))
                                ? url('images/users/qrcodes/' . $user->qrcode)
                                : \App\Support\BarcodeService::makeQrDataUri(url('detalle-de-agente/' . ($user->slug ?: $user->id)), 140);
                            $editBarcodeData = \App\Support\BarcodeService::resolveForUser($user);
                        @endphp
                        @if($editQrSrc)
                            <img src="{{ $editQrSrc }}" alt="QR" style="width:76px;height:76px;border-radius:8px;border:1px solid #e2e8f0;padding:3px;background:#fff;">
                        @endif
                        @if(!empty($editBarcodeData['src']))
                            <img src="{{ $editBarcodeData['src'] }}" alt="Código de barras {{ $editBarcodeData['code'] }}" style="max-width:210px;height:auto;border-radius:8px;border:1px solid #e2e8f0;padding:4px;background:#fff;">
                        @endif
                    </div>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="description">Tu mejor frase / Biografía</label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="4">{{ old('description', strip_tags((string) $user->description)) }}</textarea>
                </div>
            </div>

            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Cambios</button>
            </div>
        </div>
    </form>
    @if($isAdmin)
        @include('theme.backoffice.pages.position.partials.quick-create-modal')
    @endif
</div>
@endsection

@section('foot')
    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript">
    $(function () {
        $('.select2').select2({ width: '100%' });

        $('#photo').on('change', function () {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) { $('#photoPreview').attr('src', e.target.result); };
                reader.readAsDataURL(this.files[0]);
            }
        });

        $('#country_id').on('change', function () {
            var code = $(this).val();
            $('#state_id').html('<option value="">Cargando...</option>').trigger('change.select2');
            $('#city_id').html('<option value="">Selecciona ciudad...</option>').trigger('change.select2');
            $('#neighborhood_id').html('<option value="">Selecciona barrio...</option>').trigger('change.select2');
            if (!code) return;
            $.get("{{ url('states') }}/" + encodeURIComponent(code), function (data) {
                var html = '<option value="">Selecciona departamento...</option>';
                $.each(data || [], function (_, item) {
                    html += '<option value="' + item.state_code + '">' + item.state_name + '</option>';
                });
                $('#state_id').html(html).trigger('change.select2');
            });
        });

        $('#state_id').on('change', function () {
            var code = $(this).val();
            $('#city_id').html('<option value="">Cargando...</option>').trigger('change.select2');
            $('#neighborhood_id').html('<option value="">Selecciona barrio...</option>').trigger('change.select2');
            if (!code) return;
            $.get("{{ url('cities') }}/" + encodeURIComponent(code), function (data) {
                var html = '<option value="">Selecciona ciudad...</option>';
                $.each(data || [], function (_, item) {
                    html += '<option value="' + item.city_code + '">' + item.city_name + '</option>';
                });
                $('#city_id').html(html).trigger('change.select2');
            });
        });

        $('#city_id').on('change', function () {
            var code = $(this).val();
            $('#neighborhood_id').html('<option value="">Cargando...</option>').trigger('change.select2');
            if (!code) return;
            $.get("{{ url('neighborhoods') }}/" + encodeURIComponent(code), function (data) {
                var html = '<option value="">Selecciona barrio...</option>';
                $.each(data || [], function (_, item) {
                    html += '<option value="' + item.id + '">' + item.neighborhood_name + '</option>';
                });
                $('#neighborhood_id').html(html).trigger('change.select2');
            });
        });
    });
    </script>
@endsection
