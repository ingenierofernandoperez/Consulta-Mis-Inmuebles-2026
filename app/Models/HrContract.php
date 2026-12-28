<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HrContract extends Model
{
    use SoftDeletes;

    protected $table = 'hr_contracts';

    protected $fillable = [
        'code', 'user_id', 'agency_id', 'position_id', 'job_title', 'department_area',
        'contract_class', 'work_modality', 'apprenticeship_phase', 'platform_relationship',
        'est_company_name', 'est_causal', 'est_max_end_date',
        'salary_type', 'base_salary', 'has_transport_allowance', 'exoneration_114_1',
        'arl_risk_level', 'weekly_hours', 'shift_type',
        'eps_name', 'afp_name', 'arl_name', 'ccf_name', 'cesantias_fund',
        'start_date', 'end_date', 'probation_days', 'status',
        'termination_date', 'termination_reason', 'special_clauses', 'notes',
        'barcode', 'verification_hash', 'created_by',
    ];

    protected $casts = [
        'base_salary' => 'float',
        'start_date' => 'date',
        'end_date' => 'date',
        'est_max_end_date' => 'date',
        'termination_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function payrolls()
    {
        return $this->hasMany(HrPayroll::class, 'hr_contract_id');
    }

    public function leaves()
    {
        return $this->hasMany(HrLeave::class, 'hr_contract_id');
    }

    public function disciplinaryProcesses()
    {
        return $this->hasMany(HrDisciplinaryProcess::class, 'hr_contract_id');
    }

    public static function generateCode(): string
    {
        $year = date('Y');
        $next = ((int) self::withTrashed()->max('id')) + 1;
        return 'LAB-' . $year . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function refreshVerificationHash(): void
    {
        $payload = implode('|', [
            (string) $this->code,
            (string) $this->user_id,
            (string) $this->contract_class,
            (string) $this->base_salary,
            (string) optional($this->start_date)->format('Y-m-d'),
        ]);
        $this->verification_hash = hash('sha256', $payload);
    }
}
