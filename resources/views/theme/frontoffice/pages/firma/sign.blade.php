<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Firma Electrónica Segura · {{ $envelope->code }} · Consulta Mis Inmuebles S.A.S.</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; background: #f1f5f9; color: #0f172a;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            line-height: 1.5;
        }
        .sf-topbar {
            background: linear-gradient(90deg, #091712, #14532d);
            color: #fff; padding: 14px 22px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;
            box-shadow: 0 6px 20px rgba(0,0,0,.18);
        }
        .sf-brand { display: flex; align-items: center; gap: 12px; }
        .sf-brand img { height: 42px; width: auto; background: #fff; border-radius: 9px; padding: 3px; }
        .sf-wrap { max-width: 1120px; margin: 22px auto 44px; padding: 0 16px; }
        .sf-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(330px, 0.95fr); gap: 20px; align-items: start; }
        @media (max-width: 920px) { .sf-grid { grid-template-columns: 1fr; } }

        .sf-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px 22px; box-shadow: 0 8px 26px rgba(15,23,42,.06); margin-bottom: 16px; }
        .sf-card h2 { margin: 0 0 10px; font-size: 17px; color: #0f291e; display: flex; align-items: center; gap: 8px; }
        .sf-doc-view {
            max-height: 620px; overflow-y: auto; border: 1px solid #cbd5e1; border-radius: 12px;
            padding: 24px 26px; background: #fff; font-family: Georgia, "Times New Roman", serif; font-size: 14px; line-height: 1.65; color: #111827;
        }
        .sf-doc-view p { text-align: justify; margin: 0 0 10px; }
        .sf-alert { padding: 12px 15px; border-radius: 12px; font-size: 13.5px; font-weight: 700; margin-bottom: 16px; }
        .sf-alert.ok { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .sf-alert.err { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .sf-field { margin-bottom: 13px; }
        .sf-field label { display: block; font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 5px; }
        .sf-field input[type="text"], .sf-field textarea {
            width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; font-size: 14px; color: #0f172a; outline: none;
        }
        .sf-field input:focus, .sf-field textarea:focus { border-color: #15803d; box-shadow: 0 0 0 3px rgba(21,128,61,.14); }

        .sf-tabs { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 10px; }
        .sf-tab {
            border: 1px solid #cbd5e1; border-radius: 10px; padding: 9px 10px; background: #f8fafc; color: #334155;
            font-size: 12.5px; font-weight: 800; cursor: pointer; text-align: center;
        }
        .sf-tab.active { background: #14532d; border-color: #14532d; color: #fff; }

        .sf-canvas-wrap {
            border: 2px dashed #94a3b8; border-radius: 12px; background: #fff; position: relative; overflow: hidden; touch-action: none;
        }
        #signaturePad { display: block; width: 100%; height: 185px; cursor: crosshair; }
        .sf-typed-preview {
            border: 2px dashed #94a3b8; border-radius: 12px; background: #f8fafc; padding: 28px 16px;
            text-align: center; font-family: Georgia, "Brush Script MT", serif; font-style: italic; font-size: 28px; color: #0f291e; min-height: 110px;
        }
        .sf-btn {
            border: none; border-radius: 11px; padding: 12px 18px; font-size: 14px; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 7px; text-decoration: none; width: 100%;
        }
        .sf-btn-primary { background: linear-gradient(135deg, #15803d, #16a34a); color: #fff; box-shadow: 0 8px 20px rgba(21,128,61,.28); }
        .sf-btn-secondary { background: #e2e8f0; color: #0f172a; }
        .sf-btn-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .sf-legal-box {
            background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 11px; padding: 11px 12px; font-size: 11.8px; color: #14532d; margin: 12px 0 14px;
        }
    </style>
</head>
<body>
@php
    $agName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $isDone = $signer->status === 'firmado';
    $isBlocked = in_array($envelope->status, ['anulado', 'rechazado'], true) || $envelope->isExpired();
@endphp

<div class="sf-topbar">
    <div class="sf-brand">
        <img src="{{ asset('assets/logo.png') }}" alt="{{ $agName }}">
        <div>
            <div style="font-size:15.5px;font-weight:900;">{{ $agName }}</div>
            <div style="font-size:11.5px;color:#bbf7d0;">Sala Segura de Firma Electrónica · Ley 527 de 1999 y Decreto 2364 de 2012</div>
        </div>
    </div>
    <div style="font-size:12px;text-align:right;">
        <div style="font-family:monospace;font-weight:800;font-size:13.5px;">{{ $envelope->code }}</div>
        <div style="color:#86efac;">NIT 901575056-8 · WhatsApp +57 320 305 2255</div>
    </div>
</div>

<div class="sf-wrap">
    @if(session('success'))
        <div class="sf-alert ok">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="sf-alert err">{{ session('error') }}</div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="sf-alert err">
            @foreach($errors->all() as $e) <div>• {{ $e }}</div> @endforeach
        </div>
    @endif

    <div class="sf-grid">
        {{-- IZQUIERDA: VISOR DEL DOCUMENTO --}}
        <div class="sf-card">
            <h2><i class="material-icons" style="color:#15803d;">description</i> {{ $envelope->title }}</h2>
            <div style="font-size:12px;color:#475569;margin-bottom:12px;display:flex;flex-wrap:wrap;gap:10px;">
                <span><strong>Radicado:</strong> {{ $envelope->code }}</span>
                <span><strong>Hash SHA-256:</strong> <code style="font-size:11px;">{{ substr((string) $envelope->document_hash, 0, 22) }}…</code></span>
            </div>

            @if($envelope->message)
                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:10px 13px;font-size:13px;color:#1e3a8a;margin-bottom:12px;">
                    <strong>Mensaje de la Inmobiliaria:</strong> {{ $envelope->message }}
                </div>
            @endif

            @if($envelope->attachment_path)
                <div style="margin-bottom:12px;">
                    <a href="{{ asset($envelope->attachment_path) }}" target="_blank" class="sf-btn sf-btn-secondary" style="width:auto;padding:8px 14px;font-size:13px;">
                        <i class="material-icons" style="font-size:18px;">attach_file</i> Abrir Documento PDF Adjunto
                    </a>
                </div>
            @endif

            <div class="sf-doc-view">
                @if($envelope->document_html_snapshot)
                    {!! $envelope->document_html_snapshot !!}
                @else
                    <p>Revisa el documento adjunto antes de registrar tu firma electrónica.</p>
                @endif
            </div>
        </div>

        {{-- DERECHA: PANEL DEL FIRMANTE --}}
        <div>
            <div class="sf-card">
                <h2><i class="material-icons" style="color:#15803d;">verified_user</i> Panel del Firmante</h2>
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:11px;padding:11px 13px;margin-bottom:14px;font-size:13px;">
                    <div style="font-size:11px;font-weight:800;color:#15803d;text-transform:uppercase;">{{ $signer->role_label }}</div>
                    <div style="font-size:15px;font-weight:900;color:#0f172a;">{{ $signer->name }}</div>
                    @if($signer->email)
                        <div style="font-size:12px;color:#475569;">{{ $signer->email }}</div>
                    @endif
                </div>

                @if($isDone)
                    <div class="sf-alert ok" style="text-align:center;">
                        <i class="material-icons" style="font-size:36px;display:block;margin-bottom:4px;">check_circle</i>
                        ¡Firma Electrónica Registrada Exitosamente!<br>
                        <span style="font-weight:500;font-size:12px;">{{ $signer->signed_at ? $signer->signed_at->format('d/m/Y H:i:s') : '' }} · IP {{ $signer->ip_address }}</span>
                    </div>
                    <div style="text-align:center;border:1px dashed #86efac;border-radius:11px;padding:12px;margin-bottom:14px;">
                        @if($signer->signature_type === 'manuscrita' && $signer->signature_image)
                            <img src="{{ $signer->signature_image }}" alt="Tu firma" style="max-height:70px;max-width:220px;">
                        @else
                            <div style="font-family:Georgia,serif;font-style:italic;font-size:24px;color:#0f291e;">{{ $signer->typed_signature ?: $signer->name }}</div>
                        @endif
                        <div style="font-family:monospace;font-size:10.5px;color:#475569;margin-top:6px;word-break:break-all;">
                            Hash: {{ $signer->signer_hash }}
                        </div>
                    </div>
                    <a href="{{ route('frontoffice.firma.verify', $envelope->code) }}" class="sf-btn sf-btn-primary">
                        <i class="material-icons">verified_user</i> Ver Certificado Público de Verificación
                    </a>
                @elseif($isBlocked)
                    <div class="sf-alert err">
                        Este sobre de firma ya no está activo (estado: <strong>{{ strtoupper($envelope->status) }}</strong>{{ $envelope->isExpired() ? ' / VENCIDO' : '' }}).
                        Comunícate con Consulta Mis Inmuebles al +57 320 305 2255.
                    </div>
                @else
                    <form id="publicSignForm" method="POST" action="{{ route('frontoffice.firma.submit', $signer->token) }}">
                        @csrf
                        <input type="hidden" name="signature_type" id="sigTypeInput" value="manuscrita">
                        <input type="hidden" name="signature_image" id="sigImageInput">
                        <input type="hidden" name="geolocation" id="sigGeoInput">

                        <div class="sf-field">
                            <label>Confirma tu Número de Documento ({{ $signer->doc_type ?: 'C.C.' }}) *</label>
                            <input type="text" name="confirm_doc_number" required value="{{ old('confirm_doc_number', $signer->doc_number) }}" placeholder="Ingresa tu número de cédula o NIT">
                        </div>

                        @if($envelope->require_otp)
                            <div class="sf-field" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:11px;padding:11px;">
                                <label style="color:#1e3a8a;">Verificación de Doble Factor (Código OTP 6 Dígitos) *</label>
                                <div style="display:flex;gap:8px;margin-bottom:6px;">
                                    <input type="text" name="otp_input" maxlength="6" placeholder="Ej: 123456" style="flex:1;letter-spacing:3px;font-weight:800;text-align:center;">
                                    <button type="button" id="btnRequestOtp" class="sf-btn sf-btn-secondary" style="width:auto;padding:8px 12px;font-size:12px;">Solicitar OTP</button>
                                </div>
                                <div id="otpFeedback" style="font-size:11.5px;color:#1e40af;"></div>
                            </div>
                        @endif

                        <div class="sf-field">
                            <label>Modo de Firma Electrónica</label>
                            <div class="sf-tabs">
                                <button type="button" class="sf-tab active" data-mode="manuscrita">Dibujar Firma (Táctil / Mouse)</button>
                                <button type="button" class="sf-tab" data-mode="tipografica">Firma Caligráfica</button>
                            </div>

                            <div id="paneManuscrita">
                                <div class="sf-canvas-wrap">
                                    <canvas id="signaturePad"></canvas>
                                </div>
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px;">
                                    <span style="font-size:11.5px;color:#64748b;">Dibuja tu firma dentro del recuadro</span>
                                    <button type="button" id="btnClearPad" style="border:none;background:none;color:#b91c1c;font-weight:800;font-size:12px;cursor:pointer;">Limpiar trazo</button>
                                </div>
                            </div>

                            <div id="paneTipografica" style="display:none;">
                                <input type="text" name="typed_signature" id="typedSigInput" value="{{ old('typed_signature', $signer->name) }}" placeholder="Escribe tu nombre completo">
                                <div class="sf-typed-preview" id="typedSigPreview" style="margin-top:8px;">{{ $signer->name }}</div>
                            </div>
                        </div>

                        <div class="sf-legal-box">
                            <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;margin:0;font-weight:600;">
                                <input type="checkbox" name="accepted_terms" value="1" required style="margin-top:3px;width:18px;height:18px;flex-shrink:0;">
                                <span>
                                    Declaro haber leído íntegramente el documento y <strong>acepto firmarlo electrónicamente</strong> con plena validez jurídica conforme a la <strong>Ley 527 de 1999</strong>, el <strong>Decreto 2364 de 2012</strong>, el <strong>CGP (Arts. 243 y 244)</strong> y autorizo el tratamiento de datos personales (<strong>Ley 1581 de 2012</strong>), incluyendo registro de IP, fecha/hora y sello criptográfico SHA-256.
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="sf-btn sf-btn-primary">
                            <i class="material-icons">border_color</i> Firmar y Sellar Electrónicamente
                        </button>
                    </form>

                    <div style="margin-top:12px;text-align:center;">
                        <button type="button" id="btnToggleReject" style="border:none;background:none;color:#991b1b;font-size:12px;font-weight:700;cursor:pointer;text-decoration:underline;">
                            No estoy de acuerdo · Rechazar documento
                        </button>
                        <form id="rejectForm" method="POST" action="{{ route('frontoffice.firma.reject', $signer->token) }}" style="display:none;margin-top:10px;text-align:left;background:#fef2f2;padding:12px;border-radius:10px;border:1px solid #fecaca;">
                            @csrf
                            <div class="sf-field">
                                <label style="color:#991b1b;">Indica el motivo del rechazo *</label>
                                <textarea name="rejection_reason" rows="2" required placeholder="Explica qué dato o cláusula debe corregirse..."></textarea>
                            </div>
                            <button type="submit" class="sf-btn sf-btn-danger" style="padding:9px 14px;font-size:12.5px;">Confirmar Rechazo</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var canvas = document.getElementById('signaturePad');
    if (canvas) {
        var ctx = canvas.getContext('2d');
        var drawing = false;
        var hasStroke = false;

        function resizeCanvas() {
            var ratio = Math.max(window.devicePixelRatio || 1, 1);
            var rect = canvas.getBoundingClientRect();
            if (!rect.width) return;
            canvas.width = rect.width * ratio;
            canvas.height = rect.height * ratio;
            ctx.scale(ratio, ratio);
            ctx.lineWidth = 2.4;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = '#0f291e';
        }
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        function pos(e) {
            var r = canvas.getBoundingClientRect();
            var pt = e.touches ? e.touches[0] : e;
            return { x: pt.clientX - r.left, y: pt.clientY - r.top };
        }

        function start(e) {
            drawing = true;
            hasStroke = true;
            var p = pos(e);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            e.preventDefault();
        }
        function move(e) {
            if (!drawing) return;
            var p = pos(e);
            ctx.lineTo(p.x, p.y);
            ctx.stroke();
            e.preventDefault();
        }
        function end() { drawing = false; }

        canvas.addEventListener('mousedown', start);
        canvas.addEventListener('mousemove', move);
        window.addEventListener('mouseup', end);
        canvas.addEventListener('touchstart', start, { passive: false });
        canvas.addEventListener('touchmove', move, { passive: false });
        window.addEventListener('touchend', end);

        document.getElementById('btnClearPad').addEventListener('click', function () {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasStroke = false;
        });

        var tabs = document.querySelectorAll('.sf-tab');
        var sigTypeInput = document.getElementById('sigTypeInput');
        var paneMan = document.getElementById('paneManuscrita');
        var paneTip = document.getElementById('paneTipografica');
        tabs.forEach(function (t) {
            t.addEventListener('click', function () {
                tabs.forEach(function (x) { x.classList.remove('active'); });
                this.classList.add('active');
                var mode = this.getAttribute('data-mode');
                sigTypeInput.value = mode;
                paneMan.style.display = mode === 'manuscrita' ? 'block' : 'none';
                paneTip.style.display = mode === 'tipografica' ? 'block' : 'none';
                if (mode === 'manuscrita') resizeCanvas();
            });
        });

        var typedInp = document.getElementById('typedSigInput');
        var typedPrev = document.getElementById('typedSigPreview');
        if (typedInp && typedPrev) {
            typedInp.addEventListener('input', function () {
                typedPrev.textContent = this.value || 'Tu firma';
            });
        }

        document.getElementById('publicSignForm').addEventListener('submit', function (e) {
            if (sigTypeInput.value === 'manuscrita') {
                if (!hasStroke) {
                    e.preventDefault();
                    alert('Por favor dibuja tu firma manuscrita dentro del recuadro antes de continuar.');
                    return false;
                }
                document.getElementById('sigImageInput').value = canvas.toDataURL('image/png');
            }
        });
    }

    var btnOtp = document.getElementById('btnRequestOtp');
    if (btnOtp) {
        btnOtp.addEventListener('click', function () {
            btnOtp.disabled = true;
            btnOtp.textContent = 'Enviando...';
            fetch("{{ route('frontoffice.firma.otp', $signer->token) }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            }).then(function (r) { return r.json(); }).then(function (data) {
                document.getElementById('otpFeedback').textContent = data.message || 'Código enviado.';
            }).catch(function () {
                document.getElementById('otpFeedback').textContent = 'Error solicitando OTP. Intenta nuevamente.';
            }).finally(function () {
                btnOtp.disabled = false;
                btnOtp.textContent = 'Reenviar OTP';
            });
        });
    }

    var btnRej = document.getElementById('btnToggleReject');
    if (btnRej) {
        btnRej.addEventListener('click', function () {
            var rf = document.getElementById('rejectForm');
            rf.style.display = rf.style.display === 'none' ? 'block' : 'none';
        });
    }
})();
</script>
</body>
</html>
