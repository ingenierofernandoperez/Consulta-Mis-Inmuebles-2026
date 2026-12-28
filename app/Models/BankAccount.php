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
        'creator_id',
        'editor_id',
        'deleter_id',
    ];

    protected $dates = ['deleted_at'];

    protected static bool $schemaChecked = false;
    protected static ?bool $defaultColumnIsNumeric = null;
    protected static ?array $tableColumns = null;
    protected static array $requiredLegacyColumns = [];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            self::ensureSchemaReady();

            $cols = self::tableColumnMap();
            $actorId = self::resolveActorId();

            if (isset($cols['creator_id']) && empty($model->getAttribute('creator_id')) && $actorId !== null) {
                $model->setAttribute('creator_id', $actorId);
            }
            if (isset($cols['editor_id']) && empty($model->getAttribute('editor_id')) && isset(self::$requiredLegacyColumns['editor_id']) && $actorId !== null) {
                $model->setAttribute('editor_id', $actorId);
            }

            self::fillUnresolvedRequiredColumns($model);
        });

        static::updating(function (self $model) {
            $cols = self::tableColumnMap();
            if (isset($cols['editor_id'])) {
                $authId = null;
                try {
                    $authId = auth()->id();
                } catch (\Throwable $e) {}
                if ($authId) {
                    $model->setAttribute('editor_id', (int) $authId);
                }
            }
        });
    }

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

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id', 'id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id', 'id');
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
                    $table->unsignedBigInteger('creator_id')->nullable()->index();
                    $table->unsignedBigInteger('editor_id')->nullable()->index();
                    $table->unsignedBigInteger('deleter_id')->nullable()->index();
                    $table->timestamps();
                    $table->softDeletes();
                });
                self::$defaultColumnIsNumeric = false;
                self::$tableColumns = null;
                self::$requiredLegacyColumns = [];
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
                'creator_id' => fn(Blueprint $t) => $t->unsignedBigInteger('creator_id')->nullable()->index(),
                'editor_id' => fn(Blueprint $t) => $t->unsignedBigInteger('editor_id')->nullable()->index(),
                'deleter_id' => fn(Blueprint $t) => $t->unsignedBigInteger('deleter_id')->nullable()->index(),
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
                self::$tableColumns = null;
            }

            // Garantizar que `user_id`, `creator_id` y cualquier otra columna legacy NOT NULL sin valor por defecto permitan NULL
            self::$requiredLegacyColumns = [];
            try {
                $db = DB::getDatabaseName();
                if ($db) {
                    $colsMeta = DB::select(
                        'SELECT COLUMN_NAME, COLUMN_TYPE, DATA_TYPE, IS_NULLABLE, COLUMN_DEFAULT, COLUMN_KEY, EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?',
                        [$db, 'bank_accounts']
                    );
                    foreach ($colsMeta as $colMeta) {
                        $colName = (string) ($colMeta->COLUMN_NAME ?? '');
                        if ($colName === '' || !preg_match('/^[a-zA-Z0-9_]+$/', $colName)) {
                            continue;
                        }
                        if (in_array($colName, ['id', 'created_at', 'updated_at'], true)) {
                            continue;
                        }
                        if (strtoupper((string) ($colMeta->COLUMN_KEY ?? '')) === 'PRI') {
                            continue;
                        }
                        if (stripos((string) ($colMeta->EXTRA ?? ''), 'auto_increment') !== false) {
                            continue;
                        }
                        if (strtoupper((string) ($colMeta->IS_NULLABLE ?? '')) !== 'NO' || $colMeta->COLUMN_DEFAULT !== null) {
                            continue;
                        }
                        try {
                            DB::statement("ALTER TABLE `bank_accounts` MODIFY COLUMN `{$colName}` {$colMeta->COLUMN_TYPE} NULL DEFAULT NULL");
                        } catch (\Throwable $alterErr) {
                            // Si el motor/FK impide volverla NULL, la guardamos para poblarla automáticamente en `creating`
                            self::$requiredLegacyColumns[$colName] = $colMeta;
                        }
                    }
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
                            'creator_id' => self::resolveActorId(),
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
            $actorId = self::resolveActorId();
            $cols = self::tableColumnMap();

            foreach ($cleanRows as $idx => $r) {
                $isDef = ($idx === $defaultIdx);
                $baseAttrs = [
                    $fkCol => $ownerId,
                    'bank_id' => $r['bank_id'],
                    'type_account_bank_id' => $r['type_account_bank_id'],
                    'bank_account_number' => $r['bank_account_number'],
                    'account_holder' => $r['account_holder'],
                    'holder_document' => $r['holder_document'],
                    'notes' => $r['notes'],
                    'default_account' => self::defaultValue($isDef),
                    'active' => 'Si',
                ];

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
                        if ($actorId !== null) {
                            $baseAttrs['editor_id'] = $actorId;
                        }
                        $model->update(self::filterToTableColumns($baseAttrs));
                    }
                }
                if (!$model) {
                    if ($actorId !== null) {
                        $baseAttrs['creator_id'] = $actorId;
                    }
                    $model = self::create(self::filterToTableColumns($baseAttrs));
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
            if (isset($cols['deleter_id']) && $actorId !== null) {
                try {
                    (clone $removeQ)->update(['deleter_id' => $actorId]);
                } catch (\Throwable $ignore) {}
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

    protected static function resolveActorId(): ?int
    {
        try {
            $id = auth()->id();
            if ($id) {
                return (int) $id;
            }
            $firstUserId = DB::table('users')->orderBy('id', 'ASC')->value('id');
            return $firstUserId ? (int) $firstUserId : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected static function tableColumnMap(): array
    {
        if (self::$tableColumns !== null) {
            return self::$tableColumns;
        }
        try {
            $cols = Schema::getColumnListing('bank_accounts');
            if (!empty($cols)) {
                return self::$tableColumns = array_flip($cols);
            }
        } catch (\Throwable $e) {}
        return [];
    }

    /**
     * Fallback defensivo: si alguna columna legacy NOT NULL sin valor por defecto no pudo alterarse a NULL,
     * la completa con un valor seguro acorde a su tipo antes de ejecutar INSERT.
     */
    protected static function fillUnresolvedRequiredColumns(self $model): void
    {
        if (empty(self::$requiredLegacyColumns)) {
            return;
        }

        $actorId = self::resolveActorId() ?? 1;
        foreach (self::$requiredLegacyColumns as $colName => $colMeta) {
            if ($model->getAttribute($colName) !== null) {
                continue;
            }
            $dt = strtolower((string) ($colMeta->DATA_TYPE ?? ''));
            $ct = (string) ($colMeta->COLUMN_TYPE ?? '');

            if (in_array($colName, ['creator_id', 'editor_id', 'deleter_id', 'user_id', 'owner_id'], true)) {
                $val = $actorId;
            } elseif ($colName === 'agency_id') {
                $val = (int) (DB::table('agencies')->orderBy('id', 'ASC')->value('id') ?: 1);
            } elseif ($colName === 'bank_id') {
                $val = (int) (DB::table('banks')->orderBy('id', 'ASC')->value('id') ?: 1);
            } elseif ($colName === 'type_account_bank_id') {
                $val = (int) (DB::table('type_accounts_banks')->orderBy('id', 'ASC')->value('id') ?: 1);
            } elseif ($colName === 'currency_id') {
                $val = (int) (DB::table('currencies')->orderBy('id', 'ASC')->value('id') ?: 1);
            } elseif (in_array($dt, ['tinyint', 'smallint', 'mediumint', 'int', 'integer', 'bigint', 'decimal', 'numeric', 'float', 'double', 'bit', 'boolean'], true)) {
                $val = 0;
            } elseif (in_array($dt, ['datetime', 'timestamp'], true)) {
                $val = now()->toDateTimeString();
            } elseif ($dt === 'date') {
                $val = now()->toDateString();
            } elseif ($dt === 'enum' && preg_match("/^enum\('([^']*)'/i", $ct, $m)) {
                $val = $m[1];
            } else {
                $val = '';
            }

            $model->setAttribute($colName, $val);
        }
    }

    protected static function filterToTableColumns(array $data): array
    {
        $cols = self::tableColumnMap();
        if (!empty($cols)) {
            return array_intersect_key($data, $cols);
        }
        return $data;
    }
}
