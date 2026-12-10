@extends('theme.backoffice.layouts.admin')

@section('title', 'Nueva Notificación')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.notification.index') }}" style="color:black;">Notificaciones</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection

@section('dropdowns')
    <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.index') }}">Ver Listado</a></li>
    <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.inbox') }}">Mis Notificaciones</a></li>
@endsection

@section('content')
<div class="section">
    <form action="{{ route('backoffice.notification.store') }}" method="POST" id="notification-form">
        @csrf
        @include('theme.backoffice.pages.notification.partials.form')
    </form>
</div>
@endsection

@section('foot')
    @include('theme.backoffice.pages.notification.partials.form-script')
@endsection
