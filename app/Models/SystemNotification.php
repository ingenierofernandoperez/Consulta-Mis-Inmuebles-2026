<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SystemNotification extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'system_notifications';

    protected $fillable = [
        'title',
        'message',
        'type',
        'priority',
        'icon',
        'action_label',
        'action_url',
        'target_type',
        'target_role_ids',
        'show_on_dashboard',
        'show_on_login_modal',
        'require_read_confirmation',
        'starts_at',
        'expires_at',
        'active',
        'created_by',
    ];

    protected $casts = [
        'target_role_ids' => 'array',
        'show_on_dashboard' => 'boolean',
        'show_on_login_modal' => 'boolean',
        'require_read_confirmation' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected $dates = ['deleted_at', 'starts_at', 'expires_at'];

    public static function typeOptions(): array
    {
        return [
            'info' => [
                'label' => 'Informativa',
                'icon' => 'info',
                'color' => '#1976d2',
                'bg' => '#e3f2fd',
                'badge_class' => 'blue lighten-5 blue-text text-darken-2',
            ],
            'announcement' => [
                'label' => 'Comunicado',
                'icon' => 'announcement',
                'color' => '#2e7d32',
                'bg' => '#e8f5e9',
                'badge_class' => 'green lighten-5 green-text text-darken-2',
            ],
            'success' => [
                'label' => 'Logro / Novedad',
                'icon' => 'check_circle',
                'color' => '#00897b',
                'bg' => '#e0f2f1',
                'badge_class' => 'teal lighten-5 teal-text text-darken-2',
            ],
            'warning' => [
                'label' => 'Aviso Importante',
                'icon' => 'warning',
                'color' => '#ef6c00',
                'bg' => '#fff3e0',
                'badge_class' => 'orange lighten-5 orange-text text-darken-3',
            ],
            'urgent' => [
                'label' => 'Urgente',
                'icon' => 'priority_high',
                'color' => '#c62828',
                'bg' => '#ffebee',
                'badge_class' => 'red lighten-5 red-text text-darken-2',
            ],
        ];
    }

    public static function priorityOptions(): array
    {
        return [
            'low' => ['label' => 'Baja', 'color' => '#607d8b', 'bg' => '#eceff1'],
            'normal' => ['label' => 'Normal', 'color' => '#1976d2', 'bg' => '#e3f2fd'],
            'high' => ['label' => 'Alta', 'color' => '#ef6c00', 'bg' => '#fff3e0'],
            'urgent' => ['label' => 'Urgente', 'color' => '#c62828', 'bg' => '#ffebee'],
        ];
    }

    // RELACIONES

    public function sender()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function recipients()
    {
        return $this->hasMany(SystemNotificationRecipient::class, 'system_notification_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'system_notification_recipients', 'system_notification_id', 'user_id')
            ->withPivot(['is_read', 'read_at', 'read_ip', 'modal_dismissed_at'])
            ->withTimestamps();
    }

    // SCOPES

    public function scopePublished($query)
    {
        $now = Carbon::now();
        return $query->where('active', 'Si')
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            });
    }

    // HELPERS DE PRESENTACIÓN

    public function typeMeta(): array
    {
        $options = self::typeOptions();
        return $options[$this->type] ?? $options['info'];
    }

    public function priorityMeta(): array
    {
        $options = self::priorityOptions();
        return $options[$this->priority] ?? $options['normal'];
    }

    public function resolvedIcon(): string
    {
        return $this->icon ?: $this->typeMeta()['icon'];
    }

    public function targetSummary(): string
    {
        if ($this->target_type === 'all') {
            return 'Masivo (Todos los roles)';
        }

        if ($this->target_type === 'roles') {
            $roleIds = is_array($this->target_role_ids) ? $this->target_role_ids : [];
            if (empty($roleIds)) {
                return 'Roles personalizados';
            }
            $names = Role::whereIn('id', $roleIds)->pluck('name')->toArray();
            return 'Roles: ' . (!empty($names) ? implode(', ', $names) : count($roleIds) . ' seleccionados');
        }

        $count = $this->recipients_count ?? $this->recipients()->count();
        return $count === 1 ? '1 usuario específico' : "{$count} usuarios específicos";
    }

    public function readStats(): array
    {
        $total = $this->recipients_count ?? $this->recipients()->count();
        $read = $this->read_recipients_count ?? $this->recipients()->where('is_read', true)->count();
        $unread = max(0, $total - $read);
        $percentage = $total > 0 ? round(($read / $total) * 100, 1) : 0;

        return [
            'total' => (int) $total,
            'read' => (int) $read,
            'unread' => (int) $unread,
            'percentage' => $percentage,
        ];
    }

    public function isCurrentlyActive(): bool
    {
        if ($this->active !== 'Si') {
            return false;
        }
        $now = Carbon::now();
        if ($this->starts_at && $this->starts_at->gt($now)) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->lt($now)) {
            return false;
        }
        return true;
    }

    // SINCRONIZACIÓN DE DESTINATARIOS

    /**
     * Sincroniza la tabla de destinatarios preservando las confirmaciones de lectura previas.
     *
     * @param  array  $roleIds
     * @param  array  $userIds
     * @return int Cantidad de destinatarios sincronizados
     */
    public function syncRecipients(array $roleIds = [], array $userIds = []): int
    {
        $targetUserIds = [];

        if ($this->target_type === 'all') {
            $targetUserIds = User::where(function ($q) {
                $q->where('active', 'Si')->orWhereNull('active');
            })->pluck('id')->toArray();
        } elseif ($this->target_type === 'roles') {
            $cleanRoleIds = array_values(array_unique(array_filter(array_map('intval', $roleIds))));
            $this->target_role_ids = $cleanRoleIds;
            $this->save();

            if (!empty($cleanRoleIds)) {
                $targetUserIds = User::where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })
                ->whereHas('roles', function ($q) use ($cleanRoleIds) {
                    $q->whereIn('roles.id', $cleanRoleIds);
                })
                ->pluck('id')
                ->toArray();
            }
        } else {
            $targetUserIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        }

        $targetUserIds = array_values(array_unique($targetUserIds));

        DB::transaction(function () use ($targetUserIds) {
            if (empty($targetUserIds)) {
                $this->recipients()->delete();
                return;
            }

            // Eliminar destinatarios que ya no aplican
            $this->recipients()->whereNotIn('user_id', $targetUserIds)->delete();

            // Conservar destinatarios existentes (preserva is_read / read_at)
            $existingUserIds = $this->recipients()->pluck('user_id')->toArray();
            $toInsert = array_diff($targetUserIds, $existingUserIds);

            if (!empty($toInsert)) {
                $now = Carbon::now();
                $rows = [];
                foreach ($toInsert as $uid) {
                    $rows[] = [
                        'system_notification_id' => $this->id,
                        'user_id' => $uid,
                        'is_read' => false,
                        'read_at' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                foreach (array_chunk($rows, 200) as $chunk) {
                    SystemNotificationRecipient::insert($chunk);
                }
            }
        });

        return count($targetUserIds);
    }

    /**
     * Garantiza que un usuario reciba notificaciones activas masivas o dirigidas a sus roles
     * (útil cuando se crean nuevos usuarios o cambian de rol).
     */
    public static function syncForUser(User $user): void
    {
        if (!self::tablesReady()) {
            return;
        }

        $userRoleIds = $user->roles()->pluck('roles.id')->map(function ($id) {
            return (int) $id;
        })->toArray();

        $candidates = self::published()
            ->whereIn('target_type', ['all', 'roles'])
            ->get(['id', 'target_type', 'target_role_ids']);

        $matchingIds = [];
        foreach ($candidates as $notif) {
            if ($notif->target_type === 'all') {
                $matchingIds[] = $notif->id;
            } elseif ($notif->target_type === 'roles' && !empty($userRoleIds)) {
                $targetRoles = is_array($notif->target_role_ids)
                    ? array_map('intval', $notif->target_role_ids)
                    : [];
                if (!empty(array_intersect($userRoleIds, $targetRoles))) {
                    $matchingIds[] = $notif->id;
                }
            }
        }

        if (empty($matchingIds)) {
            return;
        }

        $alreadyAssigned = SystemNotificationRecipient::where('user_id', $user->id)
            ->whereIn('system_notification_id', $matchingIds)
            ->pluck('system_notification_id')
            ->toArray();

        $missing = array_diff($matchingIds, $alreadyAssigned);
        if (empty($missing)) {
            return;
        }

        $now = Carbon::now();
        $rows = [];
        foreach ($missing as $notifId) {
            $rows[] = [
                'system_notification_id' => $notifId,
                'user_id' => $user->id,
                'is_read' => false,
                'read_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        SystemNotificationRecipient::insert($rows);
    }

    /**
     * Obtiene las notificaciones recibidas por un usuario listas para mostrar.
     */
    public static function forUserDashboard(User $user, int $limit = 8)
    {
        if (!self::tablesReady()) {
            return collect();
        }

        return SystemNotificationRecipient::with(['notification.sender'])
            ->where('user_id', $user->id)
            ->whereHas('notification', function ($q) {
                $q->published()->where('show_on_dashboard', true);
            })
            ->orderBy('is_read', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->take($limit)
            ->get();
    }

    /**
     * Obtiene las notificaciones pendientes de mostrar en el modal al iniciar sesión.
     */
    public static function pendingModalForUser(User $user)
    {
        if (!self::tablesReady()) {
            return collect();
        }

        $justLoggedIn = session()->get('show_login_notifications_modal', false);

        $query = SystemNotificationRecipient::with(['notification.sender'])
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->whereHas('notification', function ($q) use ($justLoggedIn) {
                $q->published()->where('show_on_login_modal', true);
                if (!$justLoggedIn) {
                    // Si no acaba de iniciar sesión, solo recuerda las que exigen confirmación obligatoria
                    $q->where('require_read_confirmation', true);
                }
            })
            ->orderByRaw("(SELECT CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'normal' THEN 3 ELSE 4 END FROM system_notifications WHERE system_notifications.id = system_notification_recipients.system_notification_id) ASC")
            ->orderBy('created_at', 'DESC');

        if ($justLoggedIn) {
            // Al iniciar sesión muestra todas las no leídas configuradas para modal
            return $query->get();
        }

        return $query->get();
    }

    public static function unreadCountForUser(User $user): int
    {
        if (!self::tablesReady()) {
            return 0;
        }

        return SystemNotificationRecipient::where('user_id', $user->id)
            ->where('is_read', false)
            ->whereHas('notification', function ($q) {
                $q->published();
            })
            ->count();
    }

    public static function tablesReady(): bool
    {
        static $ready = null;
        if ($ready !== null) {
            return $ready;
        }
        try {
            $ready = Schema::hasTable('system_notifications') && Schema::hasTable('system_notification_recipients');
        } catch (\Throwable $e) {
            $ready = false;
        }
        return $ready;
    }
}
