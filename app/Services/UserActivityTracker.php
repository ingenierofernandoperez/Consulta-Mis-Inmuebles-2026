<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\AgendaAppointment;
use App\Models\Banner;
use App\Models\CashReceipt;
use App\Models\Commission;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Contract;
use App\Models\Entity;
use App\Models\Faq;
use App\Models\Glossary;
use App\Models\Inventory;
use App\Models\Lease;
use App\Models\LegalContract;
use App\Models\LegalDocumentTemplate;
use App\Models\Payment;
use App\Models\PopupBanner;
use App\Models\Post;
use App\Models\Pqrsf;
use App\Models\Product;
use App\Models\Property;
use App\Models\Review;
use App\Models\Sale;
use App\Models\Service;
use App\Models\SignatureEnvelope;
use App\Models\Survey;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Registra automáticamente toda creación, edición, eliminación o restauración
 * realizada por usuarios autenticados en cualquier módulo de la plataforma,
 * incluso en tablas heredadas que no tienen columnas creator_id / editor_id.
 */
class UserActivityTracker
{
    public const TABLE = 'cmi_user_activities';

    protected static bool $registered = false;
    protected static ?bool $tableExists = null;

    /**
     * Mapa de modelos auditados -> clave de módulo para agrupar en UserActivityService.
     *
     * @return array<class-string<Model>, string>
     */
    public static function trackedModels(): array
    {
        return [
            Property::class => 'property',
            LegalContract::class => 'legal_contract',
            Contract::class => 'contract',
            Lease::class => 'lease',
            Sale::class => 'sale',
            SignatureEnvelope::class => 'signature',
            LegalDocumentTemplate::class => 'legal_template',
            Inventory::class => 'inventory',
            AgendaAppointment::class => 'appointment',
            Post::class => 'post',
            Service::class => 'service',
            Product::class => 'product',
            Faq::class => 'faq',
            Glossary::class => 'glossary',
            Survey::class => 'survey',
            Review::class => 'review',
            Payment::class => 'payment',
            CashReceipt::class => 'cash_receipt',
            Commission::class => 'commission',
            Pqrsf::class => 'pqrsf',
            Contact::class => 'contact',
            Entity::class => 'entity',
            Agency::class => 'agency',
            Company::class => 'company',
            PopupBanner::class => 'popup_banner',
            Banner::class => 'banner',
            SystemNotification::class => 'notification',
            User::class => 'user',
        ];
    }

    /**
     * Registra listeners Eloquent ligeros en AppServiceProvider::boot().
     */
    public static function registerListeners(): void
    {
        if (self::$registered) {
            return;
        }
        self::$registered = true;

        foreach (self::trackedModels() as $modelClass => $moduleKey) {
            if (!class_exists($modelClass)) {
                continue;
            }

            $modelClass::created(function (Model $model) use ($moduleKey) {
                self::record($model, $moduleKey, 'created');
            });

            $modelClass::updated(function (Model $model) use ($moduleKey) {
                if (self::isNoisyUpdateOnly($model)) {
                    return;
                }
                self::record($model, $moduleKey, 'updated');
            });

            $modelClass::deleted(function (Model $model) use ($moduleKey) {
                self::record($model, $moduleKey, 'deleted');
            });

            if (in_array(SoftDeletes::class, class_uses_recursive($modelClass), true)) {
                $modelClass::restored(function (Model $model) use ($moduleKey) {
                    self::record($model, $moduleKey, 'restored');
                });
            }
        }
    }

    /**
     * Evita registrar actualizaciones meramente técnicas (contadores de vistas, tokens de sesión, etc.).
     */
    protected static function isNoisyUpdateOnly(Model $model): bool
    {
        $dirty = array_keys($model->getChanges());
        if (empty($dirty)) {
            return true;
        }
        $ignored = [
            'updated_at', 'views', 'visits', 'views_count', 'clicks_count',
            'usage_count', 'useful_yes', 'useful_no', 'online', 'remember_token',
            'last_login_at',
        ];
        $meaningful = array_diff($dirty, $ignored);
        return empty($meaningful);
    }

    /**
     * Crea la tabla de auditoría de forma idempotente si aún no existe.
     */
    public static function ensureTableExists(): bool
    {
        if (self::$tableExists === true) {
            return true;
        }
        try {
            if (Schema::hasTable(self::TABLE)) {
                return self::$tableExists = true;
            }
            Schema::create(self::TABLE, function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('module_key', 40)->index();
                $table->string('model_class', 140);
                $table->unsignedBigInteger('model_id');
                $table->string('action', 20)->default('updated');
                $table->string('record_code', 80)->nullable();
                $table->string('record_title', 255)->nullable();
                $table->timestamps();

                $table->index(['user_id', 'module_key', 'model_id'], 'cmi_ua_user_mod_id_idx');
            });
            return self::$tableExists = true;
        } catch (\Throwable $e) {
            self::$tableExists = false;
            return false;
        }
    }

    /**
     * Guarda una acción de auditoría de forma silenciosa y segura.
     */
    public static function record(Model $model, string $moduleKey, string $action): void
    {
        try {
            if (app()->runningInConsole() && !app()->runningUnitTests()) {
                return;
            }
            if (!Auth::check()) {
                return;
            }
            $uid = (int) Auth::id();
            $modelId = (int) $model->getKey();
            if ($uid <= 0 || $modelId <= 0) {
                return;
            }
            if ($moduleKey === 'user' && $modelId === $uid && $action === 'updated') {
                // No contaminar "Usuarios Gestionados" por ediciones al propio perfil
                return;
            }

            if (!self::ensureTableExists()) {
                return;
            }

            $title = self::extractTitle($model);
            $code = self::extractCode($model);
            $now = now();

            $existing = DB::table(self::TABLE)
                ->where('user_id', $uid)
                ->where('module_key', $moduleKey)
                ->where('model_id', $modelId)
                ->where('action', $action)
                ->first();

            if ($existing) {
                DB::table(self::TABLE)->where('id', $existing->id)->update([
                    'record_code' => $code,
                    'record_title' => $title,
                    'updated_at' => $now,
                ]);
            } else {
                DB::table(self::TABLE)->insert([
                    'user_id' => $uid,
                    'module_key' => $moduleKey,
                    'model_class' => get_class($model),
                    'model_id' => $modelId,
                    'action' => $action,
                    'record_code' => $code,
                    'record_title' => $title,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        } catch (\Throwable $e) {
            // Nunca interrumpir operaciones CRUD del usuario
        }
    }

    protected static function extractTitle(Model $model): string
    {
        foreach (['title', 'name', 'question', 'fullname', 'subject', 'concept', 'author_name', 'received_from'] as $field) {
            $val = $model->getAttribute($field);
            if (is_string($val) && trim($val) !== '') {
                return Str::limit(trim(strip_tags($val)), 240, '');
            }
        }
        return class_basename($model) . ' #' . $model->getKey();
    }

    protected static function extractCode(Model $model): ?string
    {
        foreach (['code', 'code_lease', 'reference', 'document', 'document_number'] as $field) {
            $val = $model->getAttribute($field);
            if ((is_string($val) || is_numeric($val)) && trim((string) $val) !== '') {
                return Str::limit(trim((string) $val), 75, '');
            }
        }
        return null;
    }
}
