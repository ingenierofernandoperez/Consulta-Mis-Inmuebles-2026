<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SystemNotification;
use App\Models\SystemNotificationRecipient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Determina si el usuario actual puede administrar (crear/editar/eliminar) notificaciones.
     */
    protected function canManageNotifications(?User $user = null): bool
    {
        $user = $user ?: Auth::user();
        if (!$user) {
            return false;
        }
        return \App\Services\AccessMatrixService::canPerformAction($user, 'crm_pqrsf', 'create');
    }

    protected function authorizeManager(): void
    {
        if (!$this->canManageNotifications()) {
            abort(403, 'No tienes permisos para administrar notificaciones.');
        }
    }

    /**
     * Listado CRUD de notificaciones (Administración).
     * Usuarios sin rol gestor son redirigidos a su bandeja personal.
     */
    public function index(Request $request)
    {
        if (!$this->canManageNotifications()) {
            return redirect()->route('backoffice.notification.inbox');
        }

        if (!SystemNotification::tablesReady()) {
            return view('theme.backoffice.pages.notification.index', [
                'tablesReady' => false,
                'notifications' => collect(),
                'rolesMap' => collect(),
                'stats' => ['total' => 0, 'active' => 0, 'deliveries' => 0, 'read' => 0, 'read_rate' => 0, 'trashed' => 0],
                'typeOptions' => SystemNotification::typeOptions(),
                'priorityOptions' => SystemNotification::priorityOptions(),
            ]);
        }

        $canSeeErrors = \App\Services\AccessMatrixService::canViewSystemErrors(Auth::user());
        $notifQuery = SystemNotification::with(['sender'])
            ->withCount([
                'recipients',
                'recipients as read_recipients_count' => function ($q) {
                    $q->where('is_read', true);
                },
            ]);
        if (!$canSeeErrors) {
            $notifQuery->excludingSystemErrors();
        }
        $notifications = $notifQuery->orderBy('created_at', 'DESC')->get();

        $totalDeliveries = (int) $notifications->sum('recipients_count');
        $totalRead = (int) $notifications->sum('read_recipients_count');

        $stats = [
            'total' => $notifications->count(),
            'active' => $notifications->where('active', 'Si')->count(),
            'deliveries' => $totalDeliveries,
            'read' => $totalRead,
            'read_rate' => $totalDeliveries > 0 ? round(($totalRead / $totalDeliveries) * 100, 1) : 0,
            'trashed' => SystemNotification::onlyTrashed()->count(),
        ];

        $rolesMap = Role::pluck('name', 'id');

        return view('theme.backoffice.pages.notification.index', [
            'tablesReady' => true,
            'notifications' => $notifications,
            'rolesMap' => $rolesMap,
            'stats' => $stats,
            'typeOptions' => SystemNotification::typeOptions(),
            'priorityOptions' => SystemNotification::priorityOptions(),
        ]);
    }

    /**
     * Bandeja personal de notificaciones para cualquier usuario autenticado.
     */
    public function inbox()
    {
        $user = Auth::user();
        $tablesReady = SystemNotification::tablesReady();
        $items = collect();

        if ($tablesReady) {
            SystemNotification::syncForUser($user);
            $canSeeErrors = \App\Services\AccessMatrixService::canViewSystemErrors($user);

            $items = SystemNotificationRecipient::with(['notification.sender'])
                ->where('user_id', $user->id)
                ->whereHas('notification', function ($q) use ($canSeeErrors) {
                    $q->published();
                    if (!$canSeeErrors) {
                        $q->excludingSystemErrors();
                    }
                })
                ->orderBy('is_read', 'ASC')
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        return view('theme.backoffice.pages.notification.inbox', [
            'tablesReady' => $tablesReady,
            'items' => $items,
            'unreadCount' => $items->where('is_read', false)->count(),
            'readCount' => $items->where('is_read', true)->count(),
            'canManage' => $this->canManageNotifications($user),
        ]);
    }

    /**
     * Formulario de creación de notificación.
     */
    public function create()
    {
        $this->authorizeManager();

        $roles = Role::withCount(['users' => function ($q) {
            $q->where(function ($sub) {
                $sub->where('active', 'Si')->orWhereNull('active');
            });
        }])->orderBy('name', 'ASC')->get();

        $users = User::with('roles')
            ->where(function ($q) {
                $q->where('active', 'Si')->orWhereNull('active');
            })
            ->orderBy('name', 'ASC')
            ->orderBy('last_name', 'ASC')
            ->get();

        return view('theme.backoffice.pages.notification.create', [
            'roles' => $roles,
            'users' => $users,
            'totalActiveUsers' => $users->count(),
            'typeOptions' => SystemNotification::typeOptions(),
            'priorityOptions' => SystemNotification::priorityOptions(),
        ]);
    }

    /**
     * Guarda una nueva notificación y genera los registros de destinatarios.
     */
    public function store(Request $request)
    {
        $this->authorizeManager();

        $validated = $this->validateNotification($request);

        $notification = SystemNotification::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'priority' => $validated['priority'],
            'icon' => $validated['icon'] ?: null,
            'action_label' => $validated['action_label'] ?: null,
            'action_url' => $validated['action_url'] ?: null,
            'target_type' => $validated['target_type'],
            'target_role_ids' => $validated['target_type'] === 'roles'
                ? array_values(array_map('intval', $request->input('target_role_ids', [])))
                : null,
            'show_on_dashboard' => $request->boolean('show_on_dashboard'),
            'show_on_login_modal' => $request->boolean('show_on_login_modal'),
            'require_read_confirmation' => $request->boolean('require_read_confirmation'),
            'starts_at' => !empty($validated['starts_at']) ? Carbon::parse($validated['starts_at']) : null,
            'expires_at' => !empty($validated['expires_at']) ? Carbon::parse($validated['expires_at']) : null,
            'active' => $request->input('active', 'Si') === 'Si' ? 'Si' : 'No',
            'created_by' => Auth::id(),
        ]);

        $count = $notification->syncRecipients(
            $request->input('target_role_ids', []),
            $request->input('target_user_ids', [])
        );

        alert()->success(
            'Notificación creada',
            "Se creó correctamente y se asignó a {$count} destinatario(s)."
        );

        return redirect()->route('backoffice.notification.show', $notification->id);
    }

    /**
     * Muestra el detalle de una notificación y (para administradores) el control de acuses de lectura.
     */
    public function show($id)
    {
        $notification = SystemNotification::with(['sender', 'recipients.user.roles'])
            ->findOrFail($id);

        $user = Auth::user();
        if ($notification->isSystemError() && !\App\Services\AccessMatrixService::canViewSystemErrors($user)) {
            abort(403, 'Las alertas técnicas de errores de sistemas solo están disponibles para Ingenieros de Sistemas, Administradores y Gerentes.');
        }

        $canManage = $this->canManageNotifications($user);
        $myRecipient = $notification->recipients->firstWhere('user_id', $user->id);

        if (!$canManage && !$myRecipient) {
            abort(403, 'No tienes acceso a esta notificación.');
        }

        $rolesSelected = [];
        if ($notification->target_type === 'roles' && !empty($notification->target_role_ids)) {
            $rolesSelected = Role::whereIn('id', $notification->target_role_ids)->pluck('name')->toArray();
        }

        $total = $notification->recipients->count();
        $read = $notification->recipients->where('is_read', true)->count();
        $readStats = [
            'total' => $total,
            'read' => $read,
            'unread' => max(0, $total - $read),
            'percentage' => $total > 0 ? round(($read / $total) * 100, 1) : 0,
        ];

        return view('theme.backoffice.pages.notification.show', [
            'notification' => $notification,
            'canManage' => $canManage,
            'myRecipient' => $myRecipient,
            'rolesSelected' => $rolesSelected,
            'readStats' => $readStats,
        ]);
    }

    /**
     * Formulario de edición de notificación.
     */
    public function edit($id)
    {
        $this->authorizeManager();

        $notification = SystemNotification::with('recipients')->findOrFail($id);

        $roles = Role::withCount(['users' => function ($q) {
            $q->where(function ($sub) {
                $sub->where('active', 'Si')->orWhereNull('active');
            });
        }])->orderBy('name', 'ASC')->get();

        $users = User::with('roles')
            ->where(function ($q) {
                $q->where('active', 'Si')->orWhereNull('active');
            })
            ->orderBy('name', 'ASC')
            ->orderBy('last_name', 'ASC')
            ->get();

        $selectedUserIds = $notification->target_type === 'users'
            ? $notification->recipients->pluck('user_id')->map(function ($uid) {
                return (int) $uid;
            })->toArray()
            : [];

        $selectedRoleIds = is_array($notification->target_role_ids)
            ? array_map('intval', $notification->target_role_ids)
            : [];

        return view('theme.backoffice.pages.notification.edit', [
            'notification' => $notification,
            'roles' => $roles,
            'users' => $users,
            'totalActiveUsers' => $users->count(),
            'selectedRoleIds' => $selectedRoleIds,
            'selectedUserIds' => $selectedUserIds,
            'typeOptions' => SystemNotification::typeOptions(),
            'priorityOptions' => SystemNotification::priorityOptions(),
        ]);
    }

    /**
     * Actualiza la notificación preservando las confirmaciones de lectura existentes.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeManager();

        $notification = SystemNotification::findOrFail($id);
        $validated = $this->validateNotification($request);

        $notification->update([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'priority' => $validated['priority'],
            'icon' => $validated['icon'] ?: null,
            'action_label' => $validated['action_label'] ?: null,
            'action_url' => $validated['action_url'] ?: null,
            'target_type' => $validated['target_type'],
            'target_role_ids' => $validated['target_type'] === 'roles'
                ? array_values(array_map('intval', $request->input('target_role_ids', [])))
                : null,
            'show_on_dashboard' => $request->boolean('show_on_dashboard'),
            'show_on_login_modal' => $request->boolean('show_on_login_modal'),
            'require_read_confirmation' => $request->boolean('require_read_confirmation'),
            'starts_at' => !empty($validated['starts_at']) ? Carbon::parse($validated['starts_at']) : null,
            'expires_at' => !empty($validated['expires_at']) ? Carbon::parse($validated['expires_at']) : null,
            'active' => $request->input('active', 'Si') === 'Si' ? 'Si' : 'No',
        ]);

        $count = $notification->syncRecipients(
            $request->input('target_role_ids', []),
            $request->input('target_user_ids', [])
        );

        alert()->success(
            'Notificación actualizada',
            "Cambios guardados correctamente ({$count} destinatario(s) asignados)."
        );

        return redirect()->route('backoffice.notification.show', $notification->id);
    }

    /**
     * Activa o desactiva rápidamente una notificación.
     */
    public function toggleActive(Request $request, $id)
    {
        $this->authorizeManager();

        $notification = SystemNotification::findOrFail($id);
        $notification->active = $notification->active === 'Si' ? 'No' : 'Si';
        $notification->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'active' => $notification->active,
                'message' => $notification->active === 'Si'
                    ? 'Notificación activada.'
                    : 'Notificación desactivada.',
            ]);
        }

        alert()->success('Actualizado', 'Estado de la notificación actualizado.');
        return redirect()->back();
    }

    /**
     * Elimina (soft delete) una notificación.
     */
    public function destroy(Request $request, $id)
    {
        $this->authorizeManager();

        $notification = SystemNotification::findOrFail($id);
        $notification->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notificación eliminada correctamente.',
            ]);
        }

        alert()->success('Eliminada', 'La notificación ha sido movida a la papelera.');
        return redirect()->route('backoffice.notification.index');
    }

    /**
     * Lista las notificaciones eliminadas para restaurarlas.
     */
    public function restore()
    {
        $this->authorizeManager();

        $trashed = SystemNotification::onlyTrashed()
            ->with('sender')
            ->withCount('recipients')
            ->orderBy('deleted_at', 'DESC')
            ->get();

        return view('theme.backoffice.pages.notification.restore', [
            'notifications' => $trashed,
        ]);
    }

    /**
     * Restaura una notificación eliminada.
     */
    public function make_restore(Request $request, $id = null)
    {
        $this->authorizeManager();

        $targetId = $id ?: $request->input('id');
        $notification = SystemNotification::onlyTrashed()->findOrFail($targetId);
        $notification->restore();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notificación restaurada correctamente.',
            ]);
        }

        alert()->success('Restaurada', 'La notificación ha sido restaurada.');
        return redirect()->route('backoffice.notification.index');
    }

    /**
     * Confirma la lectura de una notificación para el usuario autenticado.
     */
    public function markAsRead(Request $request, $id)
    {
        $user = Auth::user();
        SystemNotification::syncForUser($user);

        $recipient = SystemNotificationRecipient::where('system_notification_id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$recipient) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró esta notificación para tu usuario.',
                ], 404);
            }
            return redirect()->back();
        }

        $recipient->markAsRead($request->ip());

        $remainingModal = SystemNotification::pendingModalForUser($user)->count();
        if ($remainingModal === 0) {
            session()->forget('show_login_notifications_modal');
        }

        $unreadCount = SystemNotification::unreadCountForUser($user);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Lectura confirmada correctamente.',
                'read_at' => $recipient->formattedReadAt(),
                'unread_count' => $unreadCount,
                'remaining_modal' => $remainingModal,
            ]);
        }

        alert()->success('Lectura confirmada', 'Has confirmado la lectura de esta notificación.');
        return redirect()->back();
    }

    /**
     * Marca todas las notificaciones del usuario autenticado como leídas.
     */
    public function markAllAsRead(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();

        SystemNotificationRecipient::where('user_id', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => $now,
                'read_ip' => $request->ip(),
                'updated_at' => $now,
            ]);

        session()->forget('show_login_notifications_modal');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Todas las notificaciones fueron confirmadas como leídas.',
                'unread_count' => 0,
            ]);
        }

        alert()->success('Listo', 'Todas tus notificaciones fueron marcadas como leídas.');
        return redirect()->back();
    }

    /**
     * Cierra el modal de notificaciones opcionales para la sesión actual (sin marcar las obligatorias).
     */
    public function dismissModal(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();

        SystemNotificationRecipient::where('user_id', $user->id)
            ->where('is_read', false)
            ->whereHas('notification', function ($q) {
                $q->published()
                    ->where('show_on_login_modal', true)
                    ->where('require_read_confirmation', false);
            })
            ->update(['modal_dismissed_at' => $now]);

        session()->forget('show_login_notifications_modal');

        return response()->json(['success' => true]);
    }

    /**
     * Ejecuta únicamente la migración de tablas de notificaciones (solo Administrador).
     */
    public function runMigration(Request $request)
    {
        if (!Auth::user() || !Auth::user()->is_admin()) {
            abort(403, 'Solo el administrador puede ejecutar esta migración.');
        }

        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_12_09_200000_create_system_notifications_tables.php',
                '--force' => true,
            ]);
            \Illuminate\Support\Facades\Artisan::call('optimize:clear');
            alert()->success('Módulo activado', 'Las tablas de notificaciones fueron creadas correctamente.');
        } catch (\Throwable $e) {
            alert()->error('Error al migrar', $e->getMessage());
        }

        return redirect()->route('backoffice.notification.index');
    }

    /**
     * Reglas de validación compartidas entre store y update.
     */
    protected function validateNotification(Request $request): array
    {
        $rules = [
            'title' => 'required|string|max:180',
            'message' => 'required|string',
            'type' => 'required|in:info,announcement,success,warning,urgent',
            'priority' => 'required|in:low,normal,high,urgent',
            'icon' => 'nullable|string|max:60',
            'action_label' => 'nullable|string|max:80',
            'action_url' => 'nullable|url|max:500',
            'target_type' => 'required|in:all,roles,users',
            'target_role_ids' => 'required_if:target_type,roles|array',
            'target_role_ids.*' => 'integer|exists:roles,id',
            'target_user_ids' => 'required_if:target_type,users|array',
            'target_user_ids.*' => 'integer|exists:users,id',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
            'active' => 'nullable|in:Si,No',
        ];

        $messages = [
            'title.required' => 'El título o asunto de la notificación es obligatorio.',
            'message.required' => 'El contenido del mensaje es obligatorio.',
            'target_role_ids.required_if' => 'Debes seleccionar al menos un rol destinatario.',
            'target_user_ids.required_if' => 'Debes seleccionar al menos un usuario o agente destinatario.',
            'action_url.url' => 'La URL del botón de acción debe ser un enlace válido (ej. https://...).',
            'expires_at.after_or_equal' => 'La fecha de vencimiento debe ser posterior a la fecha de inicio.',
        ];

        return $request->validate($rules, $messages);
    }
}
