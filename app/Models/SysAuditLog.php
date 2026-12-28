<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SysAuditLog extends Model
{
    protected $table = 'sys_audit_logs';

    protected $fillable = [
        'user_id', 'user_name', 'module', 'action', 'severity',
        'description', 'url', 'method', 'ip_address', 'user_agent', 'payload_json',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }
}
