@php
    $previewActive = auth()->check() && \App\Services\AccessMatrixService::isPreviewActive();
    $previewMeta = $previewActive ? \App\Services\AccessMatrixService::activePreviewMeta() : null;
    $customMsg = (isset($exception) && method_exists($exception, 'getMessage') && trim((string) $exception->getMessage()) !== '')
        ? trim((string) $exception->getMessage())
        : 'Tu cuenta no cuenta con los permisos necesarios para ver o gestionar esta sección. Si crees que es un error, solicita acceso al administrador.';
@endphp
@extends('errors.layout', [
    'errorCode' => 403,
    'errorTone' => 'amber',
    'errorTitle' => $previewActive ? 'Acceso Restringido · Modo Prueba de Rol' : 'Acceso No Autorizado',
    'errorDescription' => $customMsg,
])

@section('error_svg')
<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
    <line x1="9" y1="9" x2="15" y2="15"></line>
    <line x1="15" y1="9" x2="9" y2="15"></line>
</svg>
@endsection

@if($previewActive)
    @section('error_extra')
        <div style="margin-top:16px;padding:14px 16px;border-radius:12px;background:#ecfdf5;border:1.5px solid #86efac;color:#14532d;text-align:left;font-size:13.5px;">
            <strong style="display:block;margin-bottom:6px;">✓ Bloqueo verificado correctamente en Modo Prueba ({{ $previewMeta['name'] ?? 'Rol simulado' }})</strong>
            <p style="margin:0 0 12px;color:#166534;">La seguridad RBAC bloqueó este módulo tal como corresponde al rol simulado. Puedes volver al panel con este rol o salir del modo prueba:</p>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                <a href="{{ route('backoffice.sistemas.access_matrix.preview_stop') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9px;background:#14532d;color:#ffffff;font-weight:800;text-decoration:none;font-size:12.5px;">
                    Salir del Modo Prueba (Volver a Administrador)
                </a>
                <a href="{{ route('backoffice.administracion.show') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9px;background:#ffffff;border:1px solid #86efac;color:#14532d;font-weight:800;text-decoration:none;font-size:12.5px;">
                    Volver al Dashboard como {{ $previewMeta['name'] ?? 'Rol' }}
                </a>
            </div>
        </div>
    @endsection
@endif
