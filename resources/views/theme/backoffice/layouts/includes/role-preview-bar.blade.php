@if(auth()->check() && \App\Services\AccessMatrixService::isPreviewActive())
@php
    $__pvMeta = \App\Services\AccessMatrixService::activePreviewMeta();
    $__pvProfiles = \App\Services\AccessMatrixService::effectiveRoleProfiles();
    $__pvCount = 0;
    foreach (array_keys(\App\Services\AccessMatrixService::MODULES) as $__mk) {
        if (\App\Services\AccessMatrixService::canAccessModule(auth()->user(), $__mk)) {
            $__pvCount++;
        }
    }
    $__pvTotal = count(\App\Services\AccessMatrixService::MODULES);
@endphp
<div style="margin:10px 0 14px;padding:12px 16px;border-radius:14px;background:linear-gradient(135deg,#78350f 0%,#b45309 60%,#d97706 100%);color:#ffffff;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;box-shadow:0 8px 22px rgba(180,83,9,.28);border:1px solid #fcd34d;">
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:999px;background:#fef08a;color:#78350f;font-size:11px;font-weight:900;text-transform:uppercase;letter-spacing:.04em;">
            <i class="material-icons" style="font-size:15px;">visibility</i> Modo Prueba de Rol
        </span>
        <span style="font-size:13.3px;font-weight:700;">
            Viendo la plataforma como <strong style="color:#fef08a;">{{ $__pvMeta['name'] ?? 'Rol simulado' }}</strong>
            <span style="opacity:.9;font-size:12px;">({{ $__pvCount }}/{{ $__pvTotal }} módulos habilitados)</span>
        </span>
    </div>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <form method="GET" action="{{ route('backoffice.sistemas.access_matrix.preview_switch') }}" style="margin:0;display:inline-flex;align-items:center;gap:6px;">
            <select name="role_slug" onchange="this.form.submit()" class="browser-default" style="height:34px;border-radius:9px;border:1px solid #fde68a;background:#fff;color:#0f172a;font-size:12px;font-weight:800;padding:0 10px;min-width:190px;">
                @foreach($__pvProfiles as $__rSl => $__rPr)
                    <option value="{{ $__rSl }}" {{ ($__pvMeta['slug'] ?? '') === $__rSl ? 'selected' : '' }}>
                        Cambiar a: {{ $__rPr['name'] }}
                    </option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('backoffice.sistemas.access_matrix.preview_stop') }}"
           style="display:inline-flex;align-items:center;gap:5px;height:34px;padding:0 14px;border-radius:9px;background:#0f172a;color:#ffffff !important;font-size:12px;font-weight:800;text-decoration:none;white-space:nowrap;">
            <i class="material-icons" style="font-size:16px;">logout</i> Salir y volver a mi rol real
        </a>
    </div>
</div>
@endif
