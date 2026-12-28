@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Usuario | Módulo: Usuarios')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">Nuevo Usuario</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'person_add',
        'title' => 'Registrar Nuevo Usuario',
        'subtitle' => 'Completa los datos de acceso, identificación, contacto y ubicación del usuario.',
        'actions' => [
            ['url' => route('backoffice.user.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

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

    <form method="post" action="{{ route('backoffice.user.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="online" value="0">

        {{-- 1. Acceso, Rol y Estado --}}
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">security</i>
                <div>
                    <h6>1. Cuenta, Rol y Seguridad</h6>
                    <p>Define el rol principal, credenciales de ingreso y estado inicial de la cuenta.</p>
                </div>
            </div>
            <div class="cmi-form-grid">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="role">Rol Principal <span class="req">*</span></label>
                    <select id="role" name="role" class="cmi-select select2 browser-default" required>
                        <option value="">Selecciona un rol...</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="email">Email Particular <span class="req">*</span></label>
                    <input id="email" type="email" name="email" class="cmi-input browser-default" value="{{ old('email') }}" required placeholder="usuario@correo.com">
                    @error('email')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="email_two">Email Corporativo (visible en Carnet)</label>
                    <input id="email_two" type="email" name="email_two" class="cmi-input browser-default" value="{{ old('email_two') }}" placeholder="colaborador@consultamisinmuebles.com">
                    @error('email_two')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="password">Contraseña <span class="req">*</span></label>
                    <input id="password" type="password" name="password" class="cmi-input browser-default" required minlength="8" autocomplete="new-password" placeholder="Mínimo 8 caracteres">
                    @error('password')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="password_confirmation">Confirmar Contraseña <span class="req">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="cmi-input browser-default" required minlength="8" autocomplete="new-password" placeholder="Repite la contraseña">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="active">Estado de Cuenta <span class="req">*</span></label>
                    <select id="active" name="active" class="cmi-select browser-default" required>
                        <option value="Si" {{ old('active', 'Si') === 'Si' ? 'selected' : '' }}>Activo (Sí)</option>
                        <option value="No" {{ old('active') === 'No' ? 'selected' : '' }}>Inactivo (No)</option>
                    </select>
                    @error('active')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field span-full">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:4px;">
                        <label class="cmi-lbl" for="positions" style="margin:0;">Cargos Organizacionales (Carnet y Perfil)</label>
                        <button type="button" class="btn btn-small green darken-3 white-text" style="height:26px;line-height:26px;padding:0 10px;font-size:11px;border-radius:7px;" onclick="cmiOpenQuickPosModal()">+ Nuevo Cargo</button>
                    </div>
                    <select id="positions" name="positions[]" class="cmi-select select2 browser-default" multiple data-placeholder="Opcional: selecciona uno o varios cargos...">
                        @foreach($positions ?? [] as $pos)
                            <option value="{{ $pos->id }}" {{ in_array((string) $pos->id, array_map('strval', (array) old('positions', [])), true) ? 'selected' : '' }}>{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- 2. Identificación y Contacto --}}
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">contact_mail</i>
                <div>
                    <h6>2. Información Personal y Contacto</h6>
                    <p>Nombres completos, documento de identidad y teléfonos de contacto.</p>
                </div>
            </div>
            <div class="cmi-form-grid">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="code">Código de Usuario / Carnet</label>
                    <input id="code" type="text" name="code" class="cmi-input browser-default" value="{{ old('code', $suggestedCode ?? '') }}" maxlength="50" placeholder="Ej. {{ $suggestedCode ?? '1001' }}">
                    <small style="color:#64748b;font-size:11px;">Sugerido automático único (en el carnet se muestra como CMI-{{ str_pad((string) preg_replace('/\D+/', '', (string) ($suggestedCode ?? '1')), 4, '0', STR_PAD_LEFT) }}).</small>
                    @error('code')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombres <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name') }}" required maxlength="60">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="last_name">Apellidos <span class="req">*</span></label>
                    <input id="last_name" type="text" name="last_name" class="cmi-input browser-default" value="{{ old('last_name') }}" required maxlength="60">
                    @error('last_name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="type_people_id">Tipo de Persona</label>
                    <select id="type_people_id" name="type_people_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($type_peoples as $tp)
                            <option value="{{ $tp->id }}" {{ old('type_people_id') == $tp->id ? 'selected' : '' }}>{{ $tp->name }}</option>
                        @endforeach
                    </select>
                    @error('type_people_id')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="type_document_id">Tipo de Documento</label>
                    <select id="type_document_id" name="type_document_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($type_documents as $td)
                            <option value="{{ $td->id }}" {{ old('type_document_id') == $td->id ? 'selected' : '' }}>{{ $td->name }}</option>
                        @endforeach
                    </select>
                    @error('type_document_id')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="document">Número de Documento <span class="req">*</span></label>
                    <input id="document" type="text" name="document" class="cmi-input browser-default" value="{{ old('document') }}" required maxlength="30" placeholder="Ej. 1110456789">
                    @error('document')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="gender_id">Género</label>
                    <select id="gender_id" name="gender_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($genders as $g)
                            <option value="{{ $g->id }}" {{ old('gender_id') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                        @endforeach
                    </select>
                    @error('gender_id')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="dob">Fecha de Nacimiento</label>
                    <input id="dob" type="date" name="dob" class="cmi-input browser-default" value="{{ old('dob') }}">
                    @error('dob')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="phone">Celular Particular <span class="req">*</span></label>
                    <input id="phone" type="tel" name="phone" class="cmi-input browser-default" value="{{ old('phone') }}" required maxlength="20" placeholder="Ej. 3203052255">
                    @error('phone')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl">¿Celular Particular tiene WhatsApp?</label>
                    <div class="cmi-radio-row">
                        <label><input type="radio" class="with-gap" name="is_whatsapp" value="Si" {{ old('is_whatsapp', 'Si') === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label><input type="radio" class="with-gap" name="is_whatsapp" value="No" {{ old('is_whatsapp') === 'No' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="phone_two">Celular Corporativo (visible en Carnet)</label>
                    <input id="phone_two" type="tel" name="phone_two" class="cmi-input browser-default" value="{{ old('phone_two') }}" maxlength="20" placeholder="Ej. 3203052255">
                    @error('phone_two')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl">¿Celular Corporativo tiene WhatsApp?</label>
                    <div class="cmi-radio-row">
                        <label><input type="radio" class="with-gap" name="is_whatsapp_two" value="Si" {{ old('is_whatsapp_two') === 'Si' ? 'checked' : '' }}><span>Sí</span></label>
                        <label><input type="radio" class="with-gap" name="is_whatsapp_two" value="No" {{ old('is_whatsapp_two', 'No') === 'No' ? 'checked' : '' }}><span>No</span></label>
                    </div>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="currency_id">Moneda Preferida</label>
                    <select id="currency_id" name="currency_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($currencies as $cur)
                            <option value="{{ $cur->id }}" {{ old('currency_id') == $cur->id ? 'selected' : '' }}>{{ $cur->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- 3. Ubicación y Dirección --}}
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">location_on</i>
                <div>
                    <h6>3. Ubicación y Domicilio</h6>
                    <p>Selecciona país, departamento, ciudad y barrio (carga dinámica automática).</p>
                </div>
            </div>
            <div class="cmi-form-grid">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="country_id">País</label>
                    <select id="country_id" name="country_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona país...</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->country_code }}" {{ old('country_id', $defaultCountry ?? '') == $country->country_code ? 'selected' : '' }}>{{ $country->country_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="state_id">Departamento</label>
                    <select id="state_id" name="state_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona departamento...</option>
                        @foreach($states as $st)
                            <option value="{{ $st->state_code }}" {{ old('state_id') == $st->state_code ? 'selected' : '' }}>{{ $st->state_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="city_id">Ciudad</label>
                    <select id="city_id" name="city_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona ciudad...</option>
                        @foreach($cities as $ct)
                            <option value="{{ $ct->city_code }}" {{ old('city_id') == $ct->city_code ? 'selected' : '' }}>{{ $ct->city_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="neighborhood_id">Barrio / Sector</label>
                    <select id="neighborhood_id" name="neighborhood_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona barrio...</option>
                        @foreach($neighborhoods as $nb)
                            <option value="{{ $nb->id }}" {{ old('neighborhood_id') == $nb->id ? 'selected' : '' }}>{{ $nb->neighborhood_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="type_direction_id">Tipo de Vía</label>
                    <select id="type_direction_id" name="type_direction_id" class="cmi-select select2 browser-default">
                        <option value="">Selecciona...</option>
                        @foreach($type_directions as $td)
                            <option value="{{ $td->id }}" {{ old('type_direction_id') == $td->id ? 'selected' : '' }}>{{ $td->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="complement">Vía / Complemento</label>
                    <input id="complement" type="text" name="complement" class="cmi-input browser-default" value="{{ old('complement') }}" placeholder="Ej. 3">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="numeral">Número (#)</label>
                    <input id="numeral" type="text" name="numeral" class="cmi-input browser-default" value="{{ old('numeral') }}" placeholder="Ej. 8">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="stripe">Placa (-)</label>
                    <input id="stripe" type="text" name="stripe" class="cmi-input browser-default" value="{{ old('stripe') }}" placeholder="Ej. 39">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="additional">Referencia Adicional</label>
                    <input id="additional" type="text" name="additional" class="cmi-input browser-default" value="{{ old('additional') }}" placeholder="Edificio, apto, torre...">
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="zipcode">Código Postal</label>
                    <input id="zipcode" type="text" name="zipcode" class="cmi-input browser-default" value="{{ old('zipcode') }}" maxlength="20">
                </div>
            </div>
        </div>

        {{-- 4. Cuentas Bancarias Múltiples --}}
        <div id="cmi-bank-accounts" class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">account_balance</i>
                <div>
                    <h6>4. Cuentas Bancarias (Múltiples y Predeterminada)</h6>
                    <p>Agrega una o varias cuentas bancarias, billeteras digitales o llaves Bre-B y define cuál será la predeterminada.</p>
                </div>
            </div>
            @include('theme.backoffice.layouts.includes.bank-accounts-repeater', [
                'repeaterId' => 'cmiUserCreateBankRepeater',
                'bankAccounts' => $bankAccounts ?? collect(),
                'banks' => $banks ?? collect(),
                'type_accounts_banks' => $type_accounts_banks ?? collect(),
                'defaultHolderName' => '',
                'defaultHolderDocument' => '',
            ])
        </div>

        {{-- 5. Foto y Perfil Profesional --}}
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">photo_camera</i>
                <div>
                    <h6>5. Foto de Perfil y Frase / Biografía</h6>
                    <p>Imagen visible en carnet, fichas de inmuebles y directorio de agentes.</p>
                </div>
            </div>
            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="photo">Foto de Perfil (JPG, PNG, WEBP — máx. 4 MB)</label>
                    <input type="file" id="photo" name="photo" class="cmi-input browser-default" style="padding-top:8px !important;" accept="image/*,.dng,.DNG">
                    @error('photo')<span class="cmi-err">{{ $message }}</span>@enderror
                    <div style="margin-top:10px;">
                        <img id="photoPreview" src="{{ url('images/users/photos/photo_default.jpg') }}" alt="Vista previa" class="cmi-avatar-lg">
                    </div>
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="description">Tu mejor frase / Biografía</label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="4" placeholder="Breve descripción o perfil profesional...">{{ old('description') }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.user.index') }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Usuario</button>
            </div>
        </div>
    </form>
    @include('theme.backoffice.pages.position.partials.quick-create-modal')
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
