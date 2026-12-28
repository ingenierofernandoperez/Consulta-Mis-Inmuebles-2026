<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HrPayroll extends Model
{
    use SoftDeletes;

    protected $table = 'hr_payrolls';

    protected $fillable = [
        'code', 'user_id', 'hr_contract_id', 'accounting_entry_id',
        'period_year', 'period_month', 'period_type', 'days_worked',
        'weekly_hours_regime', 'sunday_rate_pct', 'exoneration_114_1',
        'hed_hours', 'hen_hours', 'rn_hours', 'rdf_hours', 'rndf_hours', 'hedf_hours', 'henf_hours',
        'base_salary_snapshot', 'basic_salary_earned', 'transport_allowance',
        'overtime_surcharges_total', 'commissions', 'bonuses', 'total_devengado',
        'health_employee', 'pension_employee', 'fsp_employee', 'retencion_fuente',
        'other_deductions', 'total_deducciones', 'net_pay',
        'health_employer', 'pension_employer', 'arl_employer', 'ccf_employer',
        'sena_employer', 'icbf_employer', 'total_social_security_employer',
        'prima_provision', 'cesantias_provision', 'intereses_cesantias_provision',
        'vacaciones_provision', 'dotacion_provision', 'total_provisions',
        'total_employer_cost', 'breakdown_json', 'status', 'paid_at', 'notes', 'created_by',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'total_devengado' => 'float',
        'total_deducciones' => 'float',
        'net_pay' => 'float',
        'total_social_security_employer' => 'float',
        'total_provisions' => 'float',
        'total_employer_cost' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function contract()
    {
        return $this->belongsTo(HrContract::class, 'hr_contract_id');
    }

    public function journalEntry()
    {
        return $this->belongsTo(AccJournalEntry::class, 'accounting_entry_id');
    }

    public function breakdown(): array
    {
        return json_decode((string) $this->breakdown_json, true) ?: [];
    }

    public function periodLabel(): string
    {
        $months = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];
        $m = $months[(int) $this->period_month] ?? (string) $this->period_month;
        $suffix = $this->period_type === 'quincena_1' ? ' (1ª Quincena)' : ($this->period_type === 'quincena_2' ? ' (2ª Quincena)' : '');
        return $m . ' ' . $this->period_year . $suffix;
    }

    public static function generateCode(): string
    {
        $next = ((int) self::withTrashed()->max('id')) + 1;
        return 'NOM-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
