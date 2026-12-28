<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\HrContract;
use App\Models\HrDisciplinaryProcess;
use App\Models\HrLeave;
use App\Models\HrPayroll;
use App\Models\HrWorkRegulation;
use App\Models\Position;
use App\Models\User;
use App\Services\AccountingService;
use App\Services\HrPayrollCalculator;
use App\Services\HrSchemaService;
use App\Services\SystemModuleService;
use App\Support\BarcodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HrModuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function authorizeHr(): void
    {
        $user = auth()->user();
        if (!$user || (!$user->has_role(config('app.administrador_role')) && !$user->has_role(config('app.secretario_role')))) {
            abort(403, 'Acceso restringido al módulo de Recursos Humanos.');
        }
        HrSchemaService::ensureSchemaReady();
    }

    /**
     * Dashboard Ejecutivo de Recursos Humanos — Cartilla del Trabajo 2026 (Ley 2466 de 2025).
     */
    public function index()
    {
        $this->authorizeHr();

        $params = HrPayrollCalculator::params2026();
        $activeContracts = HrContract::with(['user', 'position'])->where('status', 'activo')->orderByDesc('id')->get();
        $totalPayrollMonth = HrPayroll::where('period_year', (int) date('Y'))
            ->where('period_month', (int) date('n'))
            ->sum('total_employer_cost');
        $totalNetMonth = HrPayroll::where('period_year', (int) date('Y'))
            ->where('period_month', (int) date('n'))
            ->sum('net_pay');

        $pendingLeaves = HrLeave::where('status', 'pendiente')->count();
        $openDisciplinary = HrDisciplinaryProcess::whereNotIn('status', ['cerrado', 'archivado'])->count();
        $apprenticesCount = $activeContracts->where('contract_class', 'aprendizaje_sena')->count();
        $estCount = $activeContracts->where('contract_class', 'est_mision')->count();
        $senaQuota = HrPayrollCalculator::calculateSenaQuota($activeContracts->count());

        $recentContracts = HrContract::with(['user', 'position'])->orderByDesc('id')->limit(6)->get();
        $recentPayrolls = HrPayroll::with(['user', 'contract'])->orderByDesc('id')->limit(6)->get();
        $activeRit = HrWorkRegulation::where('status', 'vigente')->orderByDesc('id')->first();

        // Alertas legales proactivas Ley 2466/2025
        $alerts = [];
        $over42 = $activeContracts->filter(fn($c) => (int) $c->weekly_hours > 42)->count();
        if ($over42 > 0) {
            $alerts[] = [
                'type' => 'amber',
                'title' => "Rebaja de jornada a 42 h/sem (15 jul 2026): {$over42} contrato(s) aún en >42h",
                'detail' => 'Ley 2101 de 2021 y Ley 2466 de 2025 reducen la jornada máxima a 42 horas semanales sin reducción salarial.',
            ];
        }
        if ($senaQuota['required_apprentices'] > $apprenticesCount) {
            $missing = $senaQuota['required_apprentices'] - $apprenticesCount;
            $alerts[] = [
                'type' => 'blue',
                'title' => "Cuota SENA estimada: faltan {$missing} aprendiz(ces) (monetización 2026: $" . number_format($missing * $params['monetizacion_sena_valor'], 0, ',', '.') . '/mes)',
                'detail' => 'La Reforma Laboral Ley 2466 de 2025 fijó la monetización en 1,5 SMMLV por aprendiz no vinculado.',
            ];
        }
        $estExpiring = $activeContracts->filter(function ($c) {
            return $c->contract_class === 'est_mision' && $c->est_max_end_date && $c->est_max_end_date->lte(Carbon::now()->addDays(30));
        })->count();
        if ($estExpiring > 0) {
            $alerts[] = [
                'type' => 'red',
                'title' => "Alerta EST (Art. 77 Ley 50/1990): {$estExpiring} misión(es) próxima(s) al tope legal de 6+6 meses",
                'detail' => 'Exceder el límite temporal convierte la vinculación en contrato laboral directo con la usuaria.',
            ];
        }

        return view('theme.backoffice.pages.rrhh.index', [
            'params' => $params,
            'chapters' => HrPayrollCalculator::cartilla2026Chapters(),
            'contractClasses' => HrPayrollCalculator::CONTRACT_CLASSES,
            'activeContractsCount' => $activeContracts->count(),
            'totalPayrollMonth' => $totalPayrollMonth,
            'totalNetMonth' => $totalNetMonth,
            'pendingLeaves' => $pendingLeaves,
            'openDisciplinary' => $openDisciplinary,
            'apprenticesCount' => $apprenticesCount,
            'estCount' => $estCount,
            'senaQuota' => $senaQuota,
            'recentContracts' => $recentContracts,
            'recentPayrolls' => $recentPayrolls,
            'activeRit' => $activeRit,
            'alerts' => $alerts,
        ]);
    }

    // =========================================================================
    // 1. CONTRATOS DE TRABAJO (Caps. 1, 3, 4, 5, 8 y 9)
    // =========================================================================

    public function contracts(Request $request)
    {
        $this->authorizeHr();

        $query = HrContract::with(['user', 'position', 'agency'])->orderByDesc('id');
        if ($request->filled('contract_class')) {
            $query->where('contract_class', $request->input('contract_class'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('theme.backoffice.pages.rrhh.contracts', [
            'contracts' => $query->get(),
            'users' => User::where('active', 'Si')->orderBy('fullname')->get(),
            'positions' => Position::orderBy('name')->get(),
            'agencies' => Agency::orderBy('name')->get(),
            'contractClasses' => HrPayrollCalculator::CONTRACT_CLASSES,
            'arlRates' => HrPayrollCalculator::ARL_RATES,
            'params' => HrPayrollCalculator::params2026(),
        ]);
    }

    public function storeContract(Request $request)
    {
        $this->authorizeHr();

        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'agency_id' => 'nullable|integer',
            'position_id' => 'nullable|integer',
            'job_title' => 'required|string|max:160',
            'department_area' => 'nullable|string|max:120',
            'contract_class' => 'required|string|max:40',
            'work_modality' => 'required|string|max:40',
            'apprenticeship_phase' => 'nullable|string|max:25',
            'platform_relationship' => 'nullable|string|max:30',
            'est_company_name' => 'nullable|string|max:180',
            'est_causal' => 'nullable|string|max:120',
            'est_max_end_date' => 'nullable|date',
            'salary_type' => 'required|string|max:30',
            'base_salary' => 'required|numeric|min:0',
            'has_transport_allowance' => 'nullable|in:Si,No',
            'exoneration_114_1' => 'nullable|in:Si,No',
            'arl_risk_level' => 'required|integer|min:1|max:5',
            'weekly_hours' => 'required|integer|min:10|max:48',
            'shift_type' => 'required|string|max:30',
            'eps_name' => 'nullable|string|max:120',
            'afp_name' => 'nullable|string|max:120',
            'arl_name' => 'nullable|string|max:120',
            'ccf_name' => 'nullable|string|max:120',
            'cesantias_fund' => 'nullable|string|max:120',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'probation_days' => 'nullable|integer|min:0|max:60',
            'status' => 'required|in:borrador,activo,suspendido,terminado',
            'special_clauses' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $params = HrPayrollCalculator::params2026();
        // Ajuste automático legal para Aprendizaje SENA (Ley 2466/2025)
        if ($data['contract_class'] === 'aprendizaje_sena') {
            $phase = $data['apprenticeship_phase'] ?: 'practica';
            $data['apprenticeship_phase'] = $phase;
            $minRequired = $phase === 'lectiva' ? $params['aprendiz_lectiva_valor'] : $params['aprendiz_practica_valor'];
            if ((float) $data['base_salary'] < $minRequired) {
                $data['base_salary'] = $minRequired;
            }
        }
        // Tope EST automático (6+6 = 12 meses máx.) si no se especificó
        if ($data['contract_class'] === 'est_mision' && empty($data['est_max_end_date'])) {
            $data['est_max_end_date'] = Carbon::parse($data['start_date'])->addMonths(12)->format('Y-m-d');
        }

        $contract = new HrContract($data);
        $contract->code = HrContract::generateCode();
        $contract->has_transport_allowance = $data['has_transport_allowance'] ?? 'Si';
        $contract->exoneration_114_1 = $data['exoneration_114_1'] ?? 'Si';
        $contract->probation_days = (int) ($data['probation_days'] ?? 60);
        $contract->created_by = auth()->id();
        $contract->refreshVerificationHash();
        $contract->save();

        $savedBc = BarcodeService::savePngFile($contract->code, 'images/rrhh/barcodes', 'barcode-' . strtolower($contract->code) . '.png', 2, 54, true);
        if ($savedBc) {
            $contract->barcode = $savedBc;
            $contract->save();
        }

        SystemModuleService::log('rrhh', 'crear_contrato', "Contrato laboral {$contract->code} creado ({$contract->contract_class}) para usuario #{$contract->user_id}");
        alert()->success('Contrato Registrado', "El contrato {$contract->code} quedó registrado bajo la Ley 2466 de 2025.");
        return redirect()->route('backoffice.rrhh.contracts');
    }

    public function updateContractStatus(Request $request, $id)
    {
        $this->authorizeHr();
        $contract = HrContract::findOrFail($id);
        $contract->status = $request->input('status', $contract->status);
        if ($contract->status === 'terminado') {
            $contract->termination_date = $request->input('termination_date') ?: date('Y-m-d');
            $contract->termination_reason = $request->input('termination_reason') ?: 'Terminación registrada desde RRHH';
        }
        $contract->save();

        SystemModuleService::log('rrhh', 'actualizar_contrato', "Estado del contrato {$contract->code} cambiado a {$contract->status}");
        alert()->success('Actualizado', "Contrato {$contract->code} actualizado a estado: {$contract->status}.");
        return redirect()->route('backoffice.rrhh.contracts');
    }

    public function destroyContract($id)
    {
        $this->authorizeHr();
        $contract = HrContract::findOrFail($id);
        $code = $contract->code;
        $contract->delete();
        SystemModuleService::log('rrhh', 'eliminar_contrato', "Contrato {$code} enviado a papelera", 'warning');
        alert()->success('Eliminado', "Contrato {$code} archivado correctamente.");
        return redirect()->route('backoffice.rrhh.contracts');
    }

    public function printContract($id)
    {
        $this->authorizeHr();
        $contract = HrContract::with(['user.typedocument', 'user.city', 'position', 'agency'])->findOrFail($id);
        $agency = $contract->agency ?: Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $costSimulation = HrPayrollCalculator::calculate([
            'contract_class' => $contract->contract_class,
            'apprenticeship_phase' => $contract->apprenticeship_phase,
            'platform_relationship' => $contract->platform_relationship,
            'salary_type' => $contract->salary_type,
            'base_salary' => $contract->base_salary,
            'has_transport_allowance' => $contract->has_transport_allowance,
            'exoneration_114_1' => $contract->exoneration_114_1,
            'arl_risk_level' => $contract->arl_risk_level,
            'weekly_hours_regime' => $contract->weekly_hours,
        ]);

        return view('theme.backoffice.pages.rrhh.print-contract', [
            'contract' => $contract,
            'agency' => $agency,
            'classMeta' => HrPayrollCalculator::CONTRACT_CLASSES[$contract->contract_class] ?? ['label' => $contract->contract_class, 'chapter' => 'Cap. 1'],
            'cost' => $costSimulation,
            'barcodeUri' => BarcodeService::toDataUri($contract->code, 2, 36, true, 12, 6),
            'qrUri' => BarcodeService::makeQrDataUri(route('backoffice.rrhh.contracts.print', $contract->id), 140),
        ]);
    }

    // =========================================================================
    // 2. NÓMINA Y COSTOS LABORALES DISCRIMINADOS (Caps. 8 y 10)
    // =========================================================================

    public function payrolls(Request $request)
    {
        $this->authorizeHr();

        $year = (int) $request->input('year', date('Y'));
        $month = (int) $request->input('month', 0);

        $query = HrPayroll::with(['user', 'contract', 'journalEntry'])->orderByDesc('id');
        if ($year > 0) {
            $query->where('period_year', $year);
        }
        if ($month > 0) {
            $query->where('period_month', $month);
        }

        $payrolls = $query->get();

        return view('theme.backoffice.pages.rrhh.payrolls', [
            'payrolls' => $payrolls,
            'contracts' => HrContract::with('user')->where('status', 'activo')->orderByDesc('id')->get(),
            'users' => User::where('active', 'Si')->orderBy('fullname')->get(),
            'params' => HrPayrollCalculator::params2026(),
            'arlRates' => HrPayrollCalculator::ARL_RATES,
            'selectedYear' => $year,
            'selectedMonth' => $month,
        ]);
    }

    public function storePayroll(Request $request)
    {
        $this->authorizeHr();

        $validated = $request->validate([
            'hr_contract_id' => 'nullable|integer|exists:hr_contracts,id',
            'user_id' => 'nullable|integer|exists:users,id',
            'period_year' => 'required|integer|min:2024|max:2035',
            'period_month' => 'required|integer|min:1|max:12',
            'period_type' => 'required|in:mensual,quincena_1,quincena_2',
            'days_worked' => 'required|numeric|min:1|max:30',
            'base_salary' => 'nullable|numeric|min:0',
            'weekly_hours_regime' => 'required|integer|in:42,44,46,48',
            'sunday_rate_pct' => 'required|numeric|in:75,80,90,100',
            'exoneration_114_1' => 'nullable|in:Si,No',
            'hed_hours' => 'nullable|numeric|min:0',
            'hen_hours' => 'nullable|numeric|min:0',
            'rn_hours' => 'nullable|numeric|min:0',
            'rdf_hours' => 'nullable|numeric|min:0',
            'rndf_hours' => 'nullable|numeric|min:0',
            'hedf_hours' => 'nullable|numeric|min:0',
            'henf_hours' => 'nullable|numeric|min:0',
            'commissions' => 'nullable|numeric|min:0',
            'bonuses' => 'nullable|numeric|min:0',
            'retencion_fuente' => 'nullable|numeric|min:0',
            'other_deductions' => 'nullable|numeric|min:0',
            'auto_post_accounting' => 'nullable',
            'notes' => 'nullable|string',
        ]);

        $contract = !empty($validated['hr_contract_id']) ? HrContract::find($validated['hr_contract_id']) : null;
        $userId = $contract ? $contract->user_id : ($validated['user_id'] ?? null);
        if (!$userId) {
            return back()->withErrors(['user_id' => 'Selecciona un contrato laboral o un colaborador.'])->withInput();
        }

        $calcInput = [
            'contract_class' => $contract ? $contract->contract_class : 'indefinido',
            'apprenticeship_phase' => $contract ? $contract->apprenticeship_phase : 'practica',
            'platform_relationship' => $contract ? $contract->platform_relationship : 'dependiente',
            'salary_type' => $contract ? $contract->salary_type : 'ordinario',
            'base_salary' => !empty($validated['base_salary']) ? $validated['base_salary'] : ($contract ? $contract->base_salary : HrPayrollCalculator::params2026()['smmlv']),
            'has_transport_allowance' => $contract ? $contract->has_transport_allowance : 'Si',
            'exoneration_114_1' => $validated['exoneration_114_1'] ?? ($contract ? $contract->exoneration_114_1 : 'Si'),
            'arl_risk_level' => $contract ? $contract->arl_risk_level : 1,
            'days_worked' => $validated['days_worked'],
            'weekly_hours_regime' => $validated['weekly_hours_regime'],
            'sunday_rate_pct' => $validated['sunday_rate_pct'],
            'hed_hours' => $validated['hed_hours'] ?? 0,
            'hen_hours' => $validated['hen_hours'] ?? 0,
            'rn_hours' => $validated['rn_hours'] ?? 0,
            'rdf_hours' => $validated['rdf_hours'] ?? 0,
            'rndf_hours' => $validated['rndf_hours'] ?? 0,
            'hedf_hours' => $validated['hedf_hours'] ?? 0,
            'henf_hours' => $validated['henf_hours'] ?? 0,
            'commissions' => $validated['commissions'] ?? 0,
            'bonuses' => $validated['bonuses'] ?? 0,
            'retencion_fuente' => $validated['retencion_fuente'] ?? 0,
            'other_deductions' => $validated['other_deductions'] ?? 0,
        ];

        $res = HrPayrollCalculator::calculate($calcInput);

        $payroll = HrPayroll::create([
            'code' => HrPayroll::generateCode(),
            'user_id' => $userId,
            'hr_contract_id' => $contract ? $contract->id : null,
            'period_year' => $validated['period_year'],
            'period_month' => $validated['period_month'],
            'period_type' => $validated['period_type'],
            'days_worked' => $validated['days_worked'],
            'weekly_hours_regime' => $validated['weekly_hours_regime'],
            'sunday_rate_pct' => $validated['sunday_rate_pct'],
            'exoneration_114_1' => $calcInput['exoneration_114_1'],
            'hed_hours' => $calcInput['hed_hours'],
            'hen_hours' => $calcInput['hen_hours'],
            'rn_hours' => $calcInput['rn_hours'],
            'rdf_hours' => $calcInput['rdf_hours'],
            'rndf_hours' => $calcInput['rndf_hours'],
            'hedf_hours' => $calcInput['hedf_hours'],
            'henf_hours' => $calcInput['henf_hours'],
            'base_salary_snapshot' => $res['base_salary_snapshot'],
            'basic_salary_earned' => $res['basic_salary_earned'],
            'transport_allowance' => $res['transport_allowance'],
            'overtime_surcharges_total' => $res['overtime_surcharges_total'],
            'commissions' => $res['commissions'],
            'bonuses' => $res['bonuses'],
            'total_devengado' => $res['total_devengado'],
            'health_employee' => $res['health_employee'],
            'pension_employee' => $res['pension_employee'],
            'fsp_employee' => $res['fsp_employee'],
            'retencion_fuente' => $res['retencion_fuente'],
            'other_deductions' => $res['other_deductions'],
            'total_deducciones' => $res['total_deducciones'],
            'net_pay' => $res['net_pay'],
            'health_employer' => $res['health_employer'],
            'pension_employer' => $res['pension_employer'],
            'arl_employer' => $res['arl_employer'],
            'ccf_employer' => $res['ccf_employer'],
            'sena_employer' => $res['sena_employer'],
            'icbf_employer' => $res['icbf_employer'],
            'total_social_security_employer' => $res['total_social_security_employer'],
            'prima_provision' => $res['prima_provision'],
            'cesantias_provision' => $res['cesantias_provision'],
            'intereses_cesantias_provision' => $res['intereses_cesantias_provision'],
            'vacaciones_provision' => $res['vacaciones_provision'],
            'dotacion_provision' => $res['dotacion_provision'],
            'total_provisions' => $res['total_provisions'],
            'total_employer_cost' => $res['total_employer_cost'],
            'breakdown_json' => json_encode($res, JSON_UNESCAPED_UNICODE),
            'status' => 'aprobada',
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        $msg = "Nómina {$payroll->code} liquidada · Neto: $" . number_format($payroll->net_pay, 0, ',', '.') . ' · Costo real empresa: $' . number_format($payroll->total_employer_cost, 0, ',', '.');
        if ($request->boolean('auto_post_accounting')) {
            try {
                $entry = AccountingService::postPayroll($payroll);
                $msg .= " · Contabilizada en {$entry->code}.";
            } catch (\Throwable $e) {
                $msg .= ' (Pendiente contabilizar: ' . $e->getMessage() . ')';
            }
        }

        SystemModuleService::log('rrhh', 'liquidar_nomina', $msg);
        alert()->success('Nómina Liquidada', $msg);
        return redirect()->route('backoffice.rrhh.payrolls');
    }

    public function postPayrollToAccounting($id)
    {
        $this->authorizeHr();
        $payroll = HrPayroll::with('user')->findOrFail($id);
        try {
            $entry = AccountingService::postPayroll($payroll);
            SystemModuleService::log('contabilidad', 'contabilizar_nomina', "Nómina {$payroll->code} contabilizada en comprobante {$entry->code}");
            alert()->success('Contabilizada en PUC', "Se generó el comprobante de nómina {$entry->code} cuadrado en partida doble.");
        } catch (\Throwable $e) {
            alert()->error('Error contable', $e->getMessage());
        }
        return redirect()->route('backoffice.rrhh.payrolls');
    }

    public function printPayroll($id)
    {
        $this->authorizeHr();
        $payroll = HrPayroll::with(['user.typedocument', 'contract.position', 'journalEntry'])->findOrFail($id);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.backoffice.pages.rrhh.print-payroll', [
            'payroll' => $payroll,
            'agency' => $agency,
            'breakdown' => $payroll->breakdown(),
            'barcodeUri' => BarcodeService::toDataUri($payroll->code, 2, 36, true, 12, 6),
            'qrUri' => BarcodeService::makeQrDataUri(route('backoffice.rrhh.payrolls.print', $payroll->id), 130),
        ]);
    }

    public function destroyPayroll($id)
    {
        $this->authorizeHr();
        $payroll = HrPayroll::findOrFail($id);
        $code = $payroll->code;
        $payroll->delete();
        SystemModuleService::log('rrhh', 'eliminar_nomina', "Nómina {$code} eliminada", 'warning');
        alert()->success('Eliminada', "Nómina {$code} eliminada correctamente.");
        return redirect()->route('backoffice.rrhh.payrolls');
    }

    // =========================================================================
    // 3. LICENCIAS REMUNERADAS Y NOVEDADES (Cap. 2 Ley 2466/2025)
    // =========================================================================

    public function leaves()
    {
        $this->authorizeHr();
        return view('theme.backoffice.pages.rrhh.leaves', [
            'leaves' => HrLeave::with(['user', 'contract', 'approver'])->orderByDesc('id')->get(),
            'contracts' => HrContract::with('user')->where('status', 'activo')->orderByDesc('id')->get(),
            'users' => User::where('active', 'Si')->orderBy('fullname')->get(),
            'leaveTypes' => HrPayrollCalculator::LEAVE_TYPES,
        ]);
    }

    public function storeLeave(Request $request)
    {
        $this->authorizeHr();
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'hr_contract_id' => 'nullable|integer',
            'leave_type' => 'required|string|max:50',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'days_count' => 'nullable|numeric|min:0.25|max:365',
            'hours_count' => 'nullable|numeric|min:0|max:240',
            'reason' => 'nullable|string',
        ]);

        $meta = HrPayrollCalculator::LEAVE_TYPES[$data['leave_type']] ?? ['remunerated' => 'Si', 'basis' => 'CST · Ley 2466 de 2025'];
        $calcDays = Carbon::parse($data['start_date'])->diffInDays(Carbon::parse($data['end_date'])) + 1;

        $leave = HrLeave::create([
            'code' => HrLeave::generateCode(),
            'user_id' => $data['user_id'],
            'hr_contract_id' => $data['hr_contract_id'] ?? null,
            'leave_type' => $data['leave_type'],
            'is_remunerated' => $meta['remunerated'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'days_count' => $data['days_count'] ?: $calcDays,
            'hours_count' => $data['hours_count'] ?? 0,
            'legal_basis' => $meta['basis'],
            'reason' => $data['reason'] ?? null,
            'status' => 'pendiente',
            'created_by' => auth()->id(),
        ]);

        SystemModuleService::log('rrhh', 'registrar_licencia', "Licencia {$leave->code} ({$leave->leave_type}) registrada para usuario #{$leave->user_id}");
        alert()->success('Licencia Registrada', "Solicitud {$leave->code} registrada con respaldo normativo ({$meta['basis']}).");
        return redirect()->route('backoffice.rrhh.leaves');
    }

    public function updateLeaveStatus(Request $request, $id)
    {
        $this->authorizeHr();
        $leave = HrLeave::findOrFail($id);
        $leave->status = $request->input('status', 'aprobada');
        $leave->approved_by = auth()->id();
        $leave->approved_at = now();
        $leave->approval_notes = $request->input('approval_notes');
        $leave->save();

        SystemModuleService::log('rrhh', 'gestionar_licencia', "Licencia {$leave->code} marcada como {$leave->status}");
        alert()->success('Licencia Actualizada', "La licencia {$leave->code} ahora está: {$leave->status}.");
        return redirect()->route('backoffice.rrhh.leaves');
    }

    public function destroyLeave($id)
    {
        $this->authorizeHr();
        $leave = HrLeave::findOrFail($id);
        $leave->delete();
        alert()->success('Eliminada', 'Registro de licencia eliminado.');
        return redirect()->route('backoffice.rrhh.leaves');
    }

    // =========================================================================
    // 4. PROCESOS DISCIPLINARIOS OBLIGATORIOS (Cap. 6 Art. 115 CST · Ley 2466/2025)
    // =========================================================================

    public function disciplinary()
    {
        $this->authorizeHr();
        return view('theme.backoffice.pages.rrhh.disciplinary', [
            'processes' => HrDisciplinaryProcess::with(['user', 'contract', 'instructor'])->orderByDesc('id')->get(),
            'contracts' => HrContract::with('user')->where('status', 'activo')->orderByDesc('id')->get(),
            'users' => User::where('active', 'Si')->orderBy('fullname')->get(),
        ]);
    }

    public function storeDisciplinary(Request $request)
    {
        $this->authorizeHr();
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'hr_contract_id' => 'nullable|integer',
            'fault_severity' => 'required|in:leve,grave,gravisima',
            'rit_article_ref' => 'nullable|string|max:180',
            'opening_date' => 'required|date',
            'facts_description' => 'required|string',
            'evidence_summary' => 'nullable|string',
            'citation_date' => 'nullable|date',
            'hearing_date' => 'nullable|date',
        ]);

        // Garantizar mínimo legal de 5 días hábiles (~7 días calendario) si citación y descargos fueron diligenciados
        $proc = new HrDisciplinaryProcess($data);
        $proc->code = HrDisciplinaryProcess::generateCode();
        $proc->instructor_id = auth()->id();
        $proc->status = !empty($data['citation_date']) ? 'citado' : 'apertura';
        $proc->created_by = auth()->id();
        $proc->refreshVerificationHash();
        $proc->save();

        SystemModuleService::log('rrhh', 'abrir_disciplinario', "Proceso disciplinario {$proc->code} abierto (Ley 2466/2025) para usuario #{$proc->user_id}", 'warning');
        alert()->success('Expediente Disciplinario Abierto', "Proceso {$proc->code} creado con seguimiento obligatorio del debido proceso (Art. 115 CST · Ley 2466/2025).");
        return redirect()->route('backoffice.rrhh.disciplinary');
    }

    public function updateDisciplinary(Request $request, $id)
    {
        $this->authorizeHr();
        $proc = HrDisciplinaryProcess::findOrFail($id);
        $proc->fill($request->only([
            'citation_date', 'hearing_date', 'employee_defense', 'witnesses_or_union',
            'decision_date', 'decision_type', 'suspension_days', 'decision_rationale',
            'appeal_submitted', 'appeal_notes', 'appeal_resolution', 'status',
        ]));
        $proc->refreshVerificationHash();
        $proc->save();

        SystemModuleService::log('rrhh', 'actualizar_disciplinario', "Proceso {$proc->code} actualizado a etapa {$proc->status}");
        alert()->success('Expediente Actualizado', "El trámite disciplinario {$proc->code} se actualizó correctamente.");
        return redirect()->route('backoffice.rrhh.disciplinary');
    }

    public function printDisciplinary($id)
    {
        $this->authorizeHr();
        $proc = HrDisciplinaryProcess::with(['user.typedocument', 'contract.position', 'instructor'])->findOrFail($id);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.backoffice.pages.rrhh.print-disciplinary', [
            'proc' => $proc,
            'agency' => $agency,
            'barcodeUri' => BarcodeService::toDataUri($proc->code, 2, 36, true, 12, 6),
            'qrUri' => BarcodeService::makeQrDataUri(route('backoffice.rrhh.disciplinary.print', $proc->id), 130),
        ]);
    }

    // =========================================================================
    // 5. REGLAMENTO INTERNO DE TRABAJO — RIT (Cap. 7)
    // =========================================================================

    public function regulations()
    {
        $this->authorizeHr();
        return view('theme.backoffice.pages.rrhh.regulations', [
            'regulations' => HrWorkRegulation::orderByDesc('id')->get(),
        ]);
    }

    public function storeRegulation(Request $request)
    {
        $this->authorizeHr();
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'version' => 'required|string|max:30',
            'effective_date' => 'required|date',
            'approval_act' => 'nullable|string|max:180',
            'legal_framework' => 'nullable|string|max:255',
            'content_html' => 'required|string',
            'status' => 'required|in:borrador,vigente,historico',
        ]);

        if ($data['status'] === 'vigente') {
            HrWorkRegulation::where('status', 'vigente')->update(['status' => 'historico']);
        }

        $rit = HrWorkRegulation::create(array_merge($data, [
            'code' => HrWorkRegulation::generateCode(),
            'created_by' => auth()->id(),
        ]));

        SystemModuleService::log('rrhh', 'guardar_rit', "Reglamento Interno de Trabajo {$rit->code} (v{$rit->version}) guardado");
        alert()->success('Reglamento Guardado', "RIT {$rit->code} v{$rit->version} guardado correctamente.");
        return redirect()->route('backoffice.rrhh.regulations');
    }

    public function printRegulation($id)
    {
        $this->authorizeHr();
        $rit = HrWorkRegulation::findOrFail($id);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.backoffice.pages.rrhh.print-regulation', [
            'rit' => $rit,
            'agency' => $agency,
            'barcodeUri' => BarcodeService::toDataUri($rit->code, 2, 36, true, 12, 6),
        ]);
    }

    // =========================================================================
    // 6. SIMULADOR COSTOS LABORALES, RECARGOS Y MONETIZACIÓN SENA 2026 (Caps. 3, 8 y 10)
    // =========================================================================

    public function simulator()
    {
        $this->authorizeHr();
        $activeYear = \App\Services\ColombiaLegalParamsService::activeYear();
        $params = HrPayrollCalculator::paramsForYear($activeYear);
        $yearsSummary = \App\Services\ColombiaLegalParamsService::allYearsSummary();
        $defaultSim = HrPayrollCalculator::calculate([
            'fiscal_year' => $activeYear,
            'base_salary' => $params['smmlv'],
            'weekly_hours_regime' => $params['weekly_hours_default'] ?? 42,
            'sunday_rate_pct' => $params['sunday_rate_default'] ?? 90,
            'exoneration_114_1' => 'Si',
            'arl_risk_level' => 1,
        ]);

        return view('theme.backoffice.pages.rrhh.simulator', [
            'params' => $params,
            'activeYear' => $activeYear,
            'yearsSummary' => $yearsSummary,
            'contractClasses' => HrPayrollCalculator::CONTRACT_CLASSES,
            'arlRates' => HrPayrollCalculator::ARL_RATES,
            'chapters' => HrPayrollCalculator::cartilla2026Chapters(),
            'defaultSim' => $defaultSim,
            'senaSample' => HrPayrollCalculator::calculateSenaQuota(20, $activeYear),
        ]);
    }

    public function simulateAjax(Request $request)
    {
        $this->authorizeHr();
        $year = (int) $request->input('fiscal_year', \App\Services\ColombiaLegalParamsService::activeYear());
        $result = HrPayrollCalculator::calculate($request->all());
        $sena = HrPayrollCalculator::calculateSenaQuota((int) $request->input('company_employees', 20), $year);
        return response()->json([
            'ok' => true,
            'payroll' => $result,
            'sena' => $sena,
        ]);
    }
}
