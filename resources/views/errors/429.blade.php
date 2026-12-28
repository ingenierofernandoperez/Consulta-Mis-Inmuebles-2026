@extends('errors.layout', [
    'errorCode' => 429,
    'errorTone' => 'amber',
    'errorTitle' => 'Demasiadas Solicitudes',
    'errorDescription' => 'Hemos recibido muchas peticiones seguidas desde tu conexión. Espera unos segundos y vuelve a intentarlo.',
])

@section('error_svg')
<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path>
</svg>
@endsection
