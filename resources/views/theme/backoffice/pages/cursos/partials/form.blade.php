@php
    $isEdit = !empty($isEditMode);
    $objectivesText = old('objectives_text', implode("\n", $course->objectivesArray()));
    $materialsText = old('materials_text', implode("\n", $course->materialsArray()));
    $syllabusRows = $course->syllabusArray();
    if (empty($syllabusRows)) {
        $syllabusRows = [['module_title' => 'Módulo 1: Fundamentos y Marco Normativo', 'hours' => 4, 'topics' => ['Introducción y alcance práctico']]];
    }
    $legalRows = $course->legalFrameworkArray();
    if (empty($legalRows)) {
        $legalRows = [['law' => '', 'title' => '']];
    }
    $faqRows = $course->faqsArray();
    if (empty($faqRows)) {
        $faqRows = [['q' => '', 'a' => '']];
    }
@endphp

<style>
    .cmi-cf-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px 22px;
        margin-bottom: 18px;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .04);
    }
    .cmi-cf-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-bottom: 12px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }
    .cmi-cf-head-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .cmi-cf-head-left i {
        background: #ecfdf5;
        color: #15803d;
        padding: 7px;
        border-radius: 10px;
        font-size: 20px;
    }
    .cmi-cf-head-left h6 {
        margin: 0 !important;
        font-size: 0.98rem !important;
        font-weight: 800 !important;
        color: #0f172a !important;
    }
    .cmi-cf-head-left small {
        display: block;
        font-size: 0.78rem;
        color: #64748b;
    }
    .cmi-cf-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px 16px;
    }
    .cmi-cf-grid.cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .cmi-cf-grid.cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    @media (max-width: 992px) {
        .cmi-cf-grid, .cmi-cf-grid.cols-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .cmi-cf-grid, .cmi-cf-grid.cols-2, .cmi-cf-grid.cols-4 { grid-template-columns: 1fr; }
    }
    .cmi-cf-f { display: flex; flex-direction: column; gap: 5px; min-width: 0; }
    .cmi-cf-f.span-2 { grid-column: span 2; }
    .cmi-cf-f.span-full { grid-column: 1 / -1; }
    @media (max-width: 640px) { .cmi-cf-f.span-2 { grid-column: 1 / -1; } }
    .cmi-cf-f label {
        position: static !important;
        transform: none !important;
        font-size: 0.78rem !important;
        font-weight: 800 !important;
        color: #334155 !important;
        margin: 0 !important;
    }
    .cmi-cf-input, .cmi-cf-select, .cmi-cf-textarea {
        width: 100% !important;
        box-sizing: border-box !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 9px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        padding: 0 11px !important;
        height: 41px !important;
        font-size: 0.86rem !important;
        margin: 0 !important;
        box-shadow: none !important;
    }
    .cmi-cf-textarea {
        height: auto !important;
        min-height: 92px;
        padding: 10px 11px !important;
        line-height: 1.5;
    }
    .cmi-cf-input:focus, .cmi-cf-select:focus, .cmi-cf-textarea:focus {
        border-color: #15803d !important;
        box-shadow: 0 0 0 3px rgba(21, 128, 61, .14) !important;
        outline: none !important;
    }
    .cmi-cf-rep-item {
        border: 1px solid #cbd5e1;
        border-radius: 11px;
        background: #f8fafc;
        padding: 12px 14px;
        margin-bottom: 10px;
    }
    .cmi-cf-add-btn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px;
        padding: 7px 12px !important;
        border-radius: 9px !important;
        background: #14532d !important;
        color: #ffffff !important;
        border: none;
        font-size: 0.77rem !important;
        font-weight: 800 !important;
        cursor: pointer;
    }
    .cmi-cf-rm-btn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px;
        padding: 5px 9px !important;
        border-radius: 7px !important;
        background: #fee2e2 !important;
        color: #991b1b !important;
        border: 1px solid #fecaca !important;
        font-size: 0.73rem !important;
        font-weight: 700 !important;
        cursor: pointer;
    }
    .cmi-cf-file-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 14px;
        border-radius: 9px;
        background: #14532d;
        color: #ffffff !important;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
    }
    .cmi-cf-file-btn input[type="file"] { display: none; }
</style>

@if($errors->any())
    <div style="padding:14px 18px;border-radius:12px;background:#fef2f2;border:1.5px solid #fecaca;color:#991b1b;margin-bottom:18px;">
        <strong>Corrige los siguientes campos antes de guardar:</strong>
        <ul style="margin:6px 0 0;padding-left:20px;font-size:0.84rem;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    {{-- 1. INFORMACIÓN GENERAL --}}
    <div class="cmi-cf-card">
        <div class="cmi-cf-head">
            <div class="cmi-cf-head-left">
                <i class="material-icons">school</i>
                <div>
                    <h6>1. Información Principal del Curso o Capacitación</h6>
                    <small>Título, clasificación, modalidad, intensidad horaria, calendario y visibilidad en el portal.</small>
                </div>
            </div>
        </div>

        <div class="cmi-cf-grid cols-4">
            <div class="cmi-cf-f">
                <label>Código Interno</label>
                <input type="text" name="code" class="browser-default cmi-cf-input" value="{{ old('code', $course->code) }}" placeholder="CMI-CUR-0001">
            </div>
            <div class="cmi-cf-f span-2">
                <label>Título del Curso / Capacitación *</label>
                <input type="text" name="title" required class="browser-default cmi-cf-input" value="{{ old('title', $course->title) }}" placeholder="Ej: Diplomado Práctico en Propiedad Horizontal">
            </div>
            <div class="cmi-cf-f">
                <label>Slug URL (opcional)</label>
                <input type="text" name="slug" class="browser-default cmi-cf-input" value="{{ old('slug', $course->slug) }}" placeholder="se-genera-automaticamente">
            </div>

            <div class="cmi-cf-f span-full">
                <label>Subtítulo Comercial / Propuesta de Valor</label>
                <input type="text" name="subtitle" class="browser-default cmi-cf-input" value="{{ old('subtitle', $course->subtitle) }}" placeholder="Breve frase persuasiva de lo que logrará el participante...">
            </div>

            <div class="cmi-cf-f">
                <label>Categoría *</label>
                <select name="category" class="browser-default cmi-cf-select" required>
                    @foreach($categories as $ck => $cm)
                        <option value="{{ $ck }}" {{ old('category', $course->category) === $ck ? 'selected' : '' }}>{{ $cm['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-cf-f">
                <label>Tipo de Programa *</label>
                <select name="course_type" class="browser-default cmi-cf-select" required>
                    @foreach($courseTypes as $tk => $tl)
                        <option value="{{ $tk }}" {{ old('course_type', $course->course_type) === $tk ? 'selected' : '' }}>{{ $tl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-cf-f">
                <label>Modalidad *</label>
                <select name="modality" class="browser-default cmi-cf-select" required>
                    @foreach($modalities as $mk => $mm)
                        <option value="{{ $mk }}" {{ old('modality', $course->modality) === $mk ? 'selected' : '' }}>{{ $mm['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-cf-f">
                <label>Nivel *</label>
                <select name="level" class="browser-default cmi-cf-select" required>
                    @foreach($levels as $lk => $ll)
                        <option value="{{ $lk }}" {{ old('level', $course->level) === $lk ? 'selected' : '' }}>{{ $ll }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cmi-cf-f">
                <label>Intensidad (Horas)</label>
                <input type="number" min="1" name="duration_hours" class="browser-default cmi-cf-input" value="{{ old('duration_hours', $course->duration_hours ?: 16) }}">
            </div>
            <div class="cmi-cf-f">
                <label>Número de Sesiones</label>
                <input type="number" min="1" name="sessions_count" class="browser-default cmi-cf-input" value="{{ old('sessions_count', $course->sessions_count ?: 4) }}">
            </div>
            <div class="cmi-cf-f">
                <label>Fecha de Inicio</label>
                <input type="date" name="start_date" class="browser-default cmi-cf-input" value="{{ old('start_date', optional($course->start_date)->format('Y-m-d')) }}">
            </div>
            <div class="cmi-cf-f">
                <label>Fecha de Finalización</label>
                <input type="date" name="end_date" class="browser-default cmi-cf-input" value="{{ old('end_date', optional($course->end_date)->format('Y-m-d')) }}">
            </div>

            <div class="cmi-cf-f span-2">
                <label>Horario</label>
                <input type="text" name="schedule_text" class="browser-default cmi-cf-input" value="{{ old('schedule_text', $course->schedule_text) }}" placeholder="Ej: Martes y Jueves · 6:30 p.m. a 8:30 p.m.">
            </div>
            <div class="cmi-cf-f span-2">
                <label>Sede / Plataforma de Ejecución</label>
                <input type="text" name="location" class="browser-default cmi-cf-input" value="{{ old('location', $course->location) }}" placeholder="Ej: Sede Ibagué y Transmisión en Vivo vía Zoom">
            </div>

            <div class="cmi-cf-f span-2">
                <label>Enlace Aula Virtual (Zoom / Meet — solo uso interno / inscritos)</label>
                <input type="text" name="meeting_url" class="browser-default cmi-cf-input" value="{{ old('meeting_url', $course->meeting_url) }}" placeholder="https://meet.google.com/... o https://zoom.us/...">
            </div>
            <div class="cmi-cf-f">
                <label>Estado de Convocatoria *</label>
                <select name="status" class="browser-default cmi-cf-select" required>
                    @foreach($statuses as $sk => $sm)
                        <option value="{{ $sk }}" {{ old('status', $course->status) === $sk ? 'selected' : '' }}>{{ $sm['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-cf-f">
                <label>Visibilidad y Destacado</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                    <select name="active" class="browser-default cmi-cf-select" title="Activo en web">
                        <option value="Si" {{ old('active', $course->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Visible: Sí</option>
                        <option value="No" {{ old('active', $course->active) === 'No' ? 'selected' : '' }}>Visible: No</option>
                    </select>
                    <select name="featured" class="browser-default cmi-cf-select" title="Destacado">
                        <option value="Si" {{ old('featured', $course->featured) === 'Si' ? 'selected' : '' }}>★ Destacado</option>
                        <option value="No" {{ old('featured', $course->featured ?: 'No') === 'No' ? 'selected' : '' }}>Normal</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. INVERSIÓN, CUPOS, CERTIFICACIÓN Y DOCENTE --}}
    <div class="cmi-cf-card">
        <div class="cmi-cf-head">
            <div class="cmi-cf-head-left">
                <i class="material-icons">payments</i>
                <div>
                    <h6>2. Inversión, Cupos, Certificación y Docente</h6>
                    <small>Deja el precio en 0 para cursos o webinars gratuitos. Los certificados se emiten automáticamente con QR verificable.</small>
                </div>
            </div>
        </div>

        <div class="cmi-cf-grid cols-4">
            <div class="cmi-cf-f">
                <label>Valor Regular (COP · 0 = Gratuito)</label>
                <input type="text" inputmode="numeric" name="price" class="browser-default cmi-cf-input" value="{{ old('price', (int) round((float) ($course->price ?? 0))) }}" placeholder="0">
            </div>
            <div class="cmi-cf-f">
                <label>Valor Promocional / Pronto Pago (COP)</label>
                <input type="text" inputmode="numeric" name="promo_price" class="browser-default cmi-cf-input" value="{{ old('promo_price', $course->promo_price ? (int) round((float) $course->promo_price) : '') }}" placeholder="Opcional">
            </div>
            <div class="cmi-cf-f">
                <label>Cupos Máximos (0 = Ilimitados)</label>
                <input type="number" min="0" name="capacity" class="browser-default cmi-cf-input" value="{{ old('capacity', $course->capacity ?? 30) }}">
            </div>
            <div class="cmi-cf-f">
                <label>¿Incluye Certificado Oficial?</label>
                <select name="certificate_included" class="browser-default cmi-cf-select">
                    <option value="Si" {{ old('certificate_included', $course->certificate_included ?: 'Si') === 'Si' ? 'selected' : '' }}>Sí, con firma y QR verificable</option>
                    <option value="No" {{ old('certificate_included', $course->certificate_included) === 'No' ? 'selected' : '' }}>No incluye certificado</option>
                </select>
            </div>

            <div class="cmi-cf-f span-2">
                <label>Nota de Precio / Descuentos</label>
                <input type="text" name="price_note" class="browser-default cmi-cf-input" value="{{ old('price_note', $course->price_note) }}" placeholder="Ej: Descuento para grupos y agentes CMI">
            </div>
            <div class="cmi-cf-f span-2">
                <label>Texto en Certificado</label>
                <input type="text" name="certificate_hours_label" class="browser-default cmi-cf-input" value="{{ old('certificate_hours_label', $course->certificate_hours_label) }}" placeholder="Ej: 40 horas académicas certificadas con QR">
            </div>

            <div class="cmi-cf-f">
                <label>Docente Registrado (opcional)</label>
                <select name="instructor_user_id" id="cmiCurInstrSel" class="browser-default cmi-cf-select">
                    <option value="">-- Personalizado --</option>
                    @foreach($instructors as $inst)
                        @php $iName = $inst->fullname ?: trim($inst->name . ' ' . $inst->last_name); @endphp
                        <option value="{{ $inst->id }}" data-name="{{ $iName }}" {{ (string) old('instructor_user_id', $course->instructor_user_id) === (string) $inst->id ? 'selected' : '' }}>{{ $iName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cmi-cf-f">
                <label>Nombre del Docente / Conferencista</label>
                <input type="text" name="instructor_name" id="cmiCurInstrName" class="browser-default cmi-cf-input" value="{{ old('instructor_name', $course->instructor_name) }}" placeholder="Ej: Fernando Andrés Pérez Alarcón">
            </div>
            <div class="cmi-cf-f span-2">
                <label>Título / Credenciales del Docente</label>
                <input type="text" name="instructor_title" class="browser-default cmi-cf-input" value="{{ old('instructor_title', $course->instructor_title) }}" placeholder="Ej: Abogado · Avaluador Certificado R.A.A. · Gerente CMI">
            </div>

            <div class="cmi-cf-f span-full">
                <label>Perfil / Reseña del Docente</label>
                <textarea name="instructor_bio" class="browser-default cmi-cf-textarea" rows="2" placeholder="Experiencia y logros del instructor...">{{ old('instructor_bio', $course->instructor_bio) }}</textarea>
            </div>
        </div>
    </div>

    {{-- 3. DESCRIPCIÓN, OBJETIVOS, MATERIALES Y PORTADA --}}
    <div class="cmi-cf-card">
        <div class="cmi-cf-head">
            <div class="cmi-cf-head-left">
                <i class="material-icons">description</i>
                <div>
                    <h6>3. Descripción, Objetivos, Materiales y Multimedia</h6>
                    <small>Define el contenido comercial y académico del curso, su imagen de portada y brochure PDF descargable.</small>
                </div>
            </div>
        </div>

        <div class="cmi-cf-grid cols-2">
            <div class="cmi-cf-f span-full">
                <label>Público Objetivo (¿A quién va dirigido?)</label>
                <input type="text" name="target_audience" class="browser-default cmi-cf-input" value="{{ old('target_audience', $course->target_audience) }}" placeholder="Ej: Agentes inmobiliarios, propietarios, administradores de PH, abogados...">
            </div>

            <div class="cmi-cf-f span-full">
                <label>Resumen Corto (tarjetas y SEO)</label>
                <textarea name="summary" class="browser-default cmi-cf-textarea" rows="2" placeholder="Resumen breve visible en el catálogo...">{{ old('summary', $course->summary) }}</textarea>
            </div>

            <div class="cmi-cf-f span-full">
                <label>Descripción Completa del Programa</label>
                <textarea id="course_description" name="description" class="ckeditor" rows="6">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="cmi-cf-f">
                <label>Objetivos de Aprendizaje (uno por línea)</label>
                <textarea name="objectives_text" class="browser-default cmi-cf-textarea" rows="5" placeholder="Cada línea será un objetivo con chulo verde...">{{ $objectivesText }}</textarea>
            </div>

            <div class="cmi-cf-f">
                <label>Materiales e Incluidos (uno por línea)</label>
                <textarea name="materials_text" class="browser-default cmi-cf-textarea" rows="5" placeholder="Ej: Kit de minutas editables, grabaciones, certificado QR...">{{ $materialsText }}</textarea>
            </div>

            <div class="cmi-cf-f">
                <label>Imagen de Portada (JPG, PNG, WEBP o DNG)</label>
                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;padding:10px;border:1.5px dashed #cbd5e1;border-radius:10px;background:#f8fafc;">
                    <img id="cmiCurImgPrev" src="{{ $course->imageUrl() }}" alt="Portada" style="width:120px;height:68px;object-fit:cover;border-radius:8px;border:1px solid #cbd5e1;">
                    <div>
                        <label class="cmi-cf-file-btn">
                            <i class="material-icons" style="font-size:17px;">cloud_upload</i> Seleccionar Imagen
                            <input type="file" name="image" accept="image/*,.dng,.DNG" onchange="cmiPrevCourseImg(this)">
                        </label>
                        <small id="cmiCurImgLbl" style="display:block;font-size:0.73rem;color:#64748b;margin-top:4px;">{{ $course->image ? ('Actual: ' . $course->image) : 'Recomendado 1200×675 (16:9)' }}</small>
                    </div>
                </div>
            </div>

            <div class="cmi-cf-f">
                <label>Brochure PDF (Opcional) y Video Promocional</label>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label class="cmi-cf-file-btn" style="background:#1d4ed8;width:fit-content;">
                        <i class="material-icons" style="font-size:17px;">picture_as_pdf</i> Adjuntar Brochure PDF
                        <input type="file" name="brochure_file" accept=".pdf" onchange="document.getElementById('cmiCurPdfLbl').textContent = this.files[0] ? this.files[0].name : '';">
                    </label>
                    <small id="cmiCurPdfLbl" style="font-size:0.73rem;color:#64748b;">{{ $course->brochure_file ? ('Actual: ' . $course->brochure_file) : 'Opcional: PDF descargable en la ficha pública' }}</small>
                    <input type="text" name="video_preview_url" class="browser-default cmi-cf-input" value="{{ old('video_preview_url', $course->video_preview_url) }}" placeholder="URL Video YouTube/Vimeo de presentación (opcional)">
                </div>
            </div>
        </div>
    </div>

    {{-- 4. TEMARIO ESTRUCTURADO (MÓDULOS) --}}
    <div class="cmi-cf-card">
        <div class="cmi-cf-head">
            <div class="cmi-cf-head-left">
                <i class="material-icons">list</i>
                <div>
                    <h6>4. Plan de Estudios / Temario por Módulos</h6>
                    <small>Agrega tantos módulos como necesites; escribe los temas de cada módulo (uno por línea).</small>
                </div>
            </div>
            <button type="button" class="cmi-cf-add-btn" id="cmiAddSyllabusBtn">
                <i class="material-icons" style="font-size:16px;">add</i> Agregar Módulo
            </button>
        </div>

        <div id="cmiSyllabusList">
            @foreach($syllabusRows as $mIdx => $mod)
                <div class="cmi-cf-rep-item" data-mod-row>
                    <div style="display:grid;grid-template-columns:1fr 120px auto;gap:10px;align-items:end;margin-bottom:8px;">
                        <div class="cmi-cf-f">
                            <label>Nombre del Módulo</label>
                            <input type="text" name="module_title[]" class="browser-default cmi-cf-input" value="{{ $mod['module_title'] ?? '' }}" placeholder="Ej: Módulo 1: Fundamentos Legales">
                        </div>
                        <div class="cmi-cf-f">
                            <label>Horas</label>
                            <input type="number" min="1" name="module_hours[]" class="browser-default cmi-cf-input" value="{{ $mod['hours'] ?? 4 }}">
                        </div>
                        <button type="button" class="cmi-cf-rm-btn" onclick="this.closest('[data-mod-row]').remove()">
                            <i class="material-icons" style="font-size:15px;">delete_outline</i> Quitar
                        </button>
                    </div>
                    <div class="cmi-cf-f">
                        <label>Temas / Contenidos del Módulo (uno por línea)</label>
                        <textarea name="module_topics[]" class="browser-default cmi-cf-textarea" rows="3" placeholder="Tema 1&#10;Tema 2">{{ is_array($mod['topics'] ?? null) ? implode("\n", $mod['topics']) : '' }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 5. MARCO LEGAL Y PREGUNTAS FRECUENTES --}}
    <div class="cmi-cf-grid cols-2">
        <div class="cmi-cf-card">
            <div class="cmi-cf-head">
                <div class="cmi-cf-head-left">
                    <i class="material-icons">gavel</i>
                    <div>
                        <h6>5. Marco Legal / Normativo</h6>
                        <small>Leyes colombianas que cubre esta capacitación.</small>
                    </div>
                </div>
                <button type="button" class="cmi-cf-add-btn" id="cmiAddLawBtn"><i class="material-icons" style="font-size:15px;">add</i> Norma</button>
            </div>
            <div id="cmiLawsList">
                @foreach($legalRows as $lw)
                    <div class="cmi-cf-rep-item" data-law-row style="display:grid;grid-template-columns:1fr 1fr auto;gap:8px;align-items:center;">
                        <input type="text" name="legal_law[]" class="browser-default cmi-cf-input" value="{{ $lw['law'] ?? '' }}" placeholder="Ej: Ley 675 de 2001">
                        <input type="text" name="legal_title[]" class="browser-default cmi-cf-input" value="{{ $lw['title'] ?? '' }}" placeholder="Ej: Régimen de Propiedad Horizontal">
                        <button type="button" class="cmi-cf-rm-btn" onclick="this.closest('[data-law-row]').remove()"><i class="material-icons" style="font-size:15px;">close</i></button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="cmi-cf-card">
            <div class="cmi-cf-head">
                <div class="cmi-cf-head-left">
                    <i class="material-icons">help_outline</i>
                    <div>
                        <h6>6. Preguntas Frecuentes (FAQ)</h6>
                        <small>Resuelve dudas de los interesados y mejora SEO.</small>
                    </div>
                </div>
                <button type="button" class="cmi-cf-add-btn" id="cmiAddFaqBtn"><i class="material-icons" style="font-size:15px;">add</i> Pregunta</button>
            </div>
            <div id="cmiFaqsList">
                @foreach($faqRows as $fq)
                    <div class="cmi-cf-rep-item" data-faq-row>
                        <div style="display:flex;gap:8px;margin-bottom:6px;">
                            <input type="text" name="faq_q[]" class="browser-default cmi-cf-input" value="{{ $fq['q'] ?? '' }}" placeholder="Pregunta frecuente...">
                            <button type="button" class="cmi-cf-rm-btn" onclick="this.closest('[data-faq-row]').remove()"><i class="material-icons" style="font-size:15px;">close</i></button>
                        </div>
                        <textarea name="faq_a[]" class="browser-default cmi-cf-textarea" rows="2" placeholder="Respuesta clara...">{{ $fq['a'] ?? '' }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="cmi-form-footer" style="background:#fff;padding:16px 20px;border-radius:12px;border:1px solid #e2e8f0;">
        <a href="{{ route('backoffice.cursos.index') }}" class="cmi-btn-cancel">
            <i class="material-icons">arrow_back</i> Cancelar
        </a>
        <button type="submit" class="cmi-btn-save">
            <i class="material-icons">save</i> {{ $isEdit ? 'Guardar Cambios del Curso' : 'Publicar Curso / Capacitación' }}
        </button>
    </div>
</form>

<script>
function cmiPrevCourseImg(inp) {
    if (!inp.files || !inp.files[0]) return;
    var f = inp.files[0];
    var lbl = document.getElementById('cmiCurImgLbl');
    if (lbl) lbl.textContent = 'Nueva: ' + f.name;
    if (/\.dng$/i.test(f.name)) return;
    var r = new FileReader();
    r.onload = function (e) {
        var img = document.getElementById('cmiCurImgPrev');
        if (img) img.src = e.target.result;
    };
    r.readAsDataURL(f);
}
document.addEventListener('DOMContentLoaded', function () {
    var instrSel = document.getElementById('cmiCurInstrSel');
    var instrName = document.getElementById('cmiCurInstrName');
    if (instrSel && instrName) {
        instrSel.addEventListener('change', function () {
            var opt = instrSel.options[instrSel.selectedIndex];
            if (opt && opt.getAttribute('data-name')) {
                instrName.value = opt.getAttribute('data-name');
            }
        });
    }

    var addMod = document.getElementById('cmiAddSyllabusBtn');
    var modList = document.getElementById('cmiSyllabusList');
    if (addMod && modList) {
        addMod.addEventListener('click', function () {
            var n = modList.querySelectorAll('[data-mod-row]').length + 1;
            var div = document.createElement('div');
            div.className = 'cmi-cf-rep-item';
            div.setAttribute('data-mod-row', '1');
            div.innerHTML = '<div style="display:grid;grid-template-columns:1fr 120px auto;gap:10px;align-items:end;margin-bottom:8px;">'
                + '<div class="cmi-cf-f"><label>Nombre del Módulo</label><input type="text" name="module_title[]" class="browser-default cmi-cf-input" placeholder="Ej: Módulo ' + n + ': ..."></div>'
                + '<div class="cmi-cf-f"><label>Horas</label><input type="number" min="1" name="module_hours[]" class="browser-default cmi-cf-input" value="4"></div>'
                + '<button type="button" class="cmi-cf-rm-btn" onclick="this.closest(\'[data-mod-row]\').remove()"><i class="material-icons" style="font-size:15px;">delete_outline</i> Quitar</button>'
                + '</div><div class="cmi-cf-f"><label>Temas / Contenidos del Módulo (uno por línea)</label>'
                + '<textarea name="module_topics[]" class="browser-default cmi-cf-textarea" rows="3" placeholder="Tema 1&#10;Tema 2"></textarea></div>';
            modList.appendChild(div);
        });
    }

    var addLaw = document.getElementById('cmiAddLawBtn');
    var lawsList = document.getElementById('cmiLawsList');
    if (addLaw && lawsList) {
        addLaw.addEventListener('click', function () {
            var div = document.createElement('div');
            div.className = 'cmi-cf-rep-item';
            div.setAttribute('data-law-row', '1');
            div.style.cssText = 'display:grid;grid-template-columns:1fr 1fr auto;gap:8px;align-items:center;';
            div.innerHTML = '<input type="text" name="legal_law[]" class="browser-default cmi-cf-input" placeholder="Ej: Ley 820 de 2003">'
                + '<input type="text" name="legal_title[]" class="browser-default cmi-cf-input" placeholder="Descripción corta">'
                + '<button type="button" class="cmi-cf-rm-btn" onclick="this.closest(\'[data-law-row]\').remove()"><i class="material-icons" style="font-size:15px;">close</i></button>';
            lawsList.appendChild(div);
        });
    }

    var addFaq = document.getElementById('cmiAddFaqBtn');
    var faqsList = document.getElementById('cmiFaqsList');
    if (addFaq && faqsList) {
        addFaq.addEventListener('click', function () {
            var div = document.createElement('div');
            div.className = 'cmi-cf-rep-item';
            div.setAttribute('data-faq-row', '1');
            div.innerHTML = '<div style="display:flex;gap:8px;margin-bottom:6px;">'
                + '<input type="text" name="faq_q[]" class="browser-default cmi-cf-input" placeholder="Pregunta frecuente...">'
                + '<button type="button" class="cmi-cf-rm-btn" onclick="this.closest(\'[data-faq-row]\').remove()"><i class="material-icons" style="font-size:15px;">close</i></button>'
                + '</div><textarea name="faq_a[]" class="browser-default cmi-cf-textarea" rows="2" placeholder="Respuesta clara..."></textarea>';
            faqsList.appendChild(div);
        });
    }
});
</script>
