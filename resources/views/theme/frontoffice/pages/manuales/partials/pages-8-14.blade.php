@php
    $agencyName = optional($cmi)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyLogo = !empty(optional($cmi)->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');
@endphp

{{-- ==================== PÁGINA 8: SECCIÓN 5 — TEXTOS Y NOTAS PRIVADAS ==================== --}}
<div class="fb-page" data-page-title="Sección 5: Textos y Notas">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-sec-tag">SECCIÓN 5 DE 8</span>
            <span class="fb-p-brand">Contenido Comercial</span>
        </div>

        <h2 class="fb-p-title">Descripción, Inventario y Notas Privadas</h2>
        <p class="fb-p-intro">Cuatro campos clave para persuadir al cliente en la web y proteger la información confidencial del negocio.</p>

        <div class="fb-cards-4">
            <div class="fb-info-box">
                <div class="fb-info-head"><i class="fa fa-align-left"></i> <strong>Descripción Manual (Pública)</strong></div>
                <p>Redacta en párrafos cortos: <b>1)</b> Gancho principal, <b>2)</b> Distribución de espacios, <b>3)</b> Acabados y luz natural, <b>4)</b> Ventajas del sector y transporte.</p>
            </div>
            <div class="fb-info-box">
                <div class="fb-info-head"><i class="fa fa-list-alt"></i> <strong>Inventario Manual</strong></div>
                <p>Detalla dotación incluida (aires acondicionados, closets, cortinas, cocina integral, calentador o mobiliario si es amoblado).</p>
            </div>
            <div class="fb-info-box">
                <div class="fb-info-head"><i class="fa fa-id-card-o"></i> <strong>Requisitos (Arriendo / Venta)</strong></div>
                <p>Especifica documentos requeridos: estudio con aseguradora, codeudor, carta laboral, ingresos mínimos o condiciones de promesa.</p>
            </div>
            <div class="fb-info-box fb-info-danger">
                <div class="fb-info-head"><i class="fa fa-user-secret"></i> <strong>Notas Privadas — Absoluta Reserva</strong></div>
                <p><strong>Nunca se muestra al público.</strong> Úsalo para ubicación de llaves, horarios de visita, precio mínimo negociable, acuerdos de comisión o teléfono directo del propietario.</p>
            </div>
        </div>

        <div class="fb-callout fb-callout-green">
            <div class="fb-callout-title"><i class="fa fa-pencil"></i> Consejo de redacción</div>
            <p>Evita escribir todo en MAYÚSCULAS sostenidas o con abreviaturas confusas. Un texto claro y ordenado genera más clics en el botón de WhatsApp.</p>
        </div>

        <div class="fb-p-foot"><span>Sección 5 · Textos y Notas Privadas</span><span class="fb-p-num">08</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 9: SECCIÓN 6A — ATRIBUTOS DEL INMUEBLE ==================== --}}
<div class="fb-page" data-page-title="Sección 6A: Atributos">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-sec-tag">SECCIÓN 6 DE 8</span>
            <span class="fb-p-brand">Características Detalladas</span>
        </div>

        <h2 class="fb-p-title">Atributos Internos, Externos y del Sector</h2>
        <p class="fb-p-intro">Marca las características que hacen único al inmueble. Cada tarjeta se adapta automáticamente al texto y se gestiona sin recargar.</p>

        <div class="fb-tri-cols">
            <div class="fb-tri-card">
                <span class="fb-tri-icon"><i class="fa fa-home"></i></span>
                <strong>Internos</strong>
                <p>Cocina integral, aire acondicionado, clósets, baño auxiliar, zona de ropas, balcón, citófono, gas natural.</p>
            </div>
            <div class="fb-tri-card">
                <span class="fb-tri-icon"><i class="fa fa-tree"></i></span>
                <strong>Externos</strong>
                <p>Piscina, portería 24h, ascensor, gimnasio, salón social, parqueadero visitantes, zona BBQ, circuito cerrado.</p>
            </div>
            <div class="fb-tri-card">
                <span class="fb-tri-icon"><i class="fa fa-road"></i></span>
                <strong>Del Sector</strong>
                <p>Sobre vía principal, transporte cercano, zona residencial o comercial, parques, colegios, supermercados.</p>
            </div>
        </div>

        <div class="fb-ui-mock">
            <div class="fb-mock-bar small">
                <span><i class="fa fa-sliders"></i> Atributos Internos · <b>6 seleccionados</b></span>
                <span class="fb-mock-pill">+ Nuevo</span>
            </div>
            <div class="fb-attr-demo">
                <span class="checked"><i class="fa fa-check-square"></i> Cocina Integral <em>✎ ⇄ ⊘ 🗑</em></span>
                <span class="checked"><i class="fa fa-check-square"></i> Gas Domiciliario <em>✎ ⇄ ⊘ 🗑</em></span>
                <span><i class="fa fa-square-o"></i> Balcón / Terraza <em>✎ ⇄ ⊘ 🗑</em></span>
                <span class="checked"><i class="fa fa-check-square"></i> Iluminación Natural <em>✎ ⇄ ⊘ 🗑</em></span>
            </div>
        </div>

        <div class="fb-bullet-list">
            <div class="fb-bullet-item">
                <i class="fa fa-search"></i>
                <div><strong>Buscador en vivo:</strong> escribe una palabra (ej. <em>piscina</em> o <em>gas</em>) para filtrar al instante antes de marcar.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-exchange"></i>
                <div><strong>Acciones rápidas en cada ítem:</strong> puedes <b>Editar</b> el nombre, <b>Mover (⇄)</b> a otra categoría (Interno/Externo/Sector), <b>Desactivar</b> o <b>Restaurar</b> desde <em>Inactivos / Papelera</em> sin salir del formulario.</div>
            </div>
        </div>

        <div class="fb-p-foot"><span>Sección 6A · Atributos del Inmueble</span><span class="fb-p-num">09</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 10: SECCIÓN 6B — ENTIDADES CERCANAS ==================== --}}
<div class="fb-page" data-page-title="Sección 6B: Entidades Cercanas">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-sec-tag">SECCIÓN 6 DE 8</span>
            <span class="fb-p-brand">Entorno y Puntos de Interés</span>
        </div>

        <h2 class="fb-p-title">Entidades Cercanas Inteligentes</h2>
        <p class="fb-p-intro">Destaca colegios, clínicas, universidades, centros comerciales y parques cerca del inmueble con distancia calculada automáticamente.</p>

        <div class="fb-ui-mock">
            <div class="fb-mock-bar small">
                <span><i class="fa fa-map-signs"></i> Entidades Cercanas · Ordenadas por cercanía</span>
                <span class="fb-mock-pill">+ Nueva Entidad</span>
            </div>
            <div class="fb-entity-demo">
                <div class="fb-entity-row">
                    <div><strong>Centro Comercial La Estación</strong><small>Centro Comercial · Ibagué, Tolima</small></div>
                    <span class="fb-dist-pill">0.6 km</span>
                </div>
                <div class="fb-entity-row">
                    <div><strong>Clínica Tolima / Hospital</strong><small>Salud · Ibagué, Tolima</small></div>
                    <span class="fb-dist-pill">1.1 km</span>
                </div>
                <div class="fb-entity-row">
                    <div><strong>Universidad de Ibagué</strong><small>Educación · Ibagué, Tolima</small></div>
                    <span class="fb-dist-pill">1.4 km</span>
                </div>
            </div>
        </div>

        <div class="fb-bullet-list">
            <div class="fb-bullet-item">
                <i class="fa fa-location-arrow"></i>
                <div><strong>Cálculo por Latitud/Longitud:</strong> cuando diligencias las coordenadas en la Sección 2, el sistema ordena las entidades cercanas mostrando los kilómetros de distancia.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-filter"></i>
                <div><strong>Consulta por Ciudad:</strong> si aún no tienes coordenadas, el módulo filtra automáticamente todas las entidades del <strong>Departamento y Ciudad</strong> seleccionados.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-plus-circle"></i>
                <div><strong>¿Falta un punto de referencia clave?</strong> Pulsa <b>+ Nueva Entidad</b> para registrarla con su tipo, dirección y coordenadas y vincularla de inmediato.</div>
            </div>
        </div>

        <div class="fb-callout fb-callout-green">
            <div class="fb-callout-title"><i class="fa fa-star"></i> Regla práctica</div>
            <p>Selecciona entre <strong>4 y 8 entidades relevantes</strong> (comercio, salud, educación y transporte). En la ficha pública cada tarjeta incluirá enlace directo a Google Maps.</p>
        </div>

        <div class="fb-p-foot"><span>Sección 6B · Entidades Cercanas</span><span class="fb-p-num">10</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 11: SECCIÓN 7 — FOTOS Y MULTIMEDIA ==================== --}}
<div class="fb-page" data-page-title="Sección 7: Fotos y Multimedia">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-sec-tag">SECCIÓN 7 DE 8</span>
            <span class="fb-p-brand">Galería y Archivos</span>
        </div>

        <h2 class="fb-p-title">Fotos, Planos, Documentos y Videos</h2>
        <p class="fb-p-intro">Las imágenes son el 80% de la decisión del primer clic. Sube material nítido, ordenado y bien iluminado.</p>

        <div class="fb-media-grid">
            <div class="fb-media-box primary">
                <i class="fa fa-camera"></i>
                <strong>Foto Principal *</strong>
                <span>Es la portada en inicio, arriendos, ventas y WhatsApp. Usa siempre foto <b>horizontal</b> y luminosa.</span>
            </div>
            <div class="fb-media-box">
                <i class="fa fa-picture-o"></i>
                <strong>Galería Múltiple</strong>
                <span>Sube de 8 a 15 fotos en recorrido lógico: fachada, sala, cocina, alcobas, baños y zonas comunes.</span>
            </div>
            <div class="fb-media-box">
                <i class="fa fa-map-o"></i>
                <strong>Planos y PDFs</strong>
                <span>Adjunta planos arquitectónicos o documentos comerciales (brochure, ficha técnica).</span>
            </div>
            <div class="fb-media-box">
                <i class="fa fa-youtube-play"></i>
                <strong>Video y Audio</strong>
                <span>Pega enlaces de <b>YouTube / Facebook</b> o sube un recorrido en video y audio descriptivo.</span>
            </div>
        </div>

        <div class="fb-callout fb-callout-green">
            <div class="fb-callout-title"><i class="fa fa-sun-o"></i> Estándar fotográfico de Consulta Mis Inmuebles</div>
            <ul class="fb-mini-checks">
                <li>Abre cortinas y enciende luces antes de tomar las fotografías.</li>
                <li>Toma las fotos en <strong>formato horizontal</strong> desde las esquinas para mostrar amplitud.</li>
                <li>Evita capturas de pantalla borrosas o imágenes con marcas de agua de otros portales.</li>
                <li>Al editar un inmueble, puedes eliminar archivos antiguos o sumar nuevas fotos sin perder las existentes.</li>
            </ul>
        </div>

        <div class="fb-p-foot"><span>Sección 7 · Fotos y Multimedia</span><span class="fb-p-num">11</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 12: SECCIÓN 8 — PERSONAS ASOCIADAS ==================== --}}
<div class="fb-page" data-page-title="Sección 8: Personas Asociadas">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-sec-tag">SECCIÓN 8 DE 8</span>
            <span class="fb-p-brand">Responsables y Vínculos</span>
        </div>

        <h2 class="fb-p-title">Personas Asociadas al Inmueble</h2>
        <p class="fb-p-intro">Vincula uno o varios responsables en cada rol con búsqueda visual por <strong>foto, documento y nombre completo</strong>.</p>

        <div class="fb-ui-mock">
            <div class="fb-mock-bar small">
                <span><i class="fa fa-users"></i> Selección Múltiple de Personas</span>
                <span class="fb-mock-pill">+ Nuevo Usuario</span>
            </div>
            <div class="fb-person-demo">
                <div class="fb-person-chip">
                    <span class="fb-avatar-dot"><i class="fa fa-user"></i></span>
                    <div><strong>Agente Inmobiliario *</strong><small>CC 1.110.XXX.XXX · Responsable en la ficha pública</small></div>
                    <span class="fb-role-tag req">Obligatorio</span>
                </div>
                <div class="fb-person-chip">
                    <span class="fb-avatar-dot owner"><i class="fa fa-key"></i></span>
                    <div><strong>Propietario(s)</strong><small>Puedes vincular varios copropietarios del inmueble</small></div>
                    <span class="fb-role-tag">Múltiple</span>
                </div>
                <div class="fb-person-chip">
                    <span class="fb-avatar-dot ref"><i class="fa fa-handshake-o"></i></span>
                    <div><strong>Referente(s) / Arrendatario(s) / Deudor(es)</strong><small>Trazabilidad interna completa de negocio y contratos</small></div>
                    <span class="fb-role-tag">Opcional</span>
                </div>
            </div>
        </div>

        <div class="fb-bullet-list">
            <div class="fb-bullet-item">
                <i class="fa fa-id-badge"></i>
                <div><strong>Búsqueda exacta:</strong> digita el nombre o número de cédula dentro de cada campo; el desplegable muestra la foto de perfil, el documento y el nombre completo para evitar homónimos.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-user-plus"></i>
                <div><strong>Creación rápida sin salir:</strong> si el propietario o referente aún no existe en el sistema, pulsa <b>+ Nuevo</b> junto al campo para registrarlo y asociarlo al instante.</div>
            </div>
            <div class="fb-bullet-item">
                <i class="fa fa-whatsapp"></i>
                <div><strong>Contacto unificado:</strong> el primer agente seleccionado aparece en el detalle público del inmueble y el botón de WhatsApp dirige siempre a la línea oficial <strong>+57 320 305 2255</strong> con el código exacto del inmueble.</div>
            </div>
        </div>

        <div class="fb-p-foot"><span>Sección 8 · Personas Asociadas</span><span class="fb-p-num">12</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 13: CHECKLIST FINAL Y ERRORES FRECUENTES ==================== --}}
<div class="fb-page" data-page-title="Checklist y Errores Frecuentes">
    <div class="fb-page-inner">
        <div class="fb-p-head">
            <span class="fb-p-kicker">CONTROL DE CALIDAD</span>
            <span class="fb-p-brand">Antes de Guardar</span>
        </div>

        <h2 class="fb-p-title">Checklist Final y Errores Frecuentes</h2>
        <p class="fb-p-intro">Revisa estos 6 puntos en 30 segundos antes de hacer clic en <strong>Guardar Inmueble</strong>.</p>

        <div class="fb-checklist-box">
            <div class="fb-chk-item"><i class="fa fa-check-square-o"></i> Estado correcto (<strong>Arriendo</strong> o <strong>Venta</strong>) y precio en el campo correspondiente.</div>
            <div class="fb-chk-item"><i class="fa fa-check-square-o"></i> Departamento, ciudad, barrio y coordenadas (Lat/Lng) verificadas.</div>
            <div class="fb-chk-item"><i class="fa fa-check-square-o"></i> Áreas, alcobas, baños, garajes y opciones comerciales (mascotas, avalúo, depósito).</div>
            <div class="fb-chk-item"><i class="fa fa-check-square-o"></i> Foto principal horizontal nítida + mínimo 6 fotos en la galería.</div>
            <div class="fb-chk-item"><i class="fa fa-check-square-o"></i> Agente responsable asignado y notas confidenciales únicamente en <em>Notas Privadas</em>.</div>
            <div class="fb-chk-item"><i class="fa fa-check-square-o"></i> Interruptor <strong>Activo = Sí</strong> para que aparezca de inmediato en el sitio web.</div>
        </div>

        <h3 class="fb-sub-h3"><i class="fa fa-wrench"></i> Solución rápida a errores comunes</h3>
        <table class="fb-err-table">
            <thead>
                <tr>
                    <th>Situación</th>
                    <th>Solución inmediata</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><b>No aparece en la web</b></td>
                    <td>Revisa en Sección 4 que <b>Activo</b> esté en <b>Sí</b> y que no esté en papelera.</td>
                </tr>
                <tr>
                    <td><b>No sale en el Mapa</b></td>
                    <td>Verifica Latitud (ej. <code>4.43</code>) y Longitud negativa (ej. <code>-75.23</code>) en Sección 2.</td>
                </tr>
                <tr>
                    <td><b>Precio dice “Consultar”</b></td>
                    <td>Digita el valor sin puntos ni signos en Arriendo o Venta (Sección 3).</td>
                </tr>
                <tr>
                    <td><b>No deja guardar</b></td>
                    <td>Sube a la alerta roja superior: indica qué campo obligatorio (*) falta completar.</td>
                </tr>
            </tbody>
        </table>

        <div class="fb-p-foot"><span>Control de Calidad y Soporte</span><span class="fb-p-num">13</span></div>
    </div>
</div>

{{-- ==================== PÁGINA 14: CONTRAPORTADA RÍGIDA ==================== --}}
<div class="fb-page fb-cover-back" data-density="hard" data-page-title="Contraportada">
    <div class="fb-cover-inner fb-back-inner">
        <div class="fb-cover-logo-box centered">
            <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
        </div>

        <h2>¡Listo para publicar con excelencia!</h2>
        <p class="fb-back-desc">
            Cada inmueble bien documentado transmite confianza, agiliza la atención por WhatsApp y multiplica las oportunidades de cierre para todo el equipo de <strong>{{ $agencyName }}</strong>.
        </p>

        <div class="fb-back-actions">
            <a href="{{ url('/property/create') }}" class="fb-back-btn primary" data-no-flip>
                <i class="fa fa-plus-circle"></i> Ir a Ingresar Inmueble
            </a>
            <a href="{{ url('/administracion') }}" class="fb-back-btn outline" data-no-flip>
                <i class="fa fa-dashboard"></i> Volver al Panel Administrativo
            </a>
            <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola equipo de soporte de Consulta Mis Inmuebles, tengo una duda con el Manual de Ingreso de Inmuebles.') }}"
                target="_blank" rel="noopener noreferrer" class="fb-back-btn wa" data-no-flip>
                <i class="fa fa-whatsapp"></i> Soporte Interno · +57 320 305 2255
            </a>
        </div>

        <div class="fb-back-bottom">
            <button type="button" class="fb-back-replay" data-goto-page="1">
                <i class="fa fa-undo"></i> Volver a la portada
            </button>
            <div class="fb-back-meta">
                <span>{{ $agencyName }}</span>
                <span>consultamisinmuebles.com · ¡Tu nuevo comienzo empieza hoy!</span>
            </div>
        </div>
    </div>
</div>
