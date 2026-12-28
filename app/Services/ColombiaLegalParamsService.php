<?php

namespace App\Services;

use App\Models\SysSetting;
use Illuminate\Support\Facades\Schema;

/**
 * Catálogo Oficial Histórico de Parámetros Legales, Laborales, Tributarios e Inmobiliarios de Colombia (2020 - 2026+).
 * Fuente centralizada para el Centro de Parámetros Globales (Sistemas), Motor de Nómina RRHH y Contabilidad PUC.
 */
class ColombiaLegalParamsService
{
    /**
     * Definición oficial de la ley colombiana por vigencia anual (2020 - 2026).
     */
    public static function officialCatalog(): array
    {
        return [
            2020 => [
                'meta' => [
                    'year' => 2020,
                    'headline' => 'Vigencia 2020 · Ley 2010 de 2019 (Crecimiento Económico) y Emergencia COVID-19',
                    'smmlv_decree' => 'Decreto 2360 de 2019 (+6,0%)',
                    'auxilio_decree' => 'Decreto 2361 de 2019 (Aux. Conectividad Dec. 771/2020)',
                    'uvt_resolution' => 'Resolución DIAN 000084 de 2019',
                    'uvb_resolution' => 'No vigente (UVB creada por Ley 2294 de 2023)',
                    'labor_milestone' => 'Jornada 48h/sem (240h/mes) · Nocturno 9:00 p.m. (Ley 1846/2017) · Dominical 75% · Lic. paternidad 8 días hábiles.',
                    'tax_milestone' => 'Renta PJ 32% (Ley 2010/2019) · Ganancia ocasional 10% · Exención vivienda 7.500 UVT · Timbre inmuebles 0%.',
                    'real_estate_milestone' => 'Reajuste máximo arriendo vivienda 3,80% (IPC DANE 2019 · Ley 820/2003). Decreto 579/2020 medidas transitorias.',
                    'smmlv_yoy_pct' => 6.00,
                ],
                'values' => [
                    'smmlv' => 877803,
                    'auxilio_transporte' => 102854,
                    'jornada_semanal' => 48,
                    'horas_mes_divisor' => 240,
                    'recargo_nocturno_inicio' => '21:00',
                    'recargo_nocturno_pct' => 35,
                    'recargo_dominical' => 75,
                    'monetizacion_sena_smmlv' => 1.0,
                    'aprendiz_lectiva_pct' => 50,
                    'aprendiz_practica_pct' => 75,
                    'licencia_paternidad_dias' => 8,
                    'plazo_descargos_dias' => 2,
                    'uvt' => 35607,
                    'uvb' => 0,
                    'renta_pj_pct' => 32,
                    'iva_general_pct' => 19,
                    'ganancia_ocasional_pct' => 10,
                    'exencion_vivienda_uvt' => 7500,
                    'timbre_inmuebles_pct' => 0,
                    'retefuente_servicios_pct' => 4,
                    'reteica_ibague_mil' => 8,
                    'ipc_arriendo' => 3.80,
                    'vip_smmlv' => 90,
                    'vis_smmlv' => 135,
                    'vis_aglomeracion_smmlv' => 150,
                ],
            ],
            2021 => [
                'meta' => [
                    'year' => 2021,
                    'headline' => 'Vigencia 2021 · Ley 2101 (Reducción Jornada), Ley 2114 (Paternidad) y Ley 2155',
                    'smmlv_decree' => 'Decreto 1786 de 2020 (+3,5%)',
                    'auxilio_decree' => 'Decreto 1787 de 2020',
                    'uvt_resolution' => 'Resolución DIAN 000111 de 2020',
                    'uvb_resolution' => 'No vigente (UVB creada por Ley 2294 de 2023)',
                    'labor_milestone' => 'Jornada 48h/sem (Ley 2101/2021 expedida jul 2021 con transición desde 2023) · Licencia paternidad sube a 2 semanas (14 días, Ley 2114/2021).',
                    'tax_milestone' => 'Renta PJ 31% (Ley 2010/2019; Ley 2155/2021 fijó salto a 35% desde 2022) · Ganancia ocasional 10% · Timbre 0%.',
                    'real_estate_milestone' => 'Reajuste máximo arriendo vivienda 1,61% (IPC DANE 2020, el más bajo de la década · Ley 820/2003).',
                    'smmlv_yoy_pct' => 3.50,
                ],
                'values' => [
                    'smmlv' => 908526,
                    'auxilio_transporte' => 106454,
                    'jornada_semanal' => 48,
                    'horas_mes_divisor' => 240,
                    'recargo_nocturno_inicio' => '21:00',
                    'recargo_nocturno_pct' => 35,
                    'recargo_dominical' => 75,
                    'monetizacion_sena_smmlv' => 1.0,
                    'aprendiz_lectiva_pct' => 50,
                    'aprendiz_practica_pct' => 75,
                    'licencia_paternidad_dias' => 14,
                    'plazo_descargos_dias' => 2,
                    'uvt' => 36308,
                    'uvb' => 0,
                    'renta_pj_pct' => 31,
                    'iva_general_pct' => 19,
                    'ganancia_ocasional_pct' => 10,
                    'exencion_vivienda_uvt' => 7500,
                    'timbre_inmuebles_pct' => 0,
                    'retefuente_servicios_pct' => 4,
                    'reteica_ibague_mil' => 8,
                    'ipc_arriendo' => 1.61,
                    'vip_smmlv' => 90,
                    'vis_smmlv' => 135,
                    'vis_aglomeracion_smmlv' => 150,
                ],
            ],
            2022 => [
                'meta' => [
                    'year' => 2022,
                    'headline' => 'Vigencia 2022 · SMMLV $1.000.000, Ley 2155/2021 (Renta 35%) y Ley 2191 (Desconexión)',
                    'smmlv_decree' => 'Decreto 1724 de 2021 (+10,07%)',
                    'auxilio_decree' => 'Decreto 1725 de 2021',
                    'uvt_resolution' => 'Resolución DIAN 000140 de 2021',
                    'uvb_resolution' => 'No vigente (UVB creada por Ley 2294 de 2023)',
                    'labor_milestone' => 'SMMLV llega a $1.000.000 · Ley 2191 de 2022 (Desconexión Laboral) · Jornada 48h/sem (240h/mes) · Dominical 75%.',
                    'tax_milestone' => 'Renta PJ sube al 35% (Ley 2155 de 2021) · Último año con ganancia ocasional 10%, exención vivienda 7.500 UVT y timbre 0%.',
                    'real_estate_milestone' => 'Reajuste máximo arriendo vivienda 5,62% (IPC DANE 2021 · Ley 820/2003).',
                    'smmlv_yoy_pct' => 10.07,
                ],
                'values' => [
                    'smmlv' => 1000000,
                    'auxilio_transporte' => 117172,
                    'jornada_semanal' => 48,
                    'horas_mes_divisor' => 240,
                    'recargo_nocturno_inicio' => '21:00',
                    'recargo_nocturno_pct' => 35,
                    'recargo_dominical' => 75,
                    'monetizacion_sena_smmlv' => 1.0,
                    'aprendiz_lectiva_pct' => 50,
                    'aprendiz_practica_pct' => 75,
                    'licencia_paternidad_dias' => 14,
                    'plazo_descargos_dias' => 2,
                    'uvt' => 38004,
                    'uvb' => 0,
                    'renta_pj_pct' => 35,
                    'iva_general_pct' => 19,
                    'ganancia_ocasional_pct' => 10,
                    'exencion_vivienda_uvt' => 7500,
                    'timbre_inmuebles_pct' => 0,
                    'retefuente_servicios_pct' => 4,
                    'reteica_ibague_mil' => 8,
                    'ipc_arriendo' => 5.62,
                    'vip_smmlv' => 90,
                    'vis_smmlv' => 135,
                    'vis_aglomeracion_smmlv' => 150,
                ],
            ],
            2023 => [
                'meta' => [
                    'year' => 2023,
                    'headline' => 'Vigencia 2023 · Reforma Tributaria Ley 2277/2022, Jornada 47h (Ley 2101) y Creación UVB',
                    'smmlv_decree' => 'Decreto 2613 de 2022 (+16,0%)',
                    'auxilio_decree' => 'Decreto 2614 de 2022 (+20,0%)',
                    'uvt_resolution' => 'Resolución DIAN 001264 de 2022',
                    'uvb_resolution' => 'Art. 313 Ley 2294 de 2023 (Año base UVB = $10.000)',
                    'labor_milestone' => 'Primera rebaja Ley 2101/2021: jornada baja de 48h a 47h/sem desde 15 jul 2023 (235h/mes) · Nocturno 9:00 p.m. · Dominical 75%.',
                    'tax_milestone' => 'Entra en vigor Ley 2277/2022: Renta PJ 35% (TTD mín. 15%), Ganancia ocasional sube a 15%, Exención vivienda baja a 5.000 UVT y nace Timbre Inmuebles >20.000 UVT (1,5% y 3%).',
                    'real_estate_milestone' => 'Reajuste máximo arriendo vivienda 13,12% (IPC DANE 2022 · pico inflacionario histórico · Ley 820/2003).',
                    'smmlv_yoy_pct' => 16.00,
                ],
                'values' => [
                    'smmlv' => 1160000,
                    'auxilio_transporte' => 140606,
                    'jornada_semanal' => 47,
                    'horas_mes_divisor' => 235,
                    'recargo_nocturno_inicio' => '21:00',
                    'recargo_nocturno_pct' => 35,
                    'recargo_dominical' => 75,
                    'monetizacion_sena_smmlv' => 1.0,
                    'aprendiz_lectiva_pct' => 50,
                    'aprendiz_practica_pct' => 75,
                    'licencia_paternidad_dias' => 14,
                    'plazo_descargos_dias' => 2,
                    'uvt' => 42412,
                    'uvb' => 10000,
                    'renta_pj_pct' => 35,
                    'iva_general_pct' => 19,
                    'ganancia_ocasional_pct' => 15,
                    'exencion_vivienda_uvt' => 5000,
                    'timbre_inmuebles_pct' => 1.5,
                    'retefuente_servicios_pct' => 4,
                    'reteica_ibague_mil' => 8,
                    'ipc_arriendo' => 13.12,
                    'vip_smmlv' => 90,
                    'vis_smmlv' => 135,
                    'vis_aglomeracion_smmlv' => 150,
                ],
            ],
            2024 => [
                'meta' => [
                    'year' => 2024,
                    'headline' => 'Vigencia 2024 · Jornada 46h (Ley 2101/2021), Primera UVB Oficial ($10.951) y Ley 2277',
                    'smmlv_decree' => 'Decreto 2292 de 2023 (+12,07%)',
                    'auxilio_decree' => 'Decreto 2293 de 2023 (+15,22%)',
                    'uvt_resolution' => 'Resolución DIAN 000187 de 2023',
                    'uvb_resolution' => 'Resolución MinHacienda 3268 de 2023',
                    'labor_milestone' => 'Segunda rebaja Ley 2101/2021: jornada baja a 46h/sem desde 15 jul 2024 (230h/mes) · Nocturno 9:00 p.m. · Dominical 75%.',
                    'tax_milestone' => 'Renta PJ 35% · Ganancia ocasional 15% · Timbre inmuebles 1,5%/3% >20.000 UVT · Entra en operación la UVB ($10.951) para desindexar tarifas.',
                    'real_estate_milestone' => 'Reajuste máximo arriendo vivienda 9,28% (IPC DANE 2023 · Ley 820/2003).',
                    'smmlv_yoy_pct' => 12.07,
                ],
                'values' => [
                    'smmlv' => 1300000,
                    'auxilio_transporte' => 162000,
                    'jornada_semanal' => 46,
                    'horas_mes_divisor' => 230,
                    'recargo_nocturno_inicio' => '21:00',
                    'recargo_nocturno_pct' => 35,
                    'recargo_dominical' => 75,
                    'monetizacion_sena_smmlv' => 1.0,
                    'aprendiz_lectiva_pct' => 50,
                    'aprendiz_practica_pct' => 75,
                    'licencia_paternidad_dias' => 14,
                    'plazo_descargos_dias' => 2,
                    'uvt' => 47065,
                    'uvb' => 10951,
                    'renta_pj_pct' => 35,
                    'iva_general_pct' => 19,
                    'ganancia_ocasional_pct' => 15,
                    'exencion_vivienda_uvt' => 5000,
                    'timbre_inmuebles_pct' => 1.5,
                    'retefuente_servicios_pct' => 4,
                    'reteica_ibague_mil' => 8,
                    'ipc_arriendo' => 9.28,
                    'vip_smmlv' => 90,
                    'vis_smmlv' => 135,
                    'vis_aglomeracion_smmlv' => 150,
                ],
            ],
            2025 => [
                'meta' => [
                    'year' => 2025,
                    'headline' => 'Vigencia 2025 · Jornada 44h y Sanción Reforma Laboral Ley 2466 de 2025 (25 jun 2025)',
                    'smmlv_decree' => 'Decreto 1572 de 2024 (+9,54%)',
                    'auxilio_decree' => 'Decreto 1573 de 2024 (+23,46%)',
                    'uvt_resolution' => 'Resolución DIAN 000193 de 2024',
                    'uvb_resolution' => 'Resolución MinHacienda 3914 de 2024',
                    'labor_milestone' => 'Jornada baja a 44h/sem (15 jul 2025, 220h/mes) · Ley 2466/2025 (25 jun): dominical sube a 80% (1 jul 2025), SENA monetización 1,5 SMMLV, aprendiz 75%/100%, descargos 5 días; nocturno 7:00 p.m. rige desde 25 dic 2025.',
                    'tax_milestone' => 'UVT $49.799 · UVB $11.552 · Renta PJ 35% · Ganancia ocasional 15% · Timbre inmuebles >20.000 UVT (Ley 2277/2022).',
                    'real_estate_milestone' => 'Reajuste máximo arriendo vivienda 5,20% (IPC DANE 2024 · Ley 820/2003).',
                    'smmlv_yoy_pct' => 9.54,
                ],
                'values' => [
                    'smmlv' => 1423500,
                    'auxilio_transporte' => 200000,
                    'jornada_semanal' => 44,
                    'horas_mes_divisor' => 220,
                    'recargo_nocturno_inicio' => '21:00',
                    'recargo_nocturno_pct' => 35,
                    'recargo_dominical' => 80,
                    'monetizacion_sena_smmlv' => 1.5,
                    'aprendiz_lectiva_pct' => 75,
                    'aprendiz_practica_pct' => 100,
                    'licencia_paternidad_dias' => 14,
                    'plazo_descargos_dias' => 5,
                    'uvt' => 49799,
                    'uvb' => 11552,
                    'renta_pj_pct' => 35,
                    'iva_general_pct' => 19,
                    'ganancia_ocasional_pct' => 15,
                    'exencion_vivienda_uvt' => 5000,
                    'timbre_inmuebles_pct' => 1.5,
                    'retefuente_servicios_pct' => 4,
                    'reteica_ibague_mil' => 8,
                    'ipc_arriendo' => 5.20,
                    'vip_smmlv' => 90,
                    'vis_smmlv' => 135,
                    'vis_aglomeracion_smmlv' => 150,
                ],
            ],
            2026 => [
                'meta' => [
                    'year' => 2026,
                    'headline' => 'Vigencia 2026 (Actual) · Plena Aplicación Cartilla del Trabajo 2026 · Ley 2466/2025 y Jornada 42h',
                    'smmlv_decree' => 'Decreto 1469 de 2025 (+23,0%)',
                    'auxilio_decree' => 'Decreto 1470 de 2025 (+24,55%)',
                    'uvt_resolution' => 'Resolución DIAN 000238 de 2025',
                    'uvb_resolution' => 'Resolución MinHacienda 3488 de 2025',
                    'labor_milestone' => 'Jornada 42h/sem desde 15 jul 2026 (210h/mes) · Nocturno 7:00 p.m. (+35%) todo el año · Dominical sube a 90% (1 jul 2026; 100% en 2027) · SENA laboral 75%/100% y monetización 1,5 SMMLV.',
                    'tax_milestone' => 'UVT $52.374 · UVB $12.110 · Sanción mínima 10 UVT ($524.000) · Renta PJ 35% · Ganancia ocasional 15% · Timbre inmuebles >20.000 UVT.',
                    'real_estate_milestone' => 'Reajuste máximo arriendo vivienda 5,10% (IPC DANE 2025 · Ley 820/2003) · VIS 135 SMMLV ($236,37M) · VIS aglom. 150 SMMLV ($262,64M).',
                    'smmlv_yoy_pct' => 23.00,
                ],
                'values' => [
                    'smmlv' => 1750905,
                    'auxilio_transporte' => 249095,
                    'jornada_semanal' => 42,
                    'horas_mes_divisor' => 210,
                    'recargo_nocturno_inicio' => '19:00',
                    'recargo_nocturno_pct' => 35,
                    'recargo_dominical' => 90,
                    'monetizacion_sena_smmlv' => 1.5,
                    'aprendiz_lectiva_pct' => 75,
                    'aprendiz_practica_pct' => 100,
                    'licencia_paternidad_dias' => 14,
                    'plazo_descargos_dias' => 5,
                    'uvt' => 52374,
                    'uvb' => 12110,
                    'renta_pj_pct' => 35,
                    'iva_general_pct' => 19,
                    'ganancia_ocasional_pct' => 15,
                    'exencion_vivienda_uvt' => 5000,
                    'timbre_inmuebles_pct' => 1.5,
                    'retefuente_servicios_pct' => 4,
                    'reteica_ibague_mil' => 8,
                    'ipc_arriendo' => 5.10,
                    'vip_smmlv' => 90,
                    'vis_smmlv' => 135,
                    'vis_aglomeracion_smmlv' => 150,
                ],
            ],
        ];
    }

    /**
     * Esquema de campos anuales por grupo (Laboral, Tributario, Inmobiliario).
     */
    public static function fieldSchema(): array
    {
        return [
            // LABORAL
            'smmlv' => ['group' => 'laboral', 'type' => 'number', 'label' => 'SMMLV Colombia {year} (COP)', 'desc' => 'Salario Mínimo Legal Mensual Vigente {year}. {smmlv_decree}.'],
            'auxilio_transporte' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Auxilio de Transporte / Conectividad {year} (COP)', 'desc' => 'Aplica para salarios <= 2 SMMLV. {auxilio_decree}.'],
            'jornada_semanal' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Jornada Laboral Máxima Semanal {year} (Horas)', 'desc' => 'Art. 161 CST · Rebaja gradual Ley 2101/2021 (48h -> 47h -> 46h -> 44h -> 42h).'],
            'horas_mes_divisor' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Divisor Oficial Horas Mensuales {year}', 'desc' => 'Divisor para valor hora ordinaria según jornada vigente (240h, 235h, 230h, 220h o 210h).'],
            'recargo_nocturno_inicio' => ['group' => 'laboral', 'type' => 'string', 'label' => 'Inicio Jornada Nocturna {year} (HH:MM)', 'desc' => 'Ley 1846/2017: 21:00 (2020-2025) · Ley 2466/2025: 19:00 desde 25 dic 2025 y todo 2026.'],
            'recargo_nocturno_pct' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Recargo Nocturno {year} (%)', 'desc' => 'Art. 168 CST: +35% sobre el valor de la hora ordinaria diurna.'],
            'recargo_dominical' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Recargo Dominical y Festivo {year} (%)', 'desc' => 'Art. 179 CST (75% en 2020-2024) · Ley 2466/2025 (80% jul 2025 · 90% jul 2026 · 100% jul 2027).'],
            'monetizacion_sena_smmlv' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Monetización SENA por Aprendiz {year} (SMMLV)', 'desc' => 'Ley 789/2002 (1,0 SMMLV en 2020-2024) · Art. 23 Ley 2466/2025 (1,5 SMMLV desde jun 2025).'],
            'aprendiz_lectiva_pct' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Apoyo Aprendiz SENA Etapa Lectiva {year} (% SMMLV)', 'desc' => '50% SMMLV (2020-2024) · 75% SMMLV (Ley 2466/2025 desde jun 2025).'],
            'aprendiz_practica_pct' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Apoyo Aprendiz SENA Etapa Práctica {year} (% SMMLV)', 'desc' => '75% SMMLV (2020-2024) · 100% SMMLV + prestaciones completas (Ley 2466/2025).'],
            'licencia_paternidad_dias' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Licencia de Paternidad {year} (Días)', 'desc' => '8 días hábiles en 2020 (Ley 1822/2017) · 2 semanas / 14 días desde jul 2021 (Ley 2114/2021).'],
            'plazo_descargos_dias' => ['group' => 'laboral', 'type' => 'number', 'label' => 'Plazo Mínimo Descargos Art. 115 {year} (Días Hábiles)', 'desc' => 'Sent. C-593/2014 (2 días ref. 2020-2024) · Ley 2466/2025 (5 días hábiles obligatorios).'],

            // TRIBUTARIO Y CONTABLE
            'uvt' => ['group' => 'tributario', 'type' => 'number', 'label' => 'UVT Colombia {year} — DIAN (COP)', 'desc' => 'Unidad de Valor Tributario oficial. {uvt_resolution}.'],
            'uvb' => ['group' => 'tributario', 'type' => 'number', 'label' => 'UVB Colombia {year} — MinHacienda (COP)', 'desc' => 'Unidad de Valor Básico (Art. 313 Ley 2294/2023). {uvb_resolution}.'],
            'renta_pj_pct' => ['group' => 'tributario', 'type' => 'number', 'label' => 'Tarifa General Renta Personas Jurídicas {year} (%)', 'desc' => 'Art. 240 E.T.: 32% (2020), 31% (2021), 35% desde 2022 (Leyes 2010/2019, 2155/2021 y 2277/2022).'],
            'iva_general_pct' => ['group' => 'tributario', 'type' => 'number', 'label' => 'Tarifa General IVA {year} (%)', 'desc' => 'Art. 468 Estatuto Tributario — Tarifa estándar del 19%.'],
            'ganancia_ocasional_pct' => ['group' => 'tributario', 'type' => 'number', 'label' => 'Tarifa Ganancia Ocasional {year} (%)', 'desc' => '10% en 2020-2022 · 15% desde 2023 (Ley 2277 de 2022, Arts. 313-314 E.T.).'],
            'exencion_vivienda_uvt' => ['group' => 'tributario', 'type' => 'number', 'label' => 'Exención Venta Vivienda Habitación {year} (UVT)', 'desc' => 'Art. 311-1 E.T.: 7.500 UVT (2020-2022) · 5.000 UVT desde 2023 (Ley 2277/2022).'],
            'timbre_inmuebles_pct' => ['group' => 'tributario', 'type' => 'number', 'label' => 'Impuesto de Timbre Inmuebles >20.000 UVT {year} (%)', 'desc' => 'Art. 519 Par. 3 E.T.: 0% (2020-2022) · 1,5% (>20k UVT) y 3% (>50k UVT) desde 2023 (Ley 2277/2022).'],
            'retefuente_servicios_pct' => ['group' => 'tributario', 'type' => 'number', 'label' => 'Retención en la Fuente Servicios {year} (%)', 'desc' => '4% declarantes / 6% no declarantes; honorarios 10% u 11%.'],
            'reteica_ibague_mil' => ['group' => 'tributario', 'type' => 'number', 'label' => 'Tarifa Referencia ReteICA Ibagué {year} (por mil)', 'desc' => 'Actividades inmobiliarias y servicios profesionales (8 por mil).'],

            // INMOBILIARIO Y VIVIENDA
            'ipc_arriendo' => ['group' => 'inmobiliario', 'type' => 'number', 'label' => 'Tope Reajuste Arriendo Vivienda {year} — IPC Año Anterior (%)', 'desc' => 'Art. 20 Ley 820 de 2003: máximo 100% del IPC certificado por el DANE del año inmediatamente anterior.'],
            'vip_smmlv' => ['group' => 'inmobiliario', 'type' => 'number', 'label' => 'Tope Vivienda Interés Prioritario VIP {year} (SMMLV)', 'desc' => 'Ley 1955 de 2019 (Art. 85): hasta 90 SMMLV.'],
            'vis_smmlv' => ['group' => 'inmobiliario', 'type' => 'number', 'label' => 'Tope Vivienda Interés Social VIS General {year} (SMMLV)', 'desc' => 'Ley 1955 de 2019 (Art. 85): hasta 135 SMMLV en municipios generales.'],
            'vis_aglomeracion_smmlv' => ['group' => 'inmobiliario', 'type' => 'number', 'label' => 'Tope VIS Aglomeraciones Urbanas {year} (SMMLV)', 'desc' => 'Decreto 1467 de 2019: hasta 150 SMMLV en aglomeraciones > 1 millón de habitantes.'],
        ];
    }

    /**
     * Claves heredadas de 2026 que deben permanecer sincronizadas con los valores de 2026 para 100% retrocompatibilidad.
     */
    public static function legacy2026Map(): array
    {
        return [
            'jornada_semanal' => 'jornada_semanal_horas',
            'recargo_nocturno_inicio' => 'recargo_nocturno_inicio',
            'monetizacion_sena_smmlv' => 'monetizacion_sena_smmlv',
            'plazo_descargos_dias' => 'plazo_descargos_dias',
            'iva_general_pct' => 'iva_general_pct',
            'retefuente_servicios_pct' => 'retefuente_servicios_pct',
            'reteica_ibague_mil' => 'reteica_ibague_mil',
        ];
    }

    /**
     * Siembra (o restaura si $overwrite=true) todos los años oficiales 2020-2026 en sys_settings.
     */
    public static function seedAllYears(bool $overwrite = false, ?int $onlyYear = null): int
    {
        if (!Schema::hasTable('sys_settings')) {
            return 0;
        }

        $catalog = self::officialCatalog();
        $schema = self::fieldSchema();
        $hasFiscalCol = Schema::hasColumn('sys_settings', 'fiscal_year');
        $affected = 0;

        foreach ($catalog as $year => $spec) {
            if ($onlyYear !== null && $onlyYear !== $year) {
                continue;
            }
            $meta = $spec['meta'];
            $vals = $spec['values'];

            foreach ($schema as $field => $def) {
                $key = "{$field}_{$year}";
                $group = "{$def['group']}_{$year}";
                $label = str_replace('{year}', (string) $year, $def['label']);
                $desc = str_replace(
                    ['{year}', '{smmlv_decree}', '{auxilio_decree}', '{uvt_resolution}', '{uvb_resolution}'],
                    [(string) $year, $meta['smmlv_decree'], $meta['auxilio_decree'], $meta['uvt_resolution'], $meta['uvb_resolution']],
                    $def['desc']
                );
                $val = (string) ($vals[$field] ?? '');

                $payload = [
                    'label' => $label,
                    'setting_group' => $group,
                    'value_type' => $def['type'],
                    'setting_value' => $val,
                    'description' => mb_substr($desc, 0, 250, 'UTF-8'),
                ];
                if ($hasFiscalCol) {
                    $payload['fiscal_year'] = $year;
                }

                $existing = SysSetting::where('setting_key', $key)->first();
                if (!$existing) {
                    SysSetting::create(array_merge(['setting_key' => $key], $payload));
                    $affected++;
                } elseif ($overwrite) {
                    $existing->fill($payload);
                    $existing->save();
                    $affected++;
                } elseif ($hasFiscalCol && empty($existing->fiscal_year)) {
                    $existing->fiscal_year = $year;
                    $existing->save();
                }
            }
        }

        if ($onlyYear === null || $onlyYear === 2026) {
            self::syncLegacy2026Keys();
        }

        SystemModuleService::clearSettingsCache();
        return $affected;
    }

    /**
     * Crea una vigencia personalizada (ej. 2027) clonando parámetros desde otra vigencia base.
     */
    public static function createCustomYear(int $year, ?int $copyFromYear = null): int
    {
        if ($year < 2015 || $year > 2040) {
            throw new \InvalidArgumentException('La vigencia debe estar entre 2015 y 2040.');
        }

        $catalog = self::officialCatalog();
        if (isset($catalog[$year])) {
            return self::seedAllYears(false, $year);
        }

        $sourceYear = $copyFromYear ?: max(self::availableYears());
        $sourceVals = self::forYear($sourceYear);
        $schema = self::fieldSchema();
        $hasFiscalCol = Schema::hasColumn('sys_settings', 'fiscal_year');
        $created = 0;

        foreach ($schema as $field => $def) {
            $key = "{$field}_{$year}";
            if (SysSetting::where('setting_key', $key)->exists()) {
                continue;
            }
            $label = str_replace('{year}', (string) $year, $def['label']);
            $desc = "Vigencia {$year} (base proyectada desde {$sourceYear}; ajustar según decreto oficial {$year}).";
            $val = (string) ($sourceVals[$field] ?? '');

            $payload = [
                'setting_key' => $key,
                'label' => $label,
                'setting_group' => "{$def['group']}_{$year}",
                'value_type' => $def['type'],
                'setting_value' => $val,
                'description' => mb_substr($desc, 0, 250, 'UTF-8'),
                'updated_by' => auth()->id(),
            ];
            if ($hasFiscalCol) {
                $payload['fiscal_year'] = $year;
            }
            SysSetting::create($payload);
            $created++;
        }

        SystemModuleService::clearSettingsCache();
        return $created;
    }

    /**
     * Mantiene sincronizadas las claves heredadas de 2026 con las claves estructuradas *_2026.
     */
    public static function syncLegacy2026Keys(): void
    {
        if (!Schema::hasTable('sys_settings')) {
            return;
        }
        foreach (self::legacy2026Map() as $field => $legacyKey) {
            $src = SysSetting::where('setting_key', "{$field}_2026")->first();
            $dst = SysSetting::where('setting_key', $legacyKey)->first();
            if ($src && $dst) {
                $dirty = false;
                if ((string) $dst->setting_value !== (string) $src->setting_value) {
                    $dst->setting_value = $src->setting_value;
                    $dirty = true;
                }
                if ($dst->setting_group !== 'legacy_sync') {
                    $dst->setting_group = 'legacy_sync';
                    $dirty = true;
                }
                if ($dirty) {
                    $dst->save();
                }
            }
        }
    }

    /**
     * Lista ordenada descendente de todas las vigencias disponibles (ej. [2026, 2025, ..., 2020]).
     */
    public static function availableYears(): array
    {
        $years = array_keys(self::officialCatalog());
        try {
            if (Schema::hasTable('sys_settings') && Schema::hasColumn('sys_settings', 'fiscal_year')) {
                $dbYears = SysSetting::whereNotNull('fiscal_year')
                    ->distinct()
                    ->pluck('fiscal_year')
                    ->map(fn ($y) => (int) $y)
                    ->filter(fn ($y) => $y >= 2015 && $y <= 2040)
                    ->all();
                $years = array_unique(array_merge($years, $dbYears));
            }
        } catch (\Throwable $e) {
        }
        rsort($years);
        return array_values($years);
    }

    /**
     * Vigencia activa global (por defecto 2026).
     */
    public static function activeYear(): int
    {
        $y = (int) SystemModuleService::getSetting('vigencia_activa_anio', 2026);
        return ($y >= 2020 && $y <= 2040) ? $y : 2026;
    }

    /**
     * Devuelve todos los parámetros reales (BD + fallback oficial) y todos los indicadores legales calculados para un año dado.
     */
    public static function forYear(int $year): array
    {
        $catalog = self::officialCatalog();
        $fallbackYear = isset($catalog[$year]) ? $year : 2026;
        $spec = $catalog[$fallbackYear];
        $defaults = $spec['values'];
        $meta = $spec['meta'];

        if (!isset($catalog[$year])) {
            $meta = [
                'year' => $year,
                'headline' => "Vigencia {$year} · Configuración Personalizada",
                'smmlv_decree' => "Decreto SMMLV {$year} (editable)",
                'auxilio_decree' => "Decreto Auxilio Transporte {$year} (editable)",
                'uvt_resolution' => "Resolución DIAN UVT {$year} (editable)",
                'uvb_resolution' => "Resolución MinHacienda UVB {$year} (editable)",
                'labor_milestone' => "Parámetros laborales personalizados para la vigencia {$year}.",
                'tax_milestone' => "Parámetros tributarios personalizados para la vigencia {$year}.",
                'real_estate_milestone' => "Parámetros inmobiliarios y de vivienda para la vigencia {$year}.",
                'smmlv_yoy_pct' => 0.0,
            ];
        }

        // Cargar valores desde sys_settings en una sola consulta para esta vigencia
        $dbMap = [];
        try {
            if (Schema::hasTable('sys_settings')) {
                $rows = SysSetting::where('setting_key', 'like', "%_{$year}")->get();
                foreach ($rows as $r) {
                    $dbMap[$r->setting_key] = $r->setting_value;
                }
            }
        } catch (\Throwable $e) {
        }

        $readNum = function (string $field) use ($dbMap, $defaults, $year): float {
            $k = "{$field}_{$year}";
            return (float) ($dbMap[$k] ?? $defaults[$field] ?? 0);
        };
        $readStr = function (string $field) use ($dbMap, $defaults, $year): string {
            $k = "{$field}_{$year}";
            return (string) ($dbMap[$k] ?? $defaults[$field] ?? '');
        };

        $smmlv = $readNum('smmlv');
        $auxTrans = $readNum('auxilio_transporte');
        $jornada = (int) round($readNum('jornada_semanal'));
        $horasMes = (int) round($readNum('horas_mes_divisor'));
        if ($horasMes <= 0) {
            $horasMes = (int) round(($jornada / 6) * 30);
        }
        $nocturnoInicio = $readStr('recargo_nocturno_inicio') ?: ($year >= 2026 ? '19:00' : '21:00');
        $nocturnoPct = $readNum('recargo_nocturno_pct');
        $dominicalPct = $readNum('recargo_dominical');
        $senaFactor = $readNum('monetizacion_sena_smmlv');
        $lectivaPct = $readNum('aprendiz_lectiva_pct');
        $practicaPct = $readNum('aprendiz_practica_pct');
        $paternidadDias = (int) round($readNum('licencia_paternidad_dias'));
        $descargosDias = (int) round($readNum('plazo_descargos_dias'));

        $uvt = $readNum('uvt');
        $uvb = $readNum('uvb');
        $rentaPj = $readNum('renta_pj_pct');
        $ivaPct = $readNum('iva_general_pct');
        $gananciaOc = $readNum('ganancia_ocasional_pct');
        $exencionVivUvt = $readNum('exencion_vivienda_uvt');
        $timbrePct = $readNum('timbre_inmuebles_pct');
        $reteServicios = $readNum('retefuente_servicios_pct');
        $reteicaMil = $readNum('reteica_ibague_mil');

        $ipcArriendo = $readNum('ipc_arriendo');
        $vipSmmlv = $readNum('vip_smmlv');
        $visSmmlv = $readNum('vis_smmlv');
        $visAglomSmmlv = $readNum('vis_aglomeracion_smmlv');

        // Indicadores legales derivados automáticamente
        $sancionMinimaDian = round(($uvt * 10) / 1000) * 1000; // Art. 639 + Art. 868 E.T. (aproximado al múltiplo de $1.000)

        return [
            'year' => $year,
            'is_official' => isset($catalog[$year]),
            'meta' => $meta,

            // Valores crudos (coinciden con fieldSchema)
            'smmlv' => $smmlv,
            'auxilio_transporte' => $auxTrans,
            'jornada_semanal' => $jornada,
            'horas_mes_divisor' => $horasMes,
            'recargo_nocturno_inicio' => $nocturnoInicio,
            'recargo_nocturno_pct' => $nocturnoPct,
            'recargo_dominical' => $dominicalPct,
            'monetizacion_sena_smmlv' => $senaFactor,
            'aprendiz_lectiva_pct' => $lectivaPct,
            'aprendiz_practica_pct' => $practicaPct,
            'licencia_paternidad_dias' => $paternidadDias,
            'plazo_descargos_dias' => $descargosDias,

            'uvt' => $uvt,
            'uvb' => $uvb,
            'renta_pj_pct' => $rentaPj,
            'iva_general_pct' => $ivaPct,
            'ganancia_ocasional_pct' => $gananciaOc,
            'exencion_vivienda_uvt' => $exencionVivUvt,
            'timbre_inmuebles_pct' => $timbrePct,
            'retefuente_servicios_pct' => $reteServicios,
            'reteica_ibague_mil' => $reteicaMil,

            'ipc_arriendo' => $ipcArriendo,
            'vip_smmlv' => $vipSmmlv,
            'vis_smmlv' => $visSmmlv,
            'vis_aglomeracion_smmlv' => $visAglomSmmlv,

            // Valores derivados en pesos (COP)
            'tope_auxilio_transporte' => round($smmlv * 2, 2),
            'fsp_limit' => round($smmlv * 4, 2),
            'exoneration_limit' => round($smmlv * 10, 2),
            'salario_integral_min' => round($smmlv * 13, 2),
            'hora_ordinaria_smmlv' => $horasMes > 0 ? round($smmlv / $horasMes, 2) : 0,
            'dia_ordinario_smmlv' => round($smmlv / 30, 2),
            'monetizacion_sena_valor' => round($smmlv * $senaFactor, 2),
            'aprendiz_lectiva_valor' => round($smmlv * ($lectivaPct / 100), 2),
            'aprendiz_practica_valor' => round($smmlv * ($practicaPct / 100), 2),

            'sancion_minima_dian' => $sancionMinimaDian,
            'exencion_vivienda_cop' => round($exencionVivUvt * $uvt, 2),
            'timbre_umbral_20k_cop' => round(20000 * $uvt, 2),
            'timbre_umbral_50k_cop' => round(50000 * $uvt, 2),

            'vip_tope_cop' => round($vipSmmlv * $smmlv, 2),
            'vis_tope_cop' => round($visSmmlv * $smmlv, 2),
            'vis_aglomeracion_cop' => round($visAglomSmmlv * $smmlv, 2),
        ];
    }

    /**
     * Consolidado histórico de todas las vigencias para tabla comparativa y reporte oficial PDF.
     */
    public static function allYearsSummary(): array
    {
        $summary = [];
        foreach (self::availableYears() as $y) {
            $summary[$y] = self::forYear($y);
        }
        return $summary;
    }

    /**
     * Obtiene los registros editables de sys_settings para una vigencia específica organizados en los 3 bloques legales.
     */
    public static function settingsForYearGrouped(int $year): array
    {
        $groups = [
            "laboral_{$year}" => [],
            "tributario_{$year}" => [],
            "inmobiliario_{$year}" => [],
        ];

        $schemaOrder = array_keys(self::fieldSchema());
        $orderMap = array_flip($schemaOrder);

        $rows = SysSetting::whereIn('setting_group', array_keys($groups))
            ->where('setting_key', 'like', "%_{$year}")
            ->get()
            ->sortBy(function ($row) use ($year, $orderMap) {
                $base = preg_replace('/_' . preg_quote((string) $year, '/') . '$/', '', (string) $row->setting_key);
                return $orderMap[$base] ?? 999;
            });

        foreach ($rows as $row) {
            $groups[$row->setting_group][] = $row;
        }

        return $groups;
    }
}
