@php
    $hdId = $id ?? 'accepted';
    $hdChecked = !empty($checked) || old('accepted') ? true : false;
    $hdPdfUrl = url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf');
    $hdText = $text ?? 'Autorizo de manera previa, expresa e informada el tratamiento de mis datos personales por parte de Consulta Mis Inmuebles S.A.S. (Ley 1581 de 2012)';
@endphp
<div class="cmi-hd-box @error('accepted') is-invalid @enderror">
    <label class="cmi-hd-label" for="{{ $hdId }}">
        <input type="checkbox" id="{{ $hdId }}" name="accepted" value="Si" {{ $hdChecked ? 'checked' : '' }} required>
        <span>
            <em class="req">*</em> {{ $hdText }}, conforme a la
            <a href="{{ $hdPdfUrl }}" target="_blank" rel="noopener">Política de Protección de Datos (PDF)</a>,
            <a href="{{ url('proteccion-de-datos') }}" target="_blank" rel="noopener">Habeas Data</a>,
            <a href="{{ url('politicas-de-privacidad') }}" target="_blank" rel="noopener">Políticas de Privacidad</a>
            y <a href="{{ url('terminos-y-condiciones') }}" target="_blank" rel="noopener">Términos y Condiciones</a>.
        </span>
    </label>
    @error('accepted')
        <span class="cmi-auth-err" style="margin-top:6px;">{{ $message }}</span>
    @enderror
</div>
