@php
    $shieldFormKey = $formKey ?? 'contact';
    $shieldWithSlider = !empty($withSlider);
    $shieldData = \App\Services\FormSpamShield::generateTokenData($shieldFormKey);
@endphp
<input type="hidden" name="_cmi_ts" value="{{ $shieldData['ts'] }}">
<input type="hidden" name="_cmi_nonce" value="{{ $shieldData['nonce'] }}">
<input type="hidden" name="_cmi_sig" value="{{ $shieldData['sig'] }}">
@if($shieldWithSlider)
    <input type="hidden" name="_cmi_slider_token" id="{{ $sliderTokenId ?? 'cmi_slider_token' }}" value="" data-proof="{{ $shieldData['slider_proof'] }}">
@endif
<div aria-hidden="true" style="position:absolute !important;left:-9999px !important;top:-9999px !important;width:1px !important;height:1px !important;overflow:hidden !important;opacity:0 !important;pointer-events:none !important;">
    <label for="hp_name_{{ $shieldData['nonce'] }}">Dejar en blanco</label>
    <input type="text" id="hp_name_{{ $shieldData['nonce'] }}" name="honeypot_agent_name" value="" tabindex="-1" autocomplete="new-password">
    <label for="hp_web_{{ $shieldData['nonce'] }}">Sitio web</label>
    <input type="text" id="hp_web_{{ $shieldData['nonce'] }}" name="website_url" value="" tabindex="-1" autocomplete="new-password">
    <label for="hp_fax_{{ $shieldData['nonce'] }}">Fax</label>
    <input type="text" id="hp_fax_{{ $shieldData['nonce'] }}" name="company_fax" value="" tabindex="-1" autocomplete="new-password">
</div>
