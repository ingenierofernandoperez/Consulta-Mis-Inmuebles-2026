@extends('errors.layout', [
    'errorCode' => 403,
    'errorTone' => 'amber',
    'errorTitle' => 'Acceso No Autorizado',
    'errorDescription' => 'Tu cuenta no cuenta con los permisos necesarios para ver o gestionar esta sección. Si crees que es un error, solicita acceso al administrador.',
])

@section('error_svg')
<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
    <line x1="9" y1="9" x2="15" y2="15"></line>
    <line x1="15" y1="9" x2="9" y2="15"></line>
</svg>
@endsection
