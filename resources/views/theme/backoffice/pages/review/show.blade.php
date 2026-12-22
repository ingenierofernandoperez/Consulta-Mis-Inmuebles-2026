@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de Testimonio · ' . $review->author_name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.review.index') }}" style="color:black;">Reseñas y Testimonios</a></li>
    <li class="breadcrumb-item active">{{ $review->author_name }}</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
@php
    $sm = $review->sourceMeta();
    $photo = $review->photoUrl();
@endphp

@include('theme.backoffice.layouts.includes.module-hero', [
    'icon' => 'star_rate',
    'title' => 'Testimonio de ' . $review->author_name,
    'subtitle' => $sm['label'] . ' · ' . ($placementOptions[$review->placement] ?? $review->placement),
    'actions' => [
        ['label' => 'Volver al Listado', 'url' => route('backoffice.review.index'), 'icon' => 'arrow_back'],
        ['label' => 'Editar Testimonio', 'url' => route('backoffice.review.edit', $review->id), 'icon' => 'edit', 'primary' => true],
    ],
])

<div class="row">
    <div class="col s12 m8">
        <div class="card" style="border-radius:14px;border:1px solid #e2e8f0;">
            <div class="card-content">
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
                    <span style="padding:4px 11px;border-radius:999px;font-size:12px;font-weight:800;background:{{ $review->active === 'Si' ? '#dcfce7' : '#fee2e2' }};color:{{ $review->active === 'Si' ? '#15803d' : '#b91c1c' }};">
                        {{ $review->active === 'Si' ? 'Activo (Visible en sitio web)' : 'Oculto en sitio web' }}
                    </span>
                    <span style="padding:4px 11px;border-radius:999px;font-size:12px;font-weight:800;background:{{ $sm['bg'] }};color:{{ $sm['color'] }};">{{ $sm['label'] }}</span>
                    @if($review->featured === 'Si')
                        <span style="padding:4px 11px;border-radius:999px;font-size:12px;font-weight:800;background:#fef3c7;color:#92400e;">★ Destacado</span>
                    @endif
                </div>

                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:20px;margin-bottom:16px;">
                    <div style="color:#f59e0b;font-size:20px;letter-spacing:2px;margin-bottom:10px;">
                        @for($i = 1; $i <= 5; $i++){{ $i <= $review->rating ? '★' : '☆' }}@endfor
                        <small style="color:#475569;font-size:13px;font-weight:700;letter-spacing:0;">({{ $review->rating }} / 5)</small>
                    </div>
                    <p style="font-size:15.5px;color:#0f172a;line-height:1.7;font-style:italic;margin:0 0 16px;">“{{ $review->comment }}”</p>
                    <div style="display:flex;align-items:center;gap:12px;">
                        @if($photo)
                            <img src="{{ $photo }}" alt="{{ $review->author_name }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid #6EB04F;" onerror="this.style.display='none';">
                        @else
                            <span style="width:52px;height:52px;border-radius:50%;background:#1b5e20;color:#fff;font-weight:800;font-size:16px;display:inline-flex;align-items:center;justify-content:center;">{{ $review->authorInitials() }}</span>
                        @endif
                        <div>
                            <strong style="display:block;font-size:15px;color:#0f172a;">{{ $review->author_name }}</strong>
                            <span style="font-size:12.5px;color:#1b5e20;font-weight:700;">{{ $review->author_role ?: 'Cliente Verificado' }}</span>
                            @if($review->relative_time_description || $review->reviewed_at)
                                <small style="display:block;color:#64748b;">{{ $review->relative_time_description ?: optional($review->reviewed_at)->format('d/m/Y') }}</small>
                            @endif
                        </div>
                    </div>
                </div>

                @if($review->author_url)
                    <a href="{{ $review->author_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-small blue darken-2 white-text">Ver perfil original en Google</a>
                @endif
            </div>
        </div>
    </div>

    <div class="col s12 m4">
        <div class="card" style="border-radius:14px;border:1px solid #e2e8f0;">
            <div class="card-content">
                <h6 style="margin:0 0 14px;font-weight:800;color:#14532d;">Control de Visibilidad</h6>
                <div style="display:flex;flex-direction:column;gap:9px;">
                    <form method="POST" action="{{ route('backoffice.review.toggle_active', $review->id) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn {{ $review->active === 'Si' ? 'orange darken-3' : 'green darken-3' }} white-text" style="width:100%;border-radius:9px;">
                            {{ $review->active === 'Si' ? 'Ocultar del Sitio Web' : 'Activar (Mostrar en Web)' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('backoffice.review.toggle_featured', $review->id) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn amber darken-3 white-text" style="width:100%;border-radius:9px;">
                            {{ $review->featured === 'Si' ? 'Quitar Destacado' : 'Marcar como Destacado ★' }}
                        </button>
                    </form>
                    <a href="{{ route('backoffice.review.edit', $review->id) }}" class="btn blue darken-2 white-text" style="width:100%;border-radius:9px;">Editar Datos</a>
                    <form method="POST" action="{{ route('backoffice.review.destroy', $review->id) }}" onsubmit="return confirm('¿Enviar este testimonio a la papelera?');" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn red darken-2 white-text" style="width:100%;border-radius:9px;">Enviar a Papelera</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
