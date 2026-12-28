<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccVoucher extends Model
{
    use SoftDeletes;

    protected $table = 'acc_vouchers';

    protected $fillable = [
        'code', 'voucher_type', 'issue_date', 'due_date',
        'third_party_user_id', 'third_party_name', 'third_party_doc',
        'property_id', 'account_id', 'concept',
        'subtotal', 'iva_rate', 'iva_amount',
        'retefuente_rate', 'retefuente_amount',
        'reteica_rate', 'reteica_amount',
        'total_amount', 'paid_amount', 'balance_due',
        'payment_method', 'status', 'journal_entry_id', 'notes', 'created_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'float',
        'iva_amount' => 'float',
        'retefuente_amount' => 'float',
        'reteica_amount' => 'float',
        'total_amount' => 'float',
        'paid_amount' => 'float',
        'balance_due' => 'float',
    ];

    public function account()
    {
        return $this->belongsTo(AccAccount::class, 'account_id');
    }

    public function thirdParty()
    {
        return $this->belongsTo(User::class, 'third_party_user_id')->withTrashed();
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function journalEntry()
    {
        return $this->belongsTo(AccJournalEntry::class, 'journal_entry_id');
    }

    public static function generateCode(string $type = 'cxc_ingreso'): string
    {
        $pre = in_array($type, ['cxc_ingreso', 'factura_venta'], true) ? 'CXC' : 'CXP';
        $next = ((int) self::withTrashed()->max('id')) + 1;
        return $pre . '-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
