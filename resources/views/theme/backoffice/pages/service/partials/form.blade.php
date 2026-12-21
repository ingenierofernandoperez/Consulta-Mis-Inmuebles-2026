@php
    $p = $legalProfile ?? $service->legalProfile();
    $styles = $imageStyles ?? \App\Services\ServiceLegalCatalogService::IMAGE_STYLES;
    $selectedStyle = old('image_style', $service->image_style ?: ($p['image_style'] ?? 'editorial-emerald'));
    $styleMeta = $styles[$selectedStyle] ?? $styles['editorial-emerald'];
    $previewImg = $service->exists ? $service->imageUrl() : asset('properties/images/main_photo/image_default.png');

    $legalRows = old('legal_law') !== null
        ? collect(old('legal_law'))->map(fn($law, $idx) => [
            'law' => $law,
            'title' => old('legal_title.' . $idx, ''),
            'summary' => old('legal_summary.' . $idx, ''),
        ])->all()
        : ($p['legal_framework'] ?? []);

    $stepRows = old('step_title') !== null
        ? collect(old('step_title'))->map(fn($t, $idx) => [
            'step' => (string) ($idx + 1),
            'title' => $t,
            'detail' => old('step_detail.' . $idx, ''),
        ])->all()
        : ($p['process_steps'] ?? []);

    $faqRows = old('faq_q') !== null
        ? collect(old('faq_q'))->map(fn($q, $idx) => [
            'q' => $q,
            'a' => old('faq_a.' . $idx, ''),
        ])->all()
        : ($p['faqs'] ?? []);

    $deliverablesText = old('deliverables_text', implode("\n", $p['deliverables'] ?? []));
    $requirementsText = old('requirements_text', implode("\n", $p['requirements'] ?? []));
@endphp

<style>
    .srv-sec { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 22px; margin-bottom: 20px; box-shadow: 0 3px 12px rgba(15,23,42,.04); }
    .srv-sec-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; border-bottom: 2px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 16px; }
    .srv-sec-title { margin: 0; font-size: 15.5px; font-weight: 800; color: #14532d; display: flex; align-items: center; gap: 8px; }
    .srv-sec-sub { font-size: 12px; color: #64748b; }
    .srv-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 15px; }
    .srv-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; }
    @media (max-width: 991px) { .srv-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .srv-grid, .srv-grid-2 { grid-template-columns: 1fr; } }
    .srv-field { display: flex; flex-direction: column; gap: 5px; }
    .srv-field.span-2 { grid-column: span 2; }
    .srv-field.span-3 { grid-column: 1 / -1; }
    @media (max-width: 991px) { .srv-field.span-2 { grid-column: 1 / -1; } }
    .srv-field label { font-size: 12.2px; font-weight: 700; color: #1e293b; }
    .srv-field small { font-size: 11px; color: #64748b; }
    .srv-input, .srv-select, .srv-textarea {
        width: 100%; border: 1.5px solid #cbd5e1 !important; border-radius: 10px !important;
        padding: 9px 12px !important; background: #fff !important; font-size: 13.5px !important;
        color: #0f172a !important; box-sizing: border-box !important; height: auto !important; margin: 0 !important;
    }
    .srv-input:focus, .srv-select:focus, .srv-textarea:focus { border-color: #1b5e20 !important; outline: none; box-shadow: 0 0 0 3px rgba(27,94,32,.12) !important; }
    .srv-repeater-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 13px 14px; margin-bottom: 11px; position: relative; }
    .srv-repeater-del { position: absolute; top: 10px; right: 10px; border: none; background: #fee2e2; color: #b91c1c; border-radius: 8px; padding: 4px 8px; font-size: 11.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 3px; }
    .srv-repeater-del:hover { background: #dc2626; color: #fff; }
    .srv-add-btn { border: 1.5px dashed #16a34a; background: #f0fdf4; color: #166534; border-radius: 10px; padding: 7px 14px; font-size: 12.5px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
    .srv-add-btn:hover { background: #16a34a; color: #fff; border-style: solid; }
    /* Creative photo preview card */
    .srv-photo-stage { position: relative; border-radius: 16px; overflow: hidden; height: 260px; background: #0f172a; box-shadow: 0 12px 28px rgba(15,23,42,.18); }
    .srv-photo-stage img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .35s ease; }
    .srv-photo-stage:hover img { transform: scale(1.03); }
    .srv-photo-overlay { position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: space-between; padding: 16px 18px; }
    .srv-photo-badge { align-self: flex-start; padding: 5px 12px; border-radius: 999px; font-size: 11.5px; font-weight: 800; letter-spacing: .02em; box-shadow: 0 4px 12px rgba(0,0,0,.25); }
    .srv-photo-caption { color: #fff; }
    .srv-photo-caption strong { display: block; font-size: 18px; font-weight: 900; line-height: 1.2; text-shadow: 0 2px 8px rgba(0,0,0,.45); }
    .srv-photo-caption span { display: block; font-size: 12px; color: rgba(255,255,255,.88); margin-top: 4px; }
    .srv-style-pills { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
    .srv-style-pill { border: 2px solid #e2e8f0; border-radius: 10px; padding: 8px 10px; cursor: pointer; background: #fff; display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 700; color: #1e293b; transition: all .15s ease; }
    .srv-style-pill.is-active { border-color: #1b5e20; background: #f0fdf4; color: #14532d; }
    .srv-style-dot { width: 16px; height: 16px; border-radius: 50%; flex-shrink: 0; }
</style>

@if ($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:18px;">
        <strong>Revisa los siguientes campos:</strong>
        <ul style="margin:6px 0 0 18px;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<input type="hidden" name="legal_section_submitted" value="1">
<input type="hidden" name="steps_section_submitted" value="1">
<input type="hidden" name="faqs_section_submitted" value="1">

{{-- SECCIÓN 1: IDENTIDAD COMERCIAL --}}
<div class="srv-sec">
    <div class="srv-sec-head">
        <h6 class="srv-sec-title"><i class="material-icons">stars</i> 1. Identidad Comercial, Categoría y Tarifa</h6>
        <span class="srv-sec-sub">Datos principales que verá el visitante en /servicios y el Catálogo 3D.</span>
    </div>
    <div class="srv-grid">
        <div class="srv-field span-2">
            <label for="srv_name">Nombre del Servicio *</label>
            <input type="text" id="srv_name" name="name" class="srv-input" value="{{ old('name', $service->name) }}" required placeholder="Ej: Avalúos Certificados R.A.A.">
        </div>
        <div class="srv-field">
            <label for="srv_active">Estado de Publicación *</label>
            <select id="srv_active" name="active" class="srv-select browser-default" required>
                <option value="Si" {{ old('active', $service->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activo (Visible en Sitio Web)</option>
                <option value="No" {{ old('active', $service->active) === 'No' ? 'selected' : '' }}>Inactivo (Oculto)</option>
            </select>
        </div>

        <div class="srv-field">
            <label for="srv_type_service_id">Categoría / Tipo de Servicio</label>
            <select id="srv_type_service_id" name="type_service_id" class="srv-select browser-default">
                <option value="">-- Selecciona categoría --</option>
                @foreach($type_services as $ts)
                    <option value="{{ $ts->id }}" {{ (string) old('type_service_id', $service->type_service_id) === (string) $ts->id ? 'selected' : '' }}>{{ $ts->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="srv-field">
            <label for="srv_type_period_id">Período / Frecuencia</label>
            <select id="srv_type_period_id" name="type_period_id" class="srv-select browser-default">
                <option value="">-- Opcional --</option>
                @foreach($type_periods as $tp)
                    <option value="{{ $tp->id }}" {{ (string) old('type_period_id', $service->type_period_id) === (string) $tp->id ? 'selected' : '' }}>{{ $tp->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="srv-field">
            <label for="srv_sale_price">Tarifa Base en COP (Opcional, 0 = A cotizar)</label>
            <input type="number" id="srv_sale_price" name="sale_price" class="srv-input" min="0" step="1000" value="{{ old('sale_price', $service->getRawOriginal('sale_price')) }}" placeholder="Ej: 350000">
        </div>

        <div class="srv-field">
            <label for="srv_badge">Distintivo Legal / Comercial (Badge sobre foto)</label>
            <input type="text" id="srv_badge" name="badge" class="srv-input" value="{{ old('badge', $service->badge ?: ($p['badge'] ?? '')) }}" placeholder="Ej: Ley 675 de 2001 · Copropiedades">
        </div>
        <div class="srv-field">
            <label for="srv_price_note">Nota de Honorarios / Modalidad</label>
            <input type="text" id="srv_price_note" name="price_note" class="srv-input" value="{{ old('price_note', $service->price_note ?: ($p['price_note'] ?? '')) }}" placeholder="Ej: Cotización según área y categoría">
        </div>
        <div class="srv-field">
            <label for="srv_cta_text">Texto del Botón de Acción (CTA)</label>
            <input type="text" id="srv_cta_text" name="cta_text" class="srv-input" value="{{ old('cta_text', $service->cta_text ?: ($p['cta_text'] ?? '')) }}" placeholder="Ej: Solicitar Cotización R.A.A.">
        </div>

        <div class="srv-field span-3">
            <label for="srv_subtitle">Subtítulo Persuasivo (Resumen ejecutivo en cabecera y tarjetas)</label>
            <input type="text" id="srv_subtitle" name="subtitle" class="srv-input" value="{{ old('subtitle', $service->subtitle ?: ($p['subtitle'] ?? '')) }}" placeholder="Resumen claro de valor y respaldo jurídico del servicio...">
        </div>
    </div>
</div>

{{-- SECCIÓN 2: FOTOGRAFÍA EDITORIAL, ESTILO CREATIVO Y BROCHURE PDF --}}
<div class="srv-sec">
    <div class="srv-sec-head">
        <h6 class="srv-sec-title"><i class="material-icons">photo_camera</i> 2. Fotografía Creativa, Estilo Visual y Brochure PDF</h6>
        <span class="srv-sec-sub">Elige el estilo editorial aplicado sobre la foto del servicio y actualiza imagen o PDF adjunto.</span>
    </div>
    <div class="srv-grid-2">
        <div>
            <div class="srv-photo-stage" id="srvPhotoStage" style="border:2px solid {{ $styleMeta['ring'] }};">
                <img id="srvPhotoPreview" src="{{ $previewImg }}" alt="{{ $service->name ?: 'Vista previa del servicio' }}">
                <div class="srv-photo-overlay" id="srvPhotoOverlay" style="background:{{ $styleMeta['overlay'] }};">
                    <span class="srv-photo-badge" id="srvPhotoBadge" style="background:{{ $styleMeta['badge_bg'] }};color:{{ $styleMeta['badge_color'] }};">
                        {{ old('badge', $service->badge ?: ($p['badge'] ?? 'Servicio Certificado')) }}
                    </span>
                    <div class="srv-photo-caption">
                        <strong id="srvPhotoTitle">{{ old('name', $service->name ?: 'Nombre del Servicio') }}</strong>
                        <span id="srvPhotoCaption">{{ old('image_caption', $service->image_caption ?: ($p['image_caption'] ?? 'Respaldo profesional Consulta Mis Inmuebles S.A.S.')) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;">
            <div class="srv-field">
                <label>Estilo Creativo de Marco y Acabado Visual</label>
                <input type="hidden" name="image_style" id="srv_image_style" value="{{ $selectedStyle }}">
                <div class="srv-style-pills">
                    @foreach($styles as $sKey => $sMeta)
                        <button type="button" class="srv-style-pill {{ $selectedStyle === $sKey ? 'is-active' : '' }}" data-style="{{ $sKey }}">
                            <span class="srv-style-dot" style="background:{{ $sMeta['accent'] }};"></span>
                            <span>{{ $sMeta['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="srv-field">
                <label for="srv_image">Cambiar Fotografía Principal (16:9 recomendada · PNG, JPG, WEBP máx. 6MB)</label>
                <input type="file" id="srv_image" name="image" accept="image/*,.dng,.DNG" class="srv-input">
            </div>

            <div class="srv-field">
                <label for="srv_image_caption">Pie de Foto Creativo (visible sobre la imagen en detalle)</label>
                <input type="text" id="srv_image_caption" name="image_caption" class="srv-input" value="{{ old('image_caption', $service->image_caption ?: ($p['image_caption'] ?? '')) }}" placeholder="Frase elegante que acompaña la fotografía...">
            </div>

            <div class="srv-field">
                <label for="srv_file">Brochure / Ficha PDF Descargable (Opcional · máx. 12MB)</label>
                <input type="file" id="srv_file" name="file" accept=".pdf" class="srv-input">
                @if($service->exists && $service->fileUrl())
                    <small>Archivo actual: <a href="{{ $service->fileUrl() }}" target="_blank" style="color:#1b5e20;font-weight:700;">Ver PDF cargado ↗</a></small>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- SECCIÓN 3: DESCRIPCIÓN EJECUTIVA Y DATOS OPERATIVOS --}}
<div class="srv-sec">
    <div class="srv-sec-head">
        <h6 class="srv-sec-title"><i class="material-icons">description</i> 3. Descripción Completa, Cobertura y Tiempos</h6>
        <span class="srv-sec-sub">Contenido principal SEO y datos operativos clave del servicio.</span>
    </div>
    <div class="srv-grid" style="margin-bottom:15px;">
        <div class="srv-field">
            <label for="srv_coverage">Cobertura Geográfica</label>
            <input type="text" id="srv_coverage" name="coverage" class="srv-input" value="{{ old('coverage', $service->coverage ?: ($p['coverage'] ?? '')) }}" placeholder="Ibagué, Tolima y toda Colombia">
        </div>
        <div class="srv-field">
            <label for="srv_estimated_time">Tiempo Estimado de Entrega / Respuesta</label>
            <input type="text" id="srv_estimated_time" name="estimated_time" class="srv-input" value="{{ old('estimated_time', $service->estimated_time ?: ($p['estimated_time'] ?? '')) }}" placeholder="Ej: 3 a 7 días hábiles">
        </div>
        <div class="srv-field">
            <label for="srv_legal_updated_at">Última Revisión Normativa</label>
            <input type="date" id="srv_legal_updated_at" name="legal_updated_at" class="srv-input" value="{{ old('legal_updated_at', $service->legal_updated_at ?: ($p['legal_updated_at'] ?? date('Y-m-d'))) }}">
        </div>
        <div class="srv-field span-3">
            <label for="srv_target_audience">¿A quién está dirigido este servicio?</label>
            <input type="text" id="srv_target_audience" name="target_audience" class="srv-input" value="{{ old('target_audience', $service->target_audience ?: ($p['target_audience'] ?? '')) }}" placeholder="Ej: Propietarios, inversionistas, consejos de administración...">
        </div>
    </div>
    <div class="srv-field">
        <label for="description">Descripción Comercial y Técnica Detallada *</label>
        <textarea id="description" name="description" class="ckeditor srv-textarea" rows="8">{{ old('description', $service->description ?: ($p['description'] ?? '')) }}</textarea>
    </div>
</div>

{{-- SECCIÓN 4: MARCO LEGAL COLOMBIANO ACTUALIZADO --}}
<div class="srv-sec">
    <div class="srv-sec-head">
        <div>
            <h6 class="srv-sec-title"><i class="material-icons">gavel</i> 4. Marco Legal Colombiano Aplicable (Leyes, Decretos y Resoluciones)</h6>
            <span class="srv-sec-sub">Se renderiza en tarjetas verificadas en la página web pública y en el Brochure 3D.</span>
        </div>
        <button type="button" class="srv-add-btn" id="btnAddLegal"><i class="material-icons" style="font-size:17px;">add_circle</i> Agregar Norma</button>
    </div>
    <div id="legalRepeater">
        @forelse($legalRows as $lRow)
            <div class="srv-repeater-card">
                <button type="button" class="srv-repeater-del btnRemoveRepeater"><i class="material-icons" style="font-size:14px;">close</i> Quitar</button>
                <div class="srv-grid-2" style="padding-right:75px;">
                    <div class="srv-field">
                        <label>Norma / Ley / Decreto / Resolución</label>
                        <input type="text" name="legal_law[]" class="srv-input" value="{{ $lRow['law'] ?? '' }}" placeholder="Ej: Ley 820 de 2003 (Arts. 1–28)">
                    </div>
                    <div class="srv-field">
                        <label>Tema Jurídico</label>
                        <input type="text" name="legal_title[]" class="srv-input" value="{{ $lRow['title'] ?? '' }}" placeholder="Ej: Régimen de Arrendamiento de Vivienda Urbana">
                    </div>
                </div>
                <div class="srv-field" style="margin-top:10px;">
                    <label>Aplicación práctica y cómo protege al cliente</label>
                    <textarea name="legal_summary[]" rows="2" class="srv-textarea">{{ $lRow['summary'] ?? '' }}</textarea>
                </div>
            </div>
        @empty
            <div class="srv-repeater-card">
                <button type="button" class="srv-repeater-del btnRemoveRepeater"><i class="material-icons" style="font-size:14px;">close</i> Quitar</button>
                <div class="srv-grid-2" style="padding-right:75px;">
                    <div class="srv-field"><label>Norma / Ley</label><input type="text" name="legal_law[]" class="srv-input" placeholder="Ej: Ley 1581 de 2012"></div>
                    <div class="srv-field"><label>Tema Jurídico</label><input type="text" name="legal_title[]" class="srv-input" placeholder="Ej: Protección de Datos Personales"></div>
                </div>
                <div class="srv-field" style="margin-top:10px;"><label>Resumen práctico</label><textarea name="legal_summary[]" rows="2" class="srv-textarea"></textarea></div>
            </div>
        @endforelse
    </div>
</div>

{{-- SECCIÓN 5: ENTREGABLES Y REQUISITOS --}}
<div class="srv-sec">
    <div class="srv-sec-head">
        <h6 class="srv-sec-title"><i class="material-icons">playlist_add_check</i> 5. Entregables del Servicio y Requisitos del Cliente</h6>
        <span class="srv-sec-sub">Escribe un ítem por línea; el sitio web los convertirá automáticamente en listas interactivas.</span>
    </div>
    <div class="srv-grid-2">
        <div class="srv-field">
            <label for="srv_deliverables">¿Qué entregamos? (Entregables — uno por línea)</label>
            <textarea id="srv_deliverables" name="deliverables_text" rows="6" class="srv-textarea" placeholder="Un entregable por línea...">{{ $deliverablesText }}</textarea>
        </div>
        <div class="srv-field">
            <label for="srv_requirements">¿Qué documentos/requisitos necesita el cliente? (uno por línea)</label>
            <textarea id="srv_requirements" name="requirements_text" rows="6" class="srv-textarea" placeholder="Un requisito por línea...">{{ $requirementsText }}</textarea>
        </div>
    </div>
</div>

{{-- SECCIÓN 6: PROCESO PASO A PASO --}}
<div class="srv-sec">
    <div class="srv-sec-head">
        <div>
            <h6 class="srv-sec-title"><i class="material-icons">timeline</i> 6. Flujo de Trabajo Paso a Paso</h6>
            <span class="srv-sec-sub">Explica con claridad cómo ejecutamos el servicio desde el primer contacto hasta la entrega.</span>
        </div>
        <button type="button" class="srv-add-btn" id="btnAddStep"><i class="material-icons" style="font-size:17px;">add_circle</i> Agregar Etapa</button>
    </div>
    <div id="stepsRepeater">
        @foreach($stepRows as $st)
            <div class="srv-repeater-card">
                <button type="button" class="srv-repeater-del btnRemoveRepeater"><i class="material-icons" style="font-size:14px;">close</i> Quitar</button>
                <div class="srv-grid-2" style="padding-right:75px;">
                    <div class="srv-field">
                        <label>Título de la Etapa</label>
                        <input type="text" name="step_title[]" class="srv-input" value="{{ $st['title'] ?? '' }}" placeholder="Ej: Diagnóstico inicial">
                    </div>
                    <div class="srv-field">
                        <label>Detalle de la Etapa</label>
                        <input type="text" name="step_detail[]" class="srv-input" value="{{ $st['detail'] ?? '' }}" placeholder="Breve explicación clara...">
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- SECCIÓN 7: PREGUNTAS FRECUENTES JURÍDICAS Y TÉCNICAS --}}
<div class="srv-sec">
    <div class="srv-sec-head">
        <div>
            <h6 class="srv-sec-title"><i class="material-icons">help_outline</i> 7. Preguntas Frecuentes del Servicio (SEO FAQPage)</h6>
            <span class="srv-sec-sub">Resuelve dudas legales frecuentes y potencia el posicionamiento en Google.</span>
        </div>
        <button type="button" class="srv-add-btn" id="btnAddFaq"><i class="material-icons" style="font-size:17px;">add_circle</i> Agregar Pregunta</button>
    </div>
    <div id="faqsRepeater">
        @foreach($faqRows as $fq)
            <div class="srv-repeater-card">
                <button type="button" class="srv-repeater-del btnRemoveRepeater"><i class="material-icons" style="font-size:14px;">close</i> Quitar</button>
                <div class="srv-field" style="padding-right:75px;">
                    <label>Pregunta Frecuente</label>
                    <input type="text" name="faq_q[]" class="srv-input" value="{{ $fq['q'] ?? '' }}" placeholder="Ej: ¿Cuánto puede subir el arriendo anual en Colombia?">
                </div>
                <div class="srv-field" style="margin-top:8px;">
                    <label>Respuesta Jurídica / Técnica Clara</label>
                    <textarea name="faq_a[]" rows="2" class="srv-textarea">{{ $fq['a'] ?? '' }}</textarea>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:16px;">
    <a href="{{ route('backoffice.service.index') }}" class="btn grey lighten-2 black-text" style="border-radius:10px;box-shadow:none;text-transform:none;">Cancelar</a>
    <button type="submit" class="btn green darken-3 white-text waves-effect waves-light" style="border-radius:10px;text-transform:none;font-weight:800;padding:0 24px;">
        <i class="material-icons left">save</i>{{ $submitLabel ?? 'Guardar Servicio' }}
    </button>
</div>

<script>
(function () {
    var styleMap = @json($styles);

    function applyVisualStyle(key) {
        var meta = styleMap[key] || styleMap['editorial-emerald'];
        document.getElementById('srv_image_style').value = key;
        var stage = document.getElementById('srvPhotoStage');
        var overlay = document.getElementById('srvPhotoOverlay');
        var badge = document.getElementById('srvPhotoBadge');
        if (stage) stage.style.borderColor = meta.ring;
        if (overlay) overlay.style.background = meta.overlay;
        if (badge) {
            badge.style.background = meta.badge_bg;
            badge.style.color = meta.badge_color;
        }
        document.querySelectorAll('.srv-style-pill').forEach(function (btn) {
            btn.classList.toggle('is-active', btn.getAttribute('data-style') === key);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.srv-style-pill').forEach(function (btn) {
            btn.addEventListener('click', function () {
                applyVisualStyle(btn.getAttribute('data-style'));
            });
        });

        var imgInput = document.getElementById('srv_image');
        if (imgInput) {
            imgInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function (ev) {
                        var img = document.getElementById('srvPhotoPreview');
                        if (img) img.src = ev.target.result;
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }

        var nameIn = document.getElementById('srv_name');
        var badgeIn = document.getElementById('srv_badge');
        var capIn = document.getElementById('srv_image_caption');
        if (nameIn) nameIn.addEventListener('input', function () { document.getElementById('srvPhotoTitle').textContent = this.value || 'Nombre del Servicio'; });
        if (badgeIn) badgeIn.addEventListener('input', function () { document.getElementById('srvPhotoBadge').textContent = this.value || 'Servicio Certificado'; });
        if (capIn) capIn.addEventListener('input', function () { document.getElementById('srvPhotoCaption').textContent = this.value || ''; });

        document.addEventListener('click', function (e) {
            var rm = e.target.closest('.btnRemoveRepeater');
            if (rm) {
                var card = rm.closest('.srv-repeater-card');
                if (card) card.remove();
            }
        });

        var addLegal = document.getElementById('btnAddLegal');
        if (addLegal) {
            addLegal.addEventListener('click', function () {
                var wrap = document.getElementById('legalRepeater');
                var div = document.createElement('div');
                div.className = 'srv-repeater-card';
                div.innerHTML = '<button type="button" class="srv-repeater-del btnRemoveRepeater"><i class="material-icons" style="font-size:14px;">close</i> Quitar</button>'
                    + '<div class="srv-grid-2" style="padding-right:75px;">'
                    + '<div class="srv-field"><label>Norma / Ley / Decreto</label><input type="text" name="legal_law[]" class="srv-input" placeholder="Ej: Ley 820 de 2003"></div>'
                    + '<div class="srv-field"><label>Tema Jurídico</label><input type="text" name="legal_title[]" class="srv-input" placeholder="Título de la norma"></div>'
                    + '</div>'
                    + '<div class="srv-field" style="margin-top:10px;"><label>Aplicación práctica</label><textarea name="legal_summary[]" rows="2" class="srv-textarea"></textarea></div>';
                wrap.appendChild(div);
            });
        }

        var addStep = document.getElementById('btnAddStep');
        if (addStep) {
            addStep.addEventListener('click', function () {
                var wrap = document.getElementById('stepsRepeater');
                var div = document.createElement('div');
                div.className = 'srv-repeater-card';
                div.innerHTML = '<button type="button" class="srv-repeater-del btnRemoveRepeater"><i class="material-icons" style="font-size:14px;">close</i> Quitar</button>'
                    + '<div class="srv-grid-2" style="padding-right:75px;">'
                    + '<div class="srv-field"><label>Título de la Etapa</label><input type="text" name="step_title[]" class="srv-input" placeholder="Ej: Diagnóstico y propuesta"></div>'
                    + '<div class="srv-field"><label>Detalle de la Etapa</label><input type="text" name="step_detail[]" class="srv-input" placeholder="Descripción práctica..."></div>'
                    + '</div>';
                wrap.appendChild(div);
            });
        }

        var addFaq = document.getElementById('btnAddFaq');
        if (addFaq) {
            addFaq.addEventListener('click', function () {
                var wrap = document.getElementById('faqsRepeater');
                var div = document.createElement('div');
                div.className = 'srv-repeater-card';
                div.innerHTML = '<button type="button" class="srv-repeater-del btnRemoveRepeater"><i class="material-icons" style="font-size:14px;">close</i> Quitar</button>'
                    + '<div class="srv-field" style="padding-right:75px;"><label>Pregunta Frecuente</label><input type="text" name="faq_q[]" class="srv-input" placeholder="Pregunta del cliente..."></div>'
                    + '<div class="srv-field" style="margin-top:8px;"><label>Respuesta Jurídica / Técnica</label><textarea name="faq_a[]" rows="2" class="srv-textarea"></textarea></div>';
                wrap.appendChild(div);
            });
        }
    });
})();
</script>
