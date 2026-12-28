<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Cuentas bancarias múltiples para Agencias y Usuarios, con selección de cuenta predeterminada.
 * Retrocompatible con instalaciones previas de `bank_accounts` (soporta columnas legacy).
 */
class BankAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bank_accounts';

    protected $fillable = [
        'user_id',
        'agency_id',
        'bank_id',
        'type_account_bank_id',
        'bank_account_number',
        'account_holder',
        'holder_document',
        'notes',
        'default_account',
        'active',
    ];

    protected $dates = ['deleted_at'];

    protected static bool $schemaChecked = false;
    protected static ?bool $defaultColumnIsNumeric = null;

    // RELACIONES

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id', 'id');
    }

    public function typeAccountBank()
    {
        return $this->belongsTo(TypeAccountBank::class, 'type_account_bank_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id', 'id');
    }

    // HELPERS

    public function isDefault(): bool
    {
        $val = $this->attributes['default_account'] ?? $this->getRawOriginal('default_account');
        if (is_bool($val)) {
            return $val;
        }
        if (is_numeric($val)) {
            return (int) $val === 1;
        }
        $s = mb_strtolower(trim((string) $val), 'UTF-8');
        return in_array($s, ['si', 'sí', 'yes', 'true', '1'], true);
    }

    public function displayLabel(): string
    {
        $bankName = optional($this->bank)->name ?: 'Entidad Bancaria';
        $typeName = optional($this->typeAccountBank)->name ?: 'Cuenta';
        $num = trim((string) ($this->bank_account_number ?? ''));
        return trim($bankName . ' · ' . $typeName . ($num !== '' ? (' · ' . $num) : ''));
    }

    /**
     * Detecta si la columna `default_account` en producción es numérica (tinyint/int) o texto (varchar/enum).
     */
    protected static function isDefaultColumnNumeric(): bool
    {
        if (self::$defaultColumnIsNumeric !== null) {
            return self::$defaultColumnIsNumeric;
        }
        try {
            $db = DB::getDatabaseName();
            if ($db) {
                $col = DB::selectOne(
                    'SELECT DATA_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?',
                    [$db, 'bank_accounts', 'default_account']
                );
                if ($col && isset($col->DATA_TYPE)) {
                    $dt = strtolower((string) $col->DATA_TYPE);
                    return self::$defaultColumnIsNumeric = in_array($dt, ['tinyint', 'smallint', 'int', 'integer', 'bigint', 'bit', 'boolean'], true);
                }
            }
        } catch (\Throwable $e) {}
        return self::$defaultColumnIsNumeric = false;
    }

    public static function defaultValue(bool $flag)
    {
        if (self::isDefaultColumnNumeric()) {
            return $flag ? 1 : 0;
        }
        return $flag ? 'Si' : 'No';
    }

    /**
     * Crea o actualiza la tabla `bank_accounts` de forma idempotente en tiempo de ejecución.
     */
    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            Bank::seedColombiaBanks(false);
        } catch (\Throwable $e) {}
        try {
            TypeAccountBank::ensureDefaults();
        } catch (\Throwable $e) {}

        try {
            if (!Schema::hasTable('bank_accounts')) {
                Schema::create('bank_accounts', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->unsignedBigInteger('agency_id')->nullable()->index();
                    $table->unsignedBigInteger('bank_id')->nullable()->index();
                    $table->unsignedBigInteger('type_account_bank_id')->nullable();
                    $table->string('bank_account_number', 80)->nullable();
                    $table->string('account_holder', 190)->nullable();
                    $table->string('holder_document', 40)->nullable();
                    $table->string('notes', 255)->nullable();
                    $table->string('default_account', 10)->default('No');
                    $table->string('active', 10)->default('Si');
                    $table->timestamps();
                    $table->softDeletes();
                });
                self::$defaultColumnIsNumeric = false;
                return;
            }

            $existing = array_flip(Schema::getColumnListing('bank_accounts'));
            $toAdd = [
                'user_id' => fn(Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable()->index(),
                'agency_id' => fn(Blueprint $t) => $t->unsignedBigInteger('agency_id')->nullable()->index(),
                'bank_id' => fn(Blueprint $t) => $t->unsignedBigInteger('bank_id')->nullable()->index(),
                'type_account_bank_id' => fn(Blueprint $t) => $t->unsignedBigInteger('type_account_bank_id')->nullable(),
                'bank_account_number' => fn(Blueprint $t) => $t->string('bank_account_number', 80)->nullable(),
                'account_holder' => fn(Blueprint $t) => $t->string('account_holder', 190)->nullable(),
                'holder_document' => fn(Blueprint $t) => $t->string('holder_document', 40)->nullable(),
                'notes' => fn(Blueprint $t) => $t->string('notes', 255)->nullable(),
                'default_account' => fn(Blueprint $t) => $t->string('default_account', 10)->default('No'),
                'active' => fn(Blueprint $t) => $t->string('active', 10)->default('Si'),
                'deleted_at' => fn(Blueprint $t) => $t->softDeletes(),
            ];

            $missing = [];
            foreach ($toAdd as $col => $cb) {
                if (!isset($existing[$col])) {
                    $missing[$col] = $cb;
                }
            }
            if (!empty($missing)) {
                Schema::table('bank_accounts', function (Blueprint $table) use ($missing) {
                    foreach ($missing as $cb) {
                        $cb($table);
                    }
                });
            }

            // Garantizar que `user_id` permita NULL para cuentas de Agencias
            try {
                $db = DB::getDatabaseName();
                $uCol = DB::selectOne(
                    'SELECT COLUMN_TYPE, IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?',
                    [$db, 'bank_accounts', 'user_id']
                );
                if ($uCol && strtoupper((string) $uCol->IS_NULLABLE) === 'NO') {
                    DB::statement("ALTER TABLE `bank_accounts` MODIFY COLUMN `user_id` {$uCol->COLUMN_TYPE} NULL DEFAULT NULL");
                }
            } catch (\Throwable $ignore) {}
        } catch (\Throwable $e) {
            // Silencioso en entornos sin BD activa
        }
    }

    /**
     * Obtiene las cuentas bancarias activas de una Agencia o Usuario (predeterminada primero).
     */
    public static function forOwner(string $ownerType, int $ownerId, ?Model $ownerModel = null): Collection
    {
        self::ensureSchemaReady();

        $fkCol = $ownerType === 'agency' ? 'agency_id' : 'user_id';
        try {
            if (!Schema::hasTable('bank_accounts')) {
                return collect();
            }
            $rows = self::with(['bank', 'typeAccountBank'])
                ->where($fkCol, $ownerId)
                ->where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })
                ->orderBy('id', 'ASC')
                ->get()
                ->sortByDesc(function (self $item) {
                    return $item->isDefault() ? 1 : 0;
                })
                ->values();

            // Migración transparente: si una Agencia tiene cuenta legacy en `agencies` pero aún no tiene filas en `bank_accounts`, crearla
            if ($rows->isEmpty() && $ownerType === 'agency' && $ownerModel instanceof Agency) {
                $hasLegacy = !empty($ownerModel->bank_id) || !empty($ownerModel->account_number);
                if ($hasLegacy) {
                    try {
                        $seeded = self::create(self::filterToTableColumns([
                            'agency_id' => $ownerId,
                            'bank_id' => $ownerModel->bank_id ?: null,
                            'type_account_bank_id' => $ownerModel->type_account_bank_id ?: null,
                            'bank_account_number' => $ownerModel->account_number ?: null,
                            'account_holder' => $ownerModel->name ?: null,
                            'holder_document' => $ownerModel->nit ?: null,
                            'default_account' => self::defaultValue(true),
                            'active' => 'Si',
                        ]));
                        $seeded->load(['bank', 'typeAccountBank']);
                        return collect([$seeded]);
                    } catch (\Throwable $ignore) {}
                }
            }

            return $rows;
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Sincroniza la lista completa de cuentas bancarias enviadas desde el formulario create/edit.
     * Garantiza siempre que exactamente una cuenta quede marcada como predeterminada.
     *
     * @param  array<int|string, array<string, mixed>>  $rawRows
     */
    public static function syncForOwner(string $ownerType, int $ownerId, array $rawRows, $defaultKey = null, ?Model $ownerModel = null): Collection
    {
        self::ensureSchemaReady();

        $fkCol = $ownerType === 'agency' ? 'agency_id' : 'user_id';
        if (!Schema::hasTable('bank_accounts')) {
            return collect();
        }

        // 1. Limpiar y conservar solo filas válidas (con banco o número de cuenta)
        $cleanRows = [];
        foreach ($rawRows as $rowKey => $row) {
            if (!is_array($row)) {
                continue;
            }
            $bankId = !empty($row['bank_id']) ? (int) $row['bank_id'] : null;
            $typeId = !empty($row['type_account_bank_id']) ? (int) $row['type_account_bank_id'] : null;
            $number = trim((string) ($row['bank_account_number'] ?? ''));
            $holder = trim((string) ($row['account_holder'] ?? ''));
            $doc = trim((string) ($row['holder_document'] ?? ''));
            $notes = trim((string) ($row['notes'] ?? ''));
            $existingId = !empty($row['id']) ? (int) $row['id'] : null;

            if ($bankId === null && $number === '') {
                continue;
            }

            $cleanRows[] = [
                'key' => (string) $rowKey,
                'id' => $existingId,
                'bank_id' => $bankId,
                'type_account_bank_id' => $typeId,
                'bank_account_number' => $number,
                'account_holder' => $holder !== '' ? $holder : null,
                'holder_document' => $doc !== '' ? $doc : null,
                'notes' => $notes !== '' ? $notes : null,
            ];
        }

        // Determinar cuál fila queda como predeterminada (exactamente una si hay filas)
        $defaultIdx = null;
        if (!empty($cleanRows)) {
            if ($defaultKey !== null && $defaultKey !== '') {
                foreach ($cleanRows as $idx => $r) {
                    if ($r['key'] === (string) $defaultKey) {
                        $defaultIdx = $idx;
                        break;
                    }
                }
            }
            if ($defaultIdx === null) {
                $defaultIdx = 0;
            }
        }

        $keptIds = [];
        $defaultModel = null;

        DB::transaction(function () use ($fkCol, $ownerId, $cleanRows, $defaultIdx, &$keptIds, &$defaultModel) {
            foreach ($cleanRows as $idx => $r) {
                $isDef = ($idx === $defaultIdx);
                $attrs = self::filterToTableColumns([
                    $fkCol => $ownerId,
                    'bank_id' => $r['bank_id'],
                    'type_account_bank_id' => $r['type_account_bank_id'],
                    'bank_account_number' => $r['bank_account_number'],
                    'account_holder' => $r['account_holder'],
                    'holder_document' => $r['holder_document'],
                    'notes' => $r['notes'],
                    'default_account' => self::defaultValue($isDef),
                    'active' => 'Si',
                ]);

                $model = null;
                if (!empty($r['id'])) {
                    $model = self::withTrashed()
                        ->where('id', $r['id'])
                        ->where($fkCol, $ownerId)
                        ->first();
                    if ($model) {
                        if ($model->deleted_at) {
                            $model->restore();
                        }
                        $model->update($attrs);
                    }
                }
                if (!$model) {
                    $model = self::create($attrs);
                }

                $keptIds[] = $model->id;
                if ($isDef) {
                    $defaultModel = $model;
                }
            }

            // Eliminar (soft-delete) las cuentas que el usuario quitó del formulario
            $removeQ = self::where($fkCol, $ownerId);
            if (!empty($keptIds)) {
                $removeQ->whereNotIn('id', $keptIds);
            }
            $removeQ->delete();
        });

        self::mirrorDefaultToOwner($ownerType, $ownerId, $defaultModel, $ownerModel);

        return self::forOwner($ownerType, $ownerId, $ownerModel);
    }

    /**
     * Marca una cuenta específica como la única predeterminada para la Agencia o Usuario.
     */
    public static function markAsDefault(string $ownerType, int $ownerId, int $accountId, ?Model $ownerModel = null): ?self
    {
        self::ensureSchemaReady();
        $fkCol = $ownerType === 'agency' ? 'agency_id' : 'user_id';

        $target = self::where($fkCol, $ownerId)->where('id', $accountId)->first();
        if (!$target) {
            return null;
        }

        DB::transaction(function () use ($fkCol, $ownerId, $target) {
            self::where($fkCol, $ownerId)->update(['default_account' => self::defaultValue(false)]);
            $target->default_account = self::defaultValue(true);
            $target->save();
        });

        self::mirrorDefaultToOwner($ownerType, $ownerId, $target, $ownerModel);
        return $target;
    }

    /**
     * Mantiene sincronizados los campos legacy del dueño (agencies.bank_id/account_number o users.bank_account_id)
     * con la cuenta marcada como predeterminada.
     */
    protected static function mirrorDefaultToOwner(string $ownerType, int $ownerId, ?self $defaultAccount, ?Model $ownerModel = null): void
    {
        try {
            if ($ownerType === 'agency') {
                $ag = $ownerModel instanceof Agency ? $ownerModel : Agency::withTrashed()->find($ownerId);
                if ($ag) {
                    $ag->bank_id = $defaultAccount ? $defaultAccount->bank_id : null;
                    $ag->type_account_bank_id = $defaultAccount ? $defaultAccount->type_account_bank_id : null;
                    $ag->account_number = $defaultAccount ? $defaultAccount->bank_account_number : null;
                    $ag->saveQuietly();
                }
            } elseif ($ownerType === 'user') {
                $u = $ownerModel instanceof User ? $ownerModel : User::withTrashed()->find($ownerId);
                if ($u) {
                    $u->bank_account_id = $defaultAccount ? $defaultAccount->id : null;
                    $u->saveQuietly();
                }
            }
        } catch (\Throwable $e) {
            // Nunca interrumpir flujo principal
        }
    }

    protected static function filterToTableColumns(array $data): array
    {
        try {
            $cols = Schema::getColumnListing('bank_accounts');
            if (!empty($cols)) {
                return array_intersect_key($data, array_flip($cols));
            }
        } catch (\Throwable $e) {}
        return $data;
    }
}
