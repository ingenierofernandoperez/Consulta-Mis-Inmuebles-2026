<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HrDisciplinaryProcess extends Model
{
    use SoftDeletes;

    protected $table = 'hr_disciplinary_processes';

    protected $fillable = [
        'code', 'user_id', 'hr_contract_id', 'instructor_id', 'fault_severity',
        'rit_article_ref', 'opening_date', 'facts_description', 'evidence_summary',
        'citation_date', 'hearing_date', 'employee_defense', 'witnesses_or_union',
        'decision_date', 'decision_type', 'suspension_days', 'decision_rationale',
        'appeal_submitted', 'appeal_notes', 'appeal_resolution', 'status',
        'verification_hash', 'created_by',
    ];

    protected $casts = [
        'opening_date' => 'date',
        'citation_date' => 'date',
        'hearing_date' => 'datetime',
        'decision_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function contract()
    {
        return $this->belongsTo(HrContract::class, 'hr_contract_id');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id')->withTrashed();
    }

    public static function generateCode(): string
    {
        $next = ((int) self::withTrashed()->max('id')) + 1;
        return 'DISC-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function refreshVerificationHash(): void
    {
        $this->verification_hash = hash('sha256', implode('|', [
            (string) $this->code,
            (string) $this->user_id,
            (string) $this->fault_severity,
            (string) $this->decision_type,
            (string) $this->status,
            (string) optional($this->opening_date)->format('Y-m-d'),
        ]));
    }
}
