<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HrLeave extends Model
{
    use SoftDeletes;

    protected $table = 'hr_leaves';

    protected $fillable = [
        'code', 'user_id', 'hr_contract_id', 'leave_type', 'is_remunerated',
        'start_date', 'end_date', 'days_count', 'hours_count', 'legal_basis',
        'reason', 'support_file', 'status', 'approved_by', 'approved_at',
        'approval_notes', 'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'days_count' => 'float',
        'hours_count' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function contract()
    {
        return $this->belongsTo(HrContract::class, 'hr_contract_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    public static function generateCode(): string
    {
        $next = ((int) self::withTrashed()->max('id')) + 1;
        return 'LIC-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
