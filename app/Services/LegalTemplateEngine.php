<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\LegalContract;
use App\Models\Property;
use Carbon\Carbon;

class LegalTemplateEngine
{
    /**
     * Catálogo estructurado de variables dinámicas disponibles para clic-e-insertar en el editor.
     * Conectado al Centro Maestro de Variables Dinámicas Multi-Módulo (incluye personalizadas + todos los módulos).
     */
    public static function standardVariableGroups(?string $targetModule = 'juridica'): array
    {
        if (class_exists(DynamicVariableService::class)) {
            $dynamicGroups = DynamicVariableService::groupedForModule($targetModule);
            if (!empty($dynamicGroups)) {
                return $dynamicGroups;
            }
        }

        return [
            'Inmobiliaria / Agencia' => [
                ['key' => 'agencia.nombre', 'label' => 'Razón social agencia'],
                ['key' => 'agencia.nit', 'label' => 'NIT agencia'],
                ['key' => 'agencia.representante', 'label' => 'Representante legal'],
                ['key' => 'agencia.direccion', 'label' => 'Dirección oficina'],
                ['key' => 'agencia.ciudad', 'label' => 'Ciudad sede'],
                ['key' => 'agencia.telefono', 'label' => 'Teléfono / WhatsApp'],
                ['key' => 'agencia.email', 'label' => 'Correo corporativo'],
                ['key' => 'agencia.banco', 'label' => 'Banco recaudador'],
                ['key' => 'agencia.tipo_cuenta', 'label' => 'Tipo de cuenta'],
                ['key' => 'agencia.numero_cuenta', 'label' => 'Número de cuenta'],
            ],
            'Inmueble (BD Propiedades)' => [
                ['key' => 'inmueble.codigo', 'label' => 'Código inmueble'],
                ['key' => 'inmueble.titulo', 'label' => 'Título inmueble'],
                ['key' => 'inmueble.categoria', 'label' => 'Tipo (Casa, Apto, Lote...)'],
                ['key' => 'inmueble.direccion', 'label' => 'Dirección completa'],
                ['key' => 'inmueble.barrio', 'label' => 'Barrio / Sector'],
                ['key' => 'inmueble.ciudad', 'label' => 'Ciudad'],
                ['key' => 'inmueble.departamento', 'label' => 'Departamento'],
                ['key' => 'inmueble.estrato', 'label' => 'Estrato'],
                ['key' => 'inmueble.area_total', 'label' => 'Área total (m²)'],
                ['key' => 'inmueble.area_construida', 'label' => 'Área construida (m²)'],
                ['key' => 'inmueble.matricula', 'label' => 'Matrícula inmobiliaria'],
                ['key' => 'inmueble.ficha_catastral', 'label' => 'Cédula / Ficha catastral'],
                ['key' => 'inmueble.linderos', 'label' => 'Linderos / Tradición'],
                ['key' => 'inmueble.copropiedad', 'label' => 'Copropiedad / P.H. (Ley 675)'],
                ['key' => 'inmueble.ph_nit', 'label' => 'NIT Copropiedad P.H.'],
                ['key' => 'inmueble.ph_administrador', 'label' => 'Administrador(a) P.H.'],
                ['key' => 'inmueble.ph_telefono', 'label' => 'Teléfono Administración P.H.'],
                ['key' => 'inmueble.ph_correo', 'label' => 'Correo Administración P.H.'],
            ],
            'Parte Principal (Propietario / Vendedor / Arrendador / Solicitante)' => [
                ['key' => 'parte1.rol', 'label' => 'Rol contractual'],
                ['key' => 'parte1.nombre', 'label' => 'Nombre completo'],
                ['key' => 'parte1.tipo_documento', 'label' => 'Tipo documento'],
                ['key' => 'parte1.documento', 'label' => 'Número documento'],
                ['key' => 'parte1.expedicion', 'label' => 'Lugar expedición'],
                ['key' => 'parte1.telefono', 'label' => 'Celular / Teléfono'],
                ['key' => 'parte1.email', 'label' => 'Correo electrónico'],
                ['key' => 'parte1.direccion', 'label' => 'Dirección notificación'],
            ],
            'Contraparte (Comprador / Arrendatario / Cliente)' => [
                ['key' => 'parte2.rol', 'label' => 'Rol contractual'],
                ['key' => 'parte2.nombre', 'label' => 'Nombre completo'],
                ['key' => 'parte2.tipo_documento', 'label' => 'Tipo documento'],
                ['key' => 'parte2.documento', 'label' => 'Número documento'],
                ['key' => 'parte2.expedicion', 'label' => 'Lugar expedición'],
                ['key' => 'parte2.telefono', 'label' => 'Celular / Teléfono'],
                ['key' => 'parte2.email', 'label' => 'Correo electrónico'],
                ['key' => 'parte2.direccion', 'label' => 'Dirección notificación'],
            ],
            'Codeudor / Deudor Solidario' => [
                ['key' => 'codeudor.nombre', 'label' => 'Nombre completo'],
                ['key' => 'codeudor.tipo_documento', 'label' => 'Tipo documento'],
                ['key' => 'codeudor.documento', 'label' => 'Número documento'],
                ['key' => 'codeudor.telefono', 'label' => 'Teléfono'],
                ['key' => 'codeudor.email', 'label' => 'Correo electrónico'],
                ['key' => 'codeudor.direccion', 'label' => 'Dirección'],
            ],
            'Condiciones Económicas y Términos' => [
                ['key' => 'contrato.codigo', 'label' => 'Código radicado contrato'],
                ['key' => 'contrato.valor', 'label' => 'Valor principal ($)'],
                ['key' => 'contrato.valor_letras', 'label' => 'Valor principal en letras COP'],
                ['key' => 'contrato.comision', 'label' => 'Valor honorarios/comisión ($)'],
                ['key' => 'contrato.comision_letras', 'label' => 'Comisión en letras COP'],
                ['key' => 'contrato.porcentaje_comision', 'label' => '% Comisión'],
                ['key' => 'contrato.arras', 'label' => 'Valor arras ($)'],
                ['key' => 'contrato.arras_letras', 'label' => 'Arras en letras COP'],
                ['key' => 'contrato.forma_pago', 'label' => 'Forma de pago'],
                ['key' => 'contrato.notaria', 'label' => 'Notaría designada'],
                ['key' => 'contrato.fecha_escritura', 'label' => 'Fecha escrituración'],
                ['key' => 'contrato.fecha_inicio', 'label' => 'Fecha inicio'],
                ['key' => 'contrato.fecha_fin', 'label' => 'Fecha terminación'],
                ['key' => 'contrato.duracion_meses', 'label' => 'Duración (meses)'],
                ['key' => 'contrato.dia_pago', 'label' => 'Día límite pago mensual'],
                ['key' => 'contrato.administracion', 'label' => 'Cuota administración ($)'],
                ['key' => 'contrato.destinacion', 'label' => 'Destinación (Vivienda/Comercial)'],
                ['key' => 'contrato.aseguradora', 'label' => 'Aseguradora / Afianzadora'],
                ['key' => 'contrato.poliza', 'label' => 'Número de póliza'],
                ['key' => 'contrato.exclusividad', 'label' => 'Exclusividad corretaje'],
                ['key' => 'contrato.modalidad', 'label' => 'Modalidad operación'],
                ['key' => 'contrato.vigencia_dias', 'label' => 'Vigencia (días)'],
                ['key' => 'contrato.categoria_avaluo', 'label' => 'Categoría Avalúo (Dec. 556/2014)'],
                ['key' => 'contrato.finalidad_avaluo', 'label' => 'Finalidad del avalúo'],
                ['key' => 'contrato.anticipo_pct', 'label' => '% Anticipo avalúo'],
                ['key' => 'contrato.plazo_entrega', 'label' => 'Plazo entrega (días hábiles)'],
                ['key' => 'contrato.fecha_inspeccion', 'label' => 'Fecha visita técnica'],
                ['key' => 'contrato.raa_numero', 'label' => 'Registro R.A.A. / A.N.A.'],
                ['key' => 'contrato.servicio_nombre', 'label' => 'Nombre del servicio profesional'],
                ['key' => 'contrato.servicio_categoria', 'label' => 'Categoría del servicio'],
                ['key' => 'contrato.servicio_modalidad', 'label' => 'Modalidad de ejecución del servicio'],
                ['key' => 'contrato.servicio_alcance', 'label' => 'Alcance técnico del servicio'],
                ['key' => 'contrato.servicio_entregables', 'label' => 'Entregables / productos pactados'],
                ['key' => 'contrato.servicio_lugar', 'label' => 'Lugar de prestación del servicio'],
                ['key' => 'contrato.servicio_garantia', 'label' => 'Garantía de calidad del servicio'],
                ['key' => 'contrato.servicio_seguridad_social', 'label' => 'Seguridad social / PILA / ARL'],
                ['key' => 'contrato.servicio_clausula_penal', 'label' => '% Cláusula penal servicio'],
                ['key' => 'contrato.servicio_comision_modalidad', 'label' => 'Esquema comisión servicio (%/Fijo/Mixta)'],
                ['key' => 'contrato.servicio_comision_fija', 'label' => 'Comisión fija servicio ($)'],
                ['key' => 'contrato.servicio_comision_quien_paga', 'label' => 'Parte obligada a pagar comisión'],
                ['key' => 'contrato.servicio_comision_detalle', 'label' => 'Detalle legal completo de comisión'],
                ['key' => 'contrato.servicio_neto_contratista', 'label' => 'Valor neto contratista ($)'],
            ],
            'Fechas del Sistema' => [
                ['key' => 'fecha.hoy', 'label' => 'Fecha actual (dd/mm/aaaa)'],
                ['key' => 'fecha.hoy_letras', 'label' => 'Fecha formal en letras'],
                ['key' => 'fecha.anio', 'label' => 'Año actual'],
            ],
        ];
    }

    /**
     * Extrae todas las variables {{clave}} presentes en un texto HTML de plantilla.
     */
    public static function extractVariables(?string $html): array
    {
        if (empty($html)) {
            return [];
        }
        preg_match_all('/\{\{\s*([a-zA-Z0-9_\.\-]+)\s*\}\}/', $html, $matches);
        $keys = array_values(array_unique($matches[1] ?? []));

        $flatLabels = [];
        foreach (self::standardVariableGroups() as $group => $items) {
            foreach ($items as $it) {
                $flatLabels[$it['key']] = ['label' => $it['label'], 'group' => $group];
            }
        }

        $result = [];
        foreach ($keys as $k) {
            $meta = $flatLabels[$k] ?? [
                'label' => ucfirst(str_replace(['.', '_', '-'], ' ', $k)),
                'group' => 'Personalizadas',
            ];
            $type = 'text';
            if (strpos($k, 'fecha') !== false) {
                $type = 'date';
            } elseif (strpos($k, 'valor') !== false || strpos($k, 'comision') !== false || strpos($k, 'arras') !== false || strpos($k, 'administracion') !== false) {
                $type = strpos($k, 'letras') !== false ? 'text' : 'currency';
            } elseif (strpos($k, 'email') !== false) {
                $type = 'email';
            }
            $result[] = [
                'key' => $k,
                'label' => $meta['label'],
                'group' => $meta['group'],
                'type' => $type,
                'required' => true,
            ];
        }
        return $result;
    }

    /**
     * Construye el diccionario completo de valores para compilar una plantilla desde un Contrato.
     */
    public static function buildContextFromContract(LegalContract $contract, ?Agency $agency = null, ?Property $property = null, bool $includeUniversal = true): array
    {
        $safe = function (callable $fn, $default = '') {
            try {
                $val = $fn();
                return ($val !== null && $val !== '') ? $val : $default;
            } catch (\Throwable $e) {
                return $default;
            }
        };

        $agency = $agency ?: $safe(fn() => $contract->agency, null) ?: $safe(fn() => Agency::where('active', 'Si')->orWhere('id', 1)->first(), null);
        $property = $property ?: $safe(fn() => $contract->property, null);
        $service = $safe(fn() => $contract->service, null);
        if (!$service && !empty($contract->service_id)) {
            $service = $safe(fn() => \App\Models\Service::with('type_service')->find($contract->service_id), null);
        }
        $parties = $contract->partiesArray();
        $fin = $contract->financialArray();
        if (!$service && !empty($fin['service_id'])) {
            $service = $safe(fn() => \App\Models\Service::with('type_service')->find((int) $fin['service_id']), null);
        }
        $custom = $contract->variablesArray();

        $baseUniversal = [];
        if ($includeUniversal && class_exists(DynamicVariableService::class)) {
            $baseUniversal = DynamicVariableService::buildContext([
                'agency' => $agency,
                'property' => $property,
            ]);
        }

        $p1 = $parties['primary'] ?? [];
        $p2 = $parties['secondary'] ?? [];
        $gu = $parties['guarantor'] ?? [];

        $amount = (float) ($contract->amount ?? 0);
        $comm = (float) ($contract->commission_amount ?? 0);
        $arras = (float) ($fin['arras_amount'] ?? 0);
        $adminFee = (float) ($fin['admin_fee'] ?? 0);

        $cityName = $safe(fn() => optional(optional($agency)->city)->city_name, 'Ibagué');
        $propCity = $safe(fn() => optional(optional($property)->city)->city_name, $cityName);
        $propState = $safe(fn() => optional(optional($property)->state)->state_name, 'Tolima');
        $propNeighborhood = $safe(fn() => optional(optional($property)->neighborhoodByCode)->neighborhood_name, '')
            ?: $safe(fn() => optional(optional($property)->neighborhood)->neighborhood_name, '')
            ?: ($fin['property_neighborhood'] ?? '');

        $now = Carbon::now();
        $ctx = [
            // Agencia
            'agencia.nombre' => $safe(fn() => optional($agency)->name, 'Consulta Mis Inmuebles S.A.S.'),
            'agencia.nit' => $safe(fn() => optional($agency)->nit, '901.575.056-8'),
            'agencia.representante' => $safe(fn() => optional(optional($agency)->ceo)->fullname, 'Fernando Andrés Pérez Alarcón'),
            'agencia.direccion' => $safe(fn() => optional($agency)->address, 'Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola'),
            'agencia.ciudad' => $cityName,
            'agencia.telefono' => $safe(fn() => optional($agency)->phone, '+57 320 305 2255'),
            'agencia.email' => $safe(fn() => optional($agency)->email, 'info@consultamisinmuebles.com'),
            'agencia.banco' => $safe(fn() => optional(optional($agency)->bank)->name, 'Bancolombia'),
            'agencia.tipo_cuenta' => $safe(fn() => optional(optional($agency)->type_account_bank)->name, 'Cuenta de Ahorros'),
            'agencia.numero_cuenta' => $safe(fn() => optional($agency)->account_number, 'Consultar cuenta oficial'),

            // Inmueble
            'inmueble.codigo' => $safe(fn() => optional($property)->code, $fin['property_code'] ?? ''),
            'inmueble.titulo' => $safe(fn() => optional($property)->title, $fin['property_title'] ?? ''),
            'inmueble.categoria' => $safe(fn() => optional(optional($property)->category)->name, $fin['property_category'] ?? 'Inmueble'),
            'inmueble.direccion' => ($fin['property_address'] ?? '') !== '' ? $fin['property_address'] : $safe(fn() => optional($property)->address, ''),
            'inmueble.barrio' => $propNeighborhood,
            'inmueble.ciudad' => $propCity,
            'inmueble.departamento' => $propState,
            'inmueble.estrato' => $safe(fn() => optional(optional($property)->stratum)->name, $fin['property_stratum'] ?? ''),
            'inmueble.area_total' => (optional($property)->total_area ?: optional($property)->area) ? ((optional($property)->total_area ?: optional($property)->area) . ' m²') : ($fin['property_area'] ?? ''),
            'inmueble.area_construida' => optional($property)->built_area ? ($property->built_area . ' m²') : '',
            'inmueble.matricula' => ($fin['property_matricula'] ?? '') !== '' ? $fin['property_matricula'] : $safe(fn() => optional($property)->enrollment, ''),
            'inmueble.ficha_catastral' => $fin['property_cadastral'] ?? '',
            'inmueble.linderos' => $fin['property_boundaries'] ?? 'Los contenidos en la escritura pública de adquisición y el certificado de tradición y libertad anexo.',
            'inmueble.copropiedad' => $safe(fn() => optional($property && method_exists($property, 'resolvedCopropiedad') ? $property->resolvedCopropiedad() : null)->complex_name, $fin['ph_name'] ?? ''),
            'inmueble.ph_nit' => $safe(fn() => optional($property && method_exists($property, 'resolvedCopropiedad') ? $property->resolvedCopropiedad() : null)->nit, $fin['ph_nit'] ?? ''),
            'inmueble.ph_administrador' => $safe(fn() => optional($property && method_exists($property, 'resolvedCopropiedad') ? $property->resolvedCopropiedad() : null)->admin_name, $fin['ph_admin_name'] ?? ''),
            'inmueble.ph_telefono' => $safe(fn() => optional($property && method_exists($property, 'resolvedCopropiedad') ? $property->resolvedCopropiedad() : null)->admin_phone, ''),
            'inmueble.ph_correo' => $safe(fn() => optional($property && method_exists($property, 'resolvedCopropiedad') ? $property->resolvedCopropiedad() : null)->admin_email, ''),

            // Parte 1
            'parte1.rol' => $p1['role'] ?? 'PARTE PRINCIPAL',
            'parte1.nombre' => $p1['name'] ?? '',
            'parte1.tipo_documento' => $p1['doc_type'] ?? 'C.C.',
            'parte1.documento' => $p1['doc_number'] ?? '',
            'parte1.expedicion' => $p1['expedition'] ?? $cityName,
            'parte1.telefono' => $p1['phone'] ?? '',
            'parte1.email' => $p1['email'] ?? '',
            'parte1.direccion' => $p1['address'] ?? '',

            // Parte 2
            'parte2.rol' => $p2['role'] ?? 'CONTRAPARTE',
            'parte2.nombre' => $p2['name'] ?? '',
            'parte2.tipo_documento' => $p2['doc_type'] ?? 'C.C.',
            'parte2.documento' => $p2['doc_number'] ?? '',
            'parte2.expedicion' => $p2['expedition'] ?? $cityName,
            'parte2.telefono' => $p2['phone'] ?? '',
            'parte2.email' => $p2['email'] ?? '',
            'parte2.direccion' => $p2['address'] ?? '',

            // Codeudor
            'codeudor.nombre' => $gu['name'] ?? '',
            'codeudor.tipo_documento' => $gu['doc_type'] ?? 'C.C.',
            'codeudor.documento' => $gu['doc_number'] ?? '',
            'codeudor.telefono' => $gu['phone'] ?? '',
            'codeudor.email' => $gu['email'] ?? '',
            'codeudor.direccion' => $gu['address'] ?? '',

            // Contrato / Económicos
            'contrato.codigo' => $contract->code ?: 'BORRADOR',
            'contrato.valor' => self::formatCop($amount),
            'contrato.valor_letras' => self::copToWords($amount),
            'contrato.comision' => self::formatCop($comm),
            'contrato.comision_letras' => self::copToWords($comm),
            'contrato.porcentaje_comision' => isset($fin['commission_pct']) && $fin['commission_pct'] !== '' ? ($fin['commission_pct'] . '%') : '',
            'contrato.arras' => self::formatCop($arras),
            'contrato.arras_letras' => self::copToWords($arras),
            'contrato.forma_pago' => $fin['payment_method'] ?? 'Transferencia bancaria o cheque de gerencia',
            'contrato.notaria' => $fin['notary_name'] ?? ('Notaría del Círculo de ' . $cityName),
            'contrato.fecha_escritura' => self::formatDateEs($fin['deed_date'] ?? null),
            'contrato.fecha_inicio' => self::formatDateEs($contract->start_date),
            'contrato.fecha_fin' => self::formatDateEs($contract->end_date),
            'contrato.duracion_meses' => (string) ($fin['duration_months'] ?? '12'),
            'contrato.dia_pago' => (string) ($fin['payment_day'] ?? '5'),
            'contrato.administracion' => $adminFee > 0 ? self::formatCop($adminFee) : 'Incluida / No aplica',
            'contrato.destinacion' => $fin['destinacion'] ?? 'Vivienda Urbana (Ley 820 de 2003)',
            'contrato.aseguradora' => $fin['insurance_company'] ?? 'Aseguradora aliada',
            'contrato.poliza' => $fin['policy_number'] ?? 'En trámite',
            'contrato.exclusividad' => $fin['exclusivity'] ?? 'Consignación con Exclusividad',
            'contrato.modalidad' => $fin['operation_mode'] ?? 'Venta / Arriendo',
            'contrato.vigencia_dias' => (string) ($fin['validity_days'] ?? '180'),
            'contrato.categoria_avaluo' => $fin['appraisal_category'] ?? '1. Inmuebles Urbanos (Decreto 556 de 2014)',
            'contrato.finalidad_avaluo' => $fin['appraisal_purpose'] ?? 'Determinación de Valor Comercial',
            'contrato.anticipo_pct' => (string) ($fin['advance_pct'] ?? '50') . '%',
            'contrato.plazo_entrega' => (string) ($fin['delivery_days'] ?? '5'),
            'contrato.fecha_inspeccion' => self::formatDateEs($fin['inspection_date'] ?? $contract->start_date),
            'contrato.raa_numero' => $fin['raa_number'] ?? 'AVAL-R.A.A. / A.N.A. Vigente (Lonja Colombiana)',
            'contrato.servicio_nombre' => ($fin['service_name'] ?? '') !== '' ? $fin['service_name'] : $safe(fn() => optional($service)->name, $contract->title ?: 'Servicio Profesional'),
            'contrato.servicio_categoria' => ($fin['service_category'] ?? '') !== '' ? $fin['service_category'] : $safe(fn() => optional(optional($service)->type_service)->name, 'Servicios Profesionales'),
            'contrato.servicio_modalidad' => $fin['service_modality'] ?? 'Honorarios fijos por entregable / obra',
            'contrato.servicio_alcance' => ($fin['service_scope'] ?? '') !== '' ? $fin['service_scope'] : 'Ejecución integral del servicio contratado según propuesta técnica aprobada y estándares profesionales vigentes.',
            'contrato.servicio_entregables' => ($fin['service_deliverables'] ?? '') !== '' ? $fin['service_deliverables'] : 'Informe técnico / obra ejecutada a satisfacción y acta final de entrega.',
            'contrato.servicio_lugar' => ($fin['service_location'] ?? '') !== '' ? $fin['service_location'] : (($fin['property_address'] ?? '') !== '' ? $fin['property_address'] : ('Ciudad de ' . $cityName . ' / Modalidad acordada')),
            'contrato.servicio_garantia' => ($fin['service_warranty'] ?? '') !== '' ? $fin['service_warranty'] : 'Seis (6) meses calendario sobre calidad de mano de obra y/o soporte técnico',
            'contrato.servicio_seguridad_social' => ($fin['service_social_security'] ?? '') !== '' ? $fin['service_social_security'] : 'Aportes vigentes a Salud, Pensión y ARL a cargo exclusivo del contratista (Planilla PILA · Ley 1955 de 2019)',
            'contrato.servicio_clausula_penal' => (string) ($fin['service_penalty_pct'] ?? '20') . '%',
            'contrato.servicio_comision_modalidad' => self::serviceCommissionModeLabel($fin['service_commission_mode'] ?? null, $comm, (float) ($fin['commission_pct'] ?? 0)),
            'contrato.servicio_comision_fija' => self::formatCop((float) ($fin['service_commission_fixed'] ?? 0)),
            'contrato.servicio_comision_quien_paga' => ($fin['service_commission_payer'] ?? '') !== '' ? $fin['service_commission_payer'] : 'El Contratista / Prestador del Servicio (descuento sobre honorarios)',
            'contrato.servicio_comision_detalle' => self::buildServiceCommissionDetail($amount, $comm, $fin),
            'contrato.servicio_neto_contratista' => self::formatCop(self::computeServiceContractorNet($amount, $comm, $fin)),

            // Fechas
            'fecha.hoy' => $now->format('d/m/Y'),
            'fecha.hoy_letras' => self::formalDateWords($now),
            'fecha.anio' => $now->format('Y'),
        ];

        $ctx = array_merge($baseUniversal, $ctx);

        // Mezclar valores personalizados diligenciados por el abogado/usuario
        foreach ($custom as $k => $v) {
            if ($v !== null && trim((string) $v) !== '') {
                $ctx[$k] = (string) $v;
            }
        }

        return $ctx;
    }

    /**
     * Compila el HTML reemplazando todos los placeholders {{clave}}.
     */
    public static function compile(string $templateHtml, array $context, bool $highlightMissing = true): string
    {
        if (class_exists(DynamicVariableService::class)) {
            return DynamicVariableService::compile($templateHtml, $context, $highlightMissing);
        }

        return (string) preg_replace_callback('/\{\{\s*([a-zA-Z0-9_\.\-]+)\s*\}\}/', function ($m) use ($context, $highlightMissing) {
            $key = $m[1];
            $val = $context[$key] ?? null;
            if ($val !== null && trim((string) $val) !== '') {
                return e((string) $val);
            }
            if ($highlightMissing) {
                return '<span class="jur-var-missing" style="background:#fef3c7;color:#92400e;border:1px dashed #f59e0b;padding:1px 6px;border-radius:4px;font-weight:700;">[' . e($key) . ']</span>';
            }
            return '_______________________';
        }, $templateHtml);
    }

    public static function formatCop(float $value): string
    {
        return '$' . number_format($value, 0, ',', '.') . ' COP';
    }

    public static function serviceCommissionModeLabel(?string $mode, float $commAmount, float $pct): string
    {
        $map = [
            'porcentaje' => 'Porcentaje sobre el valor del servicio',
            'monto_fijo' => 'Monto fijo en pesos (COP)',
            'mixta' => 'Mixta (porcentaje + monto fijo)',
            'no_aplica' => 'Sin comisión / No aplica',
        ];
        if ($mode && isset($map[$mode])) {
            return $map[$mode];
        }
        if ($pct > 0 && $commAmount > 0) {
            return $map['porcentaje'];
        }
        return $commAmount > 0 ? $map['monto_fijo'] : $map['no_aplica'];
    }

    public static function computeServiceContractorNet(float $amount, float $comm, array $fin): float
    {
        $payer = (string) ($fin['service_commission_payer'] ?? '');
        if ($comm <= 0 || stripos($payer, 'Contratante / Cliente') !== false) {
            return max(0.0, $amount);
        }
        if (stripos($payer, '50%') !== false || stripos($payer, 'Partes iguales') !== false) {
            return max(0.0, $amount - ($comm / 2));
        }
        return max(0.0, $amount - $comm);
    }

    public static function buildServiceCommissionDetail(float $amount, float $comm, array $fin): string
    {
        $mode = (string) ($fin['service_commission_mode'] ?? '');
        $pct = (float) ($fin['commission_pct'] ?? 0);
        $fixed = (float) ($fin['service_commission_fixed'] ?? 0);
        $payer = trim((string) ($fin['service_commission_payer'] ?? 'El Contratista / Prestador del Servicio (descuento sobre honorarios)'));

        if ($mode === 'no_aplica' || ($comm <= 0 && $pct <= 0 && $fixed <= 0)) {
            return 'No aplica comisión de intermediación adicional';
        }

        if ($comm <= 0) {
            if ($mode === 'mixta') {
                $comm = round($amount * ($pct / 100)) + $fixed;
            } elseif ($mode === 'monto_fijo' && $fixed > 0) {
                $comm = $fixed;
            } elseif ($pct > 0) {
                $comm = round($amount * ($pct / 100));
            }
        }

        if ($mode === 'mixta' && $pct > 0 && $fixed > 0) {
            $desc = rtrim(rtrim(number_format($pct, 2, '.', ''), '0'), '.') . '% sobre el valor del servicio más un monto fijo de '
                . self::formatCop($fixed) . ', para un total de ' . self::copToWords($comm);
        } elseif ($mode === 'monto_fijo' || ($pct <= 0 && $comm > 0)) {
            $desc = 'monto fijo de ' . self::copToWords($comm);
        } else {
            $desc = rtrim(rtrim(number_format($pct, 2, '.', ''), '0'), '.') . '% sobre el valor del servicio, equivalente a ' . self::copToWords($comm);
        }

        return $desc . ', asumida por ' . $payer;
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

    public static function formalDateWords(Carbon $c): string
    {
        $months = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        $day = (int) $c->format('j');
        $year = (int) $c->format('Y');
        return 'a los ' . strtolower(self::intToWords($day)) . ' (' . $day . ') días del mes de ' . $months[((int) $c->format('n')) - 1] . ' del año ' . strtolower(self::intToWords($year)) . ' (' . $year . ')';
    }

    public static function copToWords(float $amount): string
    {
        $int = (int) round(abs($amount));
        if ($int === 0) {
            return 'CERO PESOS M/CTE ($0)';
        }
        $words = trim(self::intToWords($int));
        $suffix = ($int % 1000000 === 0 && $int >= 1000000) ? ' DE PESOS M/CTE' : ' PESOS M/CTE';
        return mb_strtoupper($words, 'UTF-8') . $suffix . ' ($' . number_format($int, 0, ',', '.') . ')';
    }

    public static function intToWords(int $n): string
    {
        if ($n === 0) return 'cero';
        if ($n < 0) return 'menos ' . self::intToWords(-$n);

        $units = ['', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve',
            'diez', 'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve',
            'veinte', 'veintiuno', 'veintidós', 'veintitrés', 'veinticuatro', 'veinticinco', 'veintiséis', 'veintisiete', 'veintiocho', 'veintinueve'];
        $tens = ['', '', 'veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'];
        $hundreds = ['', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'];

        $convertUnder1000 = function (int $num) use ($units, $tens, $hundreds): string {
            if ($num === 0) return '';
            if ($num === 100) return 'cien';
            $out = '';
            if ($num >= 100) {
                $out .= $hundreds[(int) floor($num / 100)] . ' ';
                $num %= 100;
            }
            if ($num > 0) {
                if ($num < 30) {
                    $out .= $units[$num];
                } else {
                    $t = (int) floor($num / 10);
                    $u = $num % 10;
                    $out .= $tens[$t] . ($u > 0 ? ' y ' . $units[$u] : '');
                }
            }
            return trim($out);
        };

        $parts = [];
        if ($n >= 1000000000) {
            $b = (int) floor($n / 1000000000);
            $parts[] = ($b === 1 ? 'mil millones' : $convertUnder1000($b) . ' mil millones');
            $n %= 1000000000;
        }
        if ($n >= 1000000) {
            $m = (int) floor($n / 1000000);
            $mWords = $convertUnder1000($m);
            $mWords = preg_replace('/uno$/', 'un', $mWords);
            $parts[] = ($m === 1 ? 'un millón' : $mWords . ' millones');
            $n %= 1000000;
        }
        if ($n >= 1000) {
            $k = (int) floor($n / 1000);
            $kWords = $convertUnder1000($k);
            $kWords = preg_replace('/uno$/', 'un', $kWords);
            $parts[] = ($k === 1 ? 'mil' : $kWords . ' mil');
            $n %= 1000;
        }
        if ($n > 0) {
            $parts[] = $convertUnder1000($n);
        }

        return trim(implode(' ', $parts));
    }
}
