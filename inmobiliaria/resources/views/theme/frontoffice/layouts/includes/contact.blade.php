<figure><strong style="color: #6EB04F; font-size:14px;">WhatsApp:</strong><a href="https://wa.me/57{{ $cmi->movil }}?text=Hola%20{{ $cmi->name }}..." target="_blank" rel="follow"><strong style="color:#fff; font-size:14px;">{{ $cmi->movil }}</strong></a></figure>
{{--<figure><strong style="color: #6EB04F; font-size:14px;">Llámanos:</strong><a href="tel:57{{ $cmi->movil }}" target="_blank" rel="follow"><strong style="color:#fff; font-size:14px;">{{ $cmi->movil }}</strong></a></figure>--}}
<figure><strong style="color: #6EB04F; font-size:14px;">Email:</strong><a href="mailto:{{ $cmi->email }}" target="_blank" rel="follow"><strong style="color:#fff; font-size:14px;">{{ $cmi->email }}</strong></a></figure>
@yield('contact')

