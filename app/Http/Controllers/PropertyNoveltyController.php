<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Property;
use App\Models\PropertyNovelty;
use App\Models\PropertyNoveltyEvidence;
use App\Models\User;
use App\Services\PropertyNoveltyService;
use App\Services\SystemModuleService;
use App\Support\BarcodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PropertyNoveltyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function authorizeNovelties(): void
    {
        $user = auth()->user();
        $allowed = $user && (
            $user->has_role(config('app.administrador_role')) ||
            $user->has_role(config('app.secretario_role')) ||
            $user->has_role(config('app.agente_role'))
        );
        if (!$allowed) {
            abort(403, 'Acceso restringido al módulo de Novedades de Inmuebles.');
        }
        PropertyNoveltyService::ensureSchemaReady();
    }

    /**
     * Panel Central de Novedades en Inmuebles (Listado, KPIs y Filtros).
     */
    public function index(Request $request)
    {
        $this->authorizeNovelties();

        $filters = [
            'property_id' => $request->input('property_id'),
            'category' => $request->input('category', 'all'),
            'priority' => $request->input('priority', 'all'),
            'status' => $request->input('status', 'all'),
            'delivery_status' => $request->input('delivery_status', 'all'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
        ];

        $report = PropertyNoveltyService::buildGroupedReport(array_merge($filters, ['group_by' => 'month']));
        $properties = Property::orderByDesc('id')->limit(300)->get(['id', 'code', 'title', 'address']);

        return view('theme.backoffice.pages.novedades.index', [
            'novelties' => $report['items'],
            'kpis' => $report['kpis'],
            'filters' => $filters,
            'properties' => $properties,
            'categories' => PropertyNoveltyService::CATEGORIES,
            'priorities' => PropertyNoveltyService::PRIORITIES,
            'statuses' => PropertyNoveltyService::STATUSES,
        ]);
    }

    /**
     * Formulario completo para registrar una novedad por inmueble, fecha y hora + digitalización y carga de evidencias.
     */
    public function create(Request $request)
    {
        $this->authorizeNovelties();

        $properties = Property::with(['owner', 'category', 'city'])
            ->orderByDesc('id')
            ->limit(400)
            ->get(['id', 'code', 'title', 'address', 'owner_id', 'owners_ids', 'category_id', 'city_id']);

        $selectedPropertyId = $request->filled('property_id') ? (int) $request->input('property_id') : null;
        $preloadedOwners = [];
        if ($selectedPropertyId) {
            $selProp = $properties->firstWhere('id', $selectedPropertyId) ?: Property::withTrashed()->find($selectedPropertyId);
            if ($selProp) {
                $preloadedOwners = PropertyNoveltyService::resolvePropertyOwners($selProp);
            }
        }

        $allOwners = User::where('active', 'Si')
            ->orderBy('fullname')
            ->limit(300)
            ->get(['id', 'fullname', 'document', 'email', 'phone', 'cellphone']);

        return view('theme.backoffice.pages.novedades.create', [
            'properties' => $properties,
            'selectedPropertyId' => $selectedPropertyId,
            'preloadedOwners' => $preloadedOwners,
            'allOwners' => $allOwners,
            'categories' => PropertyNoveltyService::CATEGORIES,
            'priorities' => PropertyNoveltyService::PRIORITIES,
            'statuses' => PropertyNoveltyService::STATUSES,
            'evidenceTypes' => PropertyNoveltyService::EVIDENCE_TYPES,
        ]);
    }

    /**
     * Guarda la novedad y todas sus evidencias SIN enviar correos ni mensajes automáticamente.
     */
    public function store(Request $request)
    {
        $this->authorizeNovelties();

        $data = $request->validate([
            'property_id' => 'required|integer|exists:properties,id',
            'owner_user_id' => 'nullable|integer',
            'owner_name' => 'nullable|string|max:180',
            'owner_email' => 'nullable|email|max:180',
            'owner_phone' => 'nullable|string|max:60',
            'event_date' => 'required|date',
            'event_time' => 'required|string|max:10',
            'category' => 'required|string|max:40',
            'priority' => 'required|in:baja,media,alta,urgente',
            'status' => 'required|in:abierta,en_seguimiento,resuelta,cerrada',
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'chat_transcript' => 'nullable|string',
            'action_required' => 'nullable|string',
            'estimated_cost' => 'nullable|numeric|min:0',
        ]);

        // Resolver datos del propietario seleccionado si no se sobreescribieron manualmente
        $ownerName = trim((string) ($data['owner_name'] ?? ''));
        $ownerEmail = trim((string) ($data['owner_email'] ?? ''));
        $ownerPhone = trim((string) ($data['owner_phone'] ?? ''));
        $ownerUserId = !empty($data['owner_user_id']) ? (int) $data['owner_user_id'] : null;

        if ($ownerUserId) {
            $ownerUser = User::withTrashed()->find($ownerUserId);
            if ($ownerUser) {
                if ($ownerName === '') $ownerName = trim((string) ($ownerUser->fullname ?: ($ownerUser->name . ' ' . $ownerUser->last_name)));
                if ($ownerEmail === '') $ownerEmail = (string) ($ownerUser->email ?? '');
                if ($ownerPhone === '') $ownerPhone = (string) ($ownerUser->cellphone ?: $ownerUser->phone ?: '');
            }
        } elseif ($ownerName === '') {
            $prop = Property::withTrashed()->find((int) $data['property_id']);
            if ($prop) {
                $owners = PropertyNoveltyService::resolvePropertyOwners($prop);
                if (!empty($owners[0])) {
                    $ownerUserId = $owners[0]['id'];
                    $ownerName = $owners[0]['fullname'];
                    $ownerEmail = $ownerEmail ?: $owners[0]['email'];
                    $ownerPhone = $ownerPhone ?: $owners[0]['phone'];
                }
            }
        }

        $eventTime = preg_match('/^\d{2}:\d{2}/', (string) $data['event_time'])
            ? substr((string) $data['event_time'], 0, 5)
            : '08:00';
        $occurredAt = Carbon::parse($data['event_date'] . ' ' . $eventTime . ':00');

        $novelty = PropertyNovelty::create([
            'code' => PropertyNovelty::generateCode(),
            'property_id' => (int) $data['property_id'],
            'owner_user_id' => $ownerUserId,
            'owner_name' => $ownerName ?: null,
            'owner_email' => $ownerEmail ?: null,
            'owner_phone' => $ownerPhone ?: null,
            'reported_by_user_id' => auth()->id(),
            'event_date' => $data['event_date'],
            'event_time' => $eventTime,
            'occurred_at' => $occurredAt,
            'category' => $data['category'],
            'priority' => $data['priority'],
            'status' => $data['status'],
            'title' => trim($data['title']),
            'description' => $data['description'],
            'chat_transcript' => $data['chat_transcript'] ?? null,
            'action_required' => $data['action_required'] ?? null,
            'estimated_cost' => (float) ($data['estimated_cost'] ?? 0),
            'report_to_agency' => $request->has('report_to_agency') ? 'Si' : 'No',
            'report_to_owner' => $request->has('report_to_owner') ? 'Si' : 'No',
            // NUNCA enviar automáticamente al guardar: quedan pendientes hasta clic manual
            'agency_sent_at' => null,
            'owner_sent_at' => null,
        ]);

        // Generar código de barras Code 128 oficial
        $savedBc = BarcodeService::savePngFile($novelty->code, 'images/novedades/barcodes', 'barcode-' . strtolower($novelty->code) . '.png', 2, 48, true);
        if ($savedBc) {
            $novelty->barcode = $savedBc;
            $novelty->save();
        }

        // Guardar todas las evidencias por tipo (fotos, escaneos/digitalizados, documentos, chats, multimedia)
        $uploadedCount = $this->processEvidenceUploads($request, $novelty);

        SystemModuleService::log(
            'propiedades',
            'crear_novedad',
            "Novedad {$novelty->code} registrada en inmueble #{$novelty->property_id} ({$uploadedCount} evidencias) — pendiente de envío manual"
        );

        alert()->success(
            'Novedad Registrada (Pendiente de Envío Manual)',
            "Se guardó {$novelty->code} con {$uploadedCount} archivo(s) de evidencia. No se ha enviado automáticamente; ahora puedes revisarla y enviarla manualmente a la Inmobiliaria y/o al Propietario."
        );

        return redirect()->route('backoffice.novedades.show', $novelty->id);
    }

    /**
     * Detalle completo de la novedad + Galería de evidencias + Centro de Envío Manual.
     */
    public function show($id)
    {
        $this->authorizeNovelties();

        $novelty = PropertyNovelty::with(['property', 'owner', 'reporter', 'agencySender', 'ownerSender', 'evidences.uploader'])
            ->findOrFail($id);

        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $agencyEmail = optional($agency)->email ?: SystemModuleService::getSetting('admin_alert_email', 'gerente@consultamisinmuebles.com');

        return view('theme.backoffice.pages.novedades.show', [
            'novelty' => $novelty,
            'agency' => $agency,
            'agencyEmail' => $agencyEmail,
            'waAgencyUrl' => PropertyNoveltyService::buildWhatsAppUrl($novelty, 'agency'),
            'waOwnerUrl' => PropertyNoveltyService::buildWhatsAppUrl($novelty, 'owner'),
            'categories' => PropertyNoveltyService::CATEGORIES,
            'priorities' => PropertyNoveltyService::PRIORITIES,
            'statuses' => PropertyNoveltyService::STATUSES,
            'evidenceTypes' => PropertyNoveltyService::EVIDENCE_TYPES,
        ]);
    }

    /**
     * Edición de novedad existente.
     */
    public function edit($id)
    {
        $this->authorizeNovelties();

        $novelty = PropertyNovelty::with(['property', 'evidences'])->findOrFail($id);
        $properties = Property::with(['owner'])->orderByDesc('id')->limit(400)->get(['id', 'code', 'title', 'address', 'owner_id', 'owners_ids']);
        $preloadedOwners = $novelty->property ? PropertyNoveltyService::resolvePropertyOwners($novelty->property) : [];
        $allOwners = User::where('active', 'Si')->orderBy('fullname')->limit(300)->get(['id', 'fullname', 'document', 'email', 'phone', 'cellphone']);

        return view('theme.backoffice.pages.novedades.edit', [
            'novelty' => $novelty,
            'properties' => $properties,
            'preloadedOwners' => $preloadedOwners,
            'allOwners' => $allOwners,
            'categories' => PropertyNoveltyService::CATEGORIES,
            'priorities' => PropertyNoveltyService::PRIORITIES,
            'statuses' => PropertyNoveltyService::STATUSES,
            'evidenceTypes' => PropertyNoveltyService::EVIDENCE_TYPES,
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->authorizeNovelties();

        $novelty = PropertyNovelty::findOrFail($id);

        $data = $request->validate([
            'property_id' => 'required|integer|exists:properties,id',
            'owner_user_id' => 'nullable|integer',
            'owner_name' => 'nullable|string|max:180',
            'owner_email' => 'nullable|email|max:180',
            'owner_phone' => 'nullable|string|max:60',
            'event_date' => 'required|date',
            'event_time' => 'required|string|max:10',
            'category' => 'required|string|max:40',
            'priority' => 'required|in:baja,media,alta,urgente',
            'status' => 'required|in:abierta,en_seguimiento,resuelta,cerrada',
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'chat_transcript' => 'nullable|string',
            'action_required' => 'nullable|string',
            'estimated_cost' => 'nullable|numeric|min:0',
        ]);

        $eventTime = preg_match('/^\d{2}:\d{2}/', (string) $data['event_time'])
            ? substr((string) $data['event_time'], 0, 5)
            : '08:00';

        $novelty->fill([
            'property_id' => (int) $data['property_id'],
            'owner_user_id' => !empty($data['owner_user_id']) ? (int) $data['owner_user_id'] : null,
            'owner_name' => $data['owner_name'] ?: null,
            'owner_email' => $data['owner_email'] ?: null,
            'owner_phone' => $data['owner_phone'] ?: null,
            'event_date' => $data['event_date'],
            'event_time' => $eventTime,
            'occurred_at' => Carbon::parse($data['event_date'] . ' ' . $eventTime . ':00'),
            'category' => $data['category'],
            'priority' => $data['priority'],
            'status' => $data['status'],
            'title' => trim($data['title']),
            'description' => $data['description'],
            'chat_transcript' => $data['chat_transcript'] ?? null,
            'action_required' => $data['action_required'] ?? null,
            'estimated_cost' => (float) ($data['estimated_cost'] ?? 0),
            'report_to_agency' => $request->has('report_to_agency') ? 'Si' : 'No',
            'report_to_owner' => $request->has('report_to_owner') ? 'Si' : 'No',
        ]);
        $novelty->save();

        $added = $this->processEvidenceUploads($request, $novelty);
        SystemModuleService::log('propiedades', 'editar_novedad', "Novedad {$novelty->code} actualizada (+{$added} evidencias)");

        alert()->success('Novedad Actualizada', "Cambios guardados en {$novelty->code}" . ($added > 0 ? " (+{$added} nueva(s) evidencia(s))." : '.'));
        return redirect()->route('backoffice.novedades.show', $novelty->id);
    }

    /**
     * Agregar evidencias adicionales desde la ficha de detalle.
     */
    public function addEvidences(Request $request, $id)
    {
        $this->authorizeNovelties();
        $novelty = PropertyNovelty::findOrFail($id);

        $added = $this->processEvidenceUploads($request, $novelty);
        if ($added > 0) {
            alert()->success('Evidencias Cargadas', "Se adjuntaron {$added} archivo(s) a {$novelty->code}.");
        } else {
            alert()->warning('Sin Archivos Válidos', 'Selecciona al menos una imagen, documento PDF/Office, captura de chat o multimedia permitido.');
        }

        return redirect()->route('backoffice.novedades.show', $novelty->id);
    }

    public function destroyEvidence($id, $evId)
    {
        $this->authorizeNovelties();
        $ev = PropertyNoveltyEvidence::where('novelty_id', $id)->findOrFail($evId);
        $ev->delete();

        alert()->success('Evidencia Eliminada', 'El soporte fue retirado de esta novedad.');
        return redirect()->route('backoffice.novedades.show', $id);
    }

    /**
     * Envío MANUAL bajo demanda (Inmobiliaria o Propietario) por Correo SMTP, WhatsApp o Marca Manual.
     */
    public function sendManual(Request $request, $id)
    {
        $this->authorizeNovelties();
        $novelty = PropertyNovelty::with(['property', 'owner', 'evidences'])->findOrFail($id);

        $data = $request->validate([
            'recipient' => 'required|in:agency,owner',
            'channel' => 'required|in:email,whatsapp,manual_mark',
            'target_email' => 'nullable|email|max:180',
            'custom_note' => 'nullable|string|max:500',
        ]);

        $res = PropertyNoveltyService::sendManualReport(
            $novelty,
            $data['recipient'],
            $data['channel'],
            $data['target_email'] ?? null,
            $data['custom_note'] ?? null
        );

        if ($res['ok']) {
            alert()->success('Envío Manual Procesado', $res['message']);
        } else {
            alert()->error('No se pudo enviar', $res['message']);
        }

        return redirect()->route('backoffice.novedades.show', $novelty->id);
    }

    public function updateStatus(Request $request, $id)
    {
        $this->authorizeNovelties();
        $novelty = PropertyNovelty::findOrFail($id);
        $status = (string) $request->input('status', $novelty->status);
        if (array_key_exists($status, PropertyNoveltyService::STATUSES)) {
            $novelty->status = $status;
            $novelty->save();
            SystemModuleService::log('propiedades', 'estado_novedad', "Novedad {$novelty->code} cambió a estado {$status}");
            alert()->success('Estado Actualizado', "{$novelty->code} ahora está en estado " . PropertyNoveltyService::STATUSES[$status]['label'] . '.');
        }
        return redirect()->back();
    }

    public function destroy($id)
    {
        $this->authorizeNovelties();
        $novelty = PropertyNovelty::findOrFail($id);
        $code = $novelty->code;
        $novelty->delete();
        SystemModuleService::log('propiedades', 'eliminar_novedad', "Novedad {$code} eliminada", 'warning');
        alert()->success('Eliminada', "La novedad {$code} fue eliminada.");
        return redirect()->route('backoffice.novedades.index');
    }

    /**
     * AJAX: devuelve los propietarios reales vinculados a un inmueble para autocompletar el formulario.
     */
    public function propertyOwners($propertyId)
    {
        $this->authorizeNovelties();
        $property = Property::withTrashed()->findOrFail($propertyId);
        return response()->json([
            'ok' => true,
            'property' => [
                'id' => $property->id,
                'code' => $property->code,
                'title' => $property->title,
                'address' => $property->address,
            ],
            'owners' => PropertyNoveltyService::resolvePropertyOwners($property),
        ]);
    }

    /**
     * Ficha imprimible / PDF oficial (membrete CMI) de una sola novedad con sus evidencias.
     */
    public function printSingle($id)
    {
        $this->authorizeNovelties();
        $novelty = PropertyNovelty::with(['property', 'owner', 'reporter', 'evidences'])->findOrFail($id);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.backoffice.pages.novedades.print-single', [
            'novelty' => $novelty,
            'agency' => $agency,
            'categories' => PropertyNoveltyService::CATEGORIES,
            'priorities' => PropertyNoveltyService::PRIORITIES,
            'statuses' => PropertyNoveltyService::STATUSES,
            'evidenceTypes' => PropertyNoveltyService::EVIDENCE_TYPES,
            'barcodeUri' => BarcodeService::toDataUri($novelty->code, 2, 34, true, 10, 5),
        ]);
    }

    // =========================================================================
    // SECCIÓN DE REPORTES AGRUPADOS POR DÍA, SEMANA, MES Y AÑO
    // =========================================================================

    public function reports(Request $request)
    {
        $this->authorizeNovelties();

        $filters = [
            'group_by' => $request->input('group_by', 'day'),
            'property_id' => $request->input('property_id'),
            'owner_user_id' => $request->input('owner_user_id'),
            'category' => $request->input('category', 'all'),
            'priority' => $request->input('priority', 'all'),
            'status' => $request->input('status', 'all'),
            'delivery_status' => $request->input('delivery_status', 'all'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
        ];

        $report = PropertyNoveltyService::buildGroupedReport($filters);
        $properties = Property::orderByDesc('id')->limit(300)->get(['id', 'code', 'title', 'address']);
        $owners = User::where('active', 'Si')->orderBy('fullname')->limit(300)->get(['id', 'fullname', 'document']);

        return view('theme.backoffice.pages.novedades.reports', [
            'report' => $report,
            'filters' => $filters,
            'properties' => $properties,
            'owners' => $owners,
            'categories' => PropertyNoveltyService::CATEGORIES,
            'priorities' => PropertyNoveltyService::PRIORITIES,
            'statuses' => PropertyNoveltyService::STATUSES,
        ]);
    }

    public function printReports(Request $request)
    {
        $this->authorizeNovelties();

        $filters = [
            'group_by' => $request->input('group_by', 'day'),
            'property_id' => $request->input('property_id'),
            'owner_user_id' => $request->input('owner_user_id'),
            'category' => $request->input('category', 'all'),
            'priority' => $request->input('priority', 'all'),
            'status' => $request->input('status', 'all'),
            'delivery_status' => $request->input('delivery_status', 'all'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
        ];

        $report = PropertyNoveltyService::buildGroupedReport($filters);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $selectedProp = !empty($filters['property_id']) ? Property::withTrashed()->find((int) $filters['property_id']) : null;
        $code = 'REP-NOV-' . strtoupper($report['group_by']) . '-' . date('Ymd');

        return view('theme.backoffice.pages.novedades.print-reports', [
            'report' => $report,
            'filters' => $filters,
            'agency' => $agency,
            'selectedProperty' => $selectedProp,
            'categories' => PropertyNoveltyService::CATEGORIES,
            'priorities' => PropertyNoveltyService::PRIORITIES,
            'statuses' => PropertyNoveltyService::STATUSES,
            'reportCode' => $code,
            'barcodeUri' => BarcodeService::toDataUri($code, 2, 34, true, 10, 5),
        ]);
    }

    public function exportReportsCsv(Request $request)
    {
        $this->authorizeNovelties();

        $filters = $request->only(['group_by', 'property_id', 'owner_user_id', 'category', 'priority', 'status', 'delivery_status', 'date_from', 'date_to']);
        $report = PropertyNoveltyService::buildGroupedReport($filters);

        $filename = 'reporte-novedades-' . $report['group_by'] . '-' . date('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->stream(function () use ($report) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Período Agrupado', 'Código', 'Fecha', 'Hora', 'Inmueble Código', 'Inmueble',
                'Propietario', 'Correo Propietario', 'Categoría', 'Prioridad', 'Estado',
                'Asunto', 'Evidencias', 'Costo Estimado (COP)', 'Envío Inmobiliaria', 'Envío Propietario',
            ], ';');

            foreach ($report['groups'] as $grp) {
                foreach ($grp['items'] as $nov) {
                    $catLbl = PropertyNoveltyService::CATEGORIES[$nov->category]['label'] ?? $nov->category;
                    $priLbl = PropertyNoveltyService::PRIORITIES[$nov->priority]['label'] ?? $nov->priority;
                    $stLbl = PropertyNoveltyService::STATUSES[$nov->status]['label'] ?? $nov->status;
                    fputcsv($out, [
                        $grp['label'],
                        $nov->code,
                        optional($nov->event_date)->format('Y-m-d'),
                        $nov->event_time,
                        optional($nov->property)->code ?: $nov->property_id,
                        optional($nov->property)->title ?: '',
                        $nov->owner_name ?: '',
                        $nov->owner_email ?: '',
                        $catLbl,
                        $priLbl,
                        $stLbl,
                        $nov->title,
                        $nov->evidences->count(),
                        (float) ($nov->estimated_cost ?? 0),
                        $nov->agency_sent_at ? $nov->agency_sent_at->format('Y-m-d H:i') : 'Pendiente manual',
                        $nov->owner_sent_at ? $nov->owner_sent_at->format('Y-m-d H:i') : 'Pendiente manual',
                    ], ';');
                }
            }
            fclose($out);
        }, 200, $headers);
    }

    /**
     * Procesa la subida de archivos múltiples clasificados por bloque o por selector directo.
     */
    protected function processEvidenceUploads(Request $request, PropertyNovelty $novelty): int
    {
        $count = 0;
        $buckets = [
            'files_foto' => 'foto',
            'files_digitalizado' => 'digitalizado',
            'files_documento' => 'documento',
            'files_chat' => 'chat',
            'files_audio_video' => 'audio_video',
        ];

        foreach ($buckets as $inputName => $type) {
            if ($request->hasFile($inputName)) {
                $files = $request->file($inputName);
                if (!is_array($files)) {
                    $files = [$files];
                }
                foreach ($files as $f) {
                    if ($f && PropertyNoveltyService::storeEvidenceFile($novelty, $f, $type)) {
                        $count++;
                    }
                }
            }
        }

        // Soporte para formulario rápido de detalle (un solo input + tipo elegido)
        if ($request->hasFile('evidences')) {
            $type = (string) $request->input('evidence_type', 'foto');
            $title = $request->input('evidence_title');
            $notes = $request->input('evidence_notes');
            $files = $request->file('evidences');
            if (!is_array($files)) {
                $files = [$files];
            }
            foreach ($files as $f) {
                if ($f && PropertyNoveltyService::storeEvidenceFile($novelty, $f, $type, $title, $notes)) {
                    $count++;
                }
            }
        }

        return $count;
    }
}
