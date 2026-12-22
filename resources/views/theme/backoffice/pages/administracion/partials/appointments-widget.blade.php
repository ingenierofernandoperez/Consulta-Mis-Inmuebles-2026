@php
    $dashAppointments = collect();
    $dashTodayCount = 0;
    try {
        \App\Models\AgendaAppointment::ensureSchemaReady();
        $todayStr = \Carbon\Carbon::today()->format('Y-m-d');
        $dashAppointments = \App\Models\AgendaAppointment::with(['property', 'service', 'agent'])
            ->whereDate('appointment_date', '>=', $todayStr)
            ->whereNotIn('status', ['cancelada', 'realizada'])
            ->orderBy('appointment_date', 'ASC')
            ->orderBy('start_time', 'ASC')
            ->limit(6)
            ->get();
        $dashTodayCount = $dashAppointments->filter(fn($a) => $a->dateString() === $todayStr)->count();
    } catch (\Throwable $e) {
        $dashAppointments = collect();
    }
@endphp

<div class="cmi-panel-card" style="margin-bottom:22px;border:1px solid #d1e7d6;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;padding:14px 20px;background:linear-gradient(90deg,#f0fdf4,#ffffff);border-bottom:1px solid #e2e8f0;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="width:36px;height:36px;border-radius:10px;background:#1b5e20;color:#ffffff;display:inline-flex;align-items:center;justify-content:center;">
                <i class="material-icons" style="font-size:20px;">event</i>
            </span>
            <div>
                <strong style="display:block;font-size:14.5px;color:#14532d;">Agenda de Visitas y Citas Próximas</strong>
                <small style="color:#475569;">{{ $dashTodayCount }} para hoy · Visitas a inmuebles, oficina, avalúos R.A.A. y otros lugares</small>
            </div>
        </div>
        <a href="{{ route('backoffice.agenda.index') }}" class="btn btn-small green darken-3 white-text" style="border-radius:8px;">
            <i class="material-icons left" style="font-size:16px;margin-right:5px;">calendar_month</i>Abrir Calendario
        </a>
    </div>
    <div style="padding:14px 20px;">
        @if($dashAppointments->isEmpty())
            <div style="text-align:center;color:#64748b;font-size:13px;padding:10px 0;">
                No hay citas pendientes próximas. <a href="{{ route('backoffice.agenda.index') }}" style="color:#1b5e20;font-weight:700;">Agenda una nueva cita o visita →</a>
            </div>
        @else
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,290px),1fr));gap:12px;">
                @foreach($dashAppointments as $dap)
                    @php
                        $dtm = $dap->typeMeta();
                        $dsm = $dap->statusMeta();
                    @endphp
                    <div style="border:1px solid #e2e8f0;border-left:4px solid {{ $dtm['color'] }};border-radius:10px;padding:11px 13px;background:#ffffff;display:flex;flex-direction:column;justify-content:space-between;gap:6px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;flex-wrap:wrap;">
                            <span style="font-size:11px;font-weight:800;padding:2px 8px;border-radius:999px;background:{{ $dtm['bg'] }};color:{{ $dtm['color'] }};">{{ $dtm['label'] }}</span>
                            <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:999px;background:{{ $dsm['bg'] }};color:{{ $dsm['color'] }};">{{ $dsm['label'] }}</span>
                        </div>
                        <a href="{{ route('backoffice.agenda.show', $dap->id) }}" style="font-size:13.5px;font-weight:800;color:#0f172a;text-decoration:none;line-height:1.3;">
                            {{ \Illuminate\Support\Str::limit($dap->title, 58) }}
                        </a>
                        <div style="font-size:12px;color:#475569;">
                            <strong>{{ $dap->dateString() }} · {{ $dap->start_time }}</strong> · {{ \Illuminate\Support\Str::limit($dap->resolvedLocationAddress(), 38) }}<br>
                            Contacto: <strong>{{ $dap->resolvedClientDisplay() }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
