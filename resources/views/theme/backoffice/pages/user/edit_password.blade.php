@extends('theme.backoffice.layouts.admin')

@section('title', 'Cambiar Contraseña')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.profile') }}" style="color:black;">Mi Perfil</a></li>
    <li class="breadcrumb-item active">Cambiar Contraseña</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'lock',
        'title' => 'Cambiar Contraseña',
        'subtitle' => 'Actualiza la clave de acceso de tu cuenta (' . ($user->email ?? '') . ').',
        'actions' => [
            ['url' => route('backoffice.user.profile'), 'label' => 'Volver a Mi Perfil', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card">
        <div class="card-content">
            <form method="post" action="{{ route('backoffice.user.change_password') }}">
                @csrf
                @method('PUT')
                <div class="cmi-form-section" style="margin-bottom:0;">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">vpn_key</i>
                        <div>
                            <h6>Seguridad de la Cuenta</h6>
                            <p>Utiliza una contraseña segura de al menos 8 caracteres.</p>
                        </div>
                    </div>

                    <div class="cmi-form-grid">
                        <div class="cmi-field">
                            <label class="cmi-lbl" for="old_password">Contraseña Actual <span class="req">*</span></label>
                            <input id="old_password" type="password" name="old_password" class="cmi-input browser-default" required autocomplete="current-password">
                            @error('old_password')<span class="cmi-err">{{ $message }}</span>@enderror
                        </div>
                        <div class="cmi-field">
                            <label class="cmi-lbl" for="password">Nueva Contraseña <span class="req">*</span></label>
                            <input id="password" type="password" name="password" class="cmi-input browser-default" required minlength="8" autocomplete="new-password">
                            @error('password')<span class="cmi-err">{{ $message }}</span>@enderror
                        </div>
                        <div class="cmi-field">
                            <label class="cmi-lbl" for="password_confirmation">Confirmar Nueva Contraseña <span class="req">*</span></label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="cmi-input browser-default" required minlength="8" autocomplete="new-password">
                        </div>
                    </div>

                    <div class="cmi-form-footer">
                        <a href="{{ route('backoffice.user.profile') }}" class="cmi-btn-cancel">Cancelar</a>
                        <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Actualizar Contraseña</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
