@extends('layouts.auth')

@section('title', 'Suscripción Cancelada | ' . config('app.name'))
@section('meta_description', 'Tu suscripción al boletín inmobiliario de Consulta Mis Inmuebles S.A.S. ha sido cancelada correctamente.')

@section('content')
<div class="cmi-auth-wrap">
    <div class="cmi-auth-shell">
        <aside class="cmi-auth-aside">
            <div>
                <span class="cmi-auth-kicker"><i class="fa fa-heart-o"></i> Siempre Bienvenido(a)</span>
                <h2>Respetamos tu bandeja y <span>seguimos aquí</span> para ti</h2>
                <p class="cmi-auth-lead">
                    Aunque ya no recibirás correos masivos, las puertas de nuestro portal, nuestras Revistas Interactivas 3D y nuestro equipo de asesores siguen abiertos siempre que nos necesites.
                </p>

                <ul class="cmi-auth-benefits">
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-book"></i></span>
                        <div>
                            <strong>Catálogos 3D sin suscripción</strong>
                            <span>Explora nuestros inmuebles en arriendo y venta cuando quieras sin recibir correos.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-whatsapp"></i></span>
                        <div>
                            <strong>Asesoría puntual solo cuando nos escribas</strong>
                            <span>Te atendemos directamente en nuestra línea oficial cuando busques inmueble o avalúo.</span>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="cmi-auth-aside-foot">
                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, necesito asesoría inmobiliaria puntual.') }}"
                    target="_blank" rel="noopener noreferrer" class="cmi-auth-wa-pill">
                    <i class="fa fa-whatsapp"></i> Escribir por WhatsApp: +57 320 305 2255
                </a>
            </div>
        </aside>

        <section class="cmi-auth-main" style="text-align:center;">
            <div style="width:68px;height:68px;border-radius:50%;background:#f0fdf4;border:2px solid #bbf7d0;color:#15803d;display:inline-flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 16px;">
                <i class="fa fa-envelope-open-o"></i>
            </div>
            <div class="cmi-auth-head" style="margin-bottom:16px;">
                <span class="cmi-auth-head-tag"><i class="fa fa-check"></i> Baja Confirmada</span>
                <h1>Suscripción Cancelada</h1>
                <p>Te has dado de baja exitosamente. Ya no recibirás correos masivos ni boletines de noticias inmobiliarias.</p>
            </div>

            <p style="font-size:14px;color:#475569;line-height:1.6;margin:0 0 22px;">
                ¿Fue por error o quieres volver a recibir alertas de inmuebles en arriendo, venta y rebajas exclusivas? Puedes reactivarla cuando quieras.
            </p>

            <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px;">
                <a href="{{ url('/') }}" class="cmi-auth-submit" style="width:auto;padding:0 22px;text-decoration:none;">
                    <i class="fa fa-home"></i> Explorar Inmuebles
                </a>
                <a href="{{ route('frontoffice.suscribirme') }}" class="cmi-auth-btn-outline">
                    <i class="fa fa-bell"></i> Volver a Suscribirme
                </a>
            </div>
        </section>
    </div>
</div>
@endsection
