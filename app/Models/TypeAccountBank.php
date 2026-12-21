<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

class TypeAccountBank extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'type_accounts_banks';

    protected $fillable = [
        'name',
        'active',
    ];

    public const DEFAULT_TYPES = [
        'Cuenta de Ahorros',
        'Cuenta Corriente',
        'Billetera Digital / Depósito de Bajo Monto',
        'Llave Bre-B',
        'Cuenta Fiduciaria / Encargo Fiduciario',
    ];

    public static function ensureDefaults(): int
    {
        if (!Schema::hasTable('type_accounts_banks')) {
            return 0;
        }

        $created = 0;
        foreach (self::DEFAULT_TYPES as $label) {
            $exists = self::withTrashed()
                ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($label, 'UTF-8')])
                ->exists();
            if (!$exists) {
                self::create([
                    'name' => $label,
                    'active' => 'Si',
                ]);
                $created++;
            }
        }

        return $created;
    }
}
