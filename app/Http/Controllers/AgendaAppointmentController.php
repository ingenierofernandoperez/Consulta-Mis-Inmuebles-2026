<?php

namespace App\Http\Controllers;

use App\Models\AgendaAppointment;
use App\Models\Property;
use App\Models\Service;
use App\Models\User;
use App\Services\VisitScheduleService;
use App\Support\AppraisalContact;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaAppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function seesGlobalAgenda(): bool
    {
        $u = auth()->user();
        if (!$u) return false;
        $slug = \App\Services\AccessMatrixService::primaryRoleSlug($u);
        return in_array($slug, ['administrador', 'gerente', 'ceo', 'director', 'secretario'], true);
    }

    public function index(Request $request)
    {
        AgendaAppointment::ensureSchemaReady();
        AgendaAppointment::syncLegacyIndexVisits(150);
        AgendaAppointment::syncExistingPropertyAppointments(250);

        $isGlobalAgenda = $this->seesGlobalAgenda();
        $appQuery = AgendaAppointment::with(['property', 'service', 'agent', 'clientUser', 'notification']);
        if (!$isGlobalAgenda && auth()->check()) {
            $appQuery->visibleForUser(auth()->user());
        }

        $appointments = $appQuery
            ->orderBy('appointment_date', 'DESC')
            ->orderBy('start_time', 'DESC')
            ->get();

        $today = Carbon::today()->format('Y-m-d');
        $in7Days = Carbon::today()->addDays(7)->format('Y-m-d');

        $kpis = [
            'today' => $appointments->filter(fn($a) => $a->dateString() === $today && $a->status !== 'cancelada')->count(),
            'upcoming' => $appointments->filter(fn($a) => $a->dateString() >= $today && $a->dateString() <= $in7Days && !in_array($a->status, ['cancelada', 'realizada'], true))->count(),
            'pending' => $appointments->where('status', 'pendiente')->count(),
            'confirmed' => $appointments->whereIn('status', ['confirmada', 'realizada'])->count(),
            'trashed' => $isGlobalAgenda ? AgendaAppointment::onlyTrashed()->count() : 0,
        ];

        $propCols = ['id', 'code', 'title', 'slug', 'address', 'city_code', 'status_id', 'category_id', 'agent_id'];
        if (\Illuminate\Support\Facades\Schema::hasColumn('properties', 'agents_ids')) {
            $propCols[] = 'agents_ids';
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('properties', 'creator_id')) {
            $propCols[] = 'creator_id';
        }
        $properties = Property::with(['status', 'category', 'city'])
            ->where('active', 'Si')
            ->orderBy('id', 'DESC')
            ->get($propCols);

        $services = Service::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(['id', 'name', 'slug', 'type_service_id']);

        $users = User::with(['roles', 'positions:id,name'])
            ->where(function ($q) {
                $q->where('active', 'Si')->orWhereNull('active');
            })
            ->orderBy('name', 'ASC')
            ->get(['id', 'name', 'last_name', 'fullname', 'document', 'phone', 'email', 'photo']);

        $usersById = $users->keyBy('id');
        $propertyAgentsMap = [];
        foreach ($properties as $pr) {
            $agIds = AgendaAppointment::resolvePropertyAgentIds($pr);
            $names = [];
            foreach ($agIds as $aid) {
                if ($usersById->has($aid)) {
                    $uRow = $usersById->get($aid);
                    $names[] = trim((string) ($uRow->fullname ?: $uRow->name));
                }
            }
            $propertyAgentsMap[(int) $pr->id] = [
                'primary_agent_id' => !empty($agIds) ? (int) $agIds[0] : null,
                'agent_ids' => $agIds,
                'agents_label' => !empty($names) ? implode(', ', $names) : 'Sin agente asignado',
            ];
        }

        $officeAddress = AgendaAppointment::defaultOfficeAddress();

        return view('theme.backoffice.pages.appointment.index', [
            'appointments' => $appointments,
            'kpis' => $kpis,
            'properties' => $properties,
            'propertyAgentsMap' => $propertyAgentsMap,
            'isGlobalAgenda' => $isGlobalAgenda,
            'services' => $services,
            'users' => $users,
            'typeOptions' => AgendaAppointment::typeOptions(),
            'locationOptions' => AgendaAppointment::locationOptions(),
            'statusOptions' => AgendaAppointment::statusOptions(),
            'priorityOptions' => AgendaAppointment::priorityOptions(),
            'officeAddress' => $officeAddress,
        ]);
    }

    public function events(Request $request)
    {
        AgendaAppointment::ensureSchemaReady();

        $query = AgendaAppointment::with(['property', 'service', 'agent', 'clientUser']);
        if (!$this->seesGlobalAgenda() && auth()->check()) {
            $query->visibleForUser(auth()->user());
        }

        if ($request->filled('start')) {
            $query->whereDate('appointment_date', '>=', substr((string) $request->query('start'), 0, 10));
        }
        if ($request->filled('end')) {
            $query->whereDate('appointment_date', '<=', substr((string) $request->query('end'), 0, 10));
        }
        if ($request->filled('status') && $request->query('status') !== 'all') {
            $query->where('status', (string) $request->query('status'));
        }
        if ($request->filled('appointment_type') && $request->query('appointment_type') !== 'all') {
            $query->where('appointment_type', (string) $request->query('appointment_type'));
        }
        if ($request->filled('agent_id') && (int) $request->query('agent_id') > 0) {
            $query->forSpecificAgent((int) $request->query('agent_id'));
        }
        if ($request->filled('property_id') && (int) $request->query('property_id') > 0) {
            $query->where('property_id', (int) $request->query('property_id'));
        }

        $events = $query->orderBy('appointment_date', 'ASC')
            ->orderBy('start_time', 'ASC')
            ->get()
            ->map(fn(AgendaAppointment $a) => $a->toFullCalendarEvent())
            ->values();

        return response()->json($events);
    }

    public function checkAvailability(Request $request)
    {
        AgendaAppointment::ensureSchemaReady();

        $date = (string) $request->query('date', '');
        $time = (string) $request->query('time', '');
        $duration = (int) $request->query('duration_minutes', 60);
        $propertyId = (int) $request->query('property_id', 0);
        $ignoreId = (int) $request->query('ignore_id', 0);

        $property = $propertyId > 0 ? Property::find($propertyId) : null;
        $ignoreIndexId = null;
        if ($ignoreId > 0) {
            $existing = AgendaAppointment::find($ignoreId);
            if ($existing && $existing->index_id) {
                $ignoreIndexId = (int) $existing->index_id;
            }
        }

        $result = VisitScheduleService::checkGeneralAvailability(
            $property,
            $date,
            $time,
            $duration ?: 60,
            $ignoreId > 0 ? $ignoreId : null,
            $ignoreIndexId
        );

        return response()->json($result);
    }

    public function store(Request $request)
    {
        AgendaAppointment::ensureSchemaReady();

        $validated = $request->validate([
            'title' => 'required|string|max:220',
            'appointment_type' => 'required|in:visita_inmueble,cita_oficina,cita_otro_lugar,cita_virtual,avaluo_inspeccion',
            'location_type' => 'required|in:inmueble,oficina,otro_lugar,virtual',
            'location_address' => 'nullable|string|max:300',
            'appointment_date' => 'required|date',
            'start_time' => 'required|string|max:10',
            'duration_minutes' => 'nullable|integer|min:15|max:240',
            'status' => 'nullable|in:pendiente,confirmada,reprogramada,realizada,cancelada',
            'priority' => 'nullable|in:normal,alta,urgente',
            'property_id' => 'nullable|integer',
            'service_id' => 'nullable|integer',
            'agent_id' => 'nullable|integer',
            'client_user_id' => 'nullable|integer',
            'attendees_ids' => 'nullable|array',
            'client_name' => 'nullable|string|max:180',
            'client_phone' => 'nullable|string|max:60',
            'client_email' => 'nullable|email|max:180',
            'notes' => 'nullable|string',
        ]);

        $startNorm = VisitScheduleService::normalizeTime($validated['start_time']);
        if (!$startNorm) {
            return $this->errorResponse($request, 'La hora de inicio no tiene un formato válido.');
        }

        $duration = max(15, min(240, (int) ($validated['duration_minutes'] ?? 60)));
        $property = !empty($validated['property_id']) ? Property::find((int) $validated['property_id']) : null;
        $service = !empty($validated['service_id']) ? Service::find((int) $validated['service_id']) : null;

        $allowOverlap = $request->boolean('force_overlap');
        if (!$allowOverlap && ($validated['status'] ?? 'pendiente') !== 'cancelada') {
            $check = VisitScheduleService::checkGeneralAvailability($property, $validated['appointment_date'], $startNorm, $duration);
            if (empty($check['available'])) {
                return $this->errorResponse($request, $check['message'], 422, ['availability' => $check]);
            }
        }

        $clientUser = !empty($validated['client_user_id']) ? User::find((int) $validated['client_user_id']) : null;
        $clientName = trim((string) ($validated['client_name'] ?? '')) ?: ($clientUser ? ($clientUser->fullname ?: $clientUser->name) : null);
        $clientPhone = trim((string) ($validated['client_phone'] ?? '')) ?: ($clientUser ? $clientUser->phone : null);
        $clientEmail = trim((string) ($validated['client_email'] ?? '')) ?: ($clientUser ? $clientUser->email : null);

        $appType = $validated['appointment_type'];
        if ($service && AppraisalContact::isAppraisalService($service) && $appType === 'cita_oficina') {
            $appType = 'avaluo_inspeccion';
        }

        $locAddress = trim((string) ($validated['location_address'] ?? ''));
        if ($locAddress === '') {
            if ($validated['location_type'] === 'oficina') {
                $locAddress = AgendaAppointment::defaultOfficeAddress();
            } elseif ($validated['location_type'] === 'inmueble' && $property) {
                $locAddress = (string) ($property->address ?: AgendaAppointment::defaultOfficeAddress());
            } elseif ($validated['location_type'] === 'virtual') {
                $locAddress = 'Reunión Virtual (Videollamada / Google Meet)';
            }
        }

        $endTime = Carbon::createFromFormat('H:i', $startNorm)->addMinutes($duration)->format('H:i');
        $propAgentIds = AgendaAppointment::resolvePropertyAgentIds($property);
        $explicitAgentId = !empty($validated['agent_id']) ? (int) $validated['agent_id'] : 0;
        $primaryAgentId = $explicitAgentId > 0
            ? $explicitAgentId
            : (!empty($propAgentIds) ? (int) $propAgentIds[0] : (auth()->id() ?: 1));
        $extraAgentIds = array_values(array_unique(array_filter(array_map('intval', $request->input('agent_ids', [])))));
        $allAgentIds = array_values(array_unique(array_filter(array_merge([$primaryAgentId], $propAgentIds, $extraAgentIds))));
        $attendees = array_values(array_unique(array_filter(array_merge(
            array_map('intval', $request->input('attendees_ids', [])),
            $propAgentIds
        ))));

        $createPayload = [
            'code' => AgendaAppointment::generateCode(),
            'title' => $validated['title'],
            'appointment_type' => $appType,
            'location_type' => $validated['location_type'],
            'location_address' => $locAddress,
            'appointment_date' => $validated['appointment_date'],
            'start_time' => $startNorm,
            'end_time' => $endTime,
            'duration_minutes' => $duration,
            'status' => $validated['status'] ?? 'confirmada',
            'priority' => $validated['priority'] ?? 'normal',
            'property_id' => $property ? $property->id : null,
            'service_id' => $service ? $service->id : null,
            'agent_id' => $primaryAgentId,
            'client_user_id' => $clientUser ? $clientUser->id : null,
            'attendees_ids' => $attendees,
            'client_name' => $clientName,
            'client_phone' => $clientPhone,
            'client_email' => $clientEmail,
            'source' => 'backoffice',
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id() ?: 1,
            'active' => 'Si',
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('cmi_appointments', 'agent_ids')) {
            $createPayload['agent_ids'] = $allAgentIds;
        }
        $appointment = AgendaAppointment::create($createPayload);

        $appointment->load(['property', 'service', 'agent', 'clientUser']);

        if ($request->boolean('send_notification', true)) {
            $appointment->dispatchInternalNotification('created', auth()->id());
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Cita agendada correctamente en el calendario.',
                'appointment' => $appointment->toFullCalendarEvent(),
                'gcal_url' => $appointment->googleCalendarUrl(),
            ]);
        }

        alert()->success('¡Cita agendada!', 'La cita ' . $appointment->code . ' se registró en la agenda y se enviaron las notificaciones correspondientes.');
        return redirect()->route('backoffice.agenda.index');
    }

    public function show(Request $request, $id)
    {
        AgendaAppointment::ensureSchemaReady();
        $appointment = AgendaAppointment::withTrashed()
            ->with(['property', 'service', 'agent', 'clientUser', 'creator', 'notification.recipients.user'])
            ->findOrFail($id);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'appointment' => $appointment->toFullCalendarEvent(),
            ]);
        }

        return view('theme.backoffice.pages.appointment.show', [
            'appointment' => $appointment,
            'resolvedAgents' => $appointment->resolvedAgents(),
            'attendees' => $appointment->attendees(),
            'channels' => $appointment->contactChannels(),
            'statusOptions' => AgendaAppointment::statusOptions(),
        ]);
    }

    public function update(Request $request, $id)
    {
        AgendaAppointment::ensureSchemaReady();
        $appointment = AgendaAppointment::findOrFail($id);

        if ($request->boolean('quick_reschedule')) {
            $newDate = substr((string) $request->input('appointment_date', ''), 0, 10);
            $newTime = VisitScheduleService::normalizeTime((string) $request->input('start_time', ''));
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $newDate) || !$newTime) {
                return response()->json(['ok' => false, 'message' => 'Fecha u hora inválida.'], 422);
            }
            $dur = max(15, (int) ($appointment->duration_minutes ?: 60));
            $check = VisitScheduleService::checkGeneralAvailability(
                $appointment->property,
                $newDate,
                $newTime,
                $dur,
                $appointment->id,
                $appointment->index_id ? (int) $appointment->index_id : null
            );
            if (empty($check['available'])) {
                return response()->json(['ok' => false, 'message' => $check['message'], 'availability' => $check], 422);
            }
            $appointment->appointment_date = $newDate;
            $appointment->start_time = $newTime;
            $appointment->end_time = Carbon::createFromFormat('H:i', $newTime)->addMinutes($dur)->format('H:i');
            if ($appointment->status === 'pendiente') {
                $appointment->status = 'reprogramada';
            }
            $appointment->save();
            $appointment->load(['property', 'service', 'agent', 'clientUser']);
            $appointment->dispatchInternalNotification('updated', auth()->id());

            return response()->json([
                'ok' => true,
                'message' => 'Cita reprogramada correctamente.',
                'appointment' => $appointment->toFullCalendarEvent(),
            ]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:220',
            'appointment_type' => 'required|in:visita_inmueble,cita_oficina,cita_otro_lugar,cita_virtual,avaluo_inspeccion',
            'location_type' => 'required|in:inmueble,oficina,otro_lugar,virtual',
            'location_address' => 'nullable|string|max:300',
            'appointment_date' => 'required|date',
            'start_time' => 'required|string|max:10',
            'duration_minutes' => 'nullable|integer|min:15|max:240',
            'status' => 'required|in:pendiente,confirmada,reprogramada,realizada,cancelada',
            'priority' => 'nullable|in:normal,alta,urgente',
            'property_id' => 'nullable|integer',
            'service_id' => 'nullable|integer',
            'agent_id' => 'nullable|integer',
            'client_user_id' => 'nullable|integer',
            'attendees_ids' => 'nullable|array',
            'client_name' => 'nullable|string|max:180',
            'client_phone' => 'nullable|string|max:60',
            'client_email' => 'nullable|email|max:180',
            'notes' => 'nullable|string',
        ]);

        $startNorm = VisitScheduleService::normalizeTime($validated['start_time']);
        if (!$startNorm) {
            return $this->errorResponse($request, 'La hora de inicio no tiene un formato válido.');
        }

        $duration = max(15, min(240, (int) ($validated['duration_minutes'] ?? 60)));
        $property = !empty($validated['property_id']) ? Property::find((int) $validated['property_id']) : null;
        $service = !empty($validated['service_id']) ? Service::find((int) $validated['service_id']) : null;

        if (!$request->boolean('force_overlap') && $validated['status'] !== 'cancelada') {
            $check = VisitScheduleService::checkGeneralAvailability(
                $property,
                $validated['appointment_date'],
                $startNorm,
                $duration,
                $appointment->id,
                $appointment->index_id ? (int) $appointment->index_id : null
            );
            if (empty($check['available'])) {
                return $this->errorResponse($request, $check['message'], 422, ['availability' => $check]);
            }
        }

        $clientUser = !empty($validated['client_user_id']) ? User::find((int) $validated['client_user_id']) : null;
        $clientName = trim((string) ($validated['client_name'] ?? '')) ?: ($clientUser ? ($clientUser->fullname ?: $clientUser->name) : null);
        $clientPhone = trim((string) ($validated['client_phone'] ?? '')) ?: ($clientUser ? $clientUser->phone : null);
        $clientEmail = trim((string) ($validated['client_email'] ?? '')) ?: ($clientUser ? $clientUser->email : null);

        $locAddress = trim((string) ($validated['location_address'] ?? ''));
        if ($locAddress === '') {
            if ($validated['location_type'] === 'oficina') {
                $locAddress = AgendaAppointment::defaultOfficeAddress();
            } elseif ($validated['location_type'] === 'inmueble' && $property) {
                $locAddress = (string) ($property->address ?: AgendaAppointment::defaultOfficeAddress());
            } elseif ($validated['location_type'] === 'virtual') {
                $locAddress = 'Reunión Virtual (Videollamada / Google Meet)';
            }
        }

        $endTime = Carbon::createFromFormat('H:i', $startNorm)->addMinutes($duration)->format('H:i');
        $propAgentIds = AgendaAppointment::resolvePropertyAgentIds($property);
        $primaryAgentId = !empty($validated['agent_id'])
            ? (int) $validated['agent_id']
            : (!empty($propAgentIds) ? (int) $propAgentIds[0] : $appointment->agent_id);
        $extraAgentIds = array_values(array_unique(array_filter(array_map('intval', $request->input('agent_ids', [])))));
        $allAgentIds = array_values(array_unique(array_filter(array_merge([$primaryAgentId], $propAgentIds, $extraAgentIds))));
        $attendees = array_values(array_unique(array_filter(array_merge(
            array_map('intval', $request->input('attendees_ids', [])),
            $propAgentIds
        ))));

        $updatePayload = [
            'title' => $validated['title'],
            'appointment_type' => $validated['appointment_type'],
            'location_type' => $validated['location_type'],
            'location_address' => $locAddress,
            'appointment_date' => $validated['appointment_date'],
            'start_time' => $startNorm,
            'end_time' => $endTime,
            'duration_minutes' => $duration,
            'status' => $validated['status'],
            'priority' => $validated['priority'] ?? 'normal',
            'property_id' => $property ? $property->id : null,
            'service_id' => $service ? $service->id : null,
            'agent_id' => $primaryAgentId,
            'client_user_id' => $clientUser ? $clientUser->id : null,
            'attendees_ids' => $attendees,
            'client_name' => $clientName,
            'client_phone' => $clientPhone,
            'client_email' => $clientEmail,
            'notes' => $validated['notes'] ?? null,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('cmi_appointments', 'agent_ids')) {
            $updatePayload['agent_ids'] = $allAgentIds;
        }
        $appointment->update($updatePayload);

        $appointment->load(['property', 'service', 'agent', 'clientUser']);

        if ($request->boolean('send_notification', false)) {
            $appointment->dispatchInternalNotification('updated', auth()->id());
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Cita actualizada correctamente.',
                'appointment' => $appointment->toFullCalendarEvent(),
            ]);
        }

        alert()->success('¡Cita actualizada!', 'Los cambios de la cita se guardaron correctamente.');
        return redirect()->route('backoffice.agenda.index');
    }

    public function updateStatus(Request $request, $id)
    {
        AgendaAppointment::ensureSchemaReady();
        $appointment = AgendaAppointment::with(['property', 'service', 'agent', 'clientUser'])->findOrFail($id);

        $action = (string) $request->input('action', '');
        if ($action === 'remind') {
            $appointment->dispatchInternalNotification('reminder', auth()->id());
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['ok' => true, 'message' => 'Notificación recordatorio enviada al panel y modal de inicio.']);
            }
            alert()->success('Recordatorio enviado', 'Se envió la notificación de recordatorio a los participantes.');
            return redirect()->back();
        }

        $status = (string) $request->input('status', '');
        if (!array_key_exists($status, AgendaAppointment::statusOptions())) {
            return $this->errorResponse($request, 'Estado no válido.');
        }

        $appointment->status = $status;
        $appointment->save();

        $notifAction = [
            'confirmada' => 'confirmed',
            'realizada' => 'completed',
            'cancelada' => 'cancelled',
            'reprogramada' => 'updated',
        ][$status] ?? 'updated';

        if ($request->boolean('notify', true)) {
            $appointment->dispatchInternalNotification($notifAction, auth()->id());
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Estado actualizado a ' . AgendaAppointment::statusOptions()[$status]['label'] . '.',
                'appointment' => $appointment->toFullCalendarEvent(),
            ]);
        }

        alert()->success('Estado actualizado', 'La cita ahora figura como: ' . AgendaAppointment::statusOptions()[$status]['label']);
        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        AgendaAppointment::ensureSchemaReady();
        $appointment = AgendaAppointment::findOrFail($id);
        $appointment->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'message' => 'Cita enviada a la papelera.']);
        }

        alert()->success('Eliminada', 'La cita se movió a la papelera y liberó el horario en agenda.');
        return redirect()->route('backoffice.agenda.index');
    }

    public function restore()
    {
        AgendaAppointment::ensureSchemaReady();
        $appointments = AgendaAppointment::onlyTrashed()
            ->with(['property', 'service', 'agent'])
            ->orderBy('deleted_at', 'DESC')
            ->get();

        return view('theme.backoffice.pages.appointment.restore', compact('appointments'));
    }

    public function make_restore(Request $request, $id = null)
    {
        AgendaAppointment::ensureSchemaReady();
        $targetId = $id ?: $request->input('id');
        if ($targetId) {
            $item = AgendaAppointment::onlyTrashed()->findOrFail($targetId);
            $item->restore();
            alert()->success('Restaurada', 'La cita volvió a estar activa en el calendario.');
        } else {
            AgendaAppointment::onlyTrashed()->restore();
            alert()->success('Restauradas', 'Se restauraron todas las citas de la papelera.');
        }
        return redirect()->route('backoffice.agenda.index');
    }

    public function force_delete($id)
    {
        AgendaAppointment::ensureSchemaReady();
        $item = AgendaAppointment::onlyTrashed()->findOrFail($id);
        $item->forceDelete();
        alert()->success('Eliminada definitivamente', 'El registro fue eliminado de forma permanente.');
        return redirect()->route('backoffice.agenda.restore');
    }

    /**
     * Guarda la configuración de Google Calendar desde el Dashboard del Backend
     * (Calendario principal, Avalúos, Embed URL o feed ICS secreto para validar cruces).
     */
    public function saveGoogleCalendarConfig(Request $request)
    {
        $saved = \App\Support\GoogleCalendarConfig::save([
            'primary_calendar_id' => $request->input('primary_calendar_id'),
            'appraisal_calendar_id' => $request->input('appraisal_calendar_id'),
            'include_appraisal_in_embed' => $request->has('include_appraisal_in_embed'),
            'custom_embed_url' => $request->input('custom_embed_url'),
            'ics_url' => $request->input('ics_url'),
            'default_mode' => $request->input('default_mode', 'MONTH'),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Configuración de Google Calendar guardada correctamente.',
                'config' => $saved,
                'embed_url' => \App\Support\GoogleCalendarConfig::buildEmbedUrl($saved['default_mode'], 'all'),
            ]);
        }

        alert()->success('Google Calendar actualizado', 'Se guardó la configuración de Google Calendar en el Dashboard y el verificador de disponibilidad.');
        return redirect()->back();
    }

    private function errorResponse(Request $request, string $message, int $code = 422, array $extra = [])
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(array_merge(['ok' => false, 'message' => $message], $extra), $code);
        }
        alert()->warning('No se pudo agendar', $message)->autoClose(12000);
        return redirect()->back()->withInput();
    }
}
