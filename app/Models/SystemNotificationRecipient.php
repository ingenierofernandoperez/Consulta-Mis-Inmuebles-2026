<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemNotificationRecipient extends Model
{
    use HasFactory;

    protected $table = 'system_notification_recipients';

    protected $fillable = [
        'system_notification_id',
        'user_id',
        'is_read',
        'read_at',
        'read_ip',
        'modal_dismissed_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'modal_dismissed_at' => 'datetime',
    ];

    public function notification()
    {
        return $this->belongsTo(SystemNotification::class, 'system_notification_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function markAsRead(?string $ip = null): self
    {
        if (!$this->is_read) {
            $this->is_read = true;
            $this->read_at = Carbon::now();
            $this->read_ip = $ip;
            $this->save();
        }
        return $this;
    }

    public function formattedReadAt(): string
    {
        if (!$this->read_at) {
            return 'Pendiente';
        }
        return $this->read_at->format('d/m/Y h:i A');
    }
}
