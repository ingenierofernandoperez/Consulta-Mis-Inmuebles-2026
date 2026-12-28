@php
    $__pf = $roleDashboard['period'] ?? null;
    $__pfShow = !empty($roleDashboard['show_period_filter']) && is_array($__pf);
    $__pfPrivacy = $roleDashboard['privacy_notice'] ?? null;
    $__pfIsExec = (($roleDashboard['dashboard_mode'] ?? '') === 'executive');
    $__pfUsersOpts = $roleDashboard['executive_report']['users_options'] ?? [];
    $__pfSelUser = $__pf['filter_user_id'] ?? null;
@endphp

@if($__pfPrivacy)
    <div style="margin-bottom:14px;padding:10px 15px;border-radius:11px;background:{{ $__pfIsExec ? '#f0fdf4' : '#f8fafc' }};border:1px solid {{ $__pfIsExec ? '#bbf7d0' : '#cbd5e1' }};color:{{ $__pfIsExec ? '#14532d' : '#334155' }};display:flex;align-items:center;gap:10px;font-size:12.4px;font-weight:600;">
        <i class="material-icons" style="font-size:18px;color:{{ $__pfIsExec ? '#15803d' : '#0369a1' }};flex-shrink:0;">
            {{ $__pfIsExec ? 'analytics' : 'lock' }}
        </i>
        <span>{{ $__pfPrivacy }}</span>
    </div>
@endif

@if($__pfShow)
    <div class="cmi-dash-card" style="margin-bottom:20px;padding:14px 18px;">
        <form method="GET" action="{{ route('backoffice.administracion.show') }}" style="margin:0;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
            <div style="display:flex;align-items:center;flex-wrap:wrap;gap:6px;">
                <span style="font-size:11.5px;font-weight:800;color:#475569;text-transform:uppercase;letter-spacing:.04em;margin-right:4px;display:inline-flex;align-items:center;gap:4px;">
                    <i class="material-icons" style="font-size:16px;color:#15803d;">date_range</i> Período:
                </span>
                @foreach(($__pf['presets'] ?? []) as $__pKey => $__pLabel)
                    @php
                        $__pActive = ($__pf['key'] ?? 'todo') === $__pKey;
                        $__pParams = ['period' => $__pKey];
                        if ($__pfIsExec && $__pfSelUser) {
                            $__pParams['filter_user_id'] = $__pfSelUser;
                        }
                    @endphp
                    <a href="{{ route('backoffice.administracion.show', $__pParams) }}"
                       style="display:inline-flex;align-items:center;height:32px;padding:0 12px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;border:1px solid {{ $__pActive ? '#15803d' : '#cbd5e1' }};background:{{ $__pActive ? '#15803d' : '#ffffff' }};color:{{ $__pActive ? '#ffffff' : '#334155' }} !important;">
                        {{ $__pLabel }}
                    </a>
                @endforeach
            </div>

            <div style="display:flex;align-items:center;flex-wrap:wrap;gap:8px;">
                <input type="date" name="date_from" value="{{ $__pf['from_input'] ?? '' }}" class="browser-default"
                       title="Fecha inicial"
                       style="height:34px;border:1px solid #cbd5e1;border-radius:8px;padding:0 8px;font-size:12px;color:#0f172a;background:#fff;">
                <span style="font-size:12px;color:#64748b;font-weight:700;">a</span>
                <input type="date" name="date_to" value="{{ $__pf['to_input'] ?? '' }}" class="browser-default"
                       title="Fecha final"
                       style="height:34px;border:1px solid #cbd5e1;border-radius:8px;padding:0 8px;font-size:12px;color:#0f172a;background:#fff;">

                @if($__pfIsExec && !empty($__pfUsersOpts))
                    <select name="filter_user_id" class="browser-default"
                            style="height:34px;border:1px solid #cbd5e1;border-radius:8px;padding:0 10px;font-size:12px;font-weight:600;color:#0f172a;background:#fff;max-width:240px;">
                        <option value="">Todos los usuarios / equipo</option>
                        @foreach($__pfUsersOpts as $__uId => $__uLbl)
                            <option value="{{ $__uId }}" {{ (int) $__pfSelUser === (int) $__uId ? 'selected' : '' }}>
                                {{ $__uLbl }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <button type="submit" style="height:34px;padding:0 14px;border:none;border-radius:8px;background:#0f172a;color:#ffffff;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:4px;">
                    <i class="material-icons" style="font-size:16px;">filter_alt</i> Filtrar
                </button>

                @if(($__pf['key'] ?? 'todo') !== 'todo' || $__pfSelUser)
                    <a href="{{ route('backoffice.administracion.show') }}"
                       style="height:34px;padding:0 10px;border-radius:8px;border:1px solid #cbd5e1;background:#f8fafc;color:#475569 !important;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;">
                        Limpiar
                    </a>
                @endif
            </div>
        </form>
    </div>
@endif
