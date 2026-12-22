@php
    $isEdit = isset($review) && $review !== null;
@endphp

<style>
    .cmi-rvf-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }
    .cmi-rvf-grid.cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    @media (max-width: 768px) { .cmi-rvf-grid, .cmi-rvf-grid.cols-3 { grid-template-columns: minmax(0, 1fr); } }
    .cmi-rvf-field label {
        display: block;
        font-size: 12.5px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 5px;
    }
    .cmi-rvf-inp, .cmi-rvf-sel, .cmi-rvf-txt {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #cbd5e1 !important;
        border-radius: 9px !important;
        padding: 8px 12px !important;
        font-size: 13.5px !important;
        color: #0f172a !important;
        background: #ffffff !important;
        height: 41px !important;
        margin: 0 !important;
        display: block !important;
    }
    .cmi-rvf-txt { height: auto !important; min-height: 110px; }
</style>

<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    @if ($errors->any())
        <div style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;padding:12px 15px;border-radius:10px;margin-bottom:16px;font-size:13px;">
            <strong>Revisa los siguientes campos:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cmi-rvf-grid cols-3" style="margin-bottom:14px;">
        <div class="cmi-rvf-field">
            <label for="author_name">Nombre del Cliente / Autor *</label>
            <input type="text" id="author_name" name="author_name" class="cmi-rvf-inp browser-default"
                value="{{ old('author_name', $isEdit ? $review->author_name : '') }}" placeholder="Ej: Laura Camila Torres" required>
        </div>
        <div class="cmi-rvf-field">
            <label for="author_role">Rol / Etiqueta (ej. Cliente Verificada, Propietario)</label>
            <input type="text" id="author_role" name="author_role" class="cmi-rvf-inp browser-default"
                value="{{ old('author_role', $isEdit ? $review->author_role : 'Cliente Verificado') }}" placeholder="Cliente Verificado">
        </div>
        <div class="cmi-rvf-field">
            <label for="source">Origen del Testimonio *</label>
            <select id="source" name="source" class="cmi-rvf-sel browser-default" required>
                <option value="manual" {{ old('source', $isEdit ? $review->source : 'manual') === 'manual' ? 'selected' : '' }}>Manual / Agencia</option>
                <option value="google" {{ old('source', $isEdit ? $review->source : 'manual') === 'google' ? 'selected' : '' }}>Google Reviews</option>
            </select>
        </div>
    </div>

    <div class="cmi-rvf-grid cols-3" style="margin-bottom:14px;">
        <div class="cmi-rvf-field">
            <label for="rating">Calificación (Estrellas) *</label>
            <select id="rating" name="rating" class="cmi-rvf-sel browser-default" required>
                @for($s = 5; $s >= 1; $s--)
                    <option value="{{ $s }}" {{ (int) old('rating', $isEdit ? $review->rating : 5) === $s ? 'selected' : '' }}>
                        {{ str_repeat('★', $s) }}{{ str_repeat('☆', 5 - $s) }} ({{ $s }} de 5)
                    </option>
                @endfor
            </select>
        </div>
        <div class="cmi-rvf-field">
            <label for="placement">Dónde Mostrar en el Sitio Web *</label>
            <select id="placement" name="placement" class="cmi-rvf-sel browser-default" required>
                @foreach($placementOptions as $k => $lbl)
                    <option value="{{ $k }}" {{ old('placement', $isEdit ? $review->placement : 'both') === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="cmi-rvf-field">
            <label for="display_order">Orden de Aparición (menor = primero)</label>
            <input type="number" id="display_order" name="display_order" min="0" max="9999" class="cmi-rvf-inp browser-default"
                value="{{ old('display_order', $isEdit ? $review->display_order : 20) }}">
        </div>
    </div>

    <div class="cmi-rvf-field" style="margin-bottom:14px;">
        <label for="comment">Texto del Testimonio / Reseña *</label>
        <textarea id="comment" name="comment" class="cmi-rvf-txt browser-default" required placeholder="Escribe el testimonio del cliente...">{{ old('comment', $isEdit ? $review->comment : '') }}</textarea>
    </div>

    <div class="cmi-rvf-grid" style="margin-bottom:14px;">
        <div class="cmi-rvf-field">
            <label for="author_photo_file">Subir Foto del Cliente (JPG, PNG, WEBP, DNG — opcional)</label>
            <input type="file" id="author_photo_file" name="author_photo_file" accept=".jpg,.jpeg,.png,.webp,.gif,.dng,image/*" class="cmi-rvf-inp browser-default" style="padding-top:6px !important;">
            @if($isEdit && $review->photoUrl())
                <div style="margin-top:8px;display:flex;align-items:center;gap:10px;">
                    <img src="{{ $review->photoUrl() }}" alt="{{ $review->author_name }}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;border:2px solid #86efac;">
                    <small style="color:#475569;">Foto actual</small>
                </div>
            @endif
        </div>
        <div class="cmi-rvf-field">
            <label for="author_photo_url">O URL de Foto Externa (ej. Google Photo / Avatar)</label>
            <input type="text" id="author_photo_url" name="author_photo_url" class="cmi-rvf-inp browser-default"
                value="{{ old('author_photo_url', $isEdit ? $review->author_photo : '') }}" placeholder="https://... o /images/testimonials/...">
        </div>
    </div>

    <div class="cmi-rvf-grid cols-3" style="margin-bottom:18px;">
        <div class="cmi-rvf-field">
            <label for="active">Visibilidad en el Sitio Web *</label>
            <select id="active" name="active" class="cmi-rvf-sel browser-default" required>
                <option value="Si" {{ old('active', $isEdit ? $review->active : 'Si') === 'Si' ? 'selected' : '' }}>Activo (Visible al público)</option>
                <option value="No" {{ old('active', $isEdit ? $review->active : 'Si') === 'No' ? 'selected' : '' }}>Oculto (No visible en el sitio)</option>
            </select>
        </div>
        <div class="cmi-rvf-field">
            <label for="featured">Destacado (aparece primero)</label>
            <select id="featured" name="featured" class="cmi-rvf-sel browser-default">
                <option value="No" {{ old('featured', $isEdit ? $review->featured : 'No') === 'No' ? 'selected' : '' }}>No</option>
                <option value="Si" {{ old('featured', $isEdit ? $review->featured : 'No') === 'Si' ? 'selected' : '' }}>Sí (Destacado)</option>
            </select>
        </div>
        <div class="cmi-rvf-field">
            <label for="reviewed_at">Fecha de la Reseña (opcional)</label>
            <input type="date" id="reviewed_at" name="reviewed_at" class="cmi-rvf-inp browser-default"
                value="{{ old('reviewed_at', ($isEdit && $review->reviewed_at) ? $review->reviewed_at->format('Y-m-d') : date('Y-m-d')) }}">
        </div>
    </div>

    <div class="cmi-rvf-grid" style="margin-bottom:20px;">
        <div class="cmi-rvf-field">
            <label for="author_url">Enlace al Perfil / Reseña en Google (opcional)</label>
            <input type="url" id="author_url" name="author_url" class="cmi-rvf-inp browser-default"
                value="{{ old('author_url', $isEdit ? $review->author_url : '') }}" placeholder="https://www.google.com/maps/contrib/...">
        </div>
        <div class="cmi-rvf-field">
            <label for="relative_time_description">Etiqueta de Tiempo (ej. "hace 2 semanas" — opcional)</label>
            <input type="text" id="relative_time_description" name="relative_time_description" class="cmi-rvf-inp browser-default"
                value="{{ old('relative_time_description', $isEdit ? $review->relative_time_description : '') }}" placeholder="Opcional">
        </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:14px;border-top:1px solid #e2e8f0;">
        <a href="{{ route('backoffice.review.index') }}" class="btn grey lighten-3 black-text" style="border-radius:9px;">Cancelar</a>
        <button type="submit" class="btn green darken-3 white-text" style="border-radius:9px;">
            <i class="material-icons left">save</i>{{ $isEdit ? 'Guardar Cambios' : 'Guardar Testimonio' }}
        </button>
    </div>
</form>
