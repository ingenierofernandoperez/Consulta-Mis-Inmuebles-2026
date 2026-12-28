<?php

namespace App\Services;

use App\Models\LegalDocumentTemplate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LegalDocumentCatalogSeeder
{
    /**
     * Inserta/sincroniza de manera idempotente todos los títulos del Índice General Jurídico del PDF
     * (sin sobrescribir modelos ya parametrizados por el usuario) y habilita 4 plantillas base dinámicas
     * listas para Venta, Arriendo, Corretaje y Avalúos R.A.A.
     */
    public static function syncFullIndex(bool $force = false): array
    {
        LegalDocumentTemplate::ensureSchemaReady();

        $existingCount = LegalDocumentTemplate::withTrashed()->count();
        if (!$force && $existingCount >= 400) {
            self::attachDefaultContractingTemplates();
            return ['created' => 0, 'total' => LegalDocumentTemplate::withTrashed()->count(), 'skipped' => true];
        }

        $entries = require database_path('data/legal_index_catalog.php');
        $starterBodies = self::starterDynamicBodies();

        $existingCodes = LegalDocumentTemplate::withTrashed()->pluck('code')->filter()->flip()->all();
        $existingSlugs = LegalDocumentTemplate::withTrashed()->pluck('slug')->filter()->flip()->all();

        $now = now();
        $batch = [];
        $created = 0;

        foreach ($entries as $idx => $row) {
            [$partNum, $partName, $titleSection, $subSection, $itemNum, $title, $page, $areaTag, $contractCat, $isCore] = $row;
            $code = 'JUR-' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT);

            if (isset($existingCodes[$code])) {
                continue;
            }

            $baseSlug = Str::limit(Str::slug($title, '-'), 180, '');
            if ($baseSlug === '') {
                $baseSlug = 'modelo-' . ($idx + 1);
            }
            $slug = $baseSlug;
            $suffix = 2;
            while (isset($existingSlugs[$slug])) {
                $slug = Str::limit($baseSlug, 170, '') . '-' . $suffix;
                $suffix++;
            }
            $existingSlugs[$slug] = true;

            $starter = $starterBodies[$code] ?? null;
            $bodyHtml = $starter['body_html'] ?? null;
            $varsJson = $bodyHtml
                ? json_encode(LegalTemplateEngine::extractVariables($bodyHtml), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : null;

            $batch[] = [
                'code' => $code,
                'title' => $title,
                'slug' => $slug,
                'part_number' => $partNum,
                'part_name' => $partName,
                'title_section' => $titleSection,
                'sub_section' => $subSection,
                'item_number' => $itemNum,
                'source_page' => $page,
                'area_tag' => $areaTag,
                'contracting_category' => $contractCat,
                'is_real_estate_core' => $isCore ? 1 : 0,
                'status' => $starter ? 'publicado' : 'pendiente_modelo',
                'legal_basis' => $starter['legal_basis'] ?? null,
                'body_html' => $bodyHtml,
                'variables_schema' => $varsJson,
                'notes' => $starter
                    ? 'Plantilla dinámica base lista para usar en Contrataciones (puedes reemplazarla cuando envíes el modelo definitivo).'
                    : ('Título indexado del Índice General (Pág. ' . ($page ?: 'Anexo') . '). Pendiente de cargar y parametrizar el texto del modelo.'),
                'version' => 1,
                'usage_count' => 0,
                'active' => 'Si',
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $created++;

            if (count($batch) >= 100) {
                DB::table('legal_document_templates')->insert($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            DB::table('legal_document_templates')->insert($batch);
        }

        self::attachDefaultContractingTemplates();

        return [
            'created' => $created,
            'total' => LegalDocumentTemplate::withTrashed()->count(),
            'skipped' => false,
        ];
    }

    /**
     * 4 modelos jurídicos colombianos base dinámicos (Venta, Arriendo, Corretaje y Avalúo R.A.A.)
     * para que el módulo de Contrataciones funcione de inmediato y pueda editarse/reemplazarse en cualquier momento.
     */
    public static function starterDynamicBodies(): array
    {
        return [
            // JUR-0001: Promesa de compraventa de inmueble
            'JUR-0001' => [
                'legal_basis' => 'Código Civil Colombiano Arts. 1611, 1849–1949 y 1859 · Ley 1579 de 2012 · Decreto 960 de 1970',
                'body_html' => '<h2 style="text-align:center;">CONTRATO DE PROMESA DE COMPRAVENTA DE BIEN INMUEBLE</h2>'
                    . '<p style="text-align:center;"><strong>Radicado: {{contrato.codigo}}</strong></p>'
                    . '<p>Entre los suscritos a saber: <strong>{{parte1.nombre}}</strong>, mayor de edad, identificado(a) con {{parte1.tipo_documento}} No. <strong>{{parte1.documento}}</strong> expedida en {{parte1.expedicion}}, domiciliado(a) en {{parte1.direccion}}, correo electrónico {{parte1.email}} y celular {{parte1.telefono}}, quien en adelante se denominará <strong>EL PROMITENTE VENDEDOR</strong>; y por otra parte, <strong>{{parte2.nombre}}</strong>, mayor de edad, identificado(a) con {{parte2.tipo_documento}} No. <strong>{{parte2.documento}}</strong> expedida en {{parte2.expedicion}}, domiciliado(a) en {{parte2.direccion}}, correo electrónico {{parte2.email}} y celular {{parte2.telefono}}, quien en adelante se denominará <strong>EL PROMITENTE COMPRADOR</strong>; con la intermediación comercial de <strong>{{agencia.nombre}}</strong> (NIT {{agencia.nit}}), hemos convenido celebrar el presente <strong>CONTRATO DE PROMESA DE COMPRAVENTA</strong> regido por el artículo 1611 del Código Civil Colombiano y las siguientes cláusulas:</p>'
                    . '<p><strong>PRIMERA. OBJETO:</strong> EL PROMITENTE VENDEDOR se obliga a transferir a título de compraventa real y efectiva a favor de EL PROMITENTE COMPRADOR, y éste se obliga a adquirir, el derecho real de dominio y la posesión plena que ejerce sobre el inmueble tipo <strong>{{inmueble.categoria}}</strong> (código interno {{inmueble.codigo}}), ubicado en <strong>{{inmueble.direccion}}</strong>, barrio {{inmueble.barrio}}, municipio de {{inmueble.ciudad}}, departamento de {{inmueble.departamento}}, identificado con Folio de Matrícula Inmobiliaria No. <strong>{{inmueble.matricula}}</strong>, cédula catastral {{inmueble.ficha_catastral}}, área total {{inmueble.area_total}} y estrato {{inmueble.estrato}}. <em>Linderos:</em> {{inmueble.linderos}}</p>'
                    . '<p><strong>SEGUNDA. PRECIO Y FORMA DE PAGO:</strong> El precio total acordado por las partes es la suma de <strong>{{contrato.valor_letras}}</strong> (<strong>{{contrato.valor}}</strong>), el cual será pagado mediante <strong>{{contrato.forma_pago}}</strong>, incluyendo la suma de <strong>{{contrato.arras_letras}}</strong> en calidad de arras confirmatorias del negocio (Art. 1859 C.C.).</p>'
                    . '<p><strong>TERCERA. OTORGAMIENTO DE ESCRITURA PÚBLICA:</strong> La escritura pública que perfecciona el presente contrato se otorgará en la <strong>{{contrato.notaria}}</strong>, el día <strong>{{contrato.fecha_escritura}}</strong>. Los gastos notariales serán asumidos por partes iguales (50% y 50%), la retención en la fuente del 1% (Art. 398 E.T.) corresponderá al vendedor persona natural, y los gastos de boleta fiscal y registro corresponderán al comprador.</p>'
                    . '<p><strong>CUARTA. ENTREGA MATERIAL Y SANEAMIENTO:</strong> EL PROMITENTE VENDEDOR garantiza que el inmueble se encuentra libre de embargos, demandas civiles, hipotecas no pactadas, patrimonio de familia o afectación a vivienda familiar sin levantar, y se obliga al saneamiento por evicción y vicios redhibitorios conforme a la ley, entregando el inmueble a paz y salvo por impuesto predial, valorización, administración y servicios públicos.</p>'
                    . '<p><strong>QUINTA. PROTECCIÓN DE DATOS (LEY 1581 DE 2012):</strong> Las partes autorizan el tratamiento de sus datos personales únicamente para la ejecución, escrituración y registro del presente negocio jurídico.</p>'
                    . '<p>Para constancia se firma en la ciudad de {{agencia.ciudad}}, {{fecha.hoy_letras}}.</p>',
            ],

            // JUR-0018: Arrendamiento de inmueble destinado a vivienda urbana
            'JUR-0018' => [
                'legal_basis' => 'Ley 820 de 2003 (Arts. 1–28) · Código Civil Arts. 1973–2044 · CGP Art. 384',
                'body_html' => '<h2 style="text-align:center;">CONTRATO DE ARRENDAMIENTO DE INMUEBLE</h2>'
                    . '<p style="text-align:center;"><strong>Radicado: {{contrato.codigo}} · Destinación: {{contrato.destinacion}}</strong></p>'
                    . '<p>Entre los suscritos: <strong>{{parte1.nombre}}</strong>, identificado(a) con {{parte1.tipo_documento}} No. <strong>{{parte1.documento}}</strong>, domiciliado(a) en {{parte1.direccion}}, celular {{parte1.telefono}}, correo {{parte1.email}}, quien obra como <strong>ARRENDADOR</strong> (administrado/intermediado por <strong>{{agencia.nombre}}</strong>, NIT {{agencia.nit}}); y <strong>{{parte2.nombre}}</strong>, identificado(a) con {{parte2.tipo_documento}} No. <strong>{{parte2.documento}}</strong>, celular {{parte2.telefono}}, correo {{parte2.email}}, quien obra como <strong>ARRENDATARIO</strong>; junto con <strong>{{codeudor.nombre}}</strong>, identificado(a) con {{codeudor.tipo_documento}} No. <strong>{{codeudor.documento}}</strong>, celular {{codeudor.telefono}}, en calidad de <strong>DEUDOR SOLIDARIO</strong> (Art. 7 Ley 820 de 2003), celebramos el presente contrato regido por la Ley 820 de 2003 y el Código Civil:</p>'
                    . '<p><strong>PRIMERA. OBJETO Y DESTINACIÓN:</strong> EL ARRENDADOR concede a EL ARRENDATARIO el goce del inmueble tipo <strong>{{inmueble.categoria}}</strong> (código {{inmueble.codigo}}), ubicado en <strong>{{inmueble.direccion}}</strong>, barrio {{inmueble.barrio}}, {{inmueble.ciudad}} ({{inmueble.departamento}}), estrato {{inmueble.estrato}}, matrícula {{inmueble.matricula}}, exclusivamente para <strong>{{contrato.destinacion}}</strong>, quedando prohibido el subarriendo o cesión sin autorización escrita.</p>'
                    . '<p><strong>SEGUNDA. CANON, ADMINISTRACIÓN Y FORMA DE PAGO:</strong> El canon mensual de arrendamiento es la suma de <strong>{{contrato.valor_letras}}</strong> (<strong>{{contrato.valor}}</strong>), pagaderos anticipadamente dentro de los primeros <strong>{{contrato.dia_pago}}</strong> días calendario de cada mes en la cuenta {{agencia.tipo_cuenta}} No. <strong>{{agencia.numero_cuenta}}</strong> del banco <strong>{{agencia.banco}}</strong>. Cuota de administración: <strong>{{contrato.administracion}}</strong>.</p>'
                    . '<p><strong>TERCERA. TÉRMINO Y REAJUSTE LEGAL:</strong> La duración inicial es de <strong>{{contrato.duracion_meses}} meses</strong>, contados desde el <strong>{{contrato.fecha_inicio}}</strong> hasta el <strong>{{contrato.fecha_fin}}</strong>. Cada doce (12) meses de ejecución el canon de vivienda urbana se incrementará en un porcentaje no superior al IPC del año calendario inmediatamente anterior certificado por el DANE (Art. 20 Ley 820 de 2003).</p>'
                    . '<p><strong>CUARTA. RESGUARDO ASEGURADOR Y SERVICIOS PÚBLICOS:</strong> En cumplimiento del artículo 16 de la Ley 820 de 2003 no se exige depósito en efectivo; el contrato cuenta con respaldo de <strong>{{contrato.aseguradora}}</strong> (Póliza No. <strong>{{contrato.poliza}}</strong>). Los servicios públicos domiciliarios y el acta de inventario fotográfico y en video hacen parte integral del presente documento.</p>'
                    . '<p><strong>QUINTA. MÉRITO EJECUTIVO Y RESTITUCIÓN:</strong> Este contrato presta mérito ejecutivo conforme al artículo 14 de la Ley 820 de 2003 y el artículo 422 del CGP. En señal de conformidad se suscribe en {{agencia.ciudad}}, {{fecha.hoy_letras}}.</p>',
            ],

            // JUR-0121 (Segunda Parte, Título I, Item 2 -> dynamically located by slug/title below too)
            'CORRETAJE_STARTER' => [
                'legal_basis' => 'Código de Comercio Colombiano Arts. 1340–1346 · Ley 1480 de 2011 · Ley 1581 de 2012',
                'body_html' => '<h2 style="text-align:center;">CONTRATO DE CORRETAJE Y CONSIGNACIÓN INMOBILIARIA</h2>'
                    . '<p style="text-align:center;"><strong>Radicado: {{contrato.codigo}} · {{contrato.exclusividad}}</strong></p>'
                    . '<p>Entre los suscritos: <strong>{{parte1.nombre}}</strong>, identificado(a) con {{parte1.tipo_documento}} No. <strong>{{parte1.documento}}</strong>, domiciliado(a) en {{parte1.direccion}}, celular {{parte1.telefono}}, correo {{parte1.email}}, en calidad de <strong>CONSIGNANTE / PROPIETARIO</strong>; y <strong>{{agencia.nombre}}</strong>, sociedad legalmente constituida identificada con NIT <strong>{{agencia.nit}}</strong>, representada legalmente por <strong>{{agencia.representante}}</strong>, con domicilio en {{agencia.direccion}} de {{agencia.ciudad}}, quien en adelante será <strong>EL CORREDOR INMOBILIARIO</strong>, celebramos el presente contrato de corretaje conforme a los artículos 1340 a 1346 del Código de Comercio:</p>'
                    . '<p><strong>PRIMERA. OBJETO Y MODALIDAD:</strong> EL CONSIGNANTE autoriza a EL CORREDOR bajo modalidad de <strong>{{contrato.exclusividad}}</strong> para promocionar y gestionar la operación de <strong>{{contrato.modalidad}}</strong> respecto del inmueble tipo <strong>{{inmueble.categoria}}</strong> (código {{inmueble.codigo}}), ubicado en <strong>{{inmueble.direccion}}</strong>, barrio {{inmueble.barrio}}, {{inmueble.ciudad}} ({{inmueble.departamento}}), matrícula inmobiliaria {{inmueble.matricula}}, ofrecido por un valor comercial de referencia de <strong>{{contrato.valor_letras}}</strong> (<strong>{{contrato.valor}}</strong>).</p>'
                    . '<p><strong>SEGUNDA. REMUNERACIÓN / HONORARIOS DE CORRETAJE:</strong> Al perfeccionarse el negocio con cualquier interesado presentado o gestionado por EL CORREDOR (Art. 1341 C. de Co.), EL CONSIGNANTE reconocerá una comisión equivalente al <strong>{{contrato.porcentaje_comision}}</strong>, estimada en <strong>{{contrato.comision_letras}}</strong> (<strong>{{contrato.comision}}</strong>), pagadera en la cuenta {{agencia.tipo_cuenta}} No. <strong>{{agencia.numero_cuenta}}</strong> de <strong>{{agencia.banco}}</strong>.</p>'
                    . '<p><strong>TERCERA. VIGENCIA Y AUTORIZACIÓN DE PROMOCIÓN:</strong> El presente contrato tendrá vigencia de <strong>{{contrato.vigencia_dias}} días calendario</strong> desde el {{contrato.fecha_inicio}} hasta el {{contrato.fecha_fin}}. EL CONSIGNANTE autoriza la captura de fotografía profesional, video, publicación en portales digitales, redes sociales y revistas 3D, declarando bajo gravedad de juramento que la información suministrada es veraz (Ley 1480 de 2011) y autorizando el tratamiento de datos (Ley 1581 de 2012).</p>'
                    . '<p>Suscrito en {{agencia.ciudad}}, {{fecha.hoy_letras}}.</p>',
            ],

            // AVALUO_STARTER: Anexo Avalúos Certificados R.A.A.
            'AVALUO_STARTER' => [
                'legal_basis' => 'Ley 1673 de 2013 · Decreto 556 de 2014 (Dec. 1074/2015) · Res. IGAC 620 de 2008 · CGP Art. 226',
                'body_html' => '<h2 style="text-align:center;">CONTRATO DE PRESTACIÓN DE SERVICIOS DE AVALÚO CERTIFICADO (R.A.A. / A.N.A.)</h2>'
                    . '<p style="text-align:center;"><strong>Radicado: {{contrato.codigo}}</strong></p>'
                    . '<p>Entre <strong>{{parte1.nombre}}</strong>, identificado(a) con {{parte1.tipo_documento}} No. <strong>{{parte1.documento}}</strong>, domiciliado(a) en {{parte1.direccion}}, celular {{parte1.telefono}}, correo {{parte1.email}}, en adelante <strong>EL SOLICITANTE</strong>; y <strong>{{agencia.nombre}}</strong> (NIT <strong>{{agencia.nit}}</strong>), representada por <strong>{{agencia.representante}}</strong>, Técnico Avaluador de la Lonja Colombiana con inscripción vigente <strong>{{contrato.raa_numero}}</strong>, en adelante <strong>EL AVALUADOR</strong>, acordamos:</p>'
                    . '<p><strong>PRIMERA. OBJETO Y CATEGORÍA R.A.A.:</strong> EL AVALUADOR elaborará un dictamen valuatorio técnico independiente en la categoría <strong>{{contrato.categoria_avaluo}}</strong> (Decreto 556 de 2014), con finalidad de <strong>{{contrato.finalidad_avaluo}}</strong>, respecto del bien ubicado en <strong>{{inmueble.direccion}}</strong>, barrio {{inmueble.barrio}}, {{inmueble.ciudad}} ({{inmueble.departamento}}), matrícula inmobiliaria <strong>{{inmueble.matricula}}</strong> y ficha catastral {{inmueble.ficha_catastral}}.</p>'
                    . '<p><strong>SEGUNDA. METODOLOGÍA Y VALIDEZ LEGAL:</strong> El informe se ejecutará bajo la Ley 1673 de 2013, Resolución IGAC 620 de 2008, normas IVS/NIIF y requisitos del artículo 226 del Código General del Proceso cuando aplique a fines judiciales, anexando el certificado de inscripción vigente en el Registro Abierto de Avaluadores (R.A.A.) expedido por el A.N.A.</p>'
                    . '<p><strong>TERCERA. HONORARIOS Y FORMA DE PAGO:</strong> Los honorarios pactados ascienden a <strong>{{contrato.valor_letras}}</strong> (<strong>{{contrato.valor}}</strong>), cancelados así: un anticipo del <strong>{{contrato.anticipo_pct}}</strong> previo a la visita de inspección técnica programada para el <strong>{{contrato.fecha_inspeccion}}</strong> y el saldo contra entrega del informe oficial en cuenta {{agencia.tipo_cuenta}} No. <strong>{{agencia.numero_cuenta}}</strong> de <strong>{{agencia.banco}}</strong>.</p>'
                    . '<p><strong>CUARTA. PLAZO DE ENTREGA Y CONFIDENCIALIDAD:</strong> El dictamen firmado se entregará dentro de los <strong>{{contrato.plazo_entrega}} días hábiles</strong> siguientes a la inspección física y recepción completa de documentos. EL AVALUADOR garantiza independencia, imparcialidad, reserva profesional y protección de datos (Ley 1581 de 2012).</p>'
                    . '<p>Firmado en {{agencia.ciudad}}, {{fecha.hoy_letras}}.</p>',
            ],

            // SERVICIOS_PROFESIONALES_STARTER: Prestación de Servicios Profesionales y Técnicos Independientes
            'SERVICIOS_PROFESIONALES_STARTER' => [
                'legal_basis' => 'Código Civil Arts. 2063–2069 y 1592 · Código de Comercio · Ley 1480 de 2011 · Ley 1581 de 2012 · CST Art. 23 · Ley 1955 de 2019 (PILA)',
                'body_html' => '<h2 style="text-align:center;">CONTRATO DE PRESTACIÓN DE SERVICIOS PROFESIONALES Y/O TÉCNICOS INDEPENDIENTES</h2>'
                    . '<p style="text-align:center;"><strong>Radicado: {{contrato.codigo}} · Servicio: {{contrato.servicio_nombre}}</strong></p>'
                    . '<p>Entre los suscritos a saber: <strong>{{parte1.nombre}}</strong>, mayor de edad, identificado(a) con {{parte1.tipo_documento}} No. <strong>{{parte1.documento}}</strong> expedida en {{parte1.expedicion}}, domiciliado(a) en {{parte1.direccion}}, celular {{parte1.telefono}}, correo electrónico {{parte1.email}}, quien en adelante se denominará <strong>EL CONTRATANTE</strong>; y por otra parte, <strong>{{parte2.nombre}}</strong>, identificado(a) con {{parte2.tipo_documento}} No. <strong>{{parte2.documento}}</strong>, domiciliado(a) en {{parte2.direccion}}, celular {{parte2.telefono}}, correo electrónico {{parte2.email}}, actuando con autonomía técnica y administrativa (en coordinación con <strong>{{agencia.nombre}}</strong>, NIT {{agencia.nit}}), quien en adelante se denominará <strong>EL CONTRATISTA</strong>, hemos convenido celebrar el presente <strong>CONTRATO DE PRESTACIÓN DE SERVICIOS PROFESIONALES</strong>, regido por la legislación civil y comercial colombiana y en especial por las siguientes cláusulas:</p>'
                    . '<p><strong>PRIMERA. OBJETO Y ALCANCE DEL SERVICIO:</strong> EL CONTRATISTA se obliga de manera independiente, con plena autonomía técnica y administrativa, a prestar a favor de EL CONTRATANTE el servicio de <strong>{{contrato.servicio_nombre}}</strong> (categoría: {{contrato.servicio_categoria}}), bajo la modalidad de <strong>{{contrato.servicio_modalidad}}</strong>. <em>Alcance técnico detallado:</em> {{contrato.servicio_alcance}}.</p>'
                    . '<p><strong>SEGUNDA. LUGAR DE EJECUCIÓN Y BIEN INTERVENIDO:</strong> El servicio se prestará en <strong>{{contrato.servicio_lugar}}</strong> (Inmueble / Dirección de referencia: <strong>{{inmueble.direccion}}</strong>, barrio {{inmueble.barrio}}, {{inmueble.ciudad}}, {{inmueble.departamento}}, código {{inmueble.codigo}}).</p>'
                    . '<p><strong>TERCERA. ENTREGABLES Y PLAZO DE EJECUCIÓN:</strong> EL CONTRATISTA entregará a entera satisfacción los siguientes productos y/o actividades: <strong>{{contrato.servicio_entregables}}</strong>. El plazo de ejecución inicia el <strong>{{contrato.fecha_inicio}}</strong> y finaliza el <strong>{{contrato.fecha_fin}}</strong> (plazo estimado: <strong>{{contrato.plazo_entrega}}</strong>), prorrogable únicamente mediante otrosí suscrito por las partes.</p>'
                    . '<p><strong>CUARTA. VALOR, HONORARIOS, COMISIÓN Y FORMA DE PAGO:</strong> El valor total pactado por la prestación del servicio es la suma de <strong>{{contrato.valor_letras}}</strong> (<strong>{{contrato.valor}}</strong>), que EL CONTRATANTE pagará así: un anticipo del <strong>{{contrato.anticipo_pct}}</strong> al inicio de la ejecución y el saldo mediante <strong>{{contrato.forma_pago}}</strong> contra recibo a satisfacción, en la cuenta {{agencia.tipo_cuenta}} No. <strong>{{agencia.numero_cuenta}}</strong> del banco <strong>{{agencia.banco}}</strong> (o cuenta certificada del contratista), previa presentación de factura electrónica DIAN o cuenta de cobro con RUT actualizado y soporte de seguridad social cuando corresponda. <strong>Comisión de gestión / intermediación ({{agencia.nombre}}):</strong> {{contrato.servicio_comision_detalle}} (Total comisión: <strong>{{contrato.comision}}</strong> · Valor neto estimado para el contratista: <strong>{{contrato.servicio_neto_contratista}}</strong>).</p>'
                    . '<p><strong>QUINTA. INDEPENDENCIA, AUSENCIA DE VÍNCULO LABORAL Y SEGURIDAD SOCIAL:</strong> Las partes declaran expresamente que este contrato es de naturaleza estrictamente civil/comercial y NO genera relación laboral ni subordinación alguna conforme al artículo 23 del Código Sustantivo del Trabajo. EL CONTRATISTA asume directamente sus obligaciones tributarias, herramientas, equipo de protección personal (incluyendo certificación en trabajo en alturas Res. 4272/2021 si aplica) y aportes al Sistema Integral de Seguridad Social (Salud, Pensión y ARL · PILA): <strong>{{contrato.servicio_seguridad_social}}</strong>.</p>'
                    . '<p><strong>SEXTA. GARANTÍA DE CALIDAD Y RESPONSABILIDAD:</strong> EL CONTRATISTA garantiza la idoneidad profesional, calidad técnica y cumplimiento de las normas vigentes (Ley 1480 de 2011), otorgando una garantía de <strong>{{contrato.servicio_garantia}}</strong> sobre el servicio prestado, obligándose a subsanar sin costo adicional cualquier defecto atribuible a su ejecución.</p>'
                    . '<p><strong>SÉPTIMA. CONFIDENCIALIDAD, HABEAS DATA Y CLÁUSULA PENAL:</strong> Las partes guardarán estricta reserva sobre la información y documentos conocidos con ocasión del servicio y autorizan el tratamiento de datos personales exclusivamente para la ejecución contractual (Ley 1581 de 2012). En caso de incumplimiento grave, la parte incumplida reconocerá a la cumplida una cláusula penal pecuniaria equivalente al <strong>{{contrato.servicio_clausula_penal}}</strong> del valor total del contrato (Art. 1592 C.C.). El presente documento presta mérito ejecutivo (Art. 422 CGP).</p>'
                    . '<p>En señal de conformidad se firma en la ciudad de {{agencia.ciudad}}, {{fecha.hoy_letras}}.</p>',
            ],
        ];
    }

    /**
     * Aplica las plantillas dinámicas iniciales a los registros clave de Corretaje, Avalúo
     * y Servicios Profesionales de forma idempotente (sin sobrescribir ediciones del usuario).
     */
    public static function attachDefaultContractingTemplates(): void
    {
        $starters = self::starterDynamicBodies();
        $map = [
            'Modelo de contrato de corretaje' => $starters['CORRETAJE_STARTER'],
            'Modelo de contrato de prestación de servicios de avalúo certificado R.A.A. / A.N.A.' => $starters['AVALUO_STARTER'],
        ];

        foreach ($map as $exactTitle => $cfg) {
            $tpl = LegalDocumentTemplate::where('title', $exactTitle)->first();
            if ($tpl && empty($tpl->body_html)) {
                $tpl->body_html = $cfg['body_html'];
                $tpl->legal_basis = $cfg['legal_basis'];
                $tpl->variables_schema = json_encode(
                    LegalTemplateEngine::extractVariables($cfg['body_html']),
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                );
                $tpl->status = 'publicado';
                $tpl->notes = 'Plantilla dinámica base lista para usar en Contrataciones (editable/reemplazable en cualquier momento).';
                $tpl->save();
            }
        }

        // Asegurar plantilla dinámica lista para Prestación de Servicios Profesionales / Técnicos
        $srvCfg = $starters['SERVICIOS_PROFESIONALES_STARTER'] ?? null;
        if ($srvCfg) {
            $existingSrv = LegalDocumentTemplate::withTrashed()
                ->where('contracting_category', 'servicios_profesionales')
                ->first();

            if (!$existingSrv) {
                $srvTitle = 'Modelo de contrato de prestación de servicios profesionales y técnicos independientes';
                LegalDocumentTemplate::create([
                    'code' => 'JUR-SRV-001',
                    'title' => $srvTitle,
                    'slug' => LegalDocumentTemplate::generateUniqueSlug($srvTitle),
                    'part_number' => 12,
                    'part_name' => LegalDocumentTemplate::PARTS[12] ?? 'Anexo Inmobiliario · Avalúos R.A.A. y Gestión Especial',
                    'title_section' => 'Prestación de Servicios Profesionales y Técnicos',
                    'sub_section' => 'Servicios Inmobiliarios, Mantenimiento, Jurídicos y Consultoría',
                    'item_number' => 'SP.1',
                    'source_page' => null,
                    'area_tag' => 'Civil / Comercial / Servicios',
                    'contracting_category' => 'servicios_profesionales',
                    'is_real_estate_core' => true,
                    'status' => 'publicado',
                    'legal_basis' => $srvCfg['legal_basis'],
                    'body_html' => $srvCfg['body_html'],
                    'variables_schema' => json_encode(
                        LegalTemplateEngine::extractVariables($srvCfg['body_html']),
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                    ),
                    'notes' => 'Plantilla dinámica oficial lista para contratar servicios del portafolio (Pintor Profesional, Asesoría Jurídica, Administración P.H., Estudio Fotográfico, Consultoría, etc.).',
                    'version' => 1,
                    'usage_count' => 0,
                    'active' => 'Si',
                ]);
            } elseif (empty($existingSrv->body_html) || ($existingSrv->code === 'JUR-SRV-001' && strpos((string) $existingSrv->body_html, 'contrato.servicio_comision_detalle') === false && (int) $existingSrv->version <= 1)) {
                $existingSrv->body_html = $srvCfg['body_html'];
                $existingSrv->legal_basis = $srvCfg['legal_basis'];
                $existingSrv->variables_schema = json_encode(
                    LegalTemplateEngine::extractVariables($srvCfg['body_html']),
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                );
                $existingSrv->status = 'publicado';
                $existingSrv->save();
            }
        }
    }
}
