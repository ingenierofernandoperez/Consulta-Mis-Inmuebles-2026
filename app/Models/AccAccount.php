<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccAccount extends Model
{
    use SoftDeletes;

    protected $table = 'acc_accounts';

    protected $fillable = [
        'code', 'name', 'account_class', 'nature', 'parent_code',
        'is_auxiliary', 'allows_movements', 'tax_type', 'active', 'description',
    ];

    protected $casts = [
        'is_auxiliary' => 'boolean',
        'allows_movements' => 'boolean',
    ];

    public function lines()
    {
        return $this->hasMany(AccJournalLine::class, 'account_id');
    }

    public function classLabel(): string
    {
        $map = [
            1 => '1 · Activo',
            2 => '2 · Pasivo',
            3 => '3 · Patrimonio',
            4 => '4 · Ingresos',
            5 => '5 · Gastos',
            6 => '6 · Costos',
        ];
        return $map[(int) $this->account_class] ?? 'Otro';
    }
}
