<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccJournalLine extends Model
{
    protected $table = 'acc_journal_lines';

    protected $fillable = [
        'journal_entry_id', 'account_id', 'account_code',
        'third_party_name', 'third_party_doc', 'cost_center',
        'detail', 'debit', 'credit',
    ];

    protected $casts = [
        'debit' => 'float',
        'credit' => 'float',
    ];

    public function entry()
    {
        return $this->belongsTo(AccJournalEntry::class, 'journal_entry_id');
    }

    public function account()
    {
        return $this->belongsTo(AccAccount::class, 'account_id');
    }
}
