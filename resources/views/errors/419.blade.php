@extends('errors.layout', [
    'errorCode' => 419,
    'errorTone' => 'amber',
    'errorTitle' => 'Sesión o Formulario Expirado',
    'errorDescription' => 'Por seguridad, el token de tu sesión venció por inactividad. Recarga la página y vuelve a intentar la operación.',
])

@section('error_svg')
<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="10"></circle>
    <polyline points="12 6 12 12 16 14"></polyline>
</svg>
@endsection
