@extends('theme.backoffice.layouts.admin')

@section('title', 'Cambiar Contraseña')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .cmi-pwd-wrap { position: relative; }
        .cmi-pwd-wrap .cmi-input { padding-right: 44px !important; }
        .cmi-pwd-toggle {
            position: absolute; right: 6px; top: 50%; transform: translateY(-50%);
            width: 34px; height: 34px; border: none; background: transparent;
            color: #475569; border-radius: 8px; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .cmi-pwd-toggle:hover { background: #f1f5f9; color: #0f3d21; }
        .cmi-pwd-meter {
            height: 6px; border-radius: 999px; background: #e2e8f0;
            overflow: hidden; margin-top: 8px;
        }
        .cmi-pwd-meter-bar {
            height: 100%; width: 0%; border-radius: 999px;
            transition: width 0.25s ease, background-color 0.25s ease;
        }
        .cmi-pwd-rules {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px 14px; margin-top: 12px; padding: 12px 14px;
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;
            font-size: 12.2px; color: #475569;
        }
        .cmi-pwd-rule { display: flex; align-items: center; gap: 6px; font-weight: 600; }
        .cmi-pwd-rule i { font-size: 16px; color: #94a3b8; }
        .cmi-pwd-rule.is-ok { color: #15803d; }
        .cmi-pwd-rule.is-ok i { color: #16a34a; }
        @media (max-width: 640px) { .cmi-pwd-rules { grid-template-columns: 1fr; } }
    </style>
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

    @if(session('status'))
        <div class="card-panel" style="background:#f0fdf4;border:1px solid #86efac;border-radius:12px;color:#166534;font-weight:700;">
            <i class="material-icons left" style="margin-right:8px;">check_circle</i> {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="card-panel" style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;color:#991b1b;">
            <strong><i class="material-icons left" style="margin-right:6px;">error_outline</i> No se pudo actualizar la contraseña:</strong>
            <ul style="margin:6px 0 0 26px;list-style:disc;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-content">
            <form method="post" action="{{ route('backoffice.user.profile_change_password') }}" id="cmiChangePwdForm">
                @csrf
                @method('PUT')
                <div class="cmi-form-section" style="margin-bottom:0;">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">vpn_key</i>
                        <div>
                            <h6>Seguridad de la Cuenta</h6>
                            <p>Ingresa tu contraseña actual y define una nueva clave segura de al menos 8 caracteres.</p>
                        </div>
                    </div>

                    <div class="cmi-form-grid">
                        <div class="cmi-field">
                            <label class="cmi-lbl" for="old_password">Contraseña Actual <span class="req">*</span></label>
                            <div class="cmi-pwd-wrap">
                                <input id="old_password" type="password" name="old_password" class="cmi-input browser-default" required autocomplete="current-password" placeholder="Ingresa tu clave actual">
                                <button type="button" class="cmi-pwd-toggle" data-target="old_password" title="Mostrar / Ocultar">
                                    <i class="material-icons">visibility</i>
                                </button>
                            </div>
                            @error('old_password')<span class="cmi-err">{{ $message }}</span>@enderror
                        </div>

                        <div class="cmi-field">
                            <label class="cmi-lbl" for="password">Nueva Contraseña <span class="req">*</span></label>
                            <div class="cmi-pwd-wrap">
                                <input id="password" type="password" name="password" class="cmi-input browser-default" required minlength="8" autocomplete="new-password" placeholder="Mínimo 8 caracteres">
                                <button type="button" class="cmi-pwd-toggle" data-target="password" title="Mostrar / Ocultar">
                                    <i class="material-icons">visibility</i>
                                </button>
                            </div>
                            <div class="cmi-pwd-meter"><div class="cmi-pwd-meter-bar" id="cmiPwdBar"></div></div>
                            <small id="cmiPwdStrengthTxt" style="display:block;margin-top:4px;font-weight:700;color:#64748b;"></small>
                            @error('password')<span class="cmi-err">{{ $message }}</span>@enderror
                        </div>

                        <div class="cmi-field">
                            <label class="cmi-lbl" for="password_confirmation">Confirmar Nueva Contraseña <span class="req">*</span></label>
                            <div class="cmi-pwd-wrap">
                                <input id="password_confirmation" type="password" name="password_confirmation" class="cmi-input browser-default" required minlength="8" autocomplete="new-password" placeholder="Repite tu nueva contraseña">
                                <button type="button" class="cmi-pwd-toggle" data-target="password_confirmation" title="Mostrar / Ocultar">
                                    <i class="material-icons">visibility</i>
                                </button>
                            </div>
                            <small id="cmiPwdMatchTxt" style="display:block;margin-top:4px;font-weight:700;color:#64748b;"></small>
                        </div>
                    </div>

                    <div class="cmi-pwd-rules">
                        <div class="cmi-pwd-rule" id="ruleLen"><i class="material-icons">radio_button_unchecked</i> Mínimo 8 caracteres</div>
                        <div class="cmi-pwd-rule" id="ruleUpper"><i class="material-icons">radio_button_unchecked</i> Al menos una letra mayúscula</div>
                        <div class="cmi-pwd-rule" id="ruleNum"><i class="material-icons">radio_button_unchecked</i> Al menos un número o símbolo</div>
                        <div class="cmi-pwd-rule" id="ruleMatch"><i class="material-icons">radio_button_unchecked</i> La confirmación coincide</div>
                    </div>

                    <div class="cmi-form-footer" style="margin-top:18px;">
                        <a href="{{ route('backoffice.user.profile') }}" class="cmi-btn-cancel">Cancelar</a>
                        <button type="submit" class="cmi-btn-save" style="background:#15803d;color:#ffffff !important;">
                            <i class="material-icons">save</i> Actualizar Contraseña
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
(function () {
    document.querySelectorAll('.cmi-pwd-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var inp = document.getElementById(btn.getAttribute('data-target'));
            if (!inp) return;
            var isPwd = inp.type === 'password';
            inp.type = isPwd ? 'text' : 'password';
            var ico = btn.querySelector('i');
            if (ico) ico.textContent = isPwd ? 'visibility_off' : 'visibility';
        });
    });

    var pwd = document.getElementById('password');
    var conf = document.getElementById('password_confirmation');
    var bar = document.getElementById('cmiPwdBar');
    var strengthTxt = document.getElementById('cmiPwdStrengthTxt');
    var matchTxt = document.getElementById('cmiPwdMatchTxt');

    function setRule(id, ok) {
        var el = document.getElementById(id);
        if (!el) return;
        el.classList.toggle('is-ok', !!ok);
        var ico = el.querySelector('i');
        if (ico) ico.textContent = ok ? 'check_circle' : 'radio_button_unchecked';
    }

    function evaluate() {
        var v = pwd ? pwd.value : '';
        var c = conf ? conf.value : '';
        var hasLen = v.length >= 8;
        var hasUpper = /[A-Z]/.test(v);
        var hasNumSym = /[0-9!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(v);
        var matches = v.length >= 8 && v === c;

        setRule('ruleLen', hasLen);
        setRule('ruleUpper', hasUpper);
        setRule('ruleNum', hasNumSym);
        setRule('ruleMatch', matches);

        var score = 0;
        if (hasLen) score++;
        if (v.length >= 12) score++;
        if (hasUpper) score++;
        if (hasNumSym) score++;

        if (!v) {
            bar.style.width = '0%';
            strengthTxt.textContent = '';
        } else if (score <= 1) {
            bar.style.width = '28%';
            bar.style.backgroundColor = '#dc2626';
            strengthTxt.style.color = '#dc2626';
            strengthTxt.textContent = 'Seguridad: Débil';
        } else if (score === 2) {
            bar.style.width = '55%';
            bar.style.backgroundColor = '#d97706';
            strengthTxt.style.color = '#b45309';
            strengthTxt.textContent = 'Seguridad: Media';
        } else if (score === 3) {
            bar.style.width = '80%';
            bar.style.backgroundColor = '#16a34a';
            strengthTxt.style.color = '#15803d';
            strengthTxt.textContent = 'Seguridad: Buena';
        } else {
            bar.style.width = '100%';
            bar.style.backgroundColor = '#15803d';
            strengthTxt.style.color = '#14532d';
            strengthTxt.textContent = 'Seguridad: Excelente';
        }

        if (!c) {
            matchTxt.textContent = '';
        } else if (v === c) {
            matchTxt.style.color = '#15803d';
            matchTxt.textContent = '✓ Las contraseñas coinciden';
        } else {
            matchTxt.style.color = '#dc2626';
            matchTxt.textContent = '✕ Las contraseñas aún no coinciden';
        }
    }

    if (pwd) pwd.addEventListener('input', evaluate);
    if (conf) conf.addEventListener('input', evaluate);
})();
</script>
@endsection
