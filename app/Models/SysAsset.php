<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SysAsset extends Model
{
    use SoftDeletes;

    protected $table = 'sys_assets';

    protected $fillable = [
        'code', 'asset_type', 'name', 'brand_model', 'serial_or_key',
        'assigned_user_id', 'provider_name', 'purchase_date', 'renewal_date',
        'annual_cost', 'status', 'notes', 'barcode', 'created_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'renewal_date' => 'date',
        'annual_cost' => 'float',
    ];

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id')->withTrashed();
    }

    public static function generateCode(): string
    {
        $next = ((int) self::withTrashed()->max('id')) + 1;
        return 'TI-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
