@php
    $isEdit = isset($novelty) && $novelty->exists;
    $curPropId = old('property_id', $isEdit ? $novelty->property_id : ($selectedPropertyId ?? ''));
    $curOwnerId = old('owner_user_id', $isEdit ? $novelty->owner_user_id : ($preloadedOwners[0]['id'] ?? ''));
    $curOwnerName = old('owner_name', $isEdit ? $novelty->owner_name : ($preloadedOwners[0]['fullname'] ?? ''));
    $curOwnerEmail = old('owner_email', $isEdit ? $novelty->owner_email : ($preloadedOwners[0]['email'] ?? ''));
    $curOwnerPhone = old('owner_phone', $isEdit ? $novelty->owner_phone : ($preloadedOwners[0]['phone'] ?? ''));
    $curDate = old('event_date', $isEdit && $novelty->event_date ? $novelty->event_date->format('Y-m-d') : date('Y-m-d'));
    $curTime = old('event_time', $isEdit ? $novelty->event_time : date('H:i'));
@endphp

<style>
    .cmi-nov-upload-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 12px;
    }
    .cmi-nov-drop {
        border: 1.5px dashed #94a3b8;
        border-radius: 12px;
        padding: 13px 14px;
        background: #f8fafc;
        transition: border-color .15s, background .15s;
    }
    .cmi-nov-drop:hover { border-color: #15803d; background: #f0fdf4; }
    .cmi-nov-drop-hdr {
        display: flex; align-items: center; gap: 7px; font-size: 0.84rem; font-weight: 800; color: #0f172a; margin-bottom: 5px;
    }
    .cmi-nov-drop-sub { font-size: 0.74rem; color: #475569; margin-bottom: 9px; line-height: 1.35; }
    .cmi-nov-file-list { margin-top: 8px; display: flex; flex-wrap: wrap; gap: 6px; }
    .cmi-nov-file-chip {
        display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 7px;
        background: #ffffff; border: 1px solid #cbd5e1; font-size: 0.72rem; font-weight: 700; color: #0f172a;
    }
    .cmi-nov-check-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 10px; }
    .cmi-nov-check-card {
        display: flex !important; align-items: flex-start !important; gap: 9px; padding: 11px 13px !important;
        border-radius: 10px; border: 1.5px solid #cbd5e1; background: #f8fafc; cursor: pointer;
        height: auto !important; margin: 0 !important; box-sizing: border-box;
    }
    .cmi-nov-check-card input[type="checkbox"] {
        position: static !important; opacity: 1 !important; pointer-events: auto !important;
        width: 17px !important; height: 17px !important; margin: 2px 0 0 0 !important; flex-shrink: 0; accent-color: #15803d;
    }
    .cmi-nov-check-lbl {
        position: static !important; display: block !important; height: auto !important; padding: 0 !important;
        line-height: 1.35 !important; font-size: 0.82rem !important; font-weight: 700 !important; color: #0f172a !important;
    }
    .cmi-nov-check-lbl::before, .cmi-nov-check-lbl::after { display: none !important; content: none !important; }
</style>

@if($errors->any())
    <div class="cmi-erp-alert is-red">
        <i class="material-icons">error</i>
        <div>
            <strong>Revisa los campos obligatorios:</strong>
            <ul style="margin:4px 0 0 16px;">
                @foreach($errors->all() as $err)
                    <li style="list-style:disc;">{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- 1. INMUEBLE, PROPIETARIO Y FECHA/HORA --}}
<div class="cmi-erp-card">
    <div class="cmi-erp-card-head">
        <h6><i class="material-icons">location_city</i> 1. Inmueble, Propietario Destinatario y Fecha / Hora Exacta</h6>
        <span class="cmi-erp-badge is-green">Envío 100% Manual</span>
    </div>
    <div class="cmi-erp-card-body">
        <div class="cmi-erp-form-grid">
            <div class="cmi-erp-field span-2">
                <label for="nov_property_id">Inmueble *</label>
                <select id="nov_property_id" name="property_id" class="cmi-erp-sel browser-default" required>
                    <option value="">— Selecciona el inmueble —</option>
                    @foreach($properties as $pr)
                        <option value="{{ $pr->id }}" {{ (string) $curPropId === (string) $pr->id ? 'selected' : '' }}>
                            Cód. {{ $pr->code }} · {{ \Illuminate\Support\Str::limit($pr->title ?: $pr->address, 65) }}
                        </option>
                    @endforeach
                </select>
                <small id="novOwnerHint" style="color:#15803d;font-size:0.73rem;font-weight:700;">
                    Al elegir el inmueble se cargan automáticamente sus propietarios registrados.
                </small>
            </div>
            <div class="cmi-erp-field">
                <label for="nov_event_date">Fecha de la Novedad *</label>
                <input type="date" id="nov_event_date" name="event_date" class="cmi-erp-inp browser-default" value="{{ $curDate }}" required>
            </div>
            <div class="cmi-erp-field">
                <label for="nov_event_time">Hora Exacta *</label>
                <input type="time" id="nov_event_time" name="event_time" class="cmi-erp-inp browser-default" value="{{ $curTime }}" required>
            </div>

            <div class="cmi-erp-field">
                <label for="nov_owner_user_id">Propietario del Inmueble (destinatario)</label>
                <select id="nov_owner_user_id" name="owner_user_id" class="cmi-erp-sel browser-default">
                    <option value="">— Seleccionar o digitar abajo —</option>
                    @foreach($preloadedOwners as $ow)
                        <option value="{{ $ow['id'] }}" data-name="{{ $ow['fullname'] }}" data-email="{{ $ow['email'] }}" data-phone="{{ $ow['phone'] }}" {{ (string) $curOwnerId === (string) $ow['id'] ? 'selected' : '' }}>
                            ★ {{ $ow['fullname'] }} ({{ $ow['document'] }})
                        </option>
                    @endforeach
                    @foreach($allOwners as $u)
                        <option value="{{ $u->id }}" data-name="{{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}" data-email="{{ $u->email }}" data-phone="{{ $u->phone ?: $u->phone_two }}" {{ (string) $curOwnerId === (string) $u->id ? 'selected' : '' }}>
                            {{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }} ({{ $u->document }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-erp-field">
                <label for="nov_owner_name">Nombre del Propietario</label>
                <input type="text" id="nov_owner_name" name="owner_name" class="cmi-erp-inp browser-default" value="{{ $curOwnerName }}" placeholder="Nombre completo del propietario">
            </div>
            <div class="cmi-erp-field">
                <label for="nov_owner_email">Correo del Propietario (para envío manual)</label>
                <input type="email" id="nov_owner_email" name="owner_email" class="cmi-erp-inp browser-default" value="{{ $curOwnerEmail }}" placeholder="propietario@correo.com">
            </div>
            <div class="cmi-erp-field">
                <label for="nov_owner_phone">WhatsApp / Celular del Propietario</label>
                <input type="text" id="nov_owner_phone" name="owner_phone" class="cmi-erp-inp browser-default" value="{{ $curOwnerPhone }}" placeholder="+57 3XX XXX XXXX">
            </div>
        </div>
    </div>
</div>

{{-- 2. CLASIFICACIÓN Y DETALLE DE LA NOVEDAD --}}
<div class="cmi-erp-card">
    <div class="cmi-erp-card-head">
        <h6><i class="material-icons">description</i> 2. Clasificación, Detalle y Registro de Chats</h6>
    </div>
    <div class="cmi-erp-card-body">
        <div class="cmi-erp-form-grid">
            <div class="cmi-erp-field span-2">
                <label for="nov_title">Asunto / Título de la Novedad *</label>
                <input type="text" id="nov_title" name="title" class="cmi-erp-inp browser-default" value="{{ old('title', $isEdit ? $novelty->title : '') }}" required placeholder="Ej: Filtración de agua en baño principal · Visita cliente interesado · Comprobante pago canon">
            </div>
            <div class="cmi-erp-field">
                <label for="nov_category">Categoría *</label>
                <select id="nov_category" name="category" class="cmi-erp-sel browser-default" required>
                    @foreach($categories as $ck => $cm)
                        <option value="{{ $ck }}" {{ old('category', $isEdit ? $novelty->category : 'visita_comercial') === $ck ? 'selected' : '' }}>{{ $cm['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-erp-field">
                <label for="nov_priority">Prioridad *</label>
                <select id="nov_priority" name="priority" class="cmi-erp-sel browser-default" required>
                    @foreach($priorities as $pk => $pm)
                        <option value="{{ $pk }}" {{ old('priority', $isEdit ? $novelty->priority : 'media') === $pk ? 'selected' : '' }}>{{ $pm['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-erp-field">
                <label for="nov_status">Estado de Gestión *</label>
                <select id="nov_status" name="status" class="cmi-erp-sel browser-default" required>
                    @foreach($statuses as $sk => $sm)
                        <option value="{{ $sk }}" {{ old('status', $isEdit ? $novelty->status : 'abierta') === $sk ? 'selected' : '' }}>{{ $sm['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-erp-field">
                <label for="nov_estimated_cost">Costo / Monto Estimado (COP, opcional)</label>
                <input type="number" id="nov_estimated_cost" name="estimated_cost" class="cmi-erp-inp browser-default" min="0" step="1000" value="{{ old('estimated_cost', $isEdit ? $novelty->estimated_cost : 0) }}">
            </div>

            <div class="cmi-erp-field span-full">
                <label for="nov_description">Descripción Completa de la Novedad *</label>
                <textarea id="nov_description" name="description" class="cmi-erp-txt browser-default" rows="5" required placeholder="Describe detalladamente lo ocurrido, quién participó, observaciones de la visita, daño encontrado, acuerdos o soporte reportado...">{{ old('description', $isEdit ? $novelty->description : '') }}</textarea>
            </div>

            <div class="cmi-erp-field span-full">
                <label for="nov_chat_transcript">Transcripción / Extracto de Chats (WhatsApp, Correos, Mensajes — opcional)</label>
                <textarea id="nov_chat_transcript" name="chat_transcript" class="cmi-erp-txt browser-default" rows="4" placeholder="Pega aquí conversaciones de WhatsApp o correos relevantes para que queden registrados y buscables en los reportes diarios/semanales/mensuales/anuales...">{{ old('chat_transcript', $isEdit ? $novelty->chat_transcript : '') }}</textarea>
            </div>

            <div class="cmi-erp-field span-full">
                <label for="nov_action_required">Acción Requerida / Compromisos de Seguimiento (opcional)</label>
                <textarea id="nov_action_required" name="action_required" class="cmi-erp-txt browser-default" rows="2" placeholder="Ej: Solicitar cotización de plomería y esperar aprobación del propietario antes del viernes...">{{ old('action_required', $isEdit ? $novelty->action_required : '') }}</textarea>
            </div>
        </div>
    </div>
</div>

{{-- 3. DIGITALIZACIÓN Y CARGA MÚLTIPLE DE EVIDENCIAS --}}
<div class="cmi-erp-card">
    <div class="cmi-erp-card-head">
        <h6><i class="material-icons">cloud_upload</i> 3. Digitalizar y Cargar Fotos, Documentos, Evidencias y Chats</h6>
        <span class="cmi-erp-badge is-blue">Soporta .JPG, .PNG, .WEBP, .DNG, .PDF, Word, Excel, Audio/Video</span>
    </div>
    <div class="cmi-erp-card-body">
        <div class="cmi-nov-upload-grid">
            <div class="cmi-nov-drop">
                <div class="cmi-nov-drop-hdr"><i class="material-icons" style="color:#15803d;">photo_camera</i> Fotos y Evidencias Visuales</div>
                <div class="cmi-nov-drop-sub">Sube múltiples fotos del inmueble, daños, arreglos o lecturas (.jpg, .png, .webp, .dng).</div>
                <input type="file" name="files_foto[]" multiple accept="image/*,.dng,.DNG" class="cmi-nov-file-inp" data-preview="prev_foto">
                <div id="prev_foto" class="cmi-nov-file-list"></div>
            </div>

            <div class="cmi-nov-drop">
                <div class="cmi-nov-drop-hdr"><i class="material-icons" style="color:#1d4ed8;">document_scanner</i> Digitalizar / Escanear (Cámara o PDF)</div>
                <div class="cmi-nov-drop-sub">Usa la cámara del celular/tablet para digitalizar facturas, actas o recibos al instante.</div>
                <input type="file" name="files_digitalizado[]" multiple accept="image/*,.pdf,.dng,.DNG" capture="environment" class="cmi-nov-file-inp" data-preview="prev_dig">
                <div id="prev_dig" class="cmi-nov-file-list"></div>
            </div>

            <div class="cmi-nov-drop">
                <div class="cmi-nov-drop-hdr"><i class="material-icons" style="color:#6d28d9;">description</i> Documentos (PDF, Word, Excel)</div>
                <div class="cmi-nov-drop-sub">Cotizaciones, recibos de servicios, cartas, paz y salvos, cuentas de cobro o contratos.</div>
                <input type="file" name="files_documento[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip" class="cmi-nov-file-inp" data-preview="prev_doc">
                <div id="prev_doc" class="cmi-nov-file-list"></div>
            </div>

            <div class="cmi-nov-drop">
                <div class="cmi-nov-drop-hdr"><i class="material-icons" style="color:#0f766e;">chat</i> Capturas de Chats / WhatsApp / Correos</div>
                <div class="cmi-nov-drop-sub">Pantallazos de WhatsApp, Telegram, SMS o correos exportados como evidencia.</div>
                <input type="file" name="files_chat[]" multiple accept="image/*,.pdf,.dng,.DNG" class="cmi-nov-file-inp" data-preview="prev_chat">
                <div id="prev_chat" class="cmi-nov-file-list"></div>
            </div>

            <div class="cmi-nov-drop">
                <div class="cmi-nov-drop-hdr"><i class="material-icons" style="color:#b45309;">videocam</i> Audios, Videos u Otros Soportes</div>
                <div class="cmi-nov-drop-sub">Notas de voz de WhatsApp (.ogg/.mp3/.m4a), videos cortos (.mp4) o archivos comprimidos.</div>
                <input type="file" name="files_audio_video[]" multiple accept="audio/*,video/*,.zip,.rar" class="cmi-nov-file-inp" data-preview="prev_media">
                <div id="prev_media" class="cmi-nov-file-list"></div>
            </div>
        </div>
    </div>
</div>

{{-- 4. CONTROL DE DESTINATARIOS (ENVÍO 100% MANUAL) --}}
<div class="cmi-erp-card">
    <div class="cmi-erp-card-head">
        <h6><i class="material-icons">send</i> 4. Destinatarios del Reporte (Envío 100% Manual — Sin Envío Automático)</h6>
    </div>
    <div class="cmi-erp-card-body">
        <div class="cmi-erp-alert is-blue" style="margin-bottom:12px;">
            <i class="material-icons">info</i>
            <div>
                <strong>Política de Envío Manual:</strong> Al guardar este formulario <strong>NO</strong> se enviará ningún correo ni WhatsApp automáticamente. La novedad quedará registrada como <em>Pendiente de Envío Manual</em> para que puedas revisar todas las evidencias y decidir exactamente cuándo enviarla a la Inmobiliaria y/o al Propietario.
            </div>
        </div>
        <div class="cmi-nov-check-row">
            <label class="cmi-nov-check-card">
                <input type="checkbox" name="report_to_agency" value="Si" {{ old('report_to_agency', $isEdit ? $novelty->report_to_agency : 'Si') === 'Si' ? 'checked' : '' }}>
                <span class="cmi-nov-check-lbl">
                    <strong>Reportar a la Inmobiliaria</strong><br>
                    <small style="color:#475569;font-weight:500;">Habilita envío manual por correo corporativo o WhatsApp interno.</small>
                </span>
            </label>
            <label class="cmi-nov-check-card">
                <input type="checkbox" name="report_to_owner" value="Si" {{ old('report_to_owner', $isEdit ? $novelty->report_to_owner : 'Si') === 'Si' ? 'checked' : '' }}>
                <span class="cmi-nov-check-lbl">
                    <strong>Reportar al Propietario del Inmueble</strong><br>
                    <small style="color:#475569;font-weight:500;">Habilita envío manual al correo y/o WhatsApp del propietario especificado arriba.</small>
                </span>
            </label>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;flex-wrap:wrap;">
            <a href="{{ route('backoffice.novedades.index') }}" class="cmi-erp-btn is-light">Cancelar</a>
            <button type="submit" class="cmi-erp-btn is-green">
                <i class="material-icons">save</i> {{ $submitLabel ?? 'Guardar Novedad y Evidencias (Sin Enviar Aún)' }}
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    var propSel = document.getElementById('nov_property_id');
    var ownerSel = document.getElementById('nov_owner_user_id');
    var nameInp = document.getElementById('nov_owner_name');
    var emailInp = document.getElementById('nov_owner_email');
    var phoneInp = document.getElementById('nov_owner_phone');
    var hintEl = document.getElementById('novOwnerHint');

    function syncOwnerFieldsFromSelect() {
        if (!ownerSel) return;
        var opt = ownerSel.options[ownerSel.selectedIndex];
        if (!opt || !opt.value) return;
        if (nameInp && opt.dataset.name) nameInp.value = opt.dataset.name;
        if (emailInp && opt.dataset.email) emailInp.value = opt.dataset.email;
        if (phoneInp && opt.dataset.phone) phoneInp.value = opt.dataset.phone;
    }

    if (ownerSel) {
        ownerSel.addEventListener('change', syncOwnerFieldsFromSelect);
    }

    if (propSel) {
        propSel.addEventListener('change', function () {
            var pid = this.value;
            if (!pid) return;
            if (hintEl) hintEl.textContent = 'Consultando propietario(s) del inmueble...';
            fetch('{{ url("/novedades/propietarios-inmueble") }}/' + encodeURIComponent(pid), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                var owners = (data && data.owners) ? data.owners : [];
                if (owners.length > 0) {
                    var first = owners[0];
                    if (ownerSel) {
                        var exists = Array.prototype.some.call(ownerSel.options, function (o) { return String(o.value) === String(first.id); });
                        if (!exists) {
                            var o = document.createElement('option');
                            o.value = first.id;
                            o.textContent = '★ ' + first.fullname + (first.document ? ' (' + first.document + ')' : '');
                            o.dataset.name = first.fullname || '';
                            o.dataset.email = first.email || '';
                            o.dataset.phone = first.phone || '';
                            ownerSel.insertBefore(o, ownerSel.options[1] || null);
                        }
                        ownerSel.value = first.id;
                    }
                    if (nameInp) nameInp.value = first.fullname || '';
                    if (emailInp) emailInp.value = first.email || '';
                    if (phoneInp) phoneInp.value = first.phone || '';
                    if (hintEl) hintEl.textContent = 'Propietario(s) detectados para este inmueble: ' + owners.map(function (x) { return x.fullname; }).join(', ');
                } else {
                    if (hintEl) hintEl.textContent = 'Este inmueble no tiene propietario asignado aún; puedes seleccionarlo o digitarlo manualmente.';
                }
            })
            .catch(function () {});
        });
    }

    document.querySelectorAll('.cmi-nov-file-inp').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var box = document.getElementById(this.getAttribute('data-preview'));
            if (!box) return;
            box.innerHTML = '';
            Array.prototype.forEach.call(this.files || [], function (f) {
                var chip = document.createElement('span');
                chip.className = 'cmi-nov-file-chip';
                chip.textContent = f.name + ' (' + Math.max(1, Math.round(f.size / 1024)) + ' KB)';
                box.appendChild(chip);
            });
        });
    });
})();
</script>
