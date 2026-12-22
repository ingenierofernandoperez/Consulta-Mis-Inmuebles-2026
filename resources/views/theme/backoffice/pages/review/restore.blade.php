@extends('theme.backoffice.layouts.admin')

@section('title', 'Papelera · Reseñas y Testimonios')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.review.index') }}" style="color:black;">Reseñas y Testimonios</a></li>
    <li class="breadcrumb-item active">Papelera</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
@include('theme.backoffice.layouts.includes.module-hero', [
    'icon' => 'restore_from_trash',
    'title' => 'Papelera de Reseñas y Testimonios',
    'subtitle' => 'Restaura testimonios eliminados o bórralos definitivamente.',
    'actions' => [
        ['label' => 'Volver al Listado', 'url' => route('backoffice.review.index'), 'icon' => 'arrow_back', 'primary' => true],
    ],
])

<div class="card" style="border-radius:14px;border:1px solid #e2e8f0;">
    <div class="card-content">
        @if($reviews->isEmpty())
            <p style="text-align:center;color:#64748b;padding:22px 0;margin:0;">La papelera de testimonios está vacía.</p>
        @else
            <table class="striped responsive-table">
                <thead>
                    <tr>
                        <th>Autor</th>
                        <th>Origen</th>
                        <th>Estrellas</th>
                        <th>Comentario</th>
                        <th>Eliminado el</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $rv)
                        <tr>
                            <td><strong>{{ $rv->author_name }}</strong></td>
                            <td>{{ $rv->isGoogle() ? 'Google Reviews' : 'Manual' }}</td>
                            <td>{{ $rv->rating }} ★</td>
                            <td>{{ \Illuminate\Support\Str::limit($rv->comment, 90) }}</td>
                            <td>{{ optional($rv->deleted_at)->format('Y-m-d H:i') }}</td>
                            <td style="display:flex;gap:8px;flex-wrap:wrap;">
                                <form method="POST" action="{{ route('backoffice.review.make_restore', $rv->id) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-small green darken-3 white-text">Restaurar</button>
                                </form>
                                <form method="POST" action="{{ route('backoffice.review.force_delete', $rv->id) }}" onsubmit="return confirm('¿Eliminar definitivamente este testimonio?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-small red darken-2 white-text">Eliminar Definitivo</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
</div>
@endsection
