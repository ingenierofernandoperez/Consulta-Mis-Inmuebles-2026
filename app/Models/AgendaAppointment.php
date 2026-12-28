<?php

namespace App\Models;

use App\Support\AppraisalContact;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AgendaAppointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cmi_appointments';

    protected $fillable = [
        'code',
        'title',
        'appointment_type',
        'location_type',
        'location_address',
        'appointment_date',
        'start_time',
        'end_time',
        'duration_minutes',
        'status',
        'priority',
        'property_id',
        'service_id',
        'agent_id',
        'agent_ids',
        'client_user_id',
        'attendees_ids',
        'client_name',
        'client_phone',
        'client_email',
        'source',
        'index_id',
        'notification_id',
        'notes',
        'created_by',
        'active',
    ];

    protected $casts = [
        'agent_ids' => 'array',
        'attendees_ids' => 'array',
        'appointment_date' => 'date',
        'duration_minutes' => 'integer',
    ];

    protected $dates = ['deleted_at', 'appointment_date'];

    protected static bool $schemaChecked = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('cmi_appointments')) {
                Schema::create('cmi_appointments', function (Blueprint $table) {
                    $table->id();
                    $table->string('code', 40)->nullable()->unique();
                    $table->string('title', 220);
                    $table->string('appointment_type', 40)->default('visita_inmueble');
                    $table->string('location_type', 30)->default('inmueble');
                    $table->string('location_address', 300)->nullable();
                    $table->date('appointment_date');
                    $table->string('start_time', 10);
                    $table->string('end_time', 10)->nullable();
                    $table->unsignedSmallInteger('duration_minutes')->default(60);
                    $table->string('status', 30)->default('pendiente');
                    $table->string('priority', 20)->default('normal');
                    $table->unsignedBigInteger('property_id')->nullable()->index();
                    $table->unsignedBigInteger('service_id')->nullable()->index();
                    $table->unsignedBigInteger('agent_id')->nullable()->index();
                    $table->json('agent_ids')->nullable();
                    $table->unsignedBigInteger('client_user_id')->nullable()->index();
                    $table->json('attendees_ids')->nullable();
                    $table->string('client_name', 180)->nullable();
                    $table->string('client_phone', 60)->nullable();
                    $table->string('client_email', 180)->nullable();
                    $table->string('source', 30)->default('backoffice');
                    $table->unsignedBigInteger('index_id')->nullable()->index();
                    $table->unsignedBigInteger('notification_id')->nullable()->index();
                    $table->longText('notes')->nullable();
                    $table->unsignedBigInteger('created_by')->nullable()->index();
                    $table->string('active', 5)->default('Si');
                    $table->timestamps();
                    $table->softDeletes();
                    $table->index(['appointment_date', 'status']);
                    $table->index(['appointment_date', 'property_id']);
                });
            } elseif (!Schema::hasColumn('cmi_appointments', 'agent_ids')) {
                Schema::table('cmi_appointments', function (Blueprint $table) {
                    $table->json('agent_ids')->nullable()->after('agent_id');
                });
            }
        } catch (\Throwable $e) {
            // Fallo silencioso si DB no está disponible
        }
    }

    public static function generateCode(): string
    {
        $year = date('Y');
        try {
            $maxId = (int) self::withTrashed()->max('id') + 1;
        } catch (\Throwable $e) {
            $maxId = rand(1000, 9999);
        }
        return sprintf('CIT-%s-%04d', $year, $maxId);
    }

    public static function defaultOfficeAddress(): string
    {
        try {
            $agency = Agency::with(['city', 'state'])->where('active', 'Si')->orWhere('id', 1)->first();
            if ($agency && !empty($agency->address)) {
                $parts = array_filter([
                    trim((string) $agency->address),
                    optional($agency->city)->city_name,
                    optional($agency->state)->state_name,
                ]);
                return implode(', ', $parts);
            }
        } catch (\Throwable $e) {
            // fallback
        }
        return 'Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola, Ibagué, Tolima';
    }

    public static function typeOptions(): array
    {
        return [
            'visita_inmueble' => [
                'label' => 'Visita a Inmueble',
                'icon' => 'home',
                'color' => '#1b5e20',
                'bg' => '#ecfdf5',
                'border' => '#86efac',
            ],
            'cita_oficina' => [
                'label' => 'Cita en la Oficina',
                'icon' => 'business',
                'color' => '#1d4ed8',
                'bg' => '#eff6ff',
                'border' => '#93c5fd',
            ],
            'cita_otro_lugar' => [
                'label' => 'Cita en Otro Lugar',
                'icon' => 'place',
                'color' => '#b45309',
                'bg' => '#fffbeb',
                'border' => '#fcd34d',
            ],
            'cita_virtual' => [
                'label' => 'Reunión Virtual',
                'icon' => 'videocam',
                'color' => '#0e7490',
                'bg' => '#ecfeff',
                'border' => '#67e8f9',
            ],
            'avaluo_inspeccion' => [
                'label' => 'Inspección Avalúo Certificado R.A.A.',
                'icon' => 'verified_user',
                'color' => '#7e22ce',
                'bg' => '#faf5ff',
                'border' => '#d8b4fe',
            ],
        ];
    }

    public static function locationOptions(): array
    {
        return [
            'inmueble' => 'En el inmueble',
            'oficina' => 'En la oficina de la inmobiliaria',
            'otro_lugar' => 'En otro lugar (dirección personalizada)',
            'virtual' => 'Reunión virtual (videollamada)',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'pendiente' => ['label' => 'Pendiente', 'color' => '#b45309', 'bg' => '#fef3c7', 'icon' => 'schedule'],
            'confirmada' => ['label' => 'Confirmada', 'color' => '#15803d', 'bg' => '#dcfce7', 'icon' => 'check_circle'],
            'reprogramada' => ['label' => 'Reprogramada', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'icon' => 'update'],
            'realizada' => ['label' => 'Realizada', 'color' => '#475569', 'bg' => '#e2e8f0', 'icon' => 'done_all'],
            'cancelada' => ['label' => 'Cancelada', 'color' => '#b91c1c', 'bg' => '#fee2e2', 'icon' => 'cancel'],
        ];
    }

    public static function priorityOptions(): array
    {
        return [
            'normal' => ['label' => 'Normal', 'color' => '#1d4ed8', 'bg' => '#dbeafe'],
            'alta' => ['label' => 'Alta', 'color' => '#b45309', 'bg' => '#fef3c7'],
            'urgente' => ['label' => 'Urgente', 'color' => '#b91c1c', 'bg' => '#fee2e2'],
        ];
    }

    // ==================== RELACIONES ====================

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function clientUser()
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sourceIndex()
    {
        return $this->belongsTo(Index::class, 'index_id');
    }

    public function notification()
    {
        return $this->belongsTo(SystemNotification::class, 'notification_id');
    }

    public function attendees()
    {
        $ids = is_array($this->attendees_ids) ? array_filter(array_map('intval', $this->attendees_ids)) : [];
        if (empty($ids)) {
            return collect();
        }
        return User::whereIn('id', $ids)->get();
    }

    /**
     * Extrae TODOS los IDs de agentes asociados a un inmueble (`agent_id` + `agents_ids` JSON + fallback `creator_id`).
     */
    public static function resolvePropertyAgentIds(?Property $property): array
    {
        if (!$property) {
            return [];
        }
        $ids = [];
        if (is_numeric($property->agent_id ?? null) && (int) $property->agent_id > 0) {
            $ids[] = (int) $property->agent_id;
        }
        $raw = $property->agents_ids ?? null;
        if (is_array($raw)) {
            foreach ($raw as $v) {
                if (is_numeric($v) && (int) $v > 0) {
                    $ids[] = (int) $v;
                }
            }
        } elseif (is_string($raw) && trim($raw) !== '') {
            $dec = json_decode($raw, true);
            if (is_array($dec)) {
                foreach ($dec as $v) {
                    if (is_numeric($v) && (int) $v > 0) {
                        $ids[] = (int) $v;
                    }
                }
            } elseif (preg_match_all('/\d+/', $raw, $m)) {
                foreach ($m[0] as $v) {
                    if ((int) $v > 0) {
                        $ids[] = (int) $v;
                    }
                }
            }
        }
        if (empty($ids) && is_numeric($property->creator_id ?? null) && (int) $property->creator_id > 0) {
            $ids[] = (int) $property->creator_id;
        }
        return array_values(array_unique($ids));
    }

    /**
     * Retorna la colección de modelos User de todos los agentes relacionados a un inmueble.
     */
    public static function resolvePropertyAgents(?Property $property)
    {
        $ids = self::resolvePropertyAgentIds($property);
        if (empty($ids)) {
            return collect();
        }
        try {
            $users = User::whereIn('id', $ids)->get(['id', 'name', 'last_name', 'fullname', 'email', 'phone']);
            // Mantener el orden (agente principal primero)
            $byId = $users->keyBy('id');
            $ordered = collect();
            foreach ($ids as $id) {
                if ($byId->has($id)) {
                    $ordered->push($byId->get($id));
                }
            }
            return $ordered;
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Retorna todos los IDs de agentes asociados a esta cita (agente principal + agent_ids + agentes del inmueble).
     */
    public function resolvedAgentIds(): array
    {
        $ids = [];
        if (is_numeric($this->agent_id) && (int) $this->agent_id > 0) {
            $ids[] = (int) $this->agent_id;
        }
        if (is_array($this->agent_ids)) {
            foreach ($this->agent_ids as $v) {
                if (is_numeric($v) && (int) $v > 0) {
                    $ids[] = (int) $v;
                }
            }
        }
        if ($this->property_id) {
            $prop = $this->relationLoaded('property') ? $this->property : Property::find($this->property_id);
            foreach (self::resolvePropertyAgentIds($prop) as $pid) {
                $ids[] = $pid;
            }
        }
        return array_values(array_unique($ids));
    }

    /**
     * Retorna la colección ordenada de todos los agentes vinculados a esta cita / inmueble.
     */
    public function resolvedAgents()
    {
        $ids = $this->resolvedAgentIds();
        if (empty($ids)) {
            return collect();
        }
        try {
            $users = User::whereIn('id', $ids)->get(['id', 'name', 'last_name', 'fullname', 'email', 'phone']);
            $byId = $users->keyBy('id');
            $ordered = collect();
            foreach ($ids as $id) {
                if ($byId->has($id)) {
                    $ordered->push($byId->get($id));
                }
            }
            return $ordered;
        } catch (\Throwable $e) {
            return collect();
        }
    }

    public function resolvedAgentNames(): string
    {
        $agents = $this->resolvedAgents();
        if ($agents->isEmpty()) {
            return optional($this->agent)->fullname ?: optional($this->agent)->name ?: 'Sin asignar';
        }
        return $agents->map(fn($u) => trim((string) ($u->fullname ?: $u->name)))->filter()->implode(', ');
    }

    /**
     * Scope: citas asociadas a un agente concreto (como principal, co-agente en `agent_ids`, asistente o agente del inmueble).
     */
    public function scopeForSpecificAgent($query, int $agentId)
    {
        $propIds = self::propertyIdsForAgent($agentId);
        return $query->where(function ($w) use ($agentId, $propIds) {
            $w->where('agent_id', $agentId);
            if (Schema::hasColumn('cmi_appointments', 'agent_ids')) {
                $w->orWhere('agent_ids', 'LIKE', '[' . $agentId . ']')
                  ->orWhere('agent_ids', 'LIKE', '[' . $agentId . ',%')
                  ->orWhere('agent_ids', 'LIKE', '%,' . $agentId . ',%')
                  ->orWhere('agent_ids', 'LIKE', '%,' . $agentId . ']')
                  ->orWhere('agent_ids', 'LIKE', '%"' . $agentId . '"%');
            }
            $w->orWhere('attendees_ids', 'LIKE', '[' . $agentId . ']')
              ->orWhere('attendees_ids', 'LIKE', '[' . $agentId . ',%')
              ->orWhere('attendees_ids', 'LIKE', '%,' . $agentId . ',%')
              ->orWhere('attendees_ids', 'LIKE', '%,' . $agentId . ']')
              ->orWhere('attendees_ids', 'LIKE', '%"' . $agentId . '"%');
            if (!empty($propIds)) {
                $w->orWhereIn('property_id', $propIds);
            }
        });
    }

    /**
     * Scope de privacidad: retorna citas visibles para un usuario específico (agente/co-agente del inmueble, creador o cliente).
     */
    public function scopeVisibleForUser($query, User $user)
    {
        $uid = (int) $user->id;
        $email = trim((string) ($user->email ?? ''));
        $propIds = self::propertyIdsForAgent($uid);

        return $query->where(function ($w) use ($uid, $email, $propIds) {
            $w->where('agent_id', $uid)
              ->orWhere('created_by', $uid)
              ->orWhere('client_user_id', $uid);
            if (Schema::hasColumn('cmi_appointments', 'agent_ids')) {
                $w->orWhere('agent_ids', 'LIKE', '[' . $uid . ']')
                  ->orWhere('agent_ids', 'LIKE', '[' . $uid . ',%')
                  ->orWhere('agent_ids', 'LIKE', '%,' . $uid . ',%')
                  ->orWhere('agent_ids', 'LIKE', '%,' . $uid . ']')
                  ->orWhere('agent_ids', 'LIKE', '%"' . $uid . '"%');
            }
            $w->orWhere('attendees_ids', 'LIKE', '[' . $uid . ']')
              ->orWhere('attendees_ids', 'LIKE', '[' . $uid . ',%')
              ->orWhere('attendees_ids', 'LIKE', '%,' . $uid . ',%')
              ->orWhere('attendees_ids', 'LIKE', '%,' . $uid . ']')
              ->orWhere('attendees_ids', 'LIKE', '%"' . $uid . '"%');
            if ($email !== '') {
                $w->orWhere('client_email', $email);
            }
            if (!empty($propIds)) {
                $w->orWhereIn('property_id', $propIds);
            }
        });
    }

    /**
     * Retorna los IDs de inmuebles donde el usuario figura como agente asociado (`agent_id` o `agents_ids`).
     */
    public static function propertyIdsForAgent(int $agentId): array
    {
        try {
            if (!Schema::hasTable('properties')) {
                return [];
            }
            $q = \Illuminate\Support\Facades\DB::table('properties');
            if (Schema::hasColumn('properties', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }
            $q->where(function ($w) use ($agentId) {
                $w->where('agent_id', $agentId);
                if (Schema::hasColumn('properties', 'agents_ids')) {
                    $w->orWhere('agents_ids', 'LIKE', '[' . $agentId . ']')
                      ->orWhere('agents_ids', 'LIKE', '[' . $agentId . ',%')
                      ->orWhere('agents_ids', 'LIKE', '%,' . $agentId . ',%')
                      ->orWhere('agents_ids', 'LIKE', '%,' . $agentId . ']')
                      ->orWhere('agents_ids', 'LIKE', '%"' . $agentId . '"%');
                }
            });
            return $q->pluck('id')->map(fn($v) => (int) $v)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Sincroniza de forma idempotente las citas de inmuebles existentes para que todas incluyan
     * a los agentes actualmente relacionados a cada inmueble en `agent_id`, `agent_ids` y `attendees_ids`.
     */
    public static function syncExistingPropertyAppointments(int $limit = 300): int
    {
        self::ensureSchemaReady();
        $updated = 0;
        try {
            $hasAgentIdsCol = Schema::hasColumn('cmi_appointments', 'agent_ids');
            $apps = self::with('property')
                ->whereNotNull('property_id')
                ->orderByDesc('id')
                ->limit($limit)
                ->get();

            foreach ($apps as $ap) {
                if (!$ap->property) continue;
                $propAgents = self::resolvePropertyAgentIds($ap->property);
                if (empty($propAgents)) continue;

                $currentIds = is_array($ap->agent_ids) ? array_map('intval', $ap->agent_ids) : [];
                $mergedAgents = array_values(array_unique(array_merge($propAgents, $currentIds)));
                $primaryAgent = $propAgents[0];

                $currentAtt = is_array($ap->attendees_ids) ? array_map('intval', $ap->attendees_ids) : [];
                $mergedAtt = array_values(array_unique(array_merge($currentAtt, $mergedAgents)));

                $dirty = false;
                if (empty($ap->agent_id) || !in_array((int) $ap->agent_id, $mergedAgents, true)) {
                    $ap->agent_id = $primaryAgent;
                    $dirty = true;
                }
                if ($hasAgentIdsCol && $currentIds !== $mergedAgents) {
                    $ap->agent_ids = $mergedAgents;
                    $dirty = true;
                }
                if ($currentAtt !== $mergedAtt) {
                    $ap->attendees_ids = $mergedAtt;
                    $dirty = true;
                }
                if ($dirty) {
                    $ap->save();
                    $updated++;
                }
            }
        } catch (\Throwable $e) {
            // no-op
        }
        return $updated;
    }

    // ==================== HELPERS DE PRESENTACIÓN ====================

    public function typeMeta(): array
    {
        $opts = self::typeOptions();
        return $opts[$this->appointment_type] ?? $opts['visita_inmueble'];
    }

    public function statusMeta(): array
    {
        $opts = self::statusOptions();
        return $opts[$this->status] ?? $opts['pendiente'];
    }

    public function priorityMeta(): array
    {
        $opts = self::priorityOptions();
        return $opts[$this->priority] ?? $opts['normal'];
    }

    public function dateString(): string
    {
        if ($this->appointment_date instanceof Carbon) {
            return $this->appointment_date->format('Y-m-d');
        }
        return substr((string) $this->appointment_date, 0, 10);
    }

    public function resolvedEndTime(): string
    {
        if (!empty($this->end_time)) {
            return substr((string) $this->end_time, 0, 5);
        }
        $startNorm = \App\Services\VisitScheduleService::normalizeTime($this->start_time) ?: '10:00';
        try {
            $dt = Carbon::createFromFormat('H:i', $startNorm)->addMinutes(max(15, (int) ($this->duration_minutes ?: 60)));
            return $dt->format('H:i');
        } catch (\Throwable $e) {
            return '11:00';
        }
    }

    public function resolvedLocationAddress(): string
    {
        if (!empty($this->location_address)) {
            return (string) $this->location_address;
        }
        if ($this->location_type === 'oficina') {
            return self::defaultOfficeAddress();
        }
        if ($this->location_type === 'virtual') {
            return 'Reunión Virtual (Videollamada / Google Meet)';
        }
        if ($this->property) {
            $nb = method_exists($this->property, 'resolvedNeighborhood')
                ? $this->property->resolvedNeighborhood()
                : $this->property->neighborhood;
            $parts = array_filter([
                $this->property->address,
                optional($nb)->neighborhood_name,
                optional($this->property->city)->city_name,
            ]);
            if (!empty($parts)) {
                return implode(', ', $parts);
            }
        }
        return self::defaultOfficeAddress();
    }

    public function resolvedClientDisplay(): string
    {
        if ($this->clientUser) {
            return trim((string) ($this->clientUser->fullname ?: $this->clientUser->name));
        }
        return trim((string) ($this->client_name ?: 'Visitante / Cliente'));
    }

    public function resolvedClientPhone(): string
    {
        if (!empty($this->client_phone)) {
            return (string) $this->client_phone;
        }
        return (string) (optional($this->clientUser)->phone ?: '');
    }

    public function resolvedClientEmail(): string
    {
        if (!empty($this->client_email)) {
            return (string) $this->client_email;
        }
        return (string) (optional($this->clientUser)->email ?: '');
    }

    public function isAppraisal(): bool
    {
        if ($this->appointment_type === 'avaluo_inspeccion') {
            return true;
        }
        return AppraisalContact::isAppraisalService($this->service)
            || AppraisalContact::isAppraisalService($this->title);
    }

    public function contactChannels(): array
    {
        return AppraisalContact::resolveChannels($this->isAppraisal() ? 'avaluo' : $this->service);
    }

    public function googleCalendarUrl(): ?string
    {
        $date = $this->dateString();
        $startNorm = \App\Services\VisitScheduleService::normalizeTime($this->start_time);
        if (!$date || !$startNorm) {
            return null;
        }
        try {
            $start = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $startNorm);
            $end = $start->copy()->addMinutes(max(15, (int) ($this->duration_minutes ?: 60)));
        } catch (\Throwable $e) {
            return null;
        }

        $ch = $this->contactChannels();
        $lines = [
            'Código Cita: ' . ($this->code ?: ('#' . $this->id)),
            'Tipo: ' . $this->typeMeta()['label'],
            'Estado: ' . $this->statusMeta()['label'],
        ];
        if ($this->property) {
            $lines[] = 'Inmueble: Cód. ' . $this->property->code . ' — ' . $this->property->title;
        }
        if ($this->service) {
            $lines[] = 'Servicio: ' . $this->service->name;
        }
        $lines[] = 'Cliente / Contacto: ' . $this->resolvedClientDisplay() . ($this->resolvedClientPhone() ? (' (' . $this->resolvedClientPhone() . ')') : '');

        $allAgents = $this->resolvedAgents();
        $guestEmails = [];
        if ($allAgents->isNotEmpty()) {
            $agentDetails = [];
            foreach ($allAgents as $ag) {
                $aName = trim((string) ($ag->fullname ?: $ag->name));
                $aPhone = trim((string) ($ag->phone ?? ''));
                $agentDetails[] = $aName . ($aPhone !== '' ? (' (' . $aPhone . ')') : '');
                $aEmail = trim((string) ($ag->email ?? ''));
                if ($aEmail !== '' && filter_var($aEmail, FILTER_VALIDATE_EMAIL)) {
                    $guestEmails[] = strtolower($aEmail);
                }
            }
            $lines[] = 'Agente(s) a cargo: ' . implode(' · ', $agentDetails);
        } elseif ($this->agent) {
            $lines[] = 'Asesor responsable: ' . ($this->agent->fullname ?: $this->agent->name);
            if (!empty($this->agent->email) && filter_var($this->agent->email, FILTER_VALIDATE_EMAIL)) {
                $guestEmails[] = strtolower($this->agent->email);
            }
        }

        $clientEmail = trim($this->resolvedClientEmail());
        if ($clientEmail !== '' && filter_var($clientEmail, FILTER_VALIDATE_EMAIL)) {
            $guestEmails[] = strtolower($clientEmail);
        }
        $guestEmails = array_values(array_unique($guestEmails));

        $lines[] = 'WhatsApp: ' . $ch['whatsapp_display'];
        $lines[] = 'Correo: ' . $ch['email'];
        $lines[] = 'Web: ' . $ch['website_url'];
        if (!empty($this->notes)) {
            $lines[] = 'Notas: ' . trim(strip_tags((string) $this->notes));
        }

        $params = [
            'action' => 'TEMPLATE',
            'text' => $this->title,
            'dates' => $start->format('Ymd\THis') . '/' . $end->format('Ymd\THis'),
            'ctz' => 'America/Bogota',
            'details' => implode("\n", $lines),
            'location' => $this->resolvedLocationAddress(),
        ];
        if (!empty($guestEmails)) {
            $params['add'] = implode(',', $guestEmails);
        }

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    public function whatsappClientUrl(): ?string
    {
        $raw = preg_replace('/\D+/', '', $this->resolvedClientPhone());
        if (empty($raw)) {
            return null;
        }
        $e164 = (strlen($raw) === 10) ? ('57' . $raw) : $raw;
        $ch = $this->contactChannels();
        $msg = "Hola {$this->resolvedClientDisplay()}, te confirmamos tu cita ({$this->typeMeta()['label']}) para el {$this->dateString()} a las {$this->start_time} en {$this->resolvedLocationAddress()}."
            . ($this->isAppraisal() ? " Atención Avalúos R.A.A.: {$ch['website_display']}." : ' — Consulta Mis Inmuebles S.A.S.');
        return 'https://wa.me/' . $e164 . '?text=' . rawurlencode($msg);
    }

    public function dispatchInternalNotification(string $action = 'created', ?int $actorId = null): ?SystemNotification
    {
        try {
            if (!SystemNotification::tablesReady()) {
                return null;
            }

            $actionLabels = [
                'created' => 'Nueva Cita / Visita Agendada',
                'updated' => 'Cita / Visita Reprogramada o Actualizada',
                'confirmed' => 'Cita / Visita Confirmada',
                'cancelled' => 'Cita / Visita Cancelada',
                'completed' => 'Cita / Visita Realizada',
                'reminder' => 'Recordatorio de Cita / Visita',
            ];
            $notifTitle = ($actionLabels[$action] ?? 'Actualización de Agenda') . ': ' . \Illuminate\Support\Str::limit($this->title, 110);

            $lines = [
                'Tipo: ' . $this->typeMeta()['label'] . ' (' . (self::locationOptions()[$this->location_type] ?? $this->location_type) . ')',
                'Fecha y hora: ' . $this->dateString() . ' de ' . $this->start_time . ' a ' . $this->resolvedEndTime(),
                'Lugar: ' . $this->resolvedLocationAddress(),
                'Contacto / Cliente: ' . $this->resolvedClientDisplay() . ($this->resolvedClientPhone() ? (' · Tel: ' . $this->resolvedClientPhone()) : ''),
            ];
            if ($this->property) {
                $lines[] = 'Inmueble: Cód. ' . $this->property->code . ' — ' . $this->property->title;
            }
            $allAgentNames = $this->resolvedAgentNames();
            if ($allAgentNames !== '' && $allAgentNames !== 'Sin asignar') {
                $lines[] = 'Agente(s) a cargo: ' . $allAgentNames;
            }
            if ($this->service) {
                $lines[] = 'Servicio: ' . $this->service->name;
            }
            if ($this->isAppraisal()) {
                $lines[] = 'Canal Avalúos R.A.A.: WhatsApp ' . AppraisalContact::WHATSAPP_DISPLAY . ' · ' . AppraisalContact::EMAIL . ' · ' . AppraisalContact::WEBSITE_DISPLAY;
            }
            if (!empty($this->notes)) {
                $lines[] = 'Observaciones: ' . \Illuminate\Support\Str::limit(trim(strip_tags((string) $this->notes)), 240);
            }

            $typeMap = [
                'created' => 'announcement',
                'confirmed' => 'success',
                'cancelled' => 'warning',
                'completed' => 'success',
                'updated' => 'info',
                'reminder' => 'warning',
            ];
            $prioMap = ['normal' => 'normal', 'alta' => 'high', 'urgente' => 'urgent'];

            $targetUserIds = $this->resolvedAgentIds();
            if ($this->client_user_id) {
                $targetUserIds[] = (int) $this->client_user_id;
            }
            if (is_array($this->attendees_ids)) {
                foreach ($this->attendees_ids as $uid) {
                    if ((int) $uid > 0) {
                        $targetUserIds[] = (int) $uid;
                    }
                }
            }

            $execRoleSlugs = array_unique(array_filter([
                config('app.administrador_role', 'administrador'),
                config('app.gerente_role', 'gerente'),
                'administrador',
                'gerente',
            ]));
            if (!empty($execRoleSlugs)) {
                $adminIds = User::where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })->whereHas('roles', function ($q) use ($execRoleSlugs) {
                    $q->whereIn('slug', $execRoleSlugs);
                })->pluck('id')->toArray();
                $targetUserIds = array_merge($targetUserIds, $adminIds);
            }

            $targetUserIds = array_values(array_unique(array_filter(array_map('intval', $targetUserIds))));
            if (empty($targetUserIds)) {
                return null;
            }

            $notif = SystemNotification::create([
                'title' => $notifTitle,
                'message' => implode("\n", $lines),
                'type' => $typeMap[$action] ?? 'info',
                'priority' => $prioMap[$this->priority] ?? 'normal',
                'icon' => 'event',
                'action_label' => 'Ver en Agenda',
                'action_url' => route('backoffice.agenda.show', $this->id),
                'target_type' => 'users',
                'target_role_ids' => null,
                'show_on_dashboard' => true,
                'show_on_login_modal' => true,
                'require_read_confirmation' => true,
                'starts_at' => Carbon::now(),
                'expires_at' => Carbon::parse($this->dateString())->addDays(3)->endOfDay(),
                'active' => 'Si',
                'created_by' => $actorId ?: (auth()->id() ?: 1),
            ]);

            $notif->syncRecipients([], $targetUserIds);
            $this->notification_id = $notif->id;
            $this->save();

            return $notif;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function syncLegacyIndexVisits(int $limit = 200): int
    {
        self::ensureSchemaReady();
        $created = 0;
        try {
            $existingIndexIds = self::withTrashed()
                ->whereNotNull('index_id')
                ->pluck('index_id')
                ->toArray();

            $legacy = Index::with(['property', 'service', 'agent'])
                ->whereNotNull('date')
                ->where('date', '!=', '')
                ->whereNotNull('time')
                ->where('time', '!=', '')
                ->when(!empty($existingIndexIds), function ($q) use ($existingIndexIds) {
                    $q->whereNotIn('id', $existingIndexIds);
                })
                ->orderBy('date', 'DESC')
                ->limit($limit)
                ->get();

            foreach ($legacy as $row) {
                $dateStr = substr(trim((string) $row->date), 0, 10);
                $timeNorm = \App\Services\VisitScheduleService::normalizeTime((string) $row->time);
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr) || $timeNorm === null) {
                    continue;
                }
                $isAppraisal = AppraisalContact::isAppraisalService($row->service)
                    || AppraisalContact::isAppraisalService($row->subject);

                $appType = $row->property_id
                    ? 'visita_inmueble'
                    : ($isAppraisal ? 'avaluo_inspeccion' : 'cita_oficina');
                $locType = $row->property_id ? 'inmueble' : 'oficina';

                $title = $row->property
                    ? ('Visita Cód. ' . $row->property->code . ' — ' . ucwords(strtolower((string) ($row->name ?: 'Cliente'))))
                    : (($row->service ? ($row->service->name . ' — ') : 'Cita Oficina — ') . ucwords(strtolower((string) ($row->name ?: 'Cliente'))));

                $endTime = Carbon::createFromFormat('H:i', $timeNorm)->addMinutes(60)->format('H:i');
                $propAgentIds = $row->property ? self::resolvePropertyAgentIds($row->property) : [];
                $primaryAg = !empty($propAgentIds) ? $propAgentIds[0] : ($row->agent_id ?: 1);
                $allAgIds = array_values(array_unique(array_filter(array_merge([$primaryAg], $propAgentIds, [$row->agent_id ? (int) $row->agent_id : 0]))));

                $payload = [
                    'code' => self::generateCode(),
                    'title' => \Illuminate\Support\Str::limit($title, 210),
                    'appointment_type' => $appType,
                    'location_type' => $locType,
                    'location_address' => $row->property ? ($row->property->address ?: null) : self::defaultOfficeAddress(),
                    'appointment_date' => $dateStr,
                    'start_time' => $timeNorm,
                    'end_time' => $endTime,
                    'duration_minutes' => 60,
                    'status' => ($row->active === 'No') ? 'cancelada' : 'pendiente',
                    'priority' => $isAppraisal ? 'alta' : 'normal',
                    'property_id' => $row->property_id,
                    'service_id' => $row->service_id,
                    'agent_id' => $primaryAg,
                    'attendees_ids' => $allAgIds,
                    'client_name' => ucwords(strtolower((string) $row->name)),
                    'client_phone' => (string) $row->phone,
                    'client_email' => (string) $row->email,
                    'source' => $row->property_id ? 'inmueble' : ($row->service_id ? 'servicio' : 'contactanos'),
                    'index_id' => $row->id,
                    'notes' => (string) $row->message,
                    'created_by' => 1,
                    'active' => 'Si',
                ];
                if (Schema::hasColumn('cmi_appointments', 'agent_ids')) {
                    $payload['agent_ids'] = $allAgIds;
                }
                self::create($payload);
                $created++;
            }
        } catch (\Throwable $e) {
            // no-op
        }
        return $created;
    }

    public function toFullCalendarEvent(): array
    {
        $typeMeta = $this->typeMeta();
        $statusMeta = $this->statusMeta();
        $color = $this->status === 'cancelada'
            ? '#94a3b8'
            : ($this->status === 'realizada' ? '#475569' : $typeMeta['color']);

        $date = $this->dateString();
        $startNorm = \App\Services\VisitScheduleService::normalizeTime($this->start_time) ?: '10:00';
        $endNorm = $this->resolvedEndTime();

        $resolvedAgents = $this->resolvedAgents();
        $agentsList = $resolvedAgents->map(fn($u) => [
            'id' => (int) $u->id,
            'name' => trim((string) ($u->fullname ?: $u->name)),
            'email' => (string) ($u->email ?? ''),
            'phone' => (string) ($u->phone ?? ''),
        ])->values()->all();
        $agentsNamesStr = !empty($agentsList)
            ? implode(', ', array_column($agentsList, 'name'))
            : (optional($this->agent)->fullname ?: optional($this->agent)->name);

        return [
            'id' => (string) $this->id,
            'title' => $this->title,
            'start' => $date . 'T' . $startNorm . ':00',
            'end' => $date . 'T' . $endNorm . ':00',
            'backgroundColor' => $color,
            'borderColor' => $color,
            'textColor' => '#ffffff',
            'extendedProps' => [
                'id' => $this->id,
                'code' => $this->code,
                'appointment_type' => $this->appointment_type,
                'type_label' => $typeMeta['label'],
                'location_type' => $this->location_type,
                'location_label' => self::locationOptions()[$this->location_type] ?? $this->location_type,
                'location_address' => $this->resolvedLocationAddress(),
                'status' => $this->status,
                'status_label' => $statusMeta['label'],
                'status_color' => $statusMeta['color'],
                'status_bg' => $statusMeta['bg'],
                'priority' => $this->priority,
                'date' => $date,
                'start_time' => $startNorm,
                'end_time' => $endNorm,
                'duration_minutes' => (int) ($this->duration_minutes ?: 60),
                'property_id' => $this->property_id,
                'property_label' => $this->property ? ('Cód. ' . $this->property->code . ' · ' . $this->property->title) : null,
                'property_url' => $this->property ? url('detalle-de-inmueble/' . $this->property->slug) : null,
                'service_id' => $this->service_id,
                'service_name' => optional($this->service)->name,
                'agent_id' => $this->agent_id,
                'agent_ids' => $this->resolvedAgentIds(),
                'agent_name' => $agentsNamesStr,
                'agents_list' => $agentsList,
                'client_user_id' => $this->client_user_id,
                'attendees_ids' => $this->attendees_ids ?: [],
                'client_name' => $this->resolvedClientDisplay(),
                'client_phone' => $this->resolvedClientPhone(),
                'client_email' => $this->resolvedClientEmail(),
                'source' => $this->source,
                'notes' => (string) $this->notes,
                'is_appraisal' => $this->isAppraisal(),
                'gcal_url' => $this->googleCalendarUrl(),
                'wa_client_url' => $this->whatsappClientUrl(),
                'show_url' => route('backoffice.agenda.show', $this->id),
                'update_url' => route('backoffice.agenda.update', $this->id),
                'status_url' => route('backoffice.agenda.status', $this->id),
                'delete_url' => route('backoffice.agenda.destroy', $this->id),
            ],
        ];
    }
}
