@php
    $schFormId = $formId ?? 'form-contact';
    $schSubmitBtnId = $submitBtnId ?? 'submitButton';
    $schServiceId = $fixedServiceId ?? null;
    $schServiceSelectId = $serviceSelectId ?? null;
    $schDefaultLocation = $defaultLocation ?? 'oficina';
    $schOfficeAddr = \App\Models\AgendaAppointment::defaultOfficeAddress();
    $schTitle = $sectionTitle ?? 'Agendar Cita (Oficina, Inmueble / Otro Lugar o Virtual)';
    $schSubtitle = $sectionSubtitle ?? 'Opcional — selecciona fecha y hora para comprobar disponibilidad en tiempo real y evitar cruces.';
    $schMinDate = date('Y-m-d');
@endphp

@once
<style>
    .cmi-pub-sch-box {
        background: #f8fafc;
        border: 1px solid #cce3d2;
        border-radius: 12px;
        padding: 15px 16px;
        margin: 14px 0 16px;
    }
    .cmi-pub-sch-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
    }
    .cmi-pub-sch-head strong {
        font-size: 13.5px;
        color: #14532d;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .cmi-pub-sch-avail {
        margin-top: 8px;
        padding: 9px 12px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        display: none;
    }
    .cmi-pub-sch-avail.is-show { display: block; }
    .cmi-pub-sch-avail.is-ok { background: #ecfdf5; border-color: #86efac; color: #14532d; }
    .cmi-pub-sch-avail.is-conflict { background: #fef2f2; border-color: #fca5a5; color: #991b1b; }
    .cmi-pub-sch-slots {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }
    .cmi-pub-slot-chip {
        padding: 4px 10px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .cmi-pub-slot-chip:hover,
    .cmi-pub-slot-chip.is-selected {
        background: #1b5e20;
        border-color: #14532d;
        color: #ffffff;
    }
    .cmi-pub-gcal-row {
        display: none;
        align-items: flex-start;
        gap: 8px;
        margin-top: 10px;
        padding: 9px 12px;
        border-radius: 9px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        font-size: 12.2px;
        color: #1e3a8a;
        cursor: pointer;
    }
    .cmi-pub-gcal-row.is-show { display: flex; }
    .cmi-pub-gcal-row input { margin-top: 3px; width: 16px; height: 16px; accent-color: #1b5e20; flex-shrink: 0; }
</style>
@endonce

<div class="cmi-pub-sch-box" id="cmiPubScheduleWrap">
    <div class="cmi-pub-sch-head">
        <strong><i class="fa fa-calendar-check-o" style="color:#1b5e20;"></i> {{ $schTitle }}</strong>
        <span style="font-size:11.5px;color:#475569;font-weight:600;">{{ $schSubtitle }}</span>
    </div>

    <div class="row">
        <div class="col-md-4 col-sm-6">
            <div class="form-group" style="margin-bottom:10px;">
                <label for="cmi_pub_loc_type">Lugar de la Cita</label>
                <select id="cmi_pub_loc_type" name="location_type" class="form-control cmi-native-select">
                    <option value="oficina" {{ old('location_type', $schDefaultLocation) === 'oficina' ? 'selected' : '' }}>En nuestra oficina (Ibagué)</option>
                    <option value="otro_lugar" {{ old('location_type', $schDefaultLocation) === 'otro_lugar' ? 'selected' : '' }}>En el inmueble / Otro lugar</option>
                    <option value="virtual" {{ old('location_type', $schDefaultLocation) === 'virtual' ? 'selected' : '' }}>Reunión Virtual (Videollamada)</option>
                </select>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="form-group" style="margin-bottom:10px;">
                <label for="cmi_pub_date">Fecha de Cita (Opcional)</label>
                <input type="date" class="form-control" id="cmi_pub_date" name="date" min="{{ $schMinDate }}" value="{{ old('date') }}" autocomplete="off">
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="form-group" style="margin-bottom:10px;">
                <label for="cmi_pub_time">Hora Preferida</label>
                <input type="time" class="form-control" id="cmi_pub_time" name="time" value="{{ old('time') }}" autocomplete="off">
            </div>
        </div>
    </div>

    <div class="form-group" id="cmiPubLocAddrWrap" style="margin-bottom:6px;display:{{ old('location_type', $schDefaultLocation) === 'otro_lugar' ? 'block' : 'none' }};">
        <label for="cmi_pub_loc_addr">Dirección del Inmueble o Lugar de Reunión</label>
        <input type="text" class="form-control" id="cmi_pub_loc_addr" name="location_address" value="{{ old('location_address') }}" placeholder="Ej: Dirección del inmueble a visitar / avaluar o punto de encuentro">
    </div>

    <div id="cmiPubAvailBox" class="cmi-pub-sch-avail" role="status" aria-live="polite"></div>
    <div id="cmiPubAvailSlots" class="cmi-pub-sch-slots"></div>

    <label class="cmi-pub-gcal-row" id="cmiPubGcalRow" for="cmi_pub_add_gcal">
        <input type="checkbox" id="cmi_pub_add_gcal" checked>
        <span><strong><i class="fa fa-google"></i> Guardar también recordatorio en Google Calendar al enviar</strong> (solo se abre si el horario está confirmado sin cruces).</span>
    </label>
</div>

<script type="text/javascript">
(function () {
    var AVAIL_ENDPOINT = @json(route('frontoffice.agenda.availability'));
    var FIXED_SERVICE_ID = @json($schServiceId);
    var SERVICE_SELECT_ID = @json($schServiceSelectId);
    var OFFICE_ADDR = @json($schOfficeAddr);
    var FORM_ID = @json($schFormId);

    var state = {
        active: false,
        loading: false,
        available: true,
        calendarUrl: null,
        openedGcal: false,
        reqId: 0
    };

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }

    function getSelectedServiceId() {
        if (FIXED_SERVICE_ID) return FIXED_SERVICE_ID;
        if (SERVICE_SELECT_ID) {
            var sel = document.getElementById(SERVICE_SELECT_ID);
            if (sel && sel.value) return sel.value;
        }
        return '';
    }

    function syncLocationUi() {
        var locSel = document.getElementById('cmi_pub_loc_type');
        var addrWrap = document.getElementById('cmiPubLocAddrWrap');
        var addrInput = document.getElementById('cmi_pub_loc_addr');
        if (!locSel || !addrWrap) return;
        if (locSel.value === 'otro_lugar') {
            addrWrap.style.display = 'block';
        } else {
            addrWrap.style.display = 'none';
            if (addrInput) addrInput.value = (locSel.value === 'virtual') ? 'Reunión Virtual (Videollamada)' : OFFICE_ADDR;
        }
    }

    function checkPubAvailability() {
        var dEl = document.getElementById('cmi_pub_date');
        var tEl = document.getElementById('cmi_pub_time');
        var box = document.getElementById('cmiPubAvailBox');
        var slotsEl = document.getElementById('cmiPubAvailSlots');
        var gcalRow = document.getElementById('cmiPubGcalRow');
        if (!dEl || !tEl || !box) return;

        var dVal = (dEl.value || '').trim();
        var tVal = (tEl.value || '').trim();

        // Si el usuario no eligió fecha ni hora, el envío sigue normal (cita opcional)
        if (!dVal && !tVal) {
            state.active = false;
            state.loading = false;
            state.available = true;
            state.calendarUrl = null;
            box.className = 'cmi-pub-sch-avail';
            slotsEl.innerHTML = '';
            if (gcalRow) gcalRow.classList.remove('is-show');
            return;
        }

        if (dVal && !tVal) {
            tEl.value = '10:00';
            tVal = '10:00';
        }
        if (!dVal && tVal) {
            state.active = true;
            state.loading = false;
            state.available = false;
            box.className = 'cmi-pub-sch-avail is-show is-conflict';
            box.innerHTML = '<i class="fa fa-exclamation-triangle"></i> Por favor selecciona también la fecha para verificar disponibilidad.';
            slotsEl.innerHTML = '';
            if (gcalRow) gcalRow.classList.remove('is-show');
            return;
        }

        state.active = true;
        state.loading = true;
        state.calendarUrl = null;
        var myReq = ++state.reqId;

        box.className = 'cmi-pub-sch-avail is-show';
        box.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Comprobando disponibilidad en agenda...';
        slotsEl.innerHTML = '';

        var locSel = document.getElementById('cmi_pub_loc_type');
        var addrInput = document.getElementById('cmi_pub_loc_addr');
        var qs = new URLSearchParams({
            date: dVal,
            time: tVal,
            service_id: String(getSelectedServiceId() || ''),
            location_type: locSel ? locSel.value : 'oficina',
            location_address: addrInput ? addrInput.value : ''
        });

        fetch(AVAIL_ENDPOINT + '?' + qs.toString(), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (myReq !== state.reqId) return;
            state.loading = false;
            state.available = !!data.available;
            state.calendarUrl = data.calendar_url || null;

            box.className = 'cmi-pub-sch-avail is-show ' + (state.available ? 'is-ok' : 'is-conflict');
            box.innerHTML = '<i class="fa ' + (state.available ? 'fa-check-circle' : 'fa-exclamation-triangle') + '"></i> ' + esc(data.message || '');

            if (gcalRow) gcalRow.classList.toggle('is-show', state.available && !!state.calendarUrl);

            var slots = Array.isArray(data.suggested_slots) ? data.suggested_slots : [];
            if (slots.length > 0) {
                var normT = tVal.slice(0, 5);
                slotsEl.innerHTML = slots.map(function (s) {
                    var cls = 'cmi-pub-slot-chip' + (s.time === normT ? ' is-selected' : '');
                    return '<button type="button" class="' + cls + '" data-pub-slot="' + esc(s.time) + '">' + esc(s.label) + '</button>';
                }).join('');
                slotsEl.querySelectorAll('[data-pub-slot]').forEach(function (b) {
                    b.addEventListener('click', function () {
                        tEl.value = this.getAttribute('data-pub-slot');
                        checkPubAvailability();
                    });
                });
            }
        })
        .catch(function () {
            if (myReq !== state.reqId) return;
            state.loading = false;
            state.available = true;
            box.className = 'cmi-pub-sch-avail is-show';
            box.innerHTML = '<i class="fa fa-info-circle"></i> La disponibilidad final se validará al enviar.';
        });
    }

    window.cmiPubScheduleCanSubmit = function () {
        if (!state.active) return true;
        if (state.loading || !state.available) {
            var box = document.getElementById('cmiPubAvailBox');
            if (box && typeof box.scrollIntoView === 'function') {
                box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return false;
        }
        return true;
    };

    window.cmiPubScheduleOpenGcal = function () {
        if (!state.active || state.loading || !state.available || !state.calendarUrl || state.openedGcal) return;
        var chk = document.getElementById('cmi_pub_add_gcal');
        if (chk && chk.checked) {
            state.openedGcal = true;
            window.open(state.calendarUrl, '_blank', 'noopener');
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        var locSel = document.getElementById('cmi_pub_loc_type');
        var dEl = document.getElementById('cmi_pub_date');
        var tEl = document.getElementById('cmi_pub_time');
        var form = document.getElementById(FORM_ID);

        if (locSel) {
            locSel.addEventListener('change', function () { syncLocationUi(); if (state.active) checkPubAvailability(); });
            syncLocationUi();
        }
        if (dEl) dEl.addEventListener('change', checkPubAvailability);
        if (tEl) tEl.addEventListener('change', checkPubAvailability);
        if (SERVICE_SELECT_ID) {
            var svcSel = document.getElementById(SERVICE_SELECT_ID);
            if (svcSel) svcSel.addEventListener('change', function () { if (state.active) checkPubAvailability(); });
        }
        if (dEl && dEl.value) checkPubAvailability();

        if (form) {
            form.addEventListener('submit', function (e) {
                if (!window.cmiPubScheduleCanSubmit()) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }
                window.cmiPubScheduleOpenGcal();
            });
        }
    });
})();
</script>
