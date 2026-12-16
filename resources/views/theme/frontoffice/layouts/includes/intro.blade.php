@php
    $randomGlossary = null;
    try {
        $randomGlossary = \App\Models\Glossary::where('active', 'Si')->inRandomOrder()->first();
    } catch (\Throwable $e) {
        $randomGlossary = null;
    }
@endphp

<!-- Modal de Bienvenida (Intro) -->
<div class="modal fade" id="introModal" tabindex="-1" role="dialog" aria-labelledby="introModalLabel" aria-hidden="true" style="z-index: 99999;">
  <div class="modal-dialog modal-dialog-centered" role="document" style="margin-top: 5vh; max-width: 600px;">
    <div class="modal-content" style="border-radius: 8px; border: none; padding: 10px;">

      <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar" onclick="
            var m = document.getElementById('introModal');
            if(window.jQuery) { window.jQuery('#introModal').modal('hide'); }
            m.style.display = 'none';
            m.classList.remove('in', 'show');
            document.body.classList.remove('modal-open');
            var backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(function(b){ b.remove(); });
            return false;
        " style="font-size: 40px; line-height: 1; opacity: 1; color: red; text-shadow: none; font-weight: bold; position: relative; z-index: 1050; cursor: pointer; float: right; padding: 0; margin-top: -10px;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body text-center" style="padding-top: 0;">
        <!-- Logo -->
        <img src="{{ isset($cmi) && $cmi->long_logo ? url('images/agencies/long_logo/'.$cmi->long_logo) : asset('assets/frontoffice/img/logo.png') }}" alt="{{ config('app.name', 'Consulta Mis Inmuebles') }}" class="img-responsive center-block" style="max-width: 100%; height: auto; max-height: 100px; margin: 0 auto 25px auto; display: block;" />

        <!-- Título principal -->
        <h3 style="color: black; margin-bottom: 15px; font-size: 24px; font-weight: 500;">
            ¿Sabías Qué {{ $randomGlossary ? $randomGlossary->name : '' }}?
        </h3>

        <!-- Descripción -->
        <p style="color: black; font-size: 15px; margin-bottom: 25px; line-height: 1.6; padding: 0 20px;">
            {!! $randomGlossary ? $randomGlossary->description : '' !!}
        </p>

        <!-- Formulario de suscripción -->
        <p style="color: #555; margin-bottom: 15px; font-size: 14px;">
            Suscríbete a noticias inmobiliarias en Consulta Mis Inmuebles S.A.S. para estar más informado.<br />
        </p>

        <form id="subscription-form" action="{{ route('frontoffice.subscription.store') }}" method="POST" style="max-width: 400px; margin: 0 auto; padding-bottom: 10px;">
            @csrf
            @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'subscription'])
            <div id="subscription-message" style="display: none; margin-bottom: 15px; padding: 10px; border-radius: 4px; font-size: 14px;"></div>

            <div class="form-group" style="margin-bottom: 15px;">
                <input type="text" name="name" class="form-control text-center" placeholder="Nombre" required style="border-radius: 4px; border: 1px solid #ddd; padding: 10px 15px; height: 45px; box-shadow: none;">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <input type="email" name="email" class="form-control text-center" placeholder="Email" required style="border-radius: 4px; border: 1px solid #ddd; padding: 10px 15px; height: 45px; box-shadow: none;">
            </div>

            <div style="text-align: center;">
                <button type="submit" id="subscription-submit" class="btn" style="background-color: black; color: white; border-radius: 25px; font-weight: normal; padding: 8px 25px; height: 42px; border: none;">
                    Suscribirme <i class="fa fa-angle-right" style="margin-left: 5px;"></i>
                </button>
            </div>
        </form>

      </div>
    </div>
  </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('subscription-form');
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var msgDiv = document.getElementById('subscription-message');
                var submitBtn = document.getElementById('subscription-submit');

                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Enviando...';

                var formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json().then(data => ({ status: response.status, body: data })))
                .then(res => {
                    if (res.status === 200 && res.body.success) {
                        msgDiv.style.display = 'block';
                        msgDiv.style.backgroundColor = '#d4edda';
                        msgDiv.style.color = '#155724';
                        msgDiv.innerText = res.body.message;
                        form.reset();
                    } else {
                        msgDiv.style.display = 'block';
                        msgDiv.style.backgroundColor = '#f8d7da';
                        msgDiv.style.color = '#721c24';
                        msgDiv.innerText = res.body.message || 'El email ya está registrado o hubo un error.';
                    }
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Suscribirme <i class="fa fa-angle-right" style="margin-left: 5px;"></i>';
                })
                .catch(error => {
                    msgDiv.style.display = 'block';
                    msgDiv.style.backgroundColor = '#f8d7da';
                    msgDiv.style.color = '#721c24';
                    msgDiv.innerText = 'Ocurrió un error de red. Intenta nuevamente.';
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Suscribirme <i class="fa fa-angle-right" style="margin-left: 5px;"></i>';
                });
            });
        }
    });
</script>
