<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HrWorkRegulation extends Model
{
    use SoftDeletes;

    protected $table = 'hr_work_regulations';

    protected $fillable = [
        'code', 'title', 'version', 'effective_date', 'approval_act',
        'legal_framework', 'content_html', 'status', 'created_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];

    public static function generateCode(): string
    {
        $next = ((int) self::withTrashed()->max('id')) + 1;
        return 'RIT-' . date('Y') . '-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }
}
