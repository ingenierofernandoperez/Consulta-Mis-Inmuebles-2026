@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Sobre de Firma Electrónica')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .sig-card { background:#fff; border:1px solid #e2e8f0; border-radius:15px; padding:20px 22px; margin-bottom:18px; box-shadow:0 4px 14px rgba(15,23,42,.03); }
        .sig-card h6 { margin:0 0 14px; font-size:14.5px; font-weight:800; color:#0f291e; display:flex; align-items:center; justify-content:space-between; gap:8px; padding-bottom:10px; border-bottom:1px solid #f1f5f9; }
        .sig-grid-2 { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:14px; }
        .sig-grid-3 { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:14px; }
        @media (max-width: 900px) { .sig-grid-2, .sig-grid-3 { grid-template-columns:1fr; } }
        .sig-fld label { display:block; font-size:11.8px; font-weight:800; color:#334155; margin-bottom:5px; }
        .sig-fld input, .sig-fld select, .sig-fld textarea {
            display:block !important; width:100% !important; box-sizing:border-box !important;
            border:1px solid #cbd5e1 !important; border-radius:9px !important; background:#fff !important;
            padding:8px 11px !important; height:auto !important; margin:0 !important; font-size:13px !important; color:#0f172a !important;
        }
        .sig-row-card { border:1px solid #e2e8f0; border-radius:12px; padding:14px; background:#f8fafc; margin-bottom:12px; position:relative; }
        .sig-row-top { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:10px; flex-wrap:wrap; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.firmas.index') }}" style="color:black;">Firmas Electrónicas</a></li>
    <li class="breadcrumb-item active">Nuevo Sobre</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'border_color',
        'title' => 'Crear Sobre de Firma Electrónica',
        'subtitle' => 'Genera enlaces personales de firma con consentimiento informado (Ley 527/1999 y Decreto 2364/2012), OTP opcional, firma manuscrita digital, sello SHA-256 y certificado forense.',
        'actions' => [
            ['label' => 'Volver a Central de Firmas', 'url' => route('backoffice.juridica.firmas.index'), 'icon' => 'arrow_back'],
        ],
    ])

    @if($errors->any())
        <div class="card-panel red lighten-5 red-text text-darken-4" style="border-radius:12px;border:1px solid #fecaca;padding:12px 16px;">
            <strong>Por favor corrige los errores:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- SELECTOR RÁPIDO DE DOCUMENTO ORIGEN --}}
    <div class="sig-card" style="background:#f0fdf4;border-color:#bbf7d0;">
        <h6>
            <span><i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">link</i> Cargar Rápidamente desde un Módulo Existente</span>
        </h6>
        <div class="sig-grid-3">
            <div class="sig-fld">
                <label>Pre-llenar desde una Contratación Jurídica</label>
                <select id="quickPickContract" class="browser-default">
                    <option value="">-- Elegir contrato --</option>
                    @foreach($contracts as $c)
                        <option value="{{ $c->id }}" {{ $prefill['document_type'] === 'contrato' && (int)$prefill['signable_id'] === (int)$c->id ? 'selected' : '' }}>
                            {{ $c->code }} · {{ \Illuminate\Support\Str::limit($c->title, 55) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sig-fld">
                <label>Pre-llenar desde un Acta de Inventario</label>
                <select id="quickPickInventory" class="browser-default">
                    <option value="">-- Elegir inventario --</option>
                    @foreach($inventories as $inv)
                        <option value="{{ $inv->id }}" {{ $prefill['document_type'] === 'inventario' && (int)$prefill['signable_id'] === (int)$inv->id ? 'selected' : '' }}>
                            {{ $inv->code ?: ('INV-' . $inv->id) }} · {{ \Illuminate\Support\Str::limit($inv->property_name ?: $inv->name, 55) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sig-fld">
                <label>Pre-llenar desde un Recibo de Caja</label>
                <select id="quickPickReceipt" class="browser-default">
                    <option value="">-- Elegir recibo de caja --</option>
                    @foreach($cashReceipts ?? [] as $rc)
                        <option value="{{ $rc->id }}" {{ $prefill['document_type'] === 'recibo_caja' && (int)$prefill['signable_id'] === (int)$rc->id ? 'selected' : '' }}>
                            RC-{{ str_pad((string) $rc->id, 5, '0', STR_PAD_LEFT) }} · {{ \Illuminate\Support\Str::limit($rc->received_from, 36) }} ($ {{ number_format((float) $rc->payment, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('backoffice.juridica.firmas.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="signable_type" value="{{ old('signable_type', $prefill['signable_type']) }}">
        <input type="hidden" name="signable_id" value="{{ old('signable_id', $prefill['signable_id']) }}">

        <div class="sig-card">
            <h6><span><i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">description</i> 1. Datos del Documento y Seguridad Jurídica</span></h6>
            <div class="sig-grid-3">
                <div class="sig-fld" style="grid-column:span 2;">
                    <label>Título del Documento a Firmar *</label>
                    <input type="text" name="title" required value="{{ old('title', $prefill['title']) }}" placeholder="Ej: Contrato de Arrendamiento Urbano · Apartamento 402">
                </div>
                <div class="sig-fld">
                    <label>Tipo / Módulo Origen *</label>
                    <select name="document_type" class="browser-default">
                        @foreach($docTypes as $dk => $dm)
                            <option value="{{ $dk }}" {{ old('document_type', $prefill['document_type']) === $dk ? 'selected' : '' }}>{{ $dm['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="sig-grid-3" style="margin-top:12px;">
                <div class="sig-fld">
                    <label>Vigencia de los Enlaces (Días)</label>
                    <input type="number" name="expires_days" min="1" max="180" value="{{ old('expires_days', 15) }}">
                </div>
                <div class="sig-fld">
                    <label>Adjuntar PDF / DOCX Adicional (Opcional, máx. 10 MB)</label>
                    <input type="file" name="attachment" accept=".pdf,.doc,.docx" style="padding:6px;background:#f8fafc !important;">
                </div>
                <div class="sig-fld" style="display:flex;align-items:flex-end;">
                    <label style="display:flex;align-items:center;gap:8px;padding:9px 12px;border:1px solid #bbf7d0;background:#f0fdf4;border-radius:10px;width:100%;cursor:pointer;margin:0;">
                        <input type="checkbox" name="require_otp" value="1" {{ old('require_otp') ? 'checked' : '' }} style="position:static;opacity:1;pointer-events:auto;width:17px;height:17px;">
                        <span style="font-size:12px;color:#14532d;">Exigir verificación OTP por correo (Doble Factor Dec. 2364/2012)</span>
                    </label>
                </div>
            </div>

            <div class="sig-fld" style="margin-top:12px;">
                <label>Mensaje Personalizado para los Firmantes (Opcional)</label>
                <textarea name="message" rows="2" placeholder="Ej: Por favor revisa el documento completo y registra tu firma electrónica para perfeccionar el trámite...">{{ old('message') }}</textarea>
            </div>

            <div class="sig-fld" style="margin-top:12px;">
                <label>Contenido HTML del Documento que Verá el Firmante (Se sella su hash SHA-256 inmutable)</label>
                <textarea name="document_html_snapshot" rows="6" placeholder="Pega o revisa el contenido del documento que se mostrará al firmante...">{{ old('document_html_snapshot', $prefill['document_html_snapshot']) }}</textarea>
            </div>
        </div>

        {{-- FIRMANTES --}}
        <div class="sig-card">
            <h6>
                <span><i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">group</i> 2. Firmantes del Documento</span>
                <button type="button" id="btnAddSignerRow" class="btn-small green darken-3 white-text">
                    <i class="material-icons">person_add</i><span>Agregar Firmante</span>
                </button>
            </h6>

            <div id="signersContainer"></div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:12px;">
            <a href="{{ route('backoffice.juridica.firmas.index') }}" class="btn grey lighten-1 white-text">Cancelar</a>
            <button type="submit" class="btn green darken-3 white-text" style="padding:0 26px;">
                <i class="material-icons">send</i><span>Crear Sobre y Generar Enlaces de Firma</span>
            </button>
        </div>
    </form>
</div>
@endsection

@section('foot')
<script>
(function () {
    var usersList = @json($users);
    var initialSigners = @json(old('signers', $prefill['signers']));
    var container = document.getElementById('signersContainer');

    function esc(s) {
        return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    var userOptionsHtml = '<option value="">-- Autocompletar desde Usuarios --</option>' + usersList.map(function (u) {
        var nm = u.fullname || ((u.name || '') + ' ' + (u.last_name || '')).trim();
        return '<option value="' + u.id + '">' + esc(nm) + (u.document ? (' · ' + esc(u.document)) : '') + '</option>';
    }).join('');

    var usersById = {};
    usersList.forEach(function (u) { usersById[String(u.id)] = u; });

    function addSignerCard(data) {
        var idx = container.children.length;
        var d = data || { role_label: 'Firmante', name: '', doc_type: 'C.C.', doc_number: '', email: '', phone: '' };
        var div = document.createElement('div');
        div.className = 'sig-row-card';
        div.innerHTML = ''
            + '<div class="sig-row-top">'
            + '  <strong style="color:#14532d;font-size:13px;">Firmante #' + (idx + 1) + '</strong>'
            + '  <div style="display:flex;gap:8px;align-items:center;">'
            + '    <select class="browser-default sig-user-fill" style="width:240px;border:1px solid #cbd5e1;border-radius:8px;padding:4px 8px;font-size:12px;height:auto;">' + userOptionsHtml + '</select>'
            + '    <button type="button" class="btn-small red darken-2 white-text btnRemoveSigner" style="padding:0 10px;">Quitar</button>'
            + '  </div>'
            + '</div>'
            + '<div class="sig-grid-3">'
            + '  <div class="sig-fld"><label>Calidad / Rol en el Documento *</label><input type="text" name="signers[' + idx + '][role_label]" required value="' + esc(d.role_label) + '" placeholder="Ej: Arrendador, Arrendatario, Testigo"></div>'
            + '  <div class="sig-fld"><label>Nombre Completo *</label><input type="text" class="sf-name" name="signers[' + idx + '][name]" required value="' + esc(d.name) + '" placeholder="Nombre completo"></div>'
            + '  <div class="sig-fld"><label>Tipo de Documento</label><input type="text" name="signers[' + idx + '][doc_type]" value="' + esc(d.doc_type || 'C.C.') + '" placeholder="C.C. / NIT / C.E."></div>'
            + '  <div class="sig-fld"><label>Número de Documento</label><input type="text" class="sf-doc" name="signers[' + idx + '][doc_number]" value="' + esc(d.doc_number) + '" placeholder="Sin puntos ni guiones"></div>'
            + '  <div class="sig-fld"><label>Correo Electrónico</label><input type="email" class="sf-email" name="signers[' + idx + '][email]" value="' + esc(d.email) + '" placeholder="correo@ejemplo.com"></div>'
            + '  <div class="sig-fld"><label>Celular / WhatsApp</label><input type="text" class="sf-phone" name="signers[' + idx + '][phone]" value="' + esc(d.phone) + '" placeholder="3001234567"></div>'
            + '</div>';
        container.appendChild(div);
    }

    function reindexSigners() {
        Array.from(container.children).forEach(function (card, i) {
            card.querySelector('strong').textContent = 'Firmante #' + (i + 1);
            card.querySelectorAll('input[name^="signers["]').forEach(function (inp) {
                inp.name = inp.name.replace(/signers\[\d+\]/, 'signers[' + i + ']');
            });
        });
    }

    container.addEventListener('click', function (e) {
        if (e.target.closest('.btnRemoveSigner')) {
            if (container.children.length <= 1) return;
            e.target.closest('.sig-row-card').remove();
            reindexSigners();
        }
    });

    container.addEventListener('change', function (e) {
        if (e.target.classList.contains('sig-user-fill')) {
            var u = usersById[String(e.target.value)];
            if (!u) return;
            var card = e.target.closest('.sig-row-card');
            card.querySelector('.sf-name').value = u.fullname || ((u.name || '') + ' ' + (u.last_name || '')).trim();
            card.querySelector('.sf-doc').value = u.document || '';
            card.querySelector('.sf-email').value = u.email || '';
            card.querySelector('.sf-phone').value = u.phone || '';
        }
    });

    document.getElementById('btnAddSignerRow').addEventListener('click', function () {
        addSignerCard();
    });

    document.getElementById('quickPickContract').addEventListener('change', function () {
        if (this.value) {
            window.location.href = "{{ route('backoffice.juridica.firmas.create') }}?source=contrato&id=" + this.value;
        }
    });
    document.getElementById('quickPickInventory').addEventListener('change', function () {
        if (this.value) {
            window.location.href = "{{ route('backoffice.juridica.firmas.create') }}?source=inventario&id=" + this.value;
        }
    });
    var qpr = document.getElementById('quickPickReceipt');
    if (qpr) {
        qpr.addEventListener('change', function () {
            if (this.value) {
                window.location.href = "{{ route('backoffice.juridica.firmas.create') }}?source=recibo_caja&id=" + this.value;
            }
        });
    }

    (initialSigners && initialSigners.length ? initialSigners : [{}]).forEach(addSignerCard);
})();
</script>
@endsection
