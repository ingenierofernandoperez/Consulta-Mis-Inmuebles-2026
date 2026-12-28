<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PropertyNovelty extends Model
{
    use SoftDeletes;

    protected $table = 'property_novelties';

    protected $fillable = [
        'code',
        'property_id',
        'owner_user_id',
        'owner_name',
        'owner_email',
        'owner_phone',
        'reported_by_user_id',
        'event_date',
        'event_time',
        'occurred_at',
        'category',
        'priority',
        'status',
        'title',
        'description',
        'chat_transcript',
        'action_required',
        'estimated_cost',
        'report_to_agency',
        'report_to_owner',
        'agency_sent_at',
        'agency_sent_by',
        'agency_send_channel',
        'owner_sent_at',
        'owner_sent_by',
        'owner_send_channel',
        'delivery_log_json',
        'barcode',
    ];

    protected $dates = [
        'event_date',
        'occurred_at',
        'agency_sent_at',
        'owner_sent_at',
        'deleted_at',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id', 'id')->withTrashed();
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id', 'id')->withTrashed();
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by_user_id', 'id')->withTrashed();
    }

    public function agencySender()
    {
        return $this->belongsTo(User::class, 'agency_sent_by', 'id')->withTrashed();
    }

    public function ownerSender()
    {
        return $this->belongsTo(User::class, 'owner_sent_by', 'id')->withTrashed();
    }

    public function evidences()
    {
        return $this->hasMany(PropertyNoveltyEvidence::class, 'novelty_id', 'id')->orderBy('id');
    }

    public function deliveryLogs(): array
    {
        if (empty($this->delivery_log_json)) {
            return [];
        }
        $decoded = json_decode((string) $this->delivery_log_json, true);
        return is_array($decoded) ? $decoded : [];
    }

    public static function generateCode(): string
    {
        $prefix = 'NOV-' . date('Y') . '-';
        $count = self::withTrashed()->where('code', 'like', $prefix . '%')->count() + 1;
        $code = $prefix . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
        while (self::withTrashed()->where('code', $code)->exists()) {
            $count++;
            $code = $prefix . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
        }
        return $code;
    }
}
