<section id="our-services" class="cmi-band cmi-band-soft">
    <div class="cmi-fluid">
        <div class="cmi-sec-header cmi-sec-header-center">
            <span class="cmi-eyebrow-pill"><i class="fa fa-gavel"></i> Soluciones con Respaldo Legal en Colombia</span>
            <h2>Nuestros Servicios Inmobiliarios</h2>
            <p class="cmi-sec-sub">Acompañamiento profesional de principio a fin respaldado por normatividad vigente, avalúos R.A.A. / A.N.A. y asesoría jurídica especializada.</p>
        </div>

        @php
            $homeHighlights = [
                [
                    'slug' => 'venta-y-compra-de-inmuebles',
                    'title' => 'Venta y Compra de Inmuebles',
                    'badge' => 'Código Civil & SARLAFT',
                    'img' => 'venta-y-compra-de-inmuebles.png',
                    'desc' => 'Estrategia comercial, valuación objetiva, promesa blindada, estudio de títulos y acompañamiento notarial y registral.',
                    'cta' => 'Cotizar Venta',
                    'wa' => 'Hola Consulta Mis Inmuebles, necesito asesoría para vender o comprar un inmueble.',
                ],
                [
                    'slug' => 'administracion-inmobiliaria',
                    'title' => 'Administración de Arriendos',
                    'badge' => 'Ley 820 de 2003',
                    'img' => 'administracion-inmobiliaria.png',
                    'desc' => 'Estudio de inquilinos con aseguradora aliada, contratos blindados, inventario en video HD y renta puntual garantizada.',
                    'cta' => 'Administrar Inmueble',
                    'wa' => 'Hola Consulta Mis Inmuebles, necesito administrar mi inmueble en arriendo.',
                ],
                [
                    'slug' => 'avaluos-certificados',
                    'title' => 'Avalúos Certificados R.A.A.',
                    'badge' => 'Ley 1673/2013 · 13 Categorías',
                    'img' => 'avaluos-certificados.png',
                    'desc' => 'Peritajes valuatorios inscritos en el R.A.A. / A.N.A. bajo Decreto 556/2014, IGAC 620 y NIIF con validez judicial y bancaria.',
                    'cta' => 'Solicitar Avalúo',
                    'wa' => 'Hola Consulta Mis Inmuebles, necesito cotizar un avalúo certificado R.A.A.',
                ],
                [
                    'slug' => 'derecho-inmobiliario',
                    'title' => 'Derecho Inmobiliario',
                    'badge' => 'Seguridad Jurídica',
                    'img' => 'derecho-inmobiliario.png',
                    'desc' => 'Estudios de títulos, saneamiento de falsa tradición (Ley 1561), minutas notariales, propiedad horizontal (Ley 675) y litigio.',
                    'cta' => 'Consulta Jurídica',
                    'wa' => 'Hola Consulta Mis Inmuebles, necesito asesoría en derecho inmobiliario.',
                ],
            ];
        @endphp

        <div class="cmi-services-grid">
            @foreach($homeHighlights as $hs)
                @php
                    $hsRel = 'images/services/image/' . $hs['img'];
                    $hsUrl = asset($hsRel) . (@is_file(public_path($hsRel)) ? ('?v=' . @filemtime(public_path($hsRel))) : '');
                    $hsIsAppraisal = \App\Support\AppraisalContact::isAppraisalService($hs['slug'] . ' ' . $hs['title']);
                    $hsWaPhone = $hsIsAppraisal ? \App\Support\AppraisalContact::WHATSAPP_E164 : '573203052255';
                    $hsWaMsg = $hsIsAppraisal ? 'Hola Avaluador Fernando Pérez, necesito cotizar un avalúo certificado R.A.A.' : $hs['wa'];
                @endphp
                <div class="cmi-service-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
                    <a href="{{ url('detalle-de-servicio/' . $hs['slug']) }}" style="display:block;position:relative;aspect-ratio:16/9;overflow:hidden;background:#0f172a;">
                        <img src="{{ $hsUrl }}" alt="{{ $hs['title'] }}" loading="lazy"
                            style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s ease;"
                            onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                        <span style="position:absolute;top:10px;left:10px;background:rgba(15,23,42,.88);color:#fde047;padding:4px 10px;border-radius:999px;font-size:10.5px;font-weight:800;border:1px solid rgba(253,224,71,.35);">
                            <i class="fa fa-balance-scale"></i> {{ $hs['badge'] }}
                        </span>
                    </a>
                    <div style="padding:18px 18px 20px;display:flex;flex-direction:column;flex:1;">
                        <h3 style="margin-top:0;"><a href="{{ url('detalle-de-servicio/' . $hs['slug']) }}" style="color:#0f172a;text-decoration:none;">{{ $hs['title'] }}</a></h3>
                        <p style="flex:1;">{{ $hs['desc'] }}</p>
                        @if($hsIsAppraisal)
                            <div style="margin:0 0 10px;padding:7px 9px;border-radius:8px;background:#faf5ff;border:1px solid #d8b4fe;font-size:11.2px;color:#4c1d95;line-height:1.45;">
                                <a href="https://www.avaluadorfernandoperez.com" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;font-weight:800;">www.avaluadorfernandoperez.com</a><br>
                                <a href="mailto:avaluadorfernandoperez@gmail.com" style="color:#581c87;font-weight:700;">avaluadorfernandoperez@gmail.com</a>
                            </div>
                        @endif
                        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;">
                            <a href="{{ url('detalle-de-servicio/' . $hs['slug']) }}" class="cmi-service-wa" style="background:#f0fdf4;color:#14532d !important;border:1px solid #bbf7d0;flex:1;justify-content:center;">
                                <i class="fa fa-gavel"></i> Ver Marco Legal
                            </a>
                            <a href="https://wa.me/{{ $hsWaPhone }}?text={{ rawurlencode($hsWaMsg) }}"
                                target="_blank" rel="noopener noreferrer" class="cmi-service-wa" style="flex:1;justify-content:center;">
                                <i class="fa fa-whatsapp"></i> {{ $hs['cta'] }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;margin-top:26px;">
            <a href="{{ route('frontoffice.catalogo.servicios') }}#page/1" target="_blank" rel="noopener" class="cmi-sec-link cmi-sec-link-dark"
                style="background:linear-gradient(135deg,#10192b,#1b5e20);color:#ffffff !important;border-color:#1b5e20;">
                <i class="fa fa-book"></i> Ver Catálogo 3D de Servicios (Flipbook)
            </a>
            <a href="{{ route('frontoffice.servicios.index') }}" class="cmi-sec-link">
                Explorar los 12+ servicios con marco legal <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
