<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SysTicket extends Model
{
    use SoftDeletes;

    protected $table = 'sys_tickets';

    protected $fillable = [
        'code', 'title', 'category', 'priority', 'status',
        'requester_user_id', 'assigned_user_id', 'description',
        'resolution_notes', 'sla_hours', 'resolved_at', 'created_by',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_user_id')->withTrashed();
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_user_id')->withTrashed();
    }

    public static function generateCode(): string
    {
        $next = ((int) self::withTrashed()->max('id')) + 1;
        return 'SOP-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
