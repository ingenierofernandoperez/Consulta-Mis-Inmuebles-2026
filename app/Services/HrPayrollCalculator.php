<?php

namespace App\Services;

/**
 * Motor Oficial de Liquidación de Nómina, Jornadas, Recargos y Costos Laborales 2026.
 * Basado en los 10 capítulos de la Cartilla del Trabajo 2026 (21ª ed. · Reforma Laboral Ley 2466 de 2025).
 */
class HrPayrollCalculator
{
    public const ARL_RATES = [
        1 => ['label' => 'Riesgo I — Mínimo (Oficina / Inmobiliaria)', 'rate' => 0.00522, 'pct' => 0.522],
        2 => ['label' => 'Riesgo II — Bajo (Visitas / Comercial)', 'rate' => 0.01044, 'pct' => 1.044],
        3 => ['label' => 'Riesgo III — Medio (Adecuaciones / Campo)', 'rate' => 0.02436, 'pct' => 2.436],
        4 => ['label' => 'Riesgo IV — Alto (Transporte / Obra)', 'rate' => 0.04350, 'pct' => 4.350],
        5 => ['label' => 'Riesgo V — Máximo (Alturas / Construcción)', 'rate' => 0.06960, 'pct' => 6.960],
    ];

    public const CONTRACT_CLASSES = [
        'indefinido' => [
            'label' => 'Término Indefinido (Regla General)',
            'chapter' => 'Cap. 1',
            'badge' => 'green',
            'summary' => 'Regla general de vinculación bajo Ley 2466 de 2025. Plena estabilidad y prestaciones.',
        ],
        'fijo' => [
            'label' => 'Término Fijo (Máx. 4 años)',
            'chapter' => 'Cap. 1',
            'badge' => 'blue',
            'summary' => 'Debe constar por escrito con necesidad temporal justificada y tope de 4 años.',
        ],
        'obra_labor' => [
            'label' => 'Obra o Labor Determinada',
            'chapter' => 'Cap. 1',
            'badge' => 'teal',
            'summary' => 'Duración atada a una obra o proyecto específico claramente delimitado por escrito.',
        ],
        'ocasional' => [
            'label' => 'Ocasional, Accidental o Transitorio (≤30 días)',
            'chapter' => 'Cap. 1',
            'badge' => 'slate',
            'summary' => 'Labores ajenas al giro normal de la empresa, máximo 1 mes, con prestaciones proporcionales.',
        ],
        'aprendizaje_sena' => [
            'label' => 'Aprendizaje SENA (Laboral Especial · Ley 2466/2025)',
            'chapter' => 'Cap. 3',
            'badge' => 'purple',
            'summary' => '75% SMMLV en etapa lectiva (salud+ARL) y 100% SMMLV en etapa práctica (seguridad social y prestaciones completas).',
        ],
        'servicio_domestico' => [
            'label' => 'Servidor(a) Doméstico(a)',
            'chapter' => 'Cap. 4',
            'badge' => 'amber',
            'summary' => 'Contrato escrito obligatorio con afiliación integral a seguridad social, jornada máxima y todas las prestaciones.',
        ],
        'plataforma_digital' => [
            'label' => 'Plataforma Digital de Reparto',
            'chapter' => 'Cap. 5',
            'badge' => 'indigo',
            'summary' => 'Modalidad dependiente (plena laboral) o autónoma (seguridad social 60% empresa / 40% trabajador sobre 40% ingresos).',
        ],
        'est_mision' => [
            'label' => 'Empresa de Servicios Temporales (EST)',
            'chapter' => 'Cap. 9',
            'badge' => 'red',
            'summary' => 'Solo por causales del Art. 77 Ley 50/1990 (ocasional, reemplazo o pico temporal máx. 6+6 meses).',
        ],
    ];

    public const LEAVE_TYPES = [
        'maternidad' => ['label' => 'Licencia de Maternidad (18 semanas)', 'remunerated' => 'Si', 'days' => 126, 'basis' => 'Art. 236 CST · Ley 1822/2017 · Ley 2466/2025'],
        'paternidad' => ['label' => 'Licencia de Paternidad', 'remunerated' => 'Si', 'days' => 14, 'basis' => 'Art. 236 CST · Ley 2114/2021 · Ley 2466/2025'],
        'luto' => ['label' => 'Licencia por Luto (5 días hábiles)', 'remunerated' => 'Si', 'days' => 5, 'basis' => 'Art. 57 Num. 10 CST · Ley 1280/2009'],
        'calamidad_domestica' => ['label' => 'Grave Calamidad Doméstica', 'remunerated' => 'Si', 'days' => 3, 'basis' => 'Art. 57 Num. 6 CST · Sent. C-930/2009 · Ley 2466/2025'],
        'cita_medica' => ['label' => 'Citas Médicas Urgentes / Especialistas', 'remunerated' => 'Si', 'days' => 1, 'basis' => 'Reforma Laboral Ley 2466 de 2025 (Art. 57 CST)'],
        'obligacion_escolar' => ['label' => 'Obligaciones Escolares como Acudiente', 'remunerated' => 'Si', 'days' => 1, 'basis' => 'Reforma Laboral Ley 2466 de 2025 (Art. 57 CST)'],
        'incapacidad_menstrual' => ['label' => 'Ciclo Menstrual Incapacitante', 'remunerated' => 'Si', 'days' => 2, 'basis' => 'Reforma Laboral Ley 2466 de 2025 (Art. 57 CST)'],
        'sufragio' => ['label' => 'Ejercicio del Sufragio (Medio Día)', 'remunerated' => 'Si', 'days' => 0.5, 'basis' => 'Ley 403 de 1997 · Art. 57 Num. 6 CST'],
        'citacion_judicial' => ['label' => 'Citación Judicial o Administrativa', 'remunerated' => 'Si', 'days' => 1, 'basis' => 'Reforma Laboral Ley 2466 de 2025 (Art. 57 CST)'],
        'sindical' => ['label' => 'Permiso / Comisión Sindical', 'remunerated' => 'Si', 'days' => 2, 'basis' => 'Art. 57 Num. 6 CST · Decreto 2813/2000'],
        'vacaciones' => ['label' => 'Vacaciones Anuales Remuneradas (15 días hábiles)', 'remunerated' => 'Si', 'days' => 15, 'basis' => 'Art. 186 CST'],
        'incapacidad_eps' => ['label' => 'Incapacidad por Enfermedad Común (EPS)', 'remunerated' => 'Si', 'days' => 3, 'basis' => 'Art. 227 CST · Días 1-2 empleador (66,67%), día 3+ EPS'],
        'incapacidad_arl' => ['label' => 'Incapacidad por Accidente/Enfermedad Laboral (ARL)', 'remunerated' => 'Si', 'days' => 5, 'basis' => 'Ley 776 de 2002 (100% IBC desde el día siguiente)'],
        'no_remunerada' => ['label' => 'Licencia No Remunerada', 'remunerated' => 'No', 'days' => 5, 'basis' => 'Art. 51 Num. 4 CST (suspende contrato)'],
    ];

    public static function paramsForYear(?int $year = null): array
    {
        $targetYear = $year ?: (class_exists(ColombiaLegalParamsService::class) ? ColombiaLegalParamsService::activeYear() : 2026);
        if (class_exists(ColombiaLegalParamsService::class)) {
            $lp = ColombiaLegalParamsService::forYear($targetYear);
            return [
                'year' => $lp['year'],
                'smmlv' => $lp['smmlv'],
                'auxilio_transporte' => $lp['auxilio_transporte'],
                'tope_auxilio_transporte' => $lp['tope_auxilio_transporte'],
                'salario_integral_min' => $lp['salario_integral_min'],
                'exoneration_limit' => $lp['exoneration_limit'],
                'fsp_limit' => $lp['fsp_limit'],
                'uvt' => $lp['uvt'],
                'uvb' => $lp['uvb'],
                'ipc_arriendo' => $lp['ipc_arriendo'],
                'monetizacion_sena_factor' => $lp['monetizacion_sena_smmlv'],
                'monetizacion_sena_valor' => $lp['monetizacion_sena_valor'],
                'aprendiz_lectiva_pct' => $lp['aprendiz_lectiva_pct'],
                'aprendiz_practica_pct' => $lp['aprendiz_practica_pct'],
                'aprendiz_lectiva_valor' => $lp['aprendiz_lectiva_valor'],
                'aprendiz_practica_valor' => $lp['aprendiz_practica_valor'],
                'nocturnal_start_hour' => $lp['recargo_nocturno_inicio'],
                'nocturnal_surcharge_pct' => $lp['recargo_nocturno_pct'],
                'sunday_rate_default' => $lp['recargo_dominical'],
                'sunday_rate_jul_2025' => 80.0,
                'sunday_rate_jul_2026' => 90.0,
                'sunday_rate_jul_2027' => 100.0,
                'weekly_hours_default' => $lp['jornada_semanal'],
                'monthly_hours_default' => $lp['horas_mes_divisor'],
                'weekly_hours_h1_2026' => 44,
                'weekly_hours_h2_2026' => 42,
                'meta' => $lp['meta'],
            ];
        }

        $cfg = config('colombia_real_estate', []);
        $smmlv = (float) ($cfg['smmlv'] ?? 1750905);
        $auxTrans = (float) ($cfg['auxilio_transporte'] ?? 249095);
        $uvt = (float) ($cfg['uvt'] ?? 52374);

        return [
            'year' => 2026,
            'smmlv' => $smmlv,
            'auxilio_transporte' => $auxTrans,
            'tope_auxilio_transporte' => $smmlv * 2,
            'salario_integral_min' => $smmlv * 13,
            'exoneration_limit' => $smmlv * 10,
            'fsp_limit' => $smmlv * 4,
            'uvt' => $uvt,
            'uvb' => 12110,
            'ipc_arriendo' => 5.10,
            'monetizacion_sena_factor' => 1.5,
            'monetizacion_sena_valor' => round($smmlv * 1.5, 2),
            'aprendiz_lectiva_pct' => 75.0,
            'aprendiz_practica_pct' => 100.0,
            'aprendiz_lectiva_valor' => round($smmlv * 0.75, 2),
            'aprendiz_practica_valor' => round($smmlv, 2),
            'nocturnal_start_hour' => '19:00',
            'nocturnal_surcharge_pct' => 35.0,
            'sunday_rate_default' => 90.0,
            'sunday_rate_jul_2025' => 80.0,
            'sunday_rate_jul_2026' => 90.0,
            'sunday_rate_jul_2027' => 100.0,
            'weekly_hours_default' => 42,
            'monthly_hours_default' => 210,
            'weekly_hours_h1_2026' => 44,
            'weekly_hours_h2_2026' => 42,
        ];
    }

    public static function params2026(): array
    {
        return self::paramsForYear(2026);
    }

    /**
     * Divisor oficial de horas mensuales según jornada semanal (Art. 161 CST · Ley 2101/2021 · Ley 2466/2025):
     * 48h -> 240h · 47h -> 235h · 46h -> 230h · 44h -> 220h · 42h -> 210h.
     */
    public static function monthlyHoursDivisor(int $weeklyHours = 42): int
    {
        if ($weeklyHours <= 42) return 210;
        if ($weeklyHours <= 44) return 220;
        if ($weeklyHours <= 46) return 230;
        if ($weeklyHours <= 47) return 235;
        if ($weeklyHours <= 48) return 240;
        return (int) round(($weeklyHours / 6) * 30);
    }

    /**
     * Liquidación completa de nómina, recargos y costo laboral discriminado según la vigencia legal (2020-2026+).
     */
    public static function calculate(array $input): array
    {
        $fiscalYear = !empty($input['fiscal_year']) ? (int) $input['fiscal_year'] : null;
        if (!$fiscalYear && !empty($input['period_label']) && preg_match('/\b(20\d{2})\b/', (string) $input['period_label'], $ym)) {
            $fiscalYear = (int) $ym[1];
        }
        $p = self::paramsForYear($fiscalYear ?: 2026);
        $smmlv = $p['smmlv'];
        $auxTransFull = $p['auxilio_transporte'];

        $contractClass = (string) ($input['contract_class'] ?? 'indefinido');
        $apprenticePhase = (string) ($input['apprenticeship_phase'] ?? 'practica');
        $platformRel = (string) ($input['platform_relationship'] ?? 'dependiente');
        $salaryType = (string) ($input['salary_type'] ?? 'ordinario');

        $baseSalary = max(0, (float) ($input['base_salary'] ?? $smmlv));
        if ($contractClass === 'aprendizaje_sena') {
            $baseSalary = $apprenticePhase === 'lectiva' ? $p['aprendiz_lectiva_valor'] : $p['aprendiz_practica_valor'];
        }

        $daysWorked = max(0, min(30, (float) ($input['days_worked'] ?? 30)));
        $weeklyHours = (int) ($input['weekly_hours_regime'] ?? ($p['weekly_hours_default'] ?? 42));
        $monthlyHours = self::monthlyHoursDivisor($weeklyHours);
        $sundayRatePct = (float) ($input['sunday_rate_pct'] ?? ($p['sunday_rate_default'] ?? 90.0));
        $sundayFactor = $sundayRatePct / 100;

        $arlLevel = max(1, min(5, (int) ($input['arl_risk_level'] ?? 1)));
        $arlRate = self::ARL_RATES[$arlLevel]['rate'];

        $isIntegral = ($salaryType === 'integral') && ($baseSalary >= $p['salario_integral_min']);
        $isApprenticeLectiva = ($contractClass === 'aprendizaje_sena' && $apprenticePhase === 'lectiva');
        $isApprenticePractica = ($contractClass === 'aprendizaje_sena' && $apprenticePhase === 'practica');
        $isPlatformAutonomo = ($contractClass === 'plataforma_digital' && $platformRel === 'autonomo');

        // 1. Salario básico proporcional
        $basicEarned = round(($baseSalary / 30) * $daysWorked, 2);

        // 2. Valor hora ordinaria y horas extras / recargos (Cap. 8 Ley 2466/2025)
        $hourRate = $monthlyHours > 0 ? ($baseSalary / $monthlyHours) : 0;

        $hedHours = max(0, (float) ($input['hed_hours'] ?? 0));
        $henHours = max(0, (float) ($input['hen_hours'] ?? 0));
        $rnHours = max(0, (float) ($input['rn_hours'] ?? 0));
        $rdfHours = max(0, (float) ($input['rdf_hours'] ?? 0));
        $rndfHours = max(0, (float) ($input['rndf_hours'] ?? 0));
        $hedfHours = max(0, (float) ($input['hedf_hours'] ?? 0));
        $henfHours = max(0, (float) ($input['henf_hours'] ?? 0));

        $hedVal = round($hedHours * $hourRate * 1.25, 2);
        $henVal = round($henHours * $hourRate * 1.75, 2);
        $rnVal = round($rnHours * $hourRate * 0.35, 2);
        $rdfVal = round($rdfHours * $hourRate * $sundayFactor, 2);
        $rndfVal = round($rndfHours * $hourRate * ($sundayFactor + 0.35), 2);
        $hedfVal = round($hedfHours * $hourRate * (1 + $sundayFactor + 0.25), 2);
        $henfVal = round($henfHours * $hourRate * (1 + $sundayFactor + 0.75), 2);

        $overtimeTotal = round($hedVal + $henVal + $rnVal + $rdfVal + $rndfVal + $hedfVal + $henfVal, 2);

        $commissions = max(0, (float) ($input['commissions'] ?? 0));
        $bonuses = max(0, (float) ($input['bonuses'] ?? 0));

        // 3. Auxilio de transporte / conectividad (<= 2 SMMLV, no aplica integral, lectiva ni autónomo plataforma)
        $hasTransportFlag = ($input['has_transport_allowance'] ?? 'Si') === 'Si';
        $qualifiesTransport = $hasTransportFlag
            && !$isIntegral
            && !$isApprenticeLectiva
            && !$isPlatformAutonomo
            && ($baseSalary <= $p['tope_auxilio_transporte']);
        $transportAllowance = $qualifiesTransport ? round(($auxTransFull / 30) * $daysWorked, 2) : 0.0;

        $totalDevengado = round($basicEarned + $transportAllowance + $overtimeTotal + $commissions + $bonuses, 2);

        // 4. Ingreso Base de Cotización (IBC)
        if ($isIntegral) {
            $ibc = round(($basicEarned + $overtimeTotal + $commissions) * 0.70, 2);
        } elseif ($isPlatformAutonomo) {
            // Ley 2466/2025: IBC sobre el 40% de los ingresos netos (mínimo proporcional o 1 SMMLV referencia)
            $ibc = round(max($smmlv, ($basicEarned + $commissions) * 0.40), 2);
        } else {
            $ibc = round($basicEarned + $overtimeTotal + $commissions, 2);
        }
        $ibc = max(0, $ibc);

        // 5. Deducciones del trabajador
        if ($isApprenticeLectiva) {
            $healthEmp = 0.0;
            $pensionEmp = 0.0;
            $fspEmp = 0.0;
        } elseif ($isPlatformAutonomo) {
            // Aporte compartido 60% empresa / 40% trabajador sobre tasas plenas (salud 12.5%, pensión 16%)
            $healthEmp = round($ibc * 0.125 * 0.40, 2);
            $pensionEmp = round($ibc * 0.16 * 0.40, 2);
            $fspEmp = 0.0;
        } else {
            $healthEmp = round($ibc * 0.04, 2);
            $pensionEmp = round($ibc * 0.04, 2);
            $fspRate = 0.0;
            if ($ibc >= $smmlv * 4) {
                $fspRate = 0.01;
                if ($ibc >= $smmlv * 16) $fspRate = 0.012;
                if ($ibc >= $smmlv * 17) $fspRate = 0.014;
                if ($ibc >= $smmlv * 18) $fspRate = 0.016;
                if ($ibc >= $smmlv * 19) $fspRate = 0.018;
                if ($ibc >= $smmlv * 20) $fspRate = 0.020;
            }
            $fspEmp = round($ibc * $fspRate, 2);
        }

        $retencionFuente = max(0, (float) ($input['retencion_fuente'] ?? 0));
        $otherDeductions = max(0, (float) ($input['other_deductions'] ?? 0));
        $totalDeducciones = round($healthEmp + $pensionEmp + $fspEmp + $retencionFuente + $otherDeductions, 2);
        $netPay = round(max(0, $totalDevengado - $totalDeducciones), 2);

        // 6. Aportes del Empleador (Seguridad Social + Parafiscales)
        $exonerationFlag = ($input['exoneration_114_1'] ?? 'Si') === 'Si';
        $isExonerated = $exonerationFlag && ($ibc < $p['exoneration_limit']);

        if ($isApprenticeLectiva) {
            // Ley 2466/2025: fase lectiva -> salud 12.5% a cargo empresa + ARL
            $healthEmpr = round(max($smmlv, $ibc) * 0.125, 2);
            $pensionEmpr = 0.0;
            $arlEmpr = round(max($smmlv, $ibc) * $arlRate, 2);
            $ccfEmpr = 0.0;
            $senaEmpr = 0.0;
            $icbfEmpr = 0.0;
        } elseif ($isPlatformAutonomo) {
            // Ley 2466/2025: plataforma aporta 60% de salud (12.5%) y pensión (16%) + 100% ARL
            $healthEmpr = round($ibc * 0.125 * 0.60, 2);
            $pensionEmpr = round($ibc * 0.16 * 0.60, 2);
            $arlEmpr = round($ibc * $arlRate, 2);
            $ccfEmpr = 0.0;
            $senaEmpr = 0.0;
            $icbfEmpr = 0.0;
        } else {
            $healthEmpr = $isExonerated ? 0.0 : round($ibc * 0.085, 2);
            $pensionEmpr = round($ibc * 0.12, 2);
            $arlEmpr = round($ibc * $arlRate, 2);
            $ccfEmpr = round($ibc * 0.04, 2);
            $senaEmpr = $isExonerated ? 0.0 : round($ibc * 0.02, 2);
            $icbfEmpr = $isExonerated ? 0.0 : round($ibc * 0.03, 2);
        }

        $totalSocialSecurityEmpr = round($healthEmpr + $pensionEmpr + $arlEmpr + $ccfEmpr + $senaEmpr + $icbfEmpr, 2);

        // 7. Provisiones de Prestaciones Sociales (Cap. 10)
        $basePrestaciones = round($basicEarned + $transportAllowance + $overtimeTotal + $commissions, 2);
        $baseVacaciones = round($basicEarned + $commissions, 2);

        if ($isApprenticeLectiva || $isPlatformAutonomo) {
            $primaProv = 0.0;
            $cesantiasProv = 0.0;
            $intCesProv = 0.0;
            $vacacionesProv = 0.0;
            $dotacionProv = 0.0;
        } elseif ($isIntegral) {
            // Salario integral incluye prima, cesantías e intereses en el 30% prestacional; SOLO provisiona vacaciones
            $primaProv = 0.0;
            $cesantiasProv = 0.0;
            $intCesProv = 0.0;
            $vacacionesProv = round($basicEarned * 0.041667, 2);
            $dotacionProv = 0.0;
        } else {
            $primaProv = round($basePrestaciones * 0.083333, 2);
            $cesantiasProv = round($basePrestaciones * 0.083333, 2);
            $intCesProv = round($cesantiasProv * 0.12, 2); // 12% anual sobre cesantía causada del mes (= 1% base)
            $vacacionesProv = round($baseVacaciones * 0.041667, 2);
            // Dotación estimada mensual para salarios <= 2 SMMLV (3 entregas al año ~ 5% SMMLV/mes referencia)
            $dotacionProv = ($baseSalary <= $p['tope_auxilio_transporte']) ? round(($smmlv * 0.05) * ($daysWorked / 30), 2) : 0.0;
        }

        $totalProvisions = round($primaProv + $cesantiasProv + $intCesProv + $vacacionesProv + $dotacionProv, 2);
        $totalEmployerCost = round($totalDevengado + $totalSocialSecurityEmpr + $totalProvisions, 2);
        $costMultiplier = $baseSalary > 0 ? round($totalEmployerCost / max(1, $basicEarned), 4) : 1.0;

        return [
            'params' => $p,
            'contract_class' => $contractClass,
            'weekly_hours_regime' => $weeklyHours,
            'monthly_hours_divisor' => $monthlyHours,
            'hour_rate' => round($hourRate, 2),
            'sunday_rate_pct' => $sundayRatePct,
            'arl_level' => $arlLevel,
            'arl_pct' => self::ARL_RATES[$arlLevel]['pct'],
            'exoneration_applied' => $isExonerated,
            'ibc' => $ibc,

            'base_salary_snapshot' => $baseSalary,
            'basic_salary_earned' => $basicEarned,
            'transport_allowance' => $transportAllowance,
            'overtime_detail' => [
                'hed' => ['hours' => $hedHours, 'factor' => '1.25x (+25%)', 'amount' => $hedVal],
                'hen' => ['hours' => $henHours, 'factor' => '1.75x (+75%)', 'amount' => $henVal],
                'rn' => ['hours' => $rnHours, 'factor' => '+35% (' . ($p['nocturnal_start_hour'] ?? '19:00') . '–06:00)', 'amount' => $rnVal],
                'rdf' => ['hours' => $rdfHours, 'factor' => '+' . $sundayRatePct . '% Dom/Fest', 'amount' => $rdfVal],
                'rndf' => ['hours' => $rndfHours, 'factor' => '+' . ($sundayRatePct + 35) . '% Noc Dom/Fest', 'amount' => $rndfVal],
                'hedf' => ['hours' => $hedfHours, 'factor' => (1 + $sundayFactor + 0.25) . 'x Ext Diu Dom', 'amount' => $hedfVal],
                'henf' => ['hours' => $henfHours, 'factor' => (1 + $sundayFactor + 0.75) . 'x Ext Noc Dom', 'amount' => $henfVal],
            ],
            'overtime_surcharges_total' => $overtimeTotal,
            'commissions' => $commissions,
            'bonuses' => $bonuses,
            'total_devengado' => $totalDevengado,

            'health_employee' => $healthEmp,
            'pension_employee' => $pensionEmp,
            'fsp_employee' => $fspEmp,
            'retencion_fuente' => $retencionFuente,
            'other_deductions' => $otherDeductions,
            'total_deducciones' => $totalDeducciones,
            'net_pay' => $netPay,

            'health_employer' => $healthEmpr,
            'pension_employer' => $pensionEmpr,
            'arl_employer' => $arlEmpr,
            'ccf_employer' => $ccfEmpr,
            'sena_employer' => $senaEmpr,
            'icbf_employer' => $icbfEmpr,
            'total_social_security_employer' => $totalSocialSecurityEmpr,

            'prima_provision' => $primaProv,
            'cesantias_provision' => $cesantiasProv,
            'intereses_cesantias_provision' => $intCesProv,
            'vacaciones_provision' => $vacacionesProv,
            'dotacion_provision' => $dotacionProv,
            'total_provisions' => $totalProvisions,

            'total_employer_cost' => $totalEmployerCost,
            'cost_multiplier' => $costMultiplier,
        ];
    }

    /**
     * Calcula cuota obligatoria de aprendices SENA y valor de monetización según la vigencia (1,0 SMMLV 2020-2024 · 1,5 SMMLV desde jun 2025).
     */
    public static function calculateSenaQuota(int $employeesCount, ?int $year = null): array
    {
        $p = self::paramsForYear($year ?: 2026);
        $required = $employeesCount >= 15 ? (int) floor($employeesCount / 20) + ($employeesCount >= 15 && $employeesCount < 20 ? 1 : 0) : 0;
        if ($employeesCount >= 20) {
            $required = (int) floor($employeesCount / 20);
        }

        $monthlyMonetization = round($required * $p['monetizacion_sena_valor'], 2);
        $monthlyLectivaCost = round($required * ($p['aprendiz_lectiva_valor'] + ($p['smmlv'] * 0.13022)), 2);
        $monthlyPracticaCost = round($required * ($p['aprendiz_practica_valor'] + $p['auxilio_transporte'] + ($p['smmlv'] * 0.3785)), 2);

        return [
            'year' => $p['year'],
            'employees_count' => $employeesCount,
            'required_apprentices' => $required,
            'monetizacion_factor' => $p['monetizacion_sena_factor'],
            'monetizacion_unit_2026' => $p['monetizacion_sena_valor'],
            'monetizacion_total_month' => $monthlyMonetization,
            'monetizacion_total_year' => round($monthlyMonetization * 12, 2),
            'estimated_lectiva_month' => $monthlyLectivaCost,
            'estimated_practica_month' => $monthlyPracticaCost,
        ];
    }

    /**
     * Resumen estructurado de los 10 capítulos de la Cartilla del Trabajo 2026 (Ley 2466 de 2025).
     */
    public static function cartilla2026Chapters(): array
    {
        $p = self::params2026();
        return [
            ['num' => 1, 'title' => 'Contrato de trabajo y sus clases', 'icon' => 'assignment', 'highlight' => 'Regla general: término indefinido. Fijo escrito máx. 4 años. Obra o labor y ocasional delimitados.'],
            ['num' => 2, 'title' => 'Licencias remuneradas al trabajador', 'icon' => 'event_available', 'highlight' => 'Ampliadas en Ley 2466/2025: citas médicas urgentes/especialistas, deberes escolares, ciclo menstrual incapacitante, luto 5 días, maternidad y paternidad.'],
            ['num' => 3, 'title' => 'Contrato de aprendizaje y monetización', 'icon' => 'school', 'highlight' => 'Pasa a contrato laboral especial: 75% SMMLV lectiva ($' . number_format($p['aprendiz_lectiva_valor'], 0, ',', '.') . ') y 100% práctica ($' . number_format($p['aprendiz_practica_valor'], 0, ',', '.') . '). Monetización: 1,5 SMMLV ($' . number_format($p['monetizacion_sena_valor'], 0, ',', '.') . ').'],
            ['num' => 4, 'title' => 'Servidores domésticos. Contrato y obligaciones', 'icon' => 'home', 'highlight' => 'Contrato laboral escrito obligatorio, jornada máxima reducida, afiliación plena a EPS/AFP/ARL/CCF, prima, cesantías y dotación.'],
            ['num' => 5, 'title' => 'Trabajadores en plataformas digitales de reparto', 'icon' => 'delivery_dining', 'highlight' => 'Dos modalidades: dependiente o autónomo (seguridad social 60% empresa / 40% repartidor sobre IBC 40% + ARL 100% empresa).'],
            ['num' => 6, 'title' => 'Procesos disciplinarios y trámite obligatorio', 'icon' => 'gavel', 'highlight' => 'Debido proceso estricto Art. 115 CST: citación escrita con pruebas, mín. 5 días para descargos, contradicción, decisión motivada y doble instancia.'],
            ['num' => 7, 'title' => 'Reglamento Interno de Trabajo (RIT)', 'icon' => 'menu_book', 'highlight' => 'Actualización obligatoria a Ley 2466/2025, escala de faltas/sanciones, desconexión laboral (Ley 2191) y acoso laboral (Ley 1010).'],
            ['num' => 8, 'title' => 'Jornadas de trabajo y su rebaja', 'icon' => 'schedule', 'highlight' => 'Rebaja a 42 h/sem desde el 15 jul 2026 (divisor 210h). Nocturno desde 7:00 p.m. (+35%). Dominical/festivo: 90% desde jul 2026 (100% en 2027).'],
            ['num' => 9, 'title' => 'Empresas de servicios temporales (EST)', 'icon' => 'business_center', 'highlight' => 'Límite estricto Art. 77 Ley 50/1990: solo labores ocasionales, reemplazos o picos temporales máx. 6 + 6 meses. Prohibida tercerización permanente.'],
            ['num' => 10, 'title' => 'Todos los costos laborales discriminados 2026', 'icon' => 'calculate', 'highlight' => 'SMMLV $' . number_format($p['smmlv'], 0, ',', '.') . ' + Aux. Transporte $' . number_format($p['auxilio_transporte'], 0, ',', '.') . ' + Seguridad Social, Parafiscales, Exoneración Art. 114-1 E.T. y Prestaciones.'],
        ];
    }
}
