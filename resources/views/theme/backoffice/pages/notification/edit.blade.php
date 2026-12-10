@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Notificación')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.notification.index') }}" style="color:black;">Notificaciones</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.notification.show', $notification->id) }}" style="color:black;">#{{ $notification->id }}</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.show', $notification->id) }}">Ver Acuses de Lectura</a></li>
    <li><a class="grey-text text-darken-2" href="{{ route('backoffice.notification.index') }}">Ver Listado</a></li>
@endsection

@section('content')
<div class="section">
    <form action="{{ route('backoffice.notification.update', $notification->id) }}" method="POST" id="notification-form">
        @csrf
        @method('PUT')
        @include('theme.backoffice.pages.notification.partials.form')
    </form>
</div>
@endsection

@section('foot')
    @include('theme.backoffice.pages.notification.partials.form-script')
@endsection
