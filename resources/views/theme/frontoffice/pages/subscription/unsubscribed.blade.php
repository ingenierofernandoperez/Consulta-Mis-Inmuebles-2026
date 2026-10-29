@extends('theme.frontoffice.layouts.template')

@section('content')
<div class="container" style="min-height: 50vh; display: flex; align-items: center; justify-content: center; margin-top: 50px; margin-bottom: 50px;">
    <div class="card" style="width: 100%; max-width: 600px; padding: 30px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 8px;">
        <i class="fa fa-envelope-o" style="font-size: 60px; color: #6EB04F; margin-bottom: 20px;"></i>
        <h3 style="color: #333;">Suscripción Cancelada</h3>
        <p style="font-size: 16px; color: #555; margin-top: 15px;">
            Te has dado de baja exitosamente. Ya no recibirás correos masivos de noticias inmobiliarias.
        </p>
        <p style="font-size: 16px; color: #333; margin-top: 20px; font-weight: 500;">
            Si en el futuro deseas conocer los mejores inmuebles y servicios que tenemos para ti, ¡te invitamos a explorar nuestra página web!
        </p>
        <a href="{{ url('/') }}" class="btn" style="margin-top: 25px; background-color: #6EB04F; color: white; border-radius: 25px; padding: 10px 30px;">Explorar Inmuebles</a>
    </div>
</div>
@endsection
