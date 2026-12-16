@php
    $agencyName = optional($cmi)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyLogo = !empty(optional($cmi)->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');
@endphp

{{-- ==================== PÁGINA 1: PORTADA RÍGIDA ==================== --}}
<div class="fb-page fb-cover-front" data-density="hard" data-page-title="Portada">
    <div class="fb-cover-inner">
        <div class="fb-cover-top">
            <div class="fb-cover-logo-box">
                <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                    onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
            </div>
            <span class="fb-cover-edition">EDICIÓN 2026</span>
        </div>

        <div class="fb-cover-hero">
            <span class="fb-cover-badge"><i class="fa fa-book"></i> MANUAL OPERATIVO OFICIAL</span>
            <h1>Guía Paso a Paso para Ingresar un Inmueble</h1>
            <p class="fb-cover-lead">
                Domina el formulario profesional de <strong>{{ $agencyName }}</strong> para publicar propiedades en arriendo y venta con calidad editorial, geolocalización precisa y alto impacto comercial.
            </p>
        </div>

        <div class="fb-cover-highlights">
            <div class="fb-cover-hl">
                <strong>8</strong>
                <span>Secciones guiadas</span>
            </div>
            <div class="fb-cover-hl">
                <strong>+Nuevo</strong>
                <span>Catálogos al instante</span>
            </div>
            <div class="fb-cover-hl">
                <strong>100%</strong>
                <span>Listo para publicar</span>
            </div>
        </div>

        <div class="fb-cover-footer">
            <div class="fb-cover-url">
                <i class="fa fa-globe"></i> consultamisinmuebles.com/property/create
            </div>
            <div class="fb-cover-cue">
                <span>Pasa la hoja para comenzar</span>
                <i class="fa fa-arrow-right"></i>
            </div>
        </div>
    </div>
</div>

{{-- ==================== PÁGINA 2: ÍNDICE INTERACTIVO + KIT PREVIO ==================== --}}
<div class="fb-page" data-page-title="Índice y Preparación">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-p-kicker">CONTENIDO DEL MANUAL</span>
            <span class="fb-p-brand">{{ $agencyName }}</span>
        </div>

        <h2 class="fb-p-title">Índice Interactivo</h2>
        <p class="fb-p-intro">Haz clic en cualquier capítulo para saltar directamente a esa página.</p>

        <div class="fb-toc-list">
            <button type="button" class="fb-toc-row" data-goto-page="3"><span>01. Acceso al módulo y anatomía del formulario</span><b>Pág. 3</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="4"><span>02. Sección 1: Información principal y clasificación</span><b>Pág. 4</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="5"><span>03. Sección 2: Ubicación, dirección y mapa</span><b>Pág. 5</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="6"><span>04. Sección 3: Precios, rebajados, áreas y espacios</span><b>Pág. 6</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="7"><span>05. Sección 4: Opciones comerciales y convivencia</span><b>Pág. 7</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="8"><span>06. Sección 5: Descripción, inventario y notas privadas</span><b>Pág. 8</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="9"><span>07. Sección 6A: Atributos internos, externos y sector</span><b>Pág. 9</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="10"><span>08. Sección 6B: Entidades cercanas inteligentes</span><b>Pág. 10</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="11"><span>09. Sección 7: Fotos, planos, documentos y multimedia</span><b>Pág. 11</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="12"><span>10. Sección 8: Personas asociadas (selección múltiple)</span><b>Pág. 12</b></button>
            <button type="button" class="fb-toc-row" data-goto-page="13"><span>11. Checklist final y errores frecuentes</span><b>Pág. 13</b></button>
        </div>

        <div class="fb-callout fb-callout-green">
            <div class="fb-callout-title"><i class="fa fa-suitcase"></i> Kit previo: ten esto a la mano antes de empezar</div>
            <ul class="fb-mini-checks">
                <li><strong>Fotos limpias:</strong> 8 a 15 imágenes horizontales en buena luz (sin marcas ajenas).</li>
                <li><strong>Datos técnicos:</strong> áreas (m²), habitaciones, baños, garajes, estrato y administración.</li>
                <li><strong>Ubicación:</strong> dirección exacta, barrio, conjunto y ubicación en Google Maps.</li>
                <li><strong>Datos legales:</strong> matrícula inmobiliaria y documento/contacto del propietario.</li>
            </ul>
        </div>

        <div class="fb-p-foot"><span>Manual Operativo de Inmuebles</span><span class="fb-p-num">02</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 3: ACCESO Y ANATOMÍA DEL FORMULARIO ==================== --}}
<div class="fb-page" data-page-title="Acceso y Anatomía">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-p-kicker">PRIMEROS PASOS</span>
            <span class="fb-p-brand">Acceso al Formulario</span>
        </div>

        <h2 class="fb-p-title">Cómo acceder y navegar sin perder tiempo</h2>
        <p class="fb-p-intro">El formulario está organizado en 8 bloques numerados con navegación rápida y creación de catálogos sin recargar la pantalla.</p>

        <div class="fb-steps-stack">
            <div class="fb-step-card">
                <span class="fb-step-dot">1</span>
                <div>
                    <strong>Inicia sesión en el panel administrativo</strong>
                    <p>Ingresa con tu cuenta de agente o administrador en <code>consultamisinmuebles.com/administracion</code>.</p>
                </div>
            </div>
            <div class="fb-step-card">
                <span class="fb-step-dot">2</span>
                <div>
                    <strong>Abre el módulo de Inmuebles</strong>
                    <p>En el menú izquierdo pulsa <strong>Inmobiliaria → Inmuebles</strong> y luego el botón verde <strong>Ingresar Inmueble</strong> (<code>/property/create</code>).</p>
                </div>
            </div>
            <div class="fb-step-card">
                <span class="fb-step-dot">3</span>
                <div>
                    <strong>Usa la barra de saltos rápidos</strong>
                    <p>En la parte superior verás accesos directos del <strong>1 al 8</strong> para moverte al instante entre bloques sin hacer scroll largo.</p>
                </div>
            </div>
        </div>

        <div class="fb-ui-mock">
            <div class="fb-mock-bar">
                <span><i class="fa fa-plus-circle"></i> Registrar Nuevo Inmueble</span>
                <span class="fb-mock-pill">Código: 00148</span>
            </div>
            <div class="fb-mock-pills-row">
                <span class="active">1. Básica</span>
                <span>2. Ubicación</span>
                <span>3. Precios</span>
                <span>4. Opciones</span>
                <span>5. Textos</span>
                <span>6. Atributos</span>
                <span>7. Fotos</span>
                <span>8. Personas</span>
            </div>
            <div class="fb-mock-note">
                <span class="fb-badge-req">* Obligatorio</span>
                <span class="fb-badge-add">+ Nuevo</span>
                <small>Pulsa <b>+ Nuevo</b> en cualquier listado para crear registros en ventana modal sin salir del formulario.</small>
            </div>
        </div>

        <div class="fb-callout fb-callout-amber">
            <div class="fb-callout-title"><i class="fa fa-lightbulb-o"></i> Ventaja clave del botón <strong>+ Nuevo</strong></div>
            <p>Si falta una categoría, barrio, conjunto, atributo o persona, <strong>no abras otra pestaña</strong>: usa el botón verde <b>+ Nuevo</b> junto al campo y quedará seleccionado de inmediato.</p>
        </div>

        <div class="fb-p-foot"><span>Acceso y Anatomía</span><span class="fb-p-num">03</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 4: SECCIÓN 1 — INFORMACIÓN PRINCIPAL ==================== --}}
<div class="fb-page" data-page-title="Sección 1: Información Principal">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-sec-tag">SECCIÓN 1 DE 8</span>
            <span class="fb-p-brand">Clasificación Base</span>
        </div>

        <h2 class="fb-p-title">Información Principal y Clasificación</h2>
        <p class="fb-p-intro">Define la identidad del inmueble en el portal público, en los filtros de búsqueda y en los mensajes de WhatsApp.</p>

        <div class="fb-ui-mock">
            <div class="fb-mock-grid-2">
                <div class="fb-mock-field">
                    <label>Código del Inmueble <em>*</em></label>
                    <div class="fb-mock-input readonly">00148 (Automático)</div>
                </div>
                <div class="fb-mock-field">
                    <label>Matrícula Inmobiliaria</label>
                    <div class="fb-mock-input">350-123456</div>
                </div>
                <div class="fb-mock-field">
                    <label>Estado de Gestión <em>*</em> <b class="mini-add">+ Nuevo</b></label>
                    <div class="fb-mock-input">Arriendo / Vendo</div>
                </div>
                <div class="fb-mock-field">
                    <label>Categoría / Tipo <em>*</em> <b class="mini-add">+ Nuevo</b></label>
                    <div class="fb-mock-input">Apartamento / Casa</div>
                </div>
                <div class="fb-mock-field">
                    <label>Condición / Zona <em>*</em></label>
                    <div class="fb-mock-input">Usado · Urbana</div>
                </div>
                <div class="fb-mock-field">
                    <label>Estrato <em>*</em></label>
                    <div class="fb-mock-input">Estrato 3 / 4 / 5...</div>
                </div>
            </div>
        </div>

        <div class="fb-bullet-list">
            <div class="fb-bullet-item">
                <i class="fa fa-check-circle"></i>
                <div><strong>Código automático:</strong> el sistema asigna un consecutivo único (ej. <code>00148</code>) usado para organizar fotos y referencias en WhatsApp.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-check-circle"></i>
                <div><strong>Estado de Gestión:</strong> define en qué sección del portal aparecerá el inmueble (<strong>Arriendo</strong> o <strong>Venta</strong>).</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-check-circle"></i>
                <div><strong>Título Automático vs. Personalizado:</strong> en <em>Automático</em> se construye con Estado + Categoría + Barrio + Ciudad; activa <em>Personalizado</em> cuando quieras un titular comercial más llamativo.</div>
            </div>
        </div>

        <div class="fb-callout fb-callout-green">
            <div class="fb-callout-title"><i class="fa fa-magic"></i> Ejemplo de buen Título Personalizado</div>
            <p><em>“Apartamento moderno con balcón y vista panorámica en Arboleda Campestre, Ibagué”</em> — claro, específico y fácil de posicionar en Google.</p>
        </div>

        <div class="fb-p-foot"><span>Sección 1 · Información Principal</span><span class="fb-p-num">04</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 5: SECCIÓN 2 — UBICACIÓN Y MAPA ==================== --}}
<div class="fb-page" data-page-title="Sección 2: Ubicación y Mapa">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-sec-tag">SECCIÓN 2 DE 8</span>
            <span class="fb-p-brand">Geolocalización</span>
        </div>

        <h2 class="fb-p-title">Ubicación, Dirección y Mapa</h2>
        <p class="fb-p-intro">Una ubicación completa mejora la tarjeta pública del inmueble y lo posiciona con pin exacto en el Mapa Interactivo del inicio.</p>

        <div class="fb-flow-chain">
            <span>País *</span><i class="fa fa-chevron-right"></i>
            <span>Depto *</span><i class="fa fa-chevron-right"></i>
            <span>Ciudad *</span><i class="fa fa-chevron-right"></i>
            <span>Barrio +Nuevo</span><i class="fa fa-chevron-right"></i>
            <span>Conjunto +Nuevo</span>
        </div>

        <div class="fb-ui-mock">
            <div class="fb-mock-grid-2">
                <div class="fb-mock-field">
                    <label>Dirección Estructurada</label>
                    <div class="fb-mock-input">Calle 60 # 12 - 45 · Apto 402</div>
                </div>
                <div class="fb-mock-field">
                    <label>Privacidad Administrativa</label>
                    <div class="fb-mock-input green-soft"><i class="fa fa-lock"></i> Dirección exacta oculta al público</div>
                </div>
                <div class="fb-mock-field">
                    <label>Latitud / Longitud</label>
                    <div class="fb-mock-input">4.438889 / -75.232222</div>
                </div>
                <div class="fb-mock-field">
                    <label>Google Maps (&lt;iframe&gt;)</label>
                    <div class="fb-mock-input">Enlace + Mapa embebido</div>
                </div>
            </div>
        </div>

        <div class="fb-bullet-list">
            <div class="fb-bullet-item">
                <i class="fa fa-map-marker"></i>
                <div><strong>Barrio y Conjunto al instante:</strong> si no aparece en el desplegable, haz clic en <b>+ Nuevo</b> para crearlo dentro de la ciudad seleccionada.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-crosshairs"></i>
                <div><strong>Cómo copiar Latitud y Longitud:</strong> abre Google Maps, haz clic derecho sobre la cuadra del inmueble y pulsa las coordenadas (ej. <code>4.4389, -75.2322</code>). El primer número es <strong>Latitud</strong> y el segundo (negativo en Colombia) es <strong>Longitud</strong>.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-compass"></i>
                <div><strong>Beneficio doble:</strong> las coordenadas activan el pin verde/dorado en el Mapa del Inicio y calculan automáticamente las <strong>Entidades Cercanas</strong> en la Sección 6.</div>
            </div>
        </div>

        <div class="fb-p-foot"><span>Sección 2 · Ubicación y Mapa</span><span class="fb-p-num">05</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 6: SECCIÓN 3 — PRECIOS, ÁREAS Y ESPACIOS ==================== --}}
<div class="fb-page" data-page-title="Sección 3: Precios y Áreas">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-sec-tag">SECCIÓN 3 DE 8</span>
            <span class="fb-p-brand">Valores y Ficha Técnica</span>
        </div>

        <h2 class="fb-p-title">Precios, Distribución y Áreas</h2>
        <p class="fb-p-intro">Los datos ingresados aquí alimentan directamente la etiqueta de precio y los 4 íconos visibles en las tarjetas del catálogo.</p>

        <div class="fb-ui-mock">
            <div class="fb-mock-grid-2">
                <div class="fb-mock-field">
                    <label>Precio de Arriendo / Venta</label>
                    <div class="fb-mock-input">Solo números sin puntos (ej: 1200000)</div>
                </div>
                <div class="fb-mock-field">
                    <label>Precio Anterior (Opcional)</label>
                    <div class="fb-mock-input amber-soft">Activa etiqueta dorada REBAJADO</div>
                </div>
                <div class="fb-mock-field">
                    <label>Administración / Permuta</label>
                    <div class="fb-mock-input">Ej: 180000 (si aplica)</div>
                </div>
                <div class="fb-mock-field">
                    <label>Áreas y Unidad</label>
                    <div class="fb-mock-input">Total · Construida · Privada (m² / ha)</div>
                </div>
            </div>
            <div class="fb-mock-specs-preview">
                <span><i class="fa fa-expand"></i> 62m²</span>
                <span><i class="fa fa-bed"></i> 3 Hab.</span>
                <span><i class="fa fa-tint"></i> 2 Baños</span>
                <span><i class="fa fa-car"></i> 1 Garaje</span>
            </div>
        </div>

        <div class="fb-bullet-list">
            <div class="fb-bullet-item">
                <i class="fa fa-dollar"></i>
                <div><strong>Digita el precio en el campo correcto:</strong> si el inmueble es para <em>Arriendo</em>, llena <strong>Precio de Arriendo</strong> (y deja Venta en 0); si es <em>Venta</em>, llena <strong>Precio de Venta</strong>.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-tag"></i>
                <div><strong>Promociones (Rebajado):</strong> si bajas el precio, escribe el valor anterior en <em>Precio Anterior</em>; el portal mostrará automáticamente el precio tachado y el listón <strong>REBAJADO</strong>.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-arrows-alt"></i>
                <div><strong>Ficha de 4 columnas:</strong> completa <strong>Área Total</strong>, <strong>Construida</strong>, <strong>Habitaciones</strong>, <strong>Baños</strong>, <strong>Garajes</strong>, <strong>Pisos</strong> y <strong>Antigüedad</strong> para que el detalle público luzca completo y equilibrado.</div>
            </div>
        </div>

        <div class="fb-p-foot"><span>Sección 3 · Precios y Áreas</span><span class="fb-p-num">06</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 7: SECCIÓN 4 — OPCIONES COMERCIALES Y CONVIVENCIA ==================== --}}
<div class="fb-page" data-page-title="Sección 4: Opciones Comerciales">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-sec-tag">SECCIÓN 4 DE 8</span>
            <span class="fb-p-brand">Condiciones y Visibilidad</span>
        </div>

        <h2 class="fb-p-title">Opciones Comerciales y Convivencia</h2>
        <p class="fb-p-intro">Controla si el inmueble aparece publicado en la web y activa distintivos clave que responden dudas frecuentes del cliente.</p>

        <div class="fb-toggles-grid">
            <div class="fb-toggle-chip on"><i class="fa fa-eye"></i> <strong>Activo (Publicado)</strong><span>Sí = visible en el sitio web</span></div>
            <div class="fb-toggle-chip on"><i class="fa fa-star"></i> <strong>Destacado</strong><span>Aparece en bloques prioritarios</span></div>
            <div class="fb-toggle-chip"><i class="fa fa-couch fa-home"></i> <strong>Amoblado</strong><span>Incluye mobiliario</span></div>
            <div class="fb-toggle-chip"><i class="fa fa-shield"></i> <strong>Requiere Depósito</strong><span>Condición de arriendo</span></div>
            <div class="fb-toggle-chip"><i class="fa fa-paw"></i> <strong>Acepta Mascotas</strong><span>Muy buscado por familias</span></div>
            <div class="fb-toggle-chip"><i class="fa fa-file-text-o"></i> <strong>Manual de Convivencia</strong><span>Propiedad horizontal</span></div>
            <div class="fb-toggle-chip on"><i class="fa fa-certificate"></i> <strong>¿Tiene Avalúo Vigente?</strong><span>Respaldo de valor real</span></div>
            <div class="fb-toggle-chip"><i class="fa fa-bolt"></i> <strong>Servicios / Admin.</strong><span>Incluidos o independientes</span></div>
        </div>

        <div class="fb-callout fb-callout-green">
            <div class="fb-callout-title"><i class="fa fa-check-square-o"></i> Recomendación para publicar</div>
            <p>Deja <strong>Activo = Sí</strong> únicamente cuando el inmueble ya tenga fotos, precio y ubicación listos. Si estás tomando datos en borrador, guárdalo como <strong>Activo = No</strong> y actívalo al finalizar.</p>
        </div>

        <div class="fb-callout fb-callout-amber">
            <div class="fb-callout-title"><i class="fa fa-certificate"></i> Valor agregado: Avalúo Vigente</div>
            <p>Marcar <strong>¿Tiene Avalúo Vigente? = Sí</strong> muestra un sello de confianza en el detalle del inmueble que acelera cierres de venta y trámites de crédito hipotecario.</p>
        </div>

        <div class="fb-p-foot"><span>Sección 4 · Opciones Comerciales</span><span class="fb-p-num">07</span></div>
    </div>
</div>
