@extends('errors.layout', [
    'errorCode' => 404,
    'errorTone' => 'emerald',
    'errorTitle' => 'Página o Registro No Encontrado',
    'errorDescription' => 'El enlace que buscas pudo haber cambiado, fue retirado del portafolio o no existe. Usa los accesos rápidos para continuar navegando.',
])

@section('error_svg')
<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="11" cy="11" r="8"></circle>
    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
    <line x1="8" y1="11" x2="14" y2="11"></line>
</svg>
@endsection
