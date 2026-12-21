@php
    $types = $entityTypes ?? array_keys(\App\Models\Bank::ENTITY_TYPES);
    $logoUrl = $bank->exists ? $bank->logoUrl() : null;
@endphp

<style>
    .bk-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    @media (max-width: 767px) { .bk-form-grid { grid-template-columns: 1fr; } }
    .bk-field { display: flex; flex-direction: column; gap: 5px; }
    .bk-field.is-full { grid-column: 1 / -1; }
    .bk-field label { font-size: 12.5px; font-weight: 700; color: #1e293b; }
    .bk-field small { font-size: 11px; color: #64748b; }
    .bk-input, .bk-select, .bk-textarea {
        width: 100%; border: 1.5px solid #cbd5e1 !important; border-radius: 10px !important;
        padding: 9px 12px !important; background: #fff !important; font-size: 13.5px !important;
        color: #0f172a !important; box-sizing: border-box !important; height: auto !important; margin: 0 !important;
    }
    .bk-input:focus, .bk-select:focus, .bk-textarea:focus { border-color: #1b5e20 !important; outline: none; box-shadow: 0 0 0 3px rgba(27,94,32,.12) !important; }
    .bk-logo-box { display: flex; align-items: center; gap: 16px; padding: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; }
    .bk-logo-preview { width: 72px; height: 72px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; font-weight: 900; font-size: 20px; color: #fff; overflow: hidden; flex-shrink: 0; border: 2px solid #cbd5e1; }
    .bk-logo-preview img { width: 100%; height: 100%; object-fit: contain; background: #fff; padding: 4px; }
</style>

@if ($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:16px;">
        <strong>Corrige los siguientes campos:</strong>
        <ul style="margin:6px 0 0 18px;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bk-form-grid">
    <div class="bk-field">
        <label for="bk_name">Nombre de la Entidad Bancaria o Billetera *</label>
        <input type="text" id="bk_name" name="name" class="bk-input" value="{{ old('name', $bank->name) }}" required placeholder="Ej: Bancolombia, Nequi, Banco Davivienda">
    </div>

    <div class="bk-field">
        <label for="bk_entity_type">Tipo de Entidad *</label>
        <select id="bk_entity_type" name="entity_type" class="bk-select browser-default" required>
            @foreach($types as $t)
                <option value="{{ $t }}" {{ old('entity_type', $bank->entity_type ?: 'Banco') === $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
    </div>

    <div class="bk-field">
        <label for="bk_code">Código ACH / PSE Colombia</label>
        <input type="text" id="bk_code" name="code" class="bk-input" value="{{ old('code', $bank->code) }}" placeholder="Ej: 1007 (Bancolombia), 1507 (Nequi)">
        <small>Código oficial del sistema interbancario colombiano ACH / PSE.</small>
    </div>

    <div class="bk-field">
        <label for="bk_active">Estado en el Sistema *</label>
        <select id="bk_active" name="active" class="bk-select browser-default" required>
            <option value="Si" {{ old('active', $bank->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activo (disponible en Agencias, Usuarios y Pasarelas)</option>
            <option value="No" {{ old('active', $bank->active) === 'No' ? 'selected' : '' }}>Inactivo (oculto en selectores)</option>
        </select>
    </div>

    <div class="bk-field">
        <label for="bk_website">Sitio Web Oficial</label>
        <input type="url" id="bk_website" name="website" class="bk-input" value="{{ old('website', $bank->website) }}" placeholder="https://www.bancolombia.com">
    </div>

    <div class="bk-field">
        <label for="bk_color">Color Distintivo (Avatar si no tiene logo)</label>
        <div style="display:flex;align-items:center;gap:10px;">
            <input type="color" id="bk_color_picker" value="{{ old('color', $bank->brandColor()) }}" style="width:48px;height:40px;border:1px solid #cbd5e1;border-radius:8px;padding:2px;cursor:pointer;">
            <input type="text" id="bk_color" name="color" class="bk-input" value="{{ old('color', $bank->brandColor()) }}" placeholder="#1b5e20">
        </div>
    </div>

    <div class="bk-field is-full">
        <label for="bk_image">Logo Oficial de la Entidad (PNG, JPG, WEBP o SVG · máx. 3 MB)</label>
        <div class="bk-logo-box">
            <div class="bk-logo-preview" id="bkLogoPreview" style="background:{{ old('color', $bank->brandColor()) }};">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $bank->name }}">
                @else
                    {{ $bank->exists ? $bank->initials() : 'BK' }}
                @endif
            </div>
            <div style="flex:1;min-width:0;">
                <input type="file" id="bk_image" name="image" accept="image/*,.dng,.DNG" class="bk-input">
                <small style="display:block;margin-top:4px;">Se optimiza automáticamente (máx. 420 px) sin perder transparencia.</small>
            </div>
        </div>
    </div>

    <div class="bk-field is-full">
        <label for="bk_description">Descripción / Notas Operativas</label>
        <textarea id="bk_description" name="description" rows="3" class="bk-textarea" placeholder="Información sobre compatibilidad PSE, transferencias ACH, llaves Bre-B o convenios...">{{ old('description', $bank->description) }}</textarea>
    </div>
</div>

<div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
    <a href="{{ route('backoffice.bank.index') }}" class="btn grey lighten-2 black-text" style="border-radius:10px;box-shadow:none;text-transform:none;">Cancelar</a>
    <button type="submit" class="btn green darken-3 white-text waves-effect waves-light" style="border-radius:10px;text-transform:none;font-weight:800;">
        <i class="material-icons left">save</i>{{ $submitLabel ?? 'Guardar Entidad' }}
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var picker = document.getElementById('bk_color_picker');
    var hex = document.getElementById('bk_color');
    var preview = document.getElementById('bkLogoPreview');
    var fileIn = document.getElementById('bk_image');

    if (picker && hex) {
        picker.addEventListener('input', function () {
            hex.value = this.value;
            if (preview) preview.style.background = this.value;
        });
        hex.addEventListener('input', function () {
            if (/^#[0-9a-fA-F]{6}$/.test(this.value)) {
                picker.value = this.value;
                if (preview) preview.style.background = this.value;
            }
        });
    }

    if (fileIn && preview) {
        fileIn.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function (ev) {
                    preview.innerHTML = '<img src="' + ev.target.result + '" alt="Logo">';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
});
</script>
