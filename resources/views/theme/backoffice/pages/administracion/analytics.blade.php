@extends('theme.backoffice.layouts.administracion')

@section('title', 'Panel de Administración')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/chartist-js/chartist.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/chartist-js/chartist-plugin-tooltip.css') }}">
    <style>
        #listado-inmuebles{
           display:none;
        }
        #listado-usuarios{
           display:none;
        }
        </style>
@endsection

@section('content')
<div class="container">
    <h1>Dashboard Analytics</h1>

    @if(isset($usuarios['error']))
        <div class="alert alert-danger">{{ $usuarios['error'] }}</div>
    @else
        <h3>Usuarios activos (últimos 7 días):</h3>
        <p>{{ $usuarios[0]['metrics'][0] ?? 0 }}</p>
    @endif

    <hr>

    @if(isset($paginas['error']))
        <div class="alert alert-danger">{{ $paginas['error'] }}</div>
    @else
        <h3>Páginas más vistas (últimos 30 días):</h3>
        <ul>
            @foreach($paginas as $pagina)
                <li>{{ $pagina['dimensions'][0] }} → {{ $pagina['metrics'][0] }} vistas</li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
