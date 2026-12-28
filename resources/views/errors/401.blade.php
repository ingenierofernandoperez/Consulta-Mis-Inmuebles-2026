@extends('errors.layout', [
    'errorCode' => 401,
    'errorTone' => 'blue',
    'errorTitle' => 'Autenticación Requerida',
    'errorDescription' => 'Necesitas iniciar sesión con una cuenta autorizada para acceder a este recurso de Consulta Mis Inmuebles.',
])

@section('error_svg')
<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
</svg>
@endsection
