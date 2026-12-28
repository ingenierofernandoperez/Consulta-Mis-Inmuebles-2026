<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccJournalEntry extends Model
{
    use SoftDeletes;

    protected $table = 'acc_journal_entries';

    protected $fillable = [
        'code', 'entry_type', 'entry_date', 'reference',
        'third_party_user_id', 'third_party_name', 'third_party_doc',
        'property_id', 'bank_account_id', 'source_module', 'source_id',
        'description', 'total_debit', 'total_credit', 'status',
        'verification_hash', 'created_by',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'total_debit' => 'float',
        'total_credit' => 'float',
    ];

    public function lines()
    {
        return $this->hasMany(AccJournalLine::class, 'journal_entry_id');
    }

    public function thirdParty()
    {
        return $this->belongsTo(User::class, 'third_party_user_id')->withTrashed();
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public static function generateCode(string $type = 'diario'): string
    {
        $prefixes = [
            'diario' => 'CD',
            'ingreso' => 'CI',
            'egreso' => 'CE',
            'nomina' => 'CN',
            'ajuste' => 'CA',
            'cierre' => 'CC',
        ];
        $pre = $prefixes[$type] ?? 'CD';
        $next = ((int) self::withTrashed()->max('id')) + 1;
        return $pre . '-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function refreshVerificationHash(): void
    {
        $this->verification_hash = hash('sha256', implode('|', [
            (string) $this->code,
            (string) $this->entry_type,
            (string) optional($this->entry_date)->format('Y-m-d'),
            (string) $this->total_debit,
            (string) $this->total_credit,
        ]));
    }
}
