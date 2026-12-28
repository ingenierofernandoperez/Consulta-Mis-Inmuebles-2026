<?php

namespace App\Services;

use App\Models\HrWorkRegulation;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Inicialización idempotente del módulo de Recursos Humanos
 * basado en la Cartilla del Trabajo 2026 (21ª ed., Reforma Laboral Ley 2466 de 2025).
 */
class HrSchemaService
{
    protected static bool $bootstrapped = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$bootstrapped) {
            return;
        }

        if (!Schema::hasTable('hr_contracts')) {
            Schema::create('hr_contracts', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('agency_id')->nullable()->index();
                $table->unsignedBigInteger('position_id')->nullable()->index();
                $table->string('job_title', 160)->nullable();
                $table->string('department_area', 120)->nullable();

                // Clases de contrato (Caps. 1, 3, 4, 5 y 9 Cartilla del Trabajo 2026)
                $table->string('contract_class', 40)->default('indefinido')->index();
                $table->string('work_modality', 40)->default('presencial');
                $table->string('apprenticeship_phase', 25)->nullable(); // lectiva | practica
                $table->string('platform_relationship', 30)->nullable(); // dependiente | autonomo
                $table->string('est_company_name', 180)->nullable();
                $table->string('est_causal', 120)->nullable();
                $table->date('est_max_end_date')->nullable();

                // Remuneración, jornada y seguridad social (Caps. 8 y 10)
                $table->string('salary_type', 30)->default('ordinario'); // ordinario | integral | apoyo_aprendizaje | medio_tiempo
                $table->decimal('base_salary', 14, 2)->default(1750905);
                $table->string('has_transport_allowance', 5)->default('Si');
                $table->string('exoneration_114_1', 5)->default('Si');
                $table->unsignedTinyInteger('arl_risk_level')->default(1); // 1 a 5
                $table->unsignedTinyInteger('weekly_hours')->default(42); // 44 hasta 14 jul 2026 -> 42 desde 15 jul 2026
                $table->string('shift_type', 30)->default('diurna'); // diurna | nocturna | mixta | rotativa

                // Afiliaciones
                $table->string('eps_name', 120)->nullable();
                $table->string('afp_name', 120)->nullable();
                $table->string('arl_name', 120)->nullable();
                $table->string('ccf_name', 120)->nullable();
                $table->string('cesantias_fund', 120)->nullable();

                // Vigencia
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->unsignedSmallInteger('probation_days')->default(60);
                $table->string('status', 30)->default('activo')->index(); // borrador | activo | suspendido | terminado
                $table->date('termination_date')->nullable();
                $table->string('termination_reason', 180)->nullable();
                $table->text('special_clauses')->nullable();
                $table->text('notes')->nullable();
                $table->string('barcode', 120)->nullable();
                $table->string('verification_hash', 80)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('hr_leaves')) {
            Schema::create('hr_leaves', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('hr_contract_id')->nullable()->index();
                $table->string('leave_type', 50)->index(); // maternidad, paternidad, luto, calamidad_domestica, cita_medica, obligacion_escolar, incapacidad_menstrual, sufragio, citacion_judicial, sindical, vacaciones, incapacidad_eps, incapacidad_arl, no_remunerada
                $table->string('is_remunerated', 5)->default('Si');
                $table->date('start_date');
                $table->date('end_date');
                $table->decimal('days_count', 6, 2)->default(1);
                $table->decimal('hours_count', 6, 2)->default(0);
                $table->string('legal_basis', 200)->nullable();
                $table->text('reason')->nullable();
                $table->string('support_file', 255)->nullable();
                $table->string('status', 30)->default('pendiente')->index(); // pendiente | aprobada | rechazada | cumplida
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->text('approval_notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('hr_disciplinary_processes')) {
            Schema::create('hr_disciplinary_processes', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('hr_contract_id')->nullable()->index();
                $table->unsignedBigInteger('instructor_id')->nullable();
                $table->string('fault_severity', 30)->default('leve'); // leve | grave | gravisima
                $table->string('rit_article_ref', 180)->nullable();
                $table->date('opening_date');
                $table->text('facts_description');
                $table->text('evidence_summary')->nullable();
                $table->date('citation_date')->nullable();
                $table->dateTime('hearing_date')->nullable();
                $table->text('employee_defense')->nullable();
                $table->string('witnesses_or_union', 255)->nullable();
                $table->date('decision_date')->nullable();
                $table->string('decision_type', 45)->nullable(); // archivo | llamado_atencion | multa_rit | suspension | terminacion_justa_causa
                $table->unsignedSmallInteger('suspension_days')->default(0);
                $table->text('decision_rationale')->nullable();
                $table->string('appeal_submitted', 5)->default('No');
                $table->text('appeal_notes')->nullable();
                $table->text('appeal_resolution')->nullable();
                $table->string('status', 30)->default('apertura')->index(); // apertura | citado | en_descargos | decidido | en_apelacion | cerrado | archivado
                $table->string('verification_hash', 80)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('hr_payrolls')) {
            Schema::create('hr_payrolls', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('hr_contract_id')->nullable()->index();
                $table->unsignedBigInteger('accounting_entry_id')->nullable()->index();
                $table->unsignedSmallInteger('period_year')->index();
                $table->unsignedTinyInteger('period_month')->index();
                $table->string('period_type', 25)->default('mensual'); // mensual | quincena_1 | quincena_2
                $table->decimal('days_worked', 5, 2)->default(30);
                $table->unsignedTinyInteger('weekly_hours_regime')->default(42);
                $table->decimal('sunday_rate_pct', 5, 2)->default(90.00);
                $table->string('exoneration_114_1', 5)->default('Si');

                // Horas extras y recargos (Cap. 8 Ley 2466/2025)
                $table->decimal('hed_hours', 6, 2)->default(0);
                $table->decimal('hen_hours', 6, 2)->default(0);
                $table->decimal('rn_hours', 6, 2)->default(0);
                $table->decimal('rdf_hours', 6, 2)->default(0);
                $table->decimal('rndf_hours', 6, 2)->default(0);
                $table->decimal('hedf_hours', 6, 2)->default(0);
                $table->decimal('henf_hours', 6, 2)->default(0);

                // Devengado
                $table->decimal('base_salary_snapshot', 14, 2)->default(0);
                $table->decimal('basic_salary_earned', 14, 2)->default(0);
                $table->decimal('transport_allowance', 14, 2)->default(0);
                $table->decimal('overtime_surcharges_total', 14, 2)->default(0);
                $table->decimal('commissions', 14, 2)->default(0);
                $table->decimal('bonuses', 14, 2)->default(0);
                $table->decimal('total_devengado', 14, 2)->default(0);

                // Deducciones empleado
                $table->decimal('health_employee', 14, 2)->default(0);
                $table->decimal('pension_employee', 14, 2)->default(0);
                $table->decimal('fsp_employee', 14, 2)->default(0);
                $table->decimal('retencion_fuente', 14, 2)->default(0);
                $table->decimal('other_deductions', 14, 2)->default(0);
                $table->decimal('total_deducciones', 14, 2)->default(0);
                $table->decimal('net_pay', 14, 2)->default(0);

                // Aportes empleador (Seguridad Social + Parafiscales)
                $table->decimal('health_employer', 14, 2)->default(0);
                $table->decimal('pension_employer', 14, 2)->default(0);
                $table->decimal('arl_employer', 14, 2)->default(0);
                $table->decimal('ccf_employer', 14, 2)->default(0);
                $table->decimal('sena_employer', 14, 2)->default(0);
                $table->decimal('icbf_employer', 14, 2)->default(0);
                $table->decimal('total_social_security_employer', 14, 2)->default(0);

                // Provisiones Prestaciones Sociales
                $table->decimal('prima_provision', 14, 2)->default(0);
                $table->decimal('cesantias_provision', 14, 2)->default(0);
                $table->decimal('intereses_cesantias_provision', 14, 2)->default(0);
                $table->decimal('vacaciones_provision', 14, 2)->default(0);
                $table->decimal('dotacion_provision', 14, 2)->default(0);
                $table->decimal('total_provisions', 14, 2)->default(0);

                // Costo total empresa (Cap. 10 Cartilla del Trabajo 2026)
                $table->decimal('total_employer_cost', 14, 2)->default(0);
                $table->longText('breakdown_json')->nullable();
                $table->string('status', 30)->default('aprobada')->index(); // borrador | aprobada | pagada | contabilizada
                $table->timestamp('paid_at')->nullable();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('hr_work_regulations')) {
            Schema::create('hr_work_regulations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('title', 200);
                $table->string('version', 30)->default('2026.1');
                $table->date('effective_date');
                $table->string('approval_act', 180)->nullable();
                $table->string('legal_framework', 255)->nullable();
                $table->longText('content_html');
                $table->string('status', 30)->default('vigente')->index(); // borrador | vigente | historico
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        self::$bootstrapped = true;
        self::seedDefaultWorkRegulation();
    }

    protected static function seedDefaultWorkRegulation(): void
    {
        try {
            if (HrWorkRegulation::count() > 0) {
                return;
            }

            HrWorkRegulation::create([
                'code' => 'RIT-CMI-2026',
                'title' => 'Reglamento Interno de Trabajo — Consulta Mis Inmuebles S.A.S. (Actualizado Ley 2466 de 2025)',
                'version' => '2026.1',
                'effective_date' => '2026-01-01',
                'approval_act' => 'Resolución de Gerencia General No. 001-2026 · Publicación Art. 119 CST',
                'legal_framework' => 'CST, Ley 2466 de 2025 (Reforma Laboral), Ley 2101 de 2021, Ley 1010 de 2006, Ley 2191 de 2022',
                'status' => 'vigente',
                'content_html' => self::defaultRitHtml(),
            ]);
        } catch (\Throwable $e) {
            // No bloquear si la BD aún no permite escritura
        }
    }

    public static function defaultRitHtml(): string
    {
        return <<<'HTML'
<h2>CAPÍTULO I · OBJETO, CAMPO DE APLICACIÓN Y PRINCIPIOS</h2>
<p><strong>Artículo 1.</strong> El presente Reglamento Interno de Trabajo (RIT) rige las relaciones laborales entre <strong>CONSULTA MIS INMUEBLES S.A.S.</strong> (NIT 901.575.056-8) y todos sus trabajadores vinculados mediante cualquiera de las modalidades previstas en el Código Sustantivo del Trabajo y la <strong>Reforma Laboral — Ley 2466 de 2025</strong>.</p>
<p><strong>Artículo 2.</strong> Forman parte integral de este reglamento las disposiciones sobre trabajo digno, igualdad de género, no discriminación, desconexión laboral (Ley 2191 de 2022), prevención del acoso laboral (Ley 1010 de 2006) y el procedimiento disciplinario con debido proceso obligatorio (Art. 115 CST modificado por la Ley 2466 de 2025).</p>

<h2>CAPÍTULO II · CONTRATACIÓN LABORAL Y MODALIDADES (LEY 2466 DE 2025)</h2>
<p><strong>Artículo 3. Regla General de Estabilidad.</strong> El contrato a término indefinido constituye la regla general de vinculación. Los contratos a término fijo deberán constar por escrito, indicar la necesidad temporal y no podrán exceder el límite legal de cuatro (4) años con sus prórrogas.</p>
<p><strong>Artículo 4. Contrato de Aprendizaje SENA.</strong> Conforme a la Ley 2466 de 2025, el contrato de aprendizaje adquiere naturaleza de contrato laboral especial a término fijo con remuneración mínima del <strong>75% SMMLV en fase lectiva</strong> (salud y ARL) y del <strong>100% SMMLV en fase práctica</strong> (seguridad social integral y prestaciones sociales). En caso de monetización se aplicará la tarifa legal vigente de <strong>1,5 SMMLV</strong> por aprendiz.</p>
<p><strong>Artículo 5. Modalidades Especiales.</strong> Se garantizan plenas condiciones legales en trabajo a distancia/teletrabajo/híbrido (con auxilio de conectividad digital cuando el salario no supere 2 SMMLV), personal de servicios generales o domésticos y vinculación excepcional mediante Empresas de Servicios Temporales (EST) únicamente bajo las causales taxativas del Art. 77 de la Ley 50 de 1990 (máximo 6 meses prorrogables por 6 meses).</p>

<h2>CAPÍTULO III · JORNADA LABORAL, REBAJA A 42 HORAS Y RECARGOS 2026</h2>
<p><strong>Artículo 6. Rebaja Gradual de Jornada (Ley 2101 de 2021 y Ley 2466 de 2025).</strong> La jornada máxima ordinaria será de <strong>44 horas semanales hasta el 14 de julio de 2026</strong> y se reducirá a <strong>42 horas semanales a partir del 15 de julio de 2026</strong>, distribuidas de común acuerdo en cinco (5) o seis (6) días sin disminución salarial ni afectación de derechos adquiridos.</p>
<p><strong>Artículo 7. Jornada Diurna, Nocturna y Recargos.</strong> Conforme a la Ley 2466 de 2025:</p>
<ul>
<li><strong>Trabajo diurno:</strong> de 6:00 a.m. a 7:00 p.m.</li>
<li><strong>Trabajo nocturno:</strong> de <strong>7:00 p.m. a 6:00 a.m.</strong> del día siguiente, con recargo mínimo del <strong>35%</strong> sobre la hora ordinaria.</li>
<li><strong>Trabajo en domingos y festivos:</strong> recargo progresivo del <strong>80%</strong> (julio 2025), <strong>90% desde julio de 2026</strong> y <strong>100% desde julio de 2027</strong>.</li>
<li><strong>Horas extras:</strong> límite máximo de 2 horas diarias y 12 semanales; extra diurna +25%, extra nocturna +75%.</li>
</ul>

<h2>CAPÍTULO IV · LICENCIAS REMUNERADAS OBLIGATORIAS</h2>
<p><strong>Artículo 8.</strong> La empresa concederá licencias remuneradas en los términos de la Ley 2466 de 2025 y el CST: maternidad (18 semanas), paternidad, luto (5 días hábiles), calamidad doméstica grave comprobada, asistencia a citas médicas de urgencia o programadas con especialista, obligaciones escolares como acudiente, incapacidad derivada de ciclos menstruales incapacitantes, ejercicio del sufragio, citaciones judiciales/administrativas y comisiones sindicales.</p>

<h2>CAPÍTULO V · PROCEDIMIENTO DISCIPLINARIO OBLIGATORIO (ART. 115 CST · LEY 2466 DE 2025)</h2>
<p><strong>Artículo 9. Garantía del Debido Proceso.</strong> Ninguna sanción disciplinaria ni despido con justa causa por conducta disciplinaria tendrá validez sin agotar previamente el siguiente trámite obligatorio:</p>
<ol>
<li><strong>Comunicación formal de apertura y citación a descargos:</strong> por escrito, detallando los hechos concretos, la falta presunta, las normas del RIT y anexando copia de las pruebas recaudadas.</li>
<li><strong>Término de defensa:</strong> se garantizará un plazo razonable mínimo de <strong>cinco (5) días hábiles</strong> antes de la diligencia para que el trabajador prepare su defensa y allegue pruebas.</li>
<li><strong>Diligencia de descargos:</strong> el trabajador podrá rendir descargos verbales o escritos, controvertir pruebas y asistir acompañado de dos (2) compañeros o representantes sindicales.</li>
<li><strong>Decisión motivada y proporcional:</strong> se notificará por escrito indicando los fundamentos fácticos, probatorios y normativos.</li>
<li><strong>Impugnación / Doble instancia:</strong> el trabajador podrá impugnar la decisión dentro de los términos legales ante instancia superior de la Gerencia.</li>
</ol>

<h2>CAPÍTULO VI · ESCALA DE FALTAS, SANCIONES, ACOSO Y DESCONEXIÓN LABORAL</h2>
<p><strong>Artículo 10. Escala de Sanciones.</strong> Faltas leves: llamado de atención escrito con copia a hoja de vida o multa conforme al Art. 113 CST. Faltas graves o reincidencia: suspensión hasta por 8 días (primera vez) o hasta 2 meses (reincidencia). Faltas gravísimas: terminación con justa causa previo agotamiento íntegro del procedimiento del Capítulo V.</p>
<p><strong>Artículo 11. Desconexión Laboral y Comité de Convivencia.</strong> Se garantiza el derecho a la desconexión laboral fuera de la jornada ordinaria (Ley 2191 de 2022) y la operación activa del Comité de Convivencia Laboral conforme a la Ley 1010 de 2006 y la Resolución 652 de 2012.</p>
HTML;
    }
}
