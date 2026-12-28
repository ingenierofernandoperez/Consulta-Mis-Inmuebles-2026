<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\LegalCertificate;
use Carbon\Carbon;

class LegalCertificateComposer
{
    /**
     * Genera la redacción jurídica formal en HTML según el tipo de constancia,
     * diferenciando con precisión regímenes CON y SIN Propiedad Horizontal (Ley 675/2001)
     * e incorporando los servicios públicos domiciliarios verificados y el marco legal colombiano vigente.
     */
    public static function compileHtml(array $input, ?Agency $agency = null): string
    {
        $type = (string) ($input['certificate_type'] ?? 'paz_salvo_arriendo_sin_ph');
        $meta = LegalCertificate::TYPES[$type] ?? LegalCertificate::TYPES['constancia_personalizada'];
        $hasPh = (($input['has_ph'] ?? $meta['default_ph'] ?? 'No') === 'Si');

        $agencyName = optional($agency)->name ?: 'CONSULTA MIS INMUEBLES S.A.S.';
        $agencyNit = optional($agency)->nit ?: '901.575.056-8';
        $agencyRep = optional(optional($agency)->ceo)->fullname ?: CorporateSignatureService::MANAGER_NAME;
        $agencyAddr = optional($agency)->address ?: 'Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola';
        $agencyPhone = optional($agency)->movil ?: optional($agency)->phone ?: '+57 320 305 2255';
        $agencyEmail = optional($agency)->email ?: 'info@consultamisinmuebles.com';

        $cityIssued = trim((string) ($input['city_issued'] ?? '')) ?: 'Ibagué';
        $directedTo = trim((string) ($input['directed_to'] ?? '')) ?: 'A QUIEN INTERESE';
        $issuedDateStr = self::formatDateEs($input['issued_date'] ?? date('Y-m-d'));
        $validUntilStr = !empty($input['valid_until']) ? self::formatDateEs($input['valid_until']) : '';
        $code = trim((string) ($input['code'] ?? '')) ?: 'BORRADOR';

        $sub = is_array($input['subject'] ?? null) ? $input['subject'] : [];
        $cod = is_array($input['co_debtor'] ?? null) ? $input['co_debtor'] : [];
        $own = is_array($input['owner'] ?? null) ? $input['owner'] : [];
        $prop = is_array($input['property'] ?? null) ? $input['property'] : [];
        $chk = is_array($input['checklist'] ?? null) ? $input['checklist'] : [];
        $det = is_array($input['details'] ?? null) ? $input['details'] : [];

        $subName = trim((string) ($sub['name'] ?? '')) ?: '[NOMBRE COMPLETO DEL TITULAR]';
        $subDocType = trim((string) ($sub['doc_type'] ?? '')) ?: 'C.C.';
        $subDocNum = trim((string) ($sub['doc_number'] ?? '')) ?: '[NÚMERO DE DOCUMENTO]';
        $subExp = trim((string) ($sub['expedition'] ?? ''));
        $subIdLine = '<strong>' . e($subName) . '</strong>, identificado(a) con ' . e($subDocType) . ' No. <strong>' . e($subDocNum) . '</strong>' . ($subExp !== '' ? ' expedida en ' . e($subExp) : '');

        $codName = trim((string) ($cod['name'] ?? ''));
        $codDocType = trim((string) ($cod['doc_type'] ?? '')) ?: 'C.C.';
        $codDocNum = trim((string) ($cod['doc_number'] ?? ''));
        $codClause = $codName !== ''
            ? ', junto con su deudor solidario / codeudor <strong>' . e($codName) . '</strong> (' . e($codDocType) . ' No. <strong>' . e($codDocNum ?: 'registrado') . '</strong>)'
            : '';

        $ownName = trim((string) ($own['name'] ?? ''));
        $ownDocType = trim((string) ($own['doc_type'] ?? '')) ?: 'C.C.';
        $ownDocNum = trim((string) ($own['doc_number'] ?? ''));

        $propAddr = trim((string) ($prop['address'] ?? '')) ?: '[DIRECCIÓN DEL INMUEBLE]';
        $propCat = trim((string) ($prop['category'] ?? '')) ?: 'Inmueble';
        $propCode = trim((string) ($prop['code'] ?? ''));
        $propBarrio = trim((string) ($prop['neighborhood'] ?? ''));
        $propCity = trim((string) ($prop['city'] ?? '')) ?: $cityIssued;
        $propState = trim((string) ($prop['state'] ?? '')) ?: 'Tolima';
        $propMat = trim((string) ($prop['enrollment'] ?? ''));
        $propStratum = trim((string) ($prop['stratum'] ?? ''));
        $phName = trim((string) ($prop['ph_name'] ?? ''));
        $phNit = trim((string) ($prop['ph_nit'] ?? ''));
        $phAdmin = trim((string) ($prop['ph_admin_name'] ?? ''));

        $propDesc = '<strong>' . e($propCat) . '</strong>'
            . ($propCode !== '' ? ' (Código interno ' . e($propCode) . ')' : '')
            . ' ubicado(a) en <strong>' . e($propAddr) . '</strong>'
            . ($propBarrio !== '' ? ', barrio ' . e($propBarrio) : '')
            . ', municipio de ' . e($propCity) . ' (' . e($propState) . ')'
            . ($propMat !== '' ? ', Folio de Matrícula Inmobiliaria No. <strong>' . e($propMat) . '</strong>' : '')
            . ($propStratum !== '' ? ', estrato ' . e($propStratum) : '');

        if ($hasPh && $phName !== '') {
            $propDesc .= ', sometido al régimen de <strong>Propiedad Horizontal (Ley 675 de 2001)</strong> en la copropiedad <strong>' . e($phName) . '</strong>'
                . ($phNit !== '' ? ' (NIT ' . e($phNit) . ')' : '');
        } elseif ($hasPh) {
            $propDesc .= ', sometido al régimen de <strong>Propiedad Horizontal (Ley 675 de 2001)</strong>';
        } else {
            $propDesc .= ' (inmueble independiente <strong>NO sometido</strong> a régimen de Propiedad Horizontal)';
        }

        $periodFrom = !empty($det['period_from']) ? self::formatDateEs($det['period_from']) : '';
        $periodTo = !empty($det['period_to']) ? self::formatDateEs($det['period_to']) : '';
        $canonVal = self::parseMoney($det['monthly_canon'] ?? 0);
        $totalVal = self::parseMoney($det['total_amount'] ?? 0);
        $commVal = self::parseMoney($det['commission_amount'] ?? 0);
        $contractCode = trim((string) ($det['contract_code'] ?? ''));
        $inventoryCode = trim((string) ($det['inventory_code'] ?? ''));
        $destinacion = trim((string) ($det['destinacion'] ?? '')) ?: 'Vivienda Urbana (Ley 820 de 2003)';

        $headerTitle = mb_strtoupper(trim((string) ($input['title'] ?? '')) ?: $meta['label'], 'UTF-8');
        $html = '<p style="text-align:right;font-size:10pt;color:#334155;margin-bottom:10px;">'
            . e($cityIssued) . ', ' . e($issuedDateStr) . '<br><strong>Radicado: ' . e($code) . '</strong></p>';

        $html .= '<p style="margin-bottom:14px;">Señores:<br><strong>' . e(mb_strtoupper($directedTo, 'UTF-8')) . '</strong><br>Ciudad.</p>';
        $html .= '<h2 style="text-align:center;font-size:13.5pt;letter-spacing:0.4px;margin:14px 0 14px;text-transform:uppercase;color:#0f291e;">' . e($headerTitle) . '</h2>';

        $introAgency = '<strong>' . e($agencyName) . '</strong>, sociedad legalmente constituida identificada con NIT <strong>' . e($agencyNit) . '</strong>, domiciliada en ' . e($agencyAddr) . ' de la ciudad de ' . e($cityIssued) . ', en ejercicio de su objeto social inmobiliario y representación de administración,';

        switch ($type) {
            case 'paz_salvo_arriendo_sin_ph':
            case 'paz_salvo_arriendo_con_ph':
                $isPhMode = ($type === 'paz_salvo_arriendo_con_ph') || $hasPh;
                $html .= '<p style="text-align:center;font-weight:800;margin-bottom:12px;">HACE CONSTAR Y CERTIFICA QUE:</p>';
                $html .= '<p>' . $introAgency . ' certifica que ' . $subIdLine . $codClause . ', en su calidad de <strong>ARRENDATARIO(A)</strong>'
                    . ($contractCode !== '' ? ' bajo el contrato radicado No. <strong>' . e($contractCode) . '</strong>' : '')
                    . ' destinado a <strong>' . e($destinacion) . '</strong> respecto del ' . $propDesc
                    . ($ownName !== '' ? ', propiedad de <strong>' . e($ownName) . '</strong> (' . e($ownDocType . ' ' . $ownDocNum) . ')' : '')
                    . ', se encuentra <strong>A PAZ Y SALVO POR TODO CONCEPTO</strong>'
                    . ($periodFrom !== '' || $periodTo !== '' ? ' correspondiente al período comprendido entre el <strong>' . e($periodFrom ?: 'inicio del contrato') . '</strong> y el <strong>' . e($periodTo ?: $issuedDateStr) . '</strong>' : ' hasta la fecha de expedición de la presente constancia')
                    . '.</p>';

                if ($canonVal > 0) {
                    $html .= '<p><strong>Último canon mensual pactado:</strong> ' . e(LegalTemplateEngine::copToWords($canonVal)) . '.</p>';
                }

                $html .= self::buildVerificationChecklistTable($chk, $isPhMode, $inventoryCode, $phName, $phAdmin);

                if ($isPhMode) {
                    $html .= '<p><strong>RÉGIMEN DE PROPIEDAD HORIZONTAL (LEY 675 DE 2001):</strong> Se deja expresa constancia de que fueron verificados los pagos de cuotas ordinarias y extraordinarias de administración (cuando correspondían al arrendatario), la inexistencia de sanciones o multas pendientes ante el Consejo/Comité de Convivencia, el cumplimiento del reglamento interno y la devolución de llaves, tarjetas electromagnéticas, chips, controles de parqueadero y elementos de zonas comunes conforme a los artículos 29 y 51 de la Ley 675 de 2001.</p>';
                } else {
                    $html .= '<p><strong>INMUEBLE SIN PROPIEDAD HORIZONTAL:</strong> Al tratarse de un inmueble independiente no sometido a régimen de Propiedad Horizontal, no existen expensas comunes de copropiedad pendientes, verificándose integralmente los cánones de arrendamiento, los servicios públicos domiciliarios (Art. 15 Ley 820 de 2003 y Ley 142 de 1994) y las obligaciones locativas.</p>';
                }

                $html .= '<p><strong>RESERVA LEGAL DE SERVICIOS PÚBLICOS (ART. 15 LEY 820 DE 2003 · LEY 142 DE 1994):</strong> El presente paz y salvo se expide con base en las lecturas, facturas y comprobantes presentados a la fecha; subsistirá únicamente la obligación sobre consumos causados durante la tenencia del inmueble que llegaren a facturarse en ciclos posteriores por las empresas prestadoras, conforme a los artículos 1625 y 1626 del Código Civil y al acta de entrega/restitución'
                    . ($inventoryCode !== '' ? ' código <strong>' . e($inventoryCode) . '</strong>' : '') . '.</p>';
                break;

            case 'buen_arrendatario_deudor':
                $behavior = trim((string) ($det['payment_behavior'] ?? '')) ?: 'Excelente — Pago oportuno y cumplimiento íntegro de obligaciones';
                $html .= '<p style="text-align:center;font-weight:800;margin-bottom:12px;">CERTIFICA QUE:</p>';
                $html .= '<p>' . $introAgency . ' certifica que ' . $subIdLine . $codClause
                    . ', mantuvo vínculo contractual de arrendamiento'
                    . ($contractCode !== '' ? ' (Contrato No. <strong>' . e($contractCode) . '</strong>)' : '')
                    . ' sobre el ' . $propDesc
                    . ($periodFrom !== '' ? ', desde el <strong>' . e($periodFrom) . '</strong>' : '')
                    . ($periodTo !== '' ? ' hasta el <strong>' . e($periodTo) . '</strong>' : ' y actualmente vigente') . '.</p>';
                $html .= '<p>Durante toda la vigencia de la relación contractual, el(la) titular demostró un comportamiento calificado como <strong>' . e($behavior) . '</strong>'
                    . ($canonVal > 0 ? ', atendiendo puntualmente un canon mensual de <strong>' . e(LegalTemplateEngine::copToWords($canonVal)) . '</strong>' : '')
                    . ', cumpliendo oportunamente con el pago de servicios públicos domiciliarios'
                    . ($hasPh ? ', cuotas y normas de convivencia de la Propiedad Horizontal (Ley 675 de 2001)' : '')
                    . ' y conservando el inmueble en óptimas condiciones de aseo, cuidado y mantenimiento.</p>';
                $html .= '<p>En consecuencia, <strong>' . e($agencyName) . '</strong> recomienda ampliamente al titular y/o su deudor solidario para futuras relaciones arrendaticias, comerciales, aseguradoras o financieras. La presente certificación se expide a solicitud del interesado en cumplimiento de la <strong>Ley 1581 de 2012</strong>, <strong>Ley 1266 de 2008</strong> y <strong>Ley 2157 de 2021</strong> (Habeas Data financiero).</p>';
                break;

            case 'autorizacion_mudanza_ph':
                $moveDate = !empty($det['move_date']) ? self::formatDateEs($det['move_date']) : $issuedDateStr;
                $moveHours = trim((string) ($det['move_hours'] ?? '')) ?: '8:00 a.m. a 5:00 p.m.';
                $moveType = trim((string) ($det['move_type'] ?? '')) ?: 'Salida / Retiro de Enseres (Desocupación)';
                $moveVehicle = trim((string) ($det['move_vehicle_plate'] ?? '')) ?: 'Por registrar en portería';
                $moveCompany = trim((string) ($det['move_company'] ?? '')) ?: 'Particular / Autorizado por el residente';

                $html .= '<p>' . $introAgency . ' en calidad de inmobiliaria administradora'
                    . ($ownName !== '' ? ' y en representación del propietario(a) <strong>' . e($ownName) . '</strong>' : '')
                    . ', autoriza formalmente ante la Administración' . ($phName !== '' ? ' de <strong>' . e($phName) . '</strong>' : ' de la copropiedad') . ' y el personal de vigilancia/portería la realización del trámite de <strong>' . e($moveType) . '</strong> del ' . $propDesc . '.</p>';
                $html .= '<table style="width:100%;border-collapse:collapse;margin:12px 0;font-size:9.5pt;">'
                    . '<tr><td style="border:1px solid #cbd5e1;padding:6px 9px;background:#f0fdf4;font-weight:700;width:36%;">Residente / Autorizado</td><td style="border:1px solid #cbd5e1;padding:6px 9px;">' . $subIdLine . '</td></tr>'
                    . '<tr><td style="border:1px solid #cbd5e1;padding:6px 9px;background:#f0fdf4;font-weight:700;">Fecha y Horario Autorizado</td><td style="border:1px solid #cbd5e1;padding:6px 9px;"><strong>' . e($moveDate) . '</strong> · Franja: <strong>' . e($moveHours) . '</strong></td></tr>'
                    . '<tr><td style="border:1px solid #cbd5e1;padding:6px 9px;background:#f0fdf4;font-weight:700;">Vehículo / Empresa Mudanza</td><td style="border:1px solid #cbd5e1;padding:6px 9px;">Placa: <strong>' . e($moveVehicle) . '</strong> · Transportadora: ' . e($moveCompany) . '</td></tr>'
                    . '<tr><td style="border:1px solid #cbd5e1;padding:6px 9px;background:#f0fdf4;font-weight:700;">Estado Financiero / Inventario</td><td style="border:1px solid #cbd5e1;padding:6px 9px;">Verificado al día en cánones' . ($inventoryCode !== '' ? ' · Acta de Inventario ' . e($inventoryCode) : '') . '</td></tr>'
                    . '</table>';
                $html .= '<p>La mudanza deberá ejecutarse respetando estrictamente los horarios, ascensores de carga, áreas comunes y normas establecidas en el <strong>Reglamento de Propiedad Horizontal (Ley 675 de 2001)</strong>, siendo responsabilidad exclusiva del residente y su transportador cualquier daño ocasionado a zonas comunes durante el traslado.</p>';
                break;

            case 'entrega_restitucion_inmueble':
                $deliveryMode = trim((string) ($det['delivery_mode'] ?? '')) ?: 'Restitución de inmueble por terminación de contrato de arrendamiento';
                $keysDetail = trim((string) ($det['keys_detail'] ?? '')) ?: 'Juego completo de llaves principales, habitaciones, controles y/o tarjetas de acceso';
                $html .= '<p>' . $introAgency . ' deja constancia formal de que en la fecha <strong>' . e($issuedDateStr) . '</strong> se llevó a cabo la diligencia de <strong>' . e($deliveryMode) . '</strong> respecto del ' . $propDesc . ', con intervención de ' . $subIdLine . $codClause . '.</p>';
                $html .= '<p><strong>ELEMENTOS ENTREGADOS E INVENTARIO:</strong> Se verifica la entrega/recibo de: <strong>' . e($keysDetail) . '</strong>'
                    . ($inventoryCode !== '' ? ', tomando como soporte técnico, fotográfico y jurídico integral el <strong>Acta de Inventario No. ' . e($inventoryCode) . '</strong>' : '')
                    . '. ' . self::buildVerificationChecklistTable($chk, $hasPh, $inventoryCode, $phName, $phAdmin);
                $html .= '<p>De conformidad con los artículos 8 y 9 de la <strong>Ley 820 de 2003</strong> y el artículo 2005 del Código Civil, a partir de esta fecha cesa la tenencia material (o inicia el goce efectivo según corresponda), quedando a salvo los compromisos específicos de reparaciones locativas o consumos rezagados consignados en el inventario o en las observaciones finales.</p>';
                break;

            case 'paz_salvo_administracion_ph':
                $html .= '<p style="text-align:center;font-weight:800;margin-bottom:12px;">CERTIFICA (ARTÍCULO 29 LEY 675 DE 2001):</p>';
                $html .= '<p>' . $introAgency . ' en coordinación con la administración de la copropiedad <strong>' . e($phName ?: 'Propiedad Horizontal') . '</strong>'
                    . ($phNit !== '' ? ' (NIT ' . e($phNit) . ')' : '')
                    . ($phAdmin !== '' ? ', representada por ' . e($phAdmin) : '')
                    . ', hace constar que el ' . $propDesc
                    . ', de propiedad de ' . $subIdLine
                    . ', se encuentra <strong>A PAZ Y SALVO POR CONCEPTO DE EXPENSAS COMUNES ORDINARIAS, EXTRAORDINARIAS, INTERESES DE MORA Y SANCIONES PECUNIARIAS</strong> hasta el <strong>' . e($periodTo ?: $issuedDateStr) . '</strong>.</p>';
                $html .= '<p>Esta certificación se expide para efectos notariales, de escrituración pública, transferencia de dominio o trámites bancarios, en concordancia con lo dispuesto en el <strong>artículo 29 de la Ley 675 de 2001</strong> (solidaridad en el pago de expensas comunes entre propietario anterior y nuevo propietario) y el <strong>Decreto 960 de 1970</strong>.'
                    . ($validUntilStr !== '' ? ' Vigencia del paz y salvo: hasta el <strong>' . e($validUntilStr) . '</strong>.' : '') . '</p>';
                break;

            case 'certificacion_ingresos_canones':
                $certPerspective = trim((string) ($det['cert_perspective'] ?? '')) ?: 'Propietario (Ingresos recibidos por arrendamiento)';
                $html .= '<p style="text-align:center;font-weight:800;margin-bottom:12px;">CERTIFICA PARA FINES TRIBUTARIOS Y FINANCIEROS QUE:</p>';
                $html .= '<p>' . $introAgency . ' certifica que ' . $subIdLine
                    . ', en su condición de <strong>' . e($certPerspective) . '</strong> respecto del ' . $propDesc
                    . ($contractCode !== '' ? ' (Contrato No. <strong>' . e($contractCode) . '</strong>)' : '')
                    . ', registra durante el período comprendido entre el <strong>' . e($periodFrom ?: '01 de enero de ' . date('Y')) . '</strong> y el <strong>' . e($periodTo ?: $issuedDateStr) . '</strong> los siguientes valores certificados:</p>';
                $html .= '<table style="width:100%;border-collapse:collapse;margin:12px 0;font-size:9.5pt;">'
                    . '<tr><td style="border:1px solid #cbd5e1;padding:6px 9px;background:#f0fdf4;font-weight:700;width:44%;">Canon Mensual de Referencia</td><td style="border:1px solid #cbd5e1;padding:6px 9px;font-weight:700;">' . ($canonVal > 0 ? e(LegalTemplateEngine::copToWords($canonVal)) : 'Según liquidación anexa') . '</td></tr>'
                    . '<tr><td style="border:1px solid #cbd5e1;padding:6px 9px;background:#f0fdf4;font-weight:700;">Valor Total Certificado en el Período</td><td style="border:1px solid #cbd5e1;padding:6px 9px;font-weight:800;color:#14532d;">' . ($totalVal > 0 ? e(LegalTemplateEngine::copToWords($totalVal)) : ($canonVal > 0 ? e(LegalTemplateEngine::copToWords($canonVal)) : 'Consultar extracto')) . '</td></tr>'
                    . ($commVal > 0 ? '<tr><td style="border:1px solid #cbd5e1;padding:6px 9px;background:#f0fdf4;font-weight:700;">Comisión de Administración Descontada</td><td style="border:1px solid #cbd5e1;padding:6px 9px;">' . e(LegalTemplateEngine::copToWords($commVal)) . '</td></tr>' : '')
                    . '</table>';
                $html .= '<p>La presente certificación se expide con destino a entidades financieras, aseguradoras o soporte informativo ante la DIAN conforme al <strong>Estatuto Tributario Nacional</strong> y el <strong>Decreto 1625 de 2016</strong>, sin que sustituya la factura electrónica ni la declaración tributaria propia del contribuyente.</p>';
                break;

            case 'constancia_visita_corretaje':
                $visitDt = trim((string) ($det['visit_datetime'] ?? '')) ?: ($issuedDateStr . ' · ' . date('h:i A'));
                $advisorName = trim((string) ($det['advisor_name'] ?? '')) ?: $agencyRep;
                $html .= '<p>' . $introAgency . ' y el(la) visitante ' . $subIdLine . ', dejan constancia expresa de que el día <strong>' . e($visitDt) . '</strong>, por gestión e intermediación directa de <strong>' . e($agencyName) . '</strong> (asesor asignado: <strong>' . e($advisorName) . '</strong>), se realizó visita presencial y presentación comercial del ' . $propDesc . '.</p>';
                $html .= '<p><strong>PROTECCIÓN DE CORRETAJE (ARTS. 1340–1346 CÓDIGO DE COMERCIO):</strong> El(la) visitante reconoce que el inmueble fue conocido y presentado por intermedio de <strong>' . e($agencyName) . '</strong>. En caso de celebrar directa o indirectamente (por sí, cónyuge, familiar o sociedad vinculada) negocio jurídico de compraventa, arrendamiento o permuta sobre el citado inmueble dentro de los doce (12) meses siguientes, reconoce la intermediación efectiva de la inmobiliaria para todos los efectos legales del artículo 1341 del Código de Comercio. Asimismo autoriza el tratamiento de datos personales conforme a la <strong>Ley 1581 de 2012</strong>.</p>';
                break;

            case 'constancia_administracion_vigente':
                $mandateType = trim((string) ($det['mandate_type'] ?? '')) ?: 'Administración Integral de Arrendamiento y Gestión Inmobiliaria';
                $html .= '<p style="text-align:center;font-weight:800;margin-bottom:12px;">HACE CONSTAR QUE:</p>';
                $html .= '<p>' . $introAgency . ' certifica que a la fecha cuenta con autorización, consignación y/o mandato vigente de <strong>' . e($mandateType) . '</strong>'
                    . ($contractCode !== '' ? ' (Contrato No. <strong>' . e($contractCode) . '</strong>)' : '')
                    . ', otorgado por ' . $subIdLine . ' en calidad de propietario(a) del ' . $propDesc . '.</p>';
                $html .= '<p>En virtud de dicho mandato (<strong>Art. 2142 Código Civil</strong> y <strong>Arts. 1262 y 1340 Código de Comercio</strong>), <strong>' . e($agencyName) . '</strong> se encuentra facultada para promocionar el inmueble, gestionar visitas, celebrar y administrar contratos de arrendamiento, recibir pagos autorizados, tramitar requerimientos ante empresas de servicios públicos domiciliarios'
                    . ($hasPh ? ' y representar al propietario en gestiones operativas ante la administración de la Propiedad Horizontal (Ley 675 de 2001)' : '') . '.</p>';
                break;

            case 'notificacion_preaviso_canon':
                $noticeMode = trim((string) ($det['notice_mode'] ?? '')) ?: 'Incremento Anual de Canon de Arrendamiento (IPC DANE — Art. 20 Ley 820 de 2003)';
                $ipcPct = trim((string) ($det['ipc_pct'] ?? '')) ?: '5.10';
                $newCanon = self::parseMoney($det['new_canon'] ?? 0);
                if ($newCanon <= 0 && $canonVal > 0 && is_numeric($ipcPct)) {
                    $newCanon = round($canonVal * (1 + ((float) $ipcPct / 100)));
                }
                $effectiveDate = !empty($det['effective_date']) ? self::formatDateEs($det['effective_date']) : ($periodTo ?: $issuedDateStr);

                $html .= '<p><strong>ASUNTO: ' . e(mb_strtoupper($noticeMode, 'UTF-8')) . '</strong></p>';
                $html .= '<p>Respetado(a) ' . $subIdLine . $codClause . ':</p>';
                $html .= '<p>' . $introAgency . ' en calidad de arrendador/administrador del ' . $propDesc
                    . ($contractCode !== '' ? ' (Contrato No. <strong>' . e($contractCode) . '</strong>)' : '')
                    . ', le comunica formalmente la presente <strong>' . e($noticeMode) . '</strong>, la cual surtirá plenos efectos a partir del <strong>' . e($effectiveDate) . '</strong>.</p>';

                if (stripos($noticeMode, 'Incremento') !== false || stripos($noticeMode, 'IPC') !== false) {
                    $html .= '<p>De conformidad con lo establecido en el <strong>artículo 20 de la Ley 820 de 2003</strong> (o la cláusula de reajuste pactada para local comercial), cumplidos doce (12) meses de ejecución del contrato el canon mensual actual'
                        . ($canonVal > 0 ? ' de <strong>' . e(LegalTemplateEngine::formatCop($canonVal)) . '</strong>' : '')
                        . ' se reajustará en el <strong>' . e($ipcPct) . '%</strong> (IPC certificado por el DANE), quedando fijado en la suma mensual de <strong>' . ($newCanon > 0 ? e(LegalTemplateEngine::copToWords($newCanon)) : '[NUEVO CANON MENSUAL]') . '</strong> a partir del <strong>' . e($effectiveDate) . '</strong>.</p>';
                } else {
                    $html .= '<p>La presente notificación de terminación / no prórroga se realiza con la antelación legal obligatoria (mínimo tres [3] meses para vivienda urbana según los <strong>artículos 22 y 24 de la Ley 820 de 2003</strong>, o seis [6] meses para locales comerciales con más de dos años conforme al <strong>artículo 520 del Código de Comercio</strong>), solicitando coordinar oportunamente la entrega material, el acta de inventario y los paz y salvos de servicios públicos'
                        . ($hasPh ? ' y de la Propiedad Horizontal (Ley 675 de 2001)' : '') . '.</p>';
                }
                break;

            case 'paz_salvo_honorarios_servicio':
                $srvName = trim((string) ($det['service_name'] ?? '')) ?: 'Servicios Inmobiliarios / Profesionales';
                $paidVal = $totalVal > 0 ? $totalVal : ($commVal > 0 ? $commVal : $canonVal);
                $html .= '<p style="text-align:center;font-weight:800;margin-bottom:12px;">CERTIFICA PAZ Y SALVO DE HONORARIOS Y SERVICIOS:</p>';
                $html .= '<p>' . $introAgency . ' certifica que ' . $subIdLine
                    . ', se encuentra <strong>A PAZ Y SALVO POR TODO CONCEPTO</strong> respecto a los honorarios, comisiones y/o prestación del servicio de <strong>' . e($srvName) . '</strong>'
                    . ($contractCode !== '' ? ' (Contrato / Radicado No. <strong>' . e($contractCode) . '</strong>)' : '')
                    . ($propAddr !== '[DIRECCIÓN DEL INMUEBLE]' ? ', vinculado al ' . $propDesc : '')
                    . ($paidVal > 0 ? ', por un valor total cancelado de <strong>' . e(LegalTemplateEngine::copToWords($paidVal)) . '</strong>' : '')
                    . '.</p>';
                $html .= '<p>En consecuencia, las partes declaran extinguidas las obligaciones económicas causadas por la gestión o servicio ejecutado conforme a los <strong>artículos 1625 y 2063–2069 del Código Civil</strong>, el Código de Comercio y demás normas concordantes.</p>';
                break;

            default:
                $customTopic = trim((string) ($det['custom_body_note'] ?? '')) ?: 'se encuentra al día en sus obligaciones y trámites administrativos ante nuestra entidad inmobiliaria.';
                $html .= '<p style="text-align:center;font-weight:800;margin-bottom:12px;">HACE CONSTAR QUE:</p>';
                $html .= '<p>' . $introAgency . ' certifica que ' . $subIdLine . $codClause
                    . ($propAddr !== '[DIRECCIÓN DEL INMUEBLE]' ? ', en relación con el ' . $propDesc . ', ' : ', ')
                    . e($customTopic) . '</p>';
                break;
        }

        $extraObs = trim((string) ($input['observations'] ?? ''));
        if ($extraObs !== '') {
            $html .= '<p><strong>OBSERVACIONES / SALVEDADES ESPECÍFICAS:</strong> ' . nl2br(e($extraObs)) . '</p>';
        }

        $html .= '<p>La presente constancia se expide en la ciudad de <strong>' . e($cityIssued) . '</strong>, el <strong>' . e($issuedDateStr) . '</strong>, a solicitud del interesado'
            . ($validUntilStr !== '' ? ', con vigencia sugerida hasta el <strong>' . e($validUntilStr) . '</strong>' : '')
            . '. Para validar su autenticidad puede escanear el código QR impreso al pie o comunicarse a ' . e($agencyPhone) . ' / ' . e($agencyEmail) . '.</p>';

        return $html;
    }

    protected static function buildVerificationChecklistTable(array $chk, bool $hasPh, string $inventoryCode, string $phName, string $phAdmin): string
    {
        $rows = [
            ['Cánones de arrendamiento al día', !empty($chk['canons_ok']) ? 'VERIFICADO · AL DÍA' : 'Pendiente / No aplica'],
            ['Servicios públicos domiciliarios (Ley 142/1994 · Art. 15 Ley 820)', !empty($chk['services_ok']) ? 'VERIFICADO · AL DÍA' : 'Con reserva de último ciclo'],
            ['Acta de inventario y estado locativo del inmueble', !empty($chk['inventory_ok']) ? ('VERIFICADO A SATISFACCIÓN' . ($inventoryCode !== '' ? ' (' . $inventoryCode . ')' : '')) : 'En verificación'],
            ['Entrega de llaves y cerraduras completas', !empty($chk['keys_ok']) ? 'RECIBIDAS COMPLETAS' : 'Pendiente / No aplica'],
            ['Liberación de póliza / afianzadora / deudor solidario', !empty($chk['policy_ok']) ? 'AUTORIZADA / AL DÍA' : 'No aplica'],
        ];

        if ($hasPh) {
            $rows[] = [
                'Cuotas de administración Propiedad Horizontal (Ley 675/2001)' . ($phName !== '' ? ' · ' . $phName : ''),
                !empty($chk['ph_admin_ok']) ? 'VERIFICADO · PAZ Y SALVO P.H.' : 'Pendiente verificación copropiedad',
            ];
            $rows[] = [
                'Multas de convivencia, daños zonas comunes y tags/controles P.H.',
                !empty($chk['ph_fines_ok']) ? 'SIN NOVEDADES · DEVUELTOS' : 'En verificación copropiedad',
            ];
        } else {
            $rows[] = [
                'Régimen de Propiedad Horizontal',
                'NO APLICA (Inmueble independiente SIN P.H.)',
            ];
        }

        $html = '<table style="width:100%;border-collapse:collapse;margin:12px 0;font-size:9pt;">'
            . '<thead><tr>'
            . '<th style="border:1px solid #cbd5e1;padding:6px 9px;background:#0f291e;color:#ffffff;text-align:left;">Concepto Verificado</th>'
            . '<th style="border:1px solid #cbd5e1;padding:6px 9px;background:#0f291e;color:#ffffff;text-align:left;width:38%;">Estado de Verificación</th>'
            . '</tr></thead><tbody>';

        foreach ($rows as $r) {
            $isOk = strpos($r[1], 'VERIFICADO') !== false || strpos($r[1], 'RECIBIDAS') !== false || strpos($r[1], 'AUTORIZADA') !== false || strpos($r[1], 'SIN NOVEDADES') !== false;
            $stColor = $isOk ? '#166534' : '#475569';
            $html .= '<tr>'
                . '<td style="border:1px solid #cbd5e1;padding:5px 9px;">' . e($r[0]) . '</td>'
                . '<td style="border:1px solid #cbd5e1;padding:5px 9px;font-weight:800;color:' . $stColor . ';">' . e($r[1]) . '</td>'
                . '</tr>';
        }
        $html .= '</tbody></table>';

        // Si el inmueble tiene servicios públicos domiciliarios cargados desde property_public_services
        $pubServices = is_array($chk['public_services'] ?? null) ? $chk['public_services'] : [];
        if (!empty($pubServices)) {
            $html .= '<p style="margin:8px 0 4px;font-size:9.2pt;"><strong>Detalle de Servicios Públicos Domiciliarios Relacionados al Inmueble:</strong></p>'
                . '<table style="width:100%;border-collapse:collapse;margin:0 0 12px;font-size:8.6pt;">'
                . '<thead><tr>'
                . '<th style="border:1px solid #cbd5e1;padding:4px 8px;background:#f0fdf4;color:#14532d;text-align:left;">Servicio</th>'
                . '<th style="border:1px solid #cbd5e1;padding:4px 8px;background:#f0fdf4;color:#14532d;text-align:left;">Empresa Prestadora</th>'
                . '<th style="border:1px solid #cbd5e1;padding:4px 8px;background:#f0fdf4;color:#14532d;text-align:left;">Código / Cuenta / NIC</th>'
                . '<th style="border:1px solid #cbd5e1;padding:4px 8px;background:#f0fdf4;color:#14532d;text-align:left;">Estado / Lectura</th>'
                . '</tr></thead><tbody>';
            foreach ($pubServices as $ps) {
                $sType = trim((string) ($ps['type_label'] ?? $ps['service_type'] ?? 'Servicio'));
                $sComp = trim((string) ($ps['provider_name'] ?? '—'));
                $sCode = trim((string) ($ps['account_code'] ?? '—'));
                $sStat = trim((string) ($ps['status'] ?? 'Al día'));
                $html .= '<tr>'
                    . '<td style="border:1px solid #cbd5e1;padding:4px 8px;font-weight:700;">' . e($sType) . '</td>'
                    . '<td style="border:1px solid #cbd5e1;padding:4px 8px;">' . e($sComp) . '</td>'
                    . '<td style="border:1px solid #cbd5e1;padding:4px 8px;font-family:monospace;">' . e($sCode) . '</td>'
                    . '<td style="border:1px solid #cbd5e1;padding:4px 8px;color:#166534;font-weight:700;">' . e($sStat) . '</td>'
                    . '</tr>';
            }
            $html .= '</tbody></table>';
        }

        return $html;
    }

    public static function formatDateEs($date): string
    {
        if (empty($date)) {
            return '';
        }
        try {
            $c = Carbon::parse($date);
            $months = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
            return $c->format('d') . ' de ' . $months[((int) $c->format('n')) - 1] . ' de ' . $c->format('Y');
        } catch (\Throwable $e) {
            return (string) $date;
        }
    }

    public static function parseMoney($raw): float
    {
        if (is_numeric($raw)) return (float) $raw;
        $clean = preg_replace('/[^0-9,\.]/', '', (string) $raw);
        if (!$clean) return 0.0;
        if (substr_count($clean, '.') > 1 && strpos($clean, ',') === false) {
            $clean = str_replace('.', '', $clean);
        } elseif (strpos($clean, '.') !== false && strpos($clean, ',') !== false) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (strpos($clean, ',') !== false) {
            $clean = str_replace(',', '.', $clean);
        } elseif (preg_match('/^\d+\.\d{3}$/', $clean)) {
            $clean = str_replace('.', '', $clean);
        }
        return (float) $clean;
    }
}
