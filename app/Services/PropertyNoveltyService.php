<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\Property;
use App\Models\PropertyNovelty;
use App\Models\PropertyNoveltyEvidence;
use App\Models\User;
use App\Support\ImageUploadHelper;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Servicio central del Módulo de Novedades en Inmuebles:
 * - Esquema automático (property_novelties + property_novelty_evidences)
 * - Digitalización y carga segura de fotos (.dng/.jpg/.png/.webp), documentos (PDF/Word/Excel), capturas de chat y multimedia
 * - Envío 100% MANUAL a la Inmobiliaria y/o al Propietario específico (Correo SMTP o WhatsApp) con bitácora de trazabilidad
 * - Motor de Reportes Agrupados por Día, Semana, Mes y Año
 */
class PropertyNoveltyService
{
    protected static bool $bootstrapped = false;

    public const CATEGORIES = [
        'visita_comercial'        => ['label' => 'Visita Comercial / Prospecto', 'icon' => 'directions_walk', 'bg' => '#dbeafe', 'color' => '#1e40af'],
        'mantenimiento_reparacion'=> ['label' => 'Daño / Mantenimiento / Reparación', 'icon' => 'build', 'bg' => '#fef3c7', 'color' => '#92400e'],
        'cartera_pago'            => ['label' => 'Cartera / Canon / Pagos', 'icon' => 'payments', 'bg' => '#dcfce7', 'color' => '#166534'],
        'administracion_ph'       => ['label' => 'Administración / Propiedad Horizontal', 'icon' => 'apartment', 'bg' => '#ede9fe', 'color' => '#5b21b6'],
        'servicios_publicos'      => ['label' => 'Servicios Públicos / Medidores', 'icon' => 'bolt', 'bg' => '#e0f2fe', 'color' => '#075985'],
        'juridico_contrato'       => ['label' => 'Jurídico / Contrato / Preaviso', 'icon' => 'gavel', 'bg' => '#fae8ff', 'color' => '#86198f'],
        'entrega_restitucion'     => ['label' => 'Entrega / Inventario / Restitución', 'icon' => 'vpn_key', 'bg' => '#ecfccb', 'color' => '#3f6212'],
        'evidencia_chat'          => ['label' => 'Chat / WhatsApp / Llamada', 'icon' => 'forum', 'bg' => '#ccfbf1', 'color' => '#115e59'],
        'avaluo_inspeccion'       => ['label' => 'Inspección Técnica / Avalúo', 'icon' => 'fact_check', 'bg' => '#ffedd5', 'color' => '#9a3412'],
        'otra'                    => ['label' => 'Otra Novedad Operativa', 'icon' => 'notes', 'bg' => '#f1f5f9', 'color' => '#334155'],
    ];

    public const PRIORITIES = [
        'baja'    => ['label' => 'Baja', 'bg' => '#f1f5f9', 'color' => '#475569'],
        'media'   => ['label' => 'Media', 'bg' => '#dbeafe', 'color' => '#1e40af'],
        'alta'    => ['label' => 'Alta', 'bg' => '#fef3c7', 'color' => '#92400e'],
        'urgente' => ['label' => 'Urgente', 'bg' => '#fee2e2', 'color' => '#991b1b'],
    ];

    public const STATUSES = [
        'abierta'        => ['label' => 'Abierta', 'bg' => '#fee2e2', 'color' => '#991b1b'],
        'en_seguimiento' => ['label' => 'En Seguimiento', 'bg' => '#fef3c7', 'color' => '#92400e'],
        'resuelta'       => ['label' => 'Resuelta', 'bg' => '#dcfce7', 'color' => '#166534'],
        'cerrada'        => ['label' => 'Cerrada', 'bg' => '#e2e8f0', 'color' => '#334155'],
    ];

    public const EVIDENCE_TYPES = [
        'foto'        => ['label' => 'Foto / Evidencia Visual', 'icon' => 'photo_camera', 'bg' => '#dcfce7', 'color' => '#166534'],
        'digitalizado'=> ['label' => 'Documento Escaneado / Digitalizado', 'icon' => 'document_scanner', 'bg' => '#dbeafe', 'color' => '#1e40af'],
        'documento'   => ['label' => 'Documento (PDF / Word / Excel)', 'icon' => 'description', 'bg' => '#ede9fe', 'color' => '#5b21b6'],
        'chat'        => ['label' => 'Captura de Chat / WhatsApp / Correo', 'icon' => 'chat', 'bg' => '#ccfbf1', 'color' => '#115e59'],
        'audio_video' => ['label' => 'Audio / Video / Multimedia', 'icon' => 'videocam', 'bg' => '#fef3c7', 'color' => '#92400e'],
        'otro'        => ['label' => 'Otro Soporte', 'icon' => 'attach_file', 'bg' => '#f1f5f9', 'color' => '#334155'],
    ];

    public const EXTRA_ALLOWED_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv', 'rtf', 'odt', 'ods',
        'zip', 'rar', '7z', 'mp3', 'wav', 'm4a', 'ogg', 'opus', 'aac', 'mp4', 'webm', 'mov',
    ];

    public static function ensureSchemaReady(): void
    {
        if (self::$bootstrapped) {
            return;
        }

        if (!Schema::hasTable('property_novelties')) {
            Schema::create('property_novelties', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->unsignedBigInteger('property_id')->index();
                $table->unsignedBigInteger('owner_user_id')->nullable()->index();
                $table->string('owner_name', 180)->nullable();
                $table->string('owner_email', 180)->nullable();
                $table->string('owner_phone', 60)->nullable();
                $table->unsignedBigInteger('reported_by_user_id')->nullable()->index();
                $table->date('event_date')->index();
                $table->string('event_time', 10)->default('08:00');
                $table->dateTime('occurred_at')->index();
                $table->string('category', 40)->default('otra')->index();
                $table->string('priority', 20)->default('media')->index();
                $table->string('status', 25)->default('abierta')->index();
                $table->string('title', 200);
                $table->longText('description');
                $table->longText('chat_transcript')->nullable();
                $table->text('action_required')->nullable();
                $table->decimal('estimated_cost', 14, 2)->default(0);
                $table->string('report_to_agency', 5)->default('Si');
                $table->string('report_to_owner', 5)->default('Si');
                $table->timestamp('agency_sent_at')->nullable()->index();
                $table->unsignedBigInteger('agency_sent_by')->nullable();
                $table->string('agency_send_channel', 30)->nullable();
                $table->timestamp('owner_sent_at')->nullable()->index();
                $table->unsignedBigInteger('owner_sent_by')->nullable();
                $table->string('owner_send_channel', 30)->nullable();
                $table->longText('delivery_log_json')->nullable();
                $table->string('barcode', 120)->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('property_novelty_evidences')) {
            Schema::create('property_novelty_evidences', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('novelty_id')->index();
                $table->string('evidence_type', 30)->default('foto')->index();
                $table->string('title', 180)->nullable();
                $table->string('original_name', 220);
                $table->string('file_path', 255);
                $table->string('mime_type', 100)->nullable();
                $table->string('extension', 20)->nullable();
                $table->unsignedBigInteger('file_size')->default(0);
                $table->string('notes', 255)->nullable();
                $table->unsignedBigInteger('uploaded_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        self::$bootstrapped = true;
    }

    /**
     * Obtiene todos los propietarios asociados a un inmueble (combinando owner_id y owners_ids).
     */
    public static function resolvePropertyOwners(Property $property): array
    {
        $ids = [];
        try {
            if (method_exists($property, 'resolvedPersonIds')) {
                $ids = $property->resolvedPersonIds('owner');
            }
        } catch (\Throwable $e) {
        }
        if (empty($ids) && !empty($property->owner_id)) {
            $ids = [(int) $property->owner_id];
        }
        if (empty($ids)) {
            return [];
        }

        $users = User::withTrashed()
            ->whereIn('id', $ids)
            ->orderBy('fullname')
            ->get(['id', 'fullname', 'name', 'last_name', 'document', 'email', 'phone', 'cellphone']);

        return $users->map(function (User $u) {
            return [
                'id' => (int) $u->id,
                'fullname' => trim((string) ($u->fullname ?: ($u->name . ' ' . $u->last_name))),
                'document' => (string) ($u->document ?? ''),
                'email' => (string) ($u->email ?? ''),
                'phone' => (string) ($u->cellphone ?: $u->phone ?: ''),
            ];
        })->values()->all();
    }

    /**
     * Almacena y procesa de forma segura una evidencia (foto, .dng, documento escaneado, PDF, chat, audio/video).
     */
    public static function storeEvidenceFile(
        PropertyNovelty $novelty,
        UploadedFile $file,
        string $evidenceType = 'foto',
        ?string $title = null,
        ?string $notes = null
    ): ?PropertyNoveltyEvidence {
        if (!ImageUploadHelper::isValidUploadedFile($file, self::EXTRA_ALLOWED_EXTENSIONS)) {
            return null;
        }

        $origName = (string) $file->getClientOriginalName();
        $ext = strtolower((string) $file->getClientOriginalExtension());
        $mime = (string) ($file->getClientMimeType() ?: '');
        $size = (int) ($file->getSize() ?: 0);

        $relDir = 'uploads/novedades/' . date('Y') . '/' . date('m');
        $absDir = public_path($relDir);
        if (!File::isDirectory($absDir)) {
            File::makeDirectory($absDir, 0755, true);
        }

        $safeBase = Str::slug(pathinfo($origName, PATHINFO_FILENAME));
        $safeBase = $safeBase !== '' ? Str::limit($safeBase, 50, '') : 'evidencia';
        $fileName = strtolower($novelty->code) . '-' . $evidenceType . '-' . time() . '-' . Str::random(5) . '-' . $safeBase . '.' . $ext;
        $moved = $file->move($absDir, $fileName);
        $fullPath = $moved->getPathname();

        // Si es imagen (incluyendo .dng / RAW), optimizar y convertir .dng a JPEG compatible web
        if (in_array($ext, ImageUploadHelper::IMAGE_EXTENSIONS, true)) {
            try {
                $res = ImageUploadHelper::processImageFile($fullPath, [
                    'max_width' => 1920,
                    'max_height' => 1920,
                    'rename_dng_to_jpg' => true,
                ]);
                if (!empty($res['path']) && is_file($res['path'])) {
                    $fullPath = $res['path'];
                    $fileName = basename($fullPath);
                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $size = (int) (@filesize($fullPath) ?: $size);
                    if ($ext === 'jpg' || $ext === 'jpeg') {
                        $mime = 'image/jpeg';
                    }
                }
            } catch (\Throwable $e) {
            }
        }

        return PropertyNoveltyEvidence::create([
            'novelty_id' => $novelty->id,
            'evidence_type' => array_key_exists($evidenceType, self::EVIDENCE_TYPES) ? $evidenceType : 'otro',
            'title' => $title ?: pathinfo($origName, PATHINFO_FILENAME),
            'original_name' => Str::limit($origName, 215, ''),
            'file_path' => $relDir . '/' . $fileName,
            'mime_type' => Str::limit($mime, 95, ''),
            'extension' => $ext,
            'file_size' => $size,
            'notes' => $notes ? Str::limit($notes, 250, '') : null,
            'uploaded_by' => auth()->id(),
        ]);
    }

    /**
     * Genera enlace WhatsApp pre-llenado para envío MANUAL (nunca se envía automáticamente).
     */
    public static function buildWhatsAppUrl(PropertyNovelty $novelty, string $recipient = 'owner'): string
    {
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $rawPhone = $recipient === 'agency'
            ? (string) (optional($agency)->phone ?: '573203052255')
            : (string) ($novelty->owner_phone ?: optional($novelty->owner)->cellphone ?: optional($novelty->owner)->phone ?: '');

        $digits = preg_replace('/\D+/', '', $rawPhone);
        if ($digits !== '' && strlen($digits) === 10) {
            $digits = '57' . $digits;
        }

        $prop = $novelty->property;
        $catLbl = self::CATEGORIES[$novelty->category]['label'] ?? $novelty->category;
        $priLbl = self::PRIORITIES[$novelty->priority]['label'] ?? $novelty->priority;
        $stLbl = self::STATUSES[$novelty->status]['label'] ?? $novelty->status;
        $dateStr = $novelty->occurred_at ? $novelty->occurred_at->format('d/m/Y H:i') : ($novelty->event_date . ' ' . $novelty->event_time);
        $plainDesc = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $novelty->description))), 450);
        $evCount = $novelty->evidences()->count();

        $greeting = $recipient === 'agency'
            ? '*REPORTE DE NOVEDAD A INMOBILIARIA*'
            : ('Hola *' . ($novelty->owner_name ?: 'Propietario') . '*, compartimos reporte oficial de novedad de su inmueble:');

        $lines = [
            $greeting,
            '',
            '*Radicado:* ' . $novelty->code,
            '*Fecha y Hora:* ' . $dateStr,
            '*Inmueble:* ' . ($prop ? ('Cód. ' . $prop->code . ' · ' . ($prop->title ?: $prop->address)) : ('ID #' . $novelty->property_id)),
            '*Categoría:* ' . $catLbl . ' | *Prioridad:* ' . $priLbl . ' | *Estado:* ' . $stLbl,
            '*Asunto:* ' . $novelty->title,
            '',
            '*Detalle:* ' . $plainDesc,
        ];
        if (!empty($novelty->action_required)) {
            $lines[] = '*Acción requerida:* ' . trim((string) $novelty->action_required);
        }
        if ((float) $novelty->estimated_cost > 0) {
            $lines[] = '*Costo estimado:* $' . number_format((float) $novelty->estimated_cost, 0, ',', '.') . ' COP';
        }
        $lines[] = '*Soportes/Evidencias adjuntas:* ' . $evCount . ' archivo(s)';
        $lines[] = '';
        $lines[] = 'Consulta Mis Inmuebles S.A.S. · www.consultamisinmuebles.com';

        $text = urlencode(implode("\n", $lines));
        return $digits !== '' ? "https://wa.me/{$digits}?text={$text}" : "https://wa.me/?text={$text}";
    }

    /**
     * Ejecuta el envío MANUAL (correo SMTP o registro manual de envío por WhatsApp / físico)
     * dejando trazabilidad completa sin enviar jamás nada automáticamente al guardar.
     */
    public static function sendManualReport(
        PropertyNovelty $novelty,
        string $recipient,
        string $channel = 'email',
        ?string $overrideEmail = null,
        ?string $customNote = null
    ): array {
        $recipient = $recipient === 'agency' ? 'agency' : 'owner';
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $prop = $novelty->property;
        $evidences = $novelty->evidences()->get();

        $targetLabel = '';
        if ($recipient === 'agency') {
            $targetEmail = trim((string) ($overrideEmail ?: optional($agency)->email ?: SystemModuleService::getSetting('admin_alert_email', 'gerente@consultamisinmuebles.com')));
            $targetLabel = $targetEmail ?: 'Inmobiliaria';
        } else {
            $targetEmail = trim((string) ($overrideEmail ?: $novelty->owner_email ?: optional($novelty->owner)->email ?: ''));
            $targetLabel = $targetEmail ?: ($novelty->owner_phone ?: ($novelty->owner_name ?: 'Propietario'));
        }

        if ($channel === 'email') {
            if ($targetEmail === '' || !filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
                return ['ok' => false, 'message' => 'Debes indicar un correo electrónico válido para realizar el envío manual por email.'];
            }

            $catLbl = self::CATEGORIES[$novelty->category]['label'] ?? $novelty->category;
            $priLbl = self::PRIORITIES[$novelty->priority]['label'] ?? $novelty->priority;
            $stLbl = self::STATUSES[$novelty->status]['label'] ?? $novelty->status;
            $dateStr = $novelty->occurred_at ? $novelty->occurred_at->format('d/m/Y H:i') : ($novelty->event_date . ' ' . $novelty->event_time);

            $evHtml = '';
            if ($evidences->isNotEmpty()) {
                $evHtml .= '<h4 style="color:#14532d;margin:16px 0 8px;">Evidencias y Soportes Adjuntos (' . $evidences->count() . ')</h4><ul style="padding-left:18px;font-size:13px;">';
                foreach ($evidences as $ev) {
                    $evType = self::EVIDENCE_TYPES[$ev->evidence_type]['label'] ?? $ev->evidence_type;
                    $evHtml .= '<li style="margin-bottom:5px;"><strong>[' . e($evType) . ']</strong> ' . e($ev->title ?: $ev->original_name)
                        . ' — <a href="' . e($ev->publicUrl()) . '" target="_blank" style="color:#15803d;">Ver / Descargar (' . e($ev->formattedSize()) . ')</a></li>';
                }
                $evHtml .= '</ul>';
            }

            $chatHtml = !empty($novelty->chat_transcript)
                ? '<div style="margin-top:14px;background:#f8fafc;border-left:4px solid #0f766e;padding:12px;font-size:13px;"><strong>Extracto / Evidencia de Chat:</strong><br>' . nl2br(e($novelty->chat_transcript)) . '</div>'
                : '';

            $noteHtml = !empty($customNote)
                ? '<div style="margin-top:12px;background:#fefce8;border:1px solid #fde047;border-radius:8px;padding:10px 12px;font-size:13px;"><strong>Nota del remitente:</strong> ' . e($customNote) . '</div>'
                : '';

            $html = '<div style="font-family:Arial,sans-serif;max-width:680px;margin:0 auto;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">'
                . '<div style="background:linear-gradient(135deg,#14532d,#15803d);color:#ffffff;padding:18px 22px;">'
                . '<div style="font-size:12px;opacity:.88;letter-spacing:.05em;">CONSULTA MIS INMUEBLES S.A.S. · REPORTE OFICIAL DE NOVEDAD</div>'
                . '<h2 style="margin:6px 0 0;font-size:19px;">' . e($novelty->code . ' · ' . $novelty->title) . '</h2>'
                . '</div>'
                . '<div style="padding:20px 22px;color:#0f172a;font-size:14px;line-height:1.6;">'
                . '<table style="width:100%;border-collapse:collapse;margin-bottom:14px;font-size:13px;">'
                . '<tr><td style="padding:6px 8px;background:#f8fafc;border:1px solid #e2e8f0;"><strong>Fecha y Hora:</strong></td><td style="padding:6px 8px;border:1px solid #e2e8f0;">' . e($dateStr) . '</td></tr>'
                . '<tr><td style="padding:6px 8px;background:#f8fafc;border:1px solid #e2e8f0;"><strong>Inmueble:</strong></td><td style="padding:6px 8px;border:1px solid #e2e8f0;">' . e($prop ? ('Cód. ' . $prop->code . ' · ' . ($prop->title ?: $prop->address)) : ('#' . $novelty->property_id)) . '</td></tr>'
                . '<tr><td style="padding:6px 8px;background:#f8fafc;border:1px solid #e2e8f0;"><strong>Propietario:</strong></td><td style="padding:6px 8px;border:1px solid #e2e8f0;">' . e($novelty->owner_name ?: 'No especificado') . '</td></tr>'
                . '<tr><td style="padding:6px 8px;background:#f8fafc;border:1px solid #e2e8f0;"><strong>Categoría / Prioridad / Estado:</strong></td><td style="padding:6px 8px;border:1px solid #e2e8f0;">' . e("{$catLbl} · {$priLbl} · {$stLbl}") . '</td></tr>'
                . ((float) $novelty->estimated_cost > 0 ? ('<tr><td style="padding:6px 8px;background:#f8fafc;border:1px solid #e2e8f0;"><strong>Costo Estimado:</strong></td><td style="padding:6px 8px;border:1px solid #e2e8f0;">$' . number_format((float) $novelty->estimated_cost, 0, ',', '.') . ' COP</td></tr>') : '')
                . '</table>'
                . $noteHtml
                . '<h4 style="color:#14532d;margin:14px 0 6px;">Detalle de la Novedad</h4>'
                . '<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;padding:12px;">' . $novelty->description . '</div>'
                . (!empty($novelty->action_required) ? ('<p style="margin-top:12px;"><strong>Acción requerida / Seguimiento:</strong> ' . e($novelty->action_required) . '</p>') : '')
                . $chatHtml
                . $evHtml
                . '<hr style="border:none;border-top:1px solid #e2e8f0;margin:18px 0;">'
                . '<div style="font-size:12px;color:#64748b;">Consulta Mis Inmuebles S.A.S. · NIT 901.575.056-8 · Cra 3 # 8-39 Ed. El Escorial Of. T6, Ibagué · WhatsApp +57 320 305 2255 · www.consultamisinmuebles.com</div>'
                . '</div></div>';

            $subject = "[{$novelty->code}] Novedad Inmueble " . ($prop ? $prop->code : $novelty->property_id) . " · {$novelty->title}";

            try {
                Mail::html($html, function ($message) use ($targetEmail, $subject) {
                    $message->to($targetEmail)->subject($subject);
                });
            } catch (\Throwable $e) {
                return ['ok' => false, 'message' => 'Error al enviar correo SMTP: ' . $e->getMessage()];
            }
        }

        // Registrar marca de envío manual y agregar a la bitácora JSON
        $now = now();
        $user = auth()->user();
        $senderName = $user ? ($user->fullname ?: trim($user->name . ' ' . $user->last_name)) : 'Usuario';

        if ($recipient === 'agency') {
            $novelty->agency_sent_at = $now;
            $novelty->agency_sent_by = auth()->id();
            $novelty->agency_send_channel = $channel;
        } else {
            $novelty->owner_sent_at = $now;
            $novelty->owner_sent_by = auth()->id();
            $novelty->owner_send_channel = $channel;
        }

        $logs = $novelty->deliveryLogs();
        array_unshift($logs, [
            'sent_at' => $now->format('Y-m-d H:i:s'),
            'recipient' => $recipient === 'agency' ? 'Inmobiliaria' : 'Propietario',
            'channel' => $channel === 'email' ? 'Correo Electrónico' : ($channel === 'whatsapp' ? 'WhatsApp' : 'Registro Manual'),
            'target' => $targetLabel,
            'sent_by' => $senderName,
            'note' => trim((string) $customNote),
        ]);
        $novelty->delivery_log_json = json_encode(array_slice($logs, 0, 50), JSON_UNESCAPED_UNICODE);
        $novelty->save();

        SystemModuleService::log(
            'propiedades',
            'enviar_novedad_manual',
            "Envío manual de novedad {$novelty->code} a " . ($recipient === 'agency' ? 'Inmobiliaria' : 'Propietario') . " vía {$channel} ({$targetLabel})"
        );

        return [
            'ok' => true,
            'message' => $channel === 'email'
                ? "Reporte enviado manualmente por correo a {$targetLabel}."
                : "Envío manual a " . ($recipient === 'agency' ? 'la Inmobiliaria' : 'el Propietario') . " registrado correctamente.",
        ];
    }

    /**
     * Motor de Reportes Agrupados por Día, Semana, Mes o Año con KPIs, desglose por categoría y lista detallada.
     */
    public static function buildGroupedReport(array $filters = []): array
    {
        self::ensureSchemaReady();

        $groupBy = in_array($filters['group_by'] ?? 'month', ['day', 'week', 'month', 'year'], true)
            ? (string) $filters['group_by']
            : 'month';

        $query = PropertyNovelty::with(['property', 'owner', 'reporter', 'evidences'])
            ->orderByDesc('occurred_at')
            ->orderByDesc('id');

        if (!empty($filters['property_id'])) {
            $query->where('property_id', (int) $filters['property_id']);
        }
        if (!empty($filters['owner_user_id'])) {
            $query->where('owner_user_id', (int) $filters['owner_user_id']);
        }
        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            $query->where('category', (string) $filters['category']);
        }
        if (!empty($filters['priority']) && $filters['priority'] !== 'all') {
            $query->where('priority', (string) $filters['priority']);
        }
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', (string) $filters['status']);
        }
        if (!empty($filters['delivery_status'])) {
            switch ($filters['delivery_status']) {
                case 'pending_owner':
                    $query->where('report_to_owner', 'Si')->whereNull('owner_sent_at');
                    break;
                case 'pending_agency':
                    $query->where('report_to_agency', 'Si')->whereNull('agency_sent_at');
                    break;
                case 'sent_both':
                    $query->whereNotNull('agency_sent_at')->whereNotNull('owner_sent_at');
                    break;
            }
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('event_date', '>=', (string) $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('event_date', '<=', (string) $filters['date_to']);
        }

        $items = $query->get();

        $monthsEs = [1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'];
        $daysEs = [0 => 'Domingo', 1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado'];

        $groups = [];
        $byCategory = [];
        $kpis = [
            'total' => $items->count(),
            'abiertas' => 0,
            'en_seguimiento' => 0,
            'resueltas' => 0,
            'urgentes_altas' => 0,
            'pendiente_inmobiliaria' => 0,
            'pendiente_propietario' => 0,
            'total_evidencias' => 0,
            'costo_estimado_total' => 0.0,
        ];

        foreach ($items as $nov) {
            $dt = $nov->occurred_at ? Carbon::parse($nov->occurred_at) : Carbon::parse($nov->event_date ?: $nov->created_at);
            $evCount = $nov->evidences->count();
            $cost = (float) ($nov->estimated_cost ?? 0);

            if ($nov->status === 'abierta') $kpis['abiertas']++;
            if ($nov->status === 'en_seguimiento') $kpis['en_seguimiento']++;
            if (in_array($nov->status, ['resuelta', 'cerrada'], true)) $kpis['resueltas']++;
            if (in_array($nov->priority, ['alta', 'urgente'], true)) $kpis['urgentes_altas']++;
            if ($nov->report_to_agency === 'Si' && !$nov->agency_sent_at) $kpis['pendiente_inmobiliaria']++;
            if ($nov->report_to_owner === 'Si' && !$nov->owner_sent_at) $kpis['pendiente_propietario']++;
            $kpis['total_evidencias'] += $evCount;
            $kpis['costo_estimado_total'] += $cost;

            $byCategory[$nov->category] = ($byCategory[$nov->category] ?? 0) + 1;

            switch ($groupBy) {
                case 'day':
                    $gKey = $dt->format('Y-m-d');
                    $gLabel = $daysEs[(int) $dt->dayOfWeek] . ' ' . $dt->format('d') . ' de ' . $monthsEs[(int) $dt->month] . ' de ' . $dt->format('Y');
                    $gShort = $dt->format('d/m/Y');
                    break;
                case 'week':
                    $isoYear = $dt->isoWeekYear;
                    $isoWeek = str_pad((string) $dt->isoWeek, 2, '0', STR_PAD_LEFT);
                    $gKey = "{$isoYear}-W{$isoWeek}";
                    $startW = $dt->copy()->startOfWeek(Carbon::MONDAY);
                    $endW = $dt->copy()->endOfWeek(Carbon::SUNDAY);
                    $gLabel = "Semana {$isoWeek} · {$isoYear} (" . $startW->format('d/m') . ' al ' . $endW->format('d/m/Y') . ')';
                    $gShort = "Sem {$isoWeek}/{$isoYear}";
                    break;
                case 'year':
                    $gKey = $dt->format('Y');
                    $gLabel = 'Año ' . $dt->format('Y');
                    $gShort = $dt->format('Y');
                    break;
                case 'month':
                default:
                    $gKey = $dt->format('Y-m');
                    $gLabel = $monthsEs[(int) $dt->month] . ' ' . $dt->format('Y');
                    $gShort = substr($monthsEs[(int) $dt->month], 0, 3) . ' ' . $dt->format('Y');
                    break;
            }

            if (!isset($groups[$gKey])) {
                $groups[$gKey] = [
                    'key' => $gKey,
                    'label' => $gLabel,
                    'short_label' => $gShort,
                    'total' => 0,
                    'urgentes_altas' => 0,
                    'abiertas' => 0,
                    'resueltas' => 0,
                    'pendiente_inmobiliaria' => 0,
                    'pendiente_propietario' => 0,
                    'evidencias' => 0,
                    'costo_estimado' => 0.0,
                    'items' => [],
                ];
            }

            $groups[$gKey]['total']++;
            if (in_array($nov->priority, ['alta', 'urgente'], true)) $groups[$gKey]['urgentes_altas']++;
            if (in_array($nov->status, ['abierta', 'en_seguimiento'], true)) $groups[$gKey]['abiertas']++;
            if (in_array($nov->status, ['resuelta', 'cerrada'], true)) $groups[$gKey]['resueltas']++;
            if ($nov->report_to_agency === 'Si' && !$nov->agency_sent_at) $groups[$gKey]['pendiente_inmobiliaria']++;
            if ($nov->report_to_owner === 'Si' && !$nov->owner_sent_at) $groups[$gKey]['pendiente_propietario']++;
            $groups[$gKey]['evidencias'] += $evCount;
            $groups[$gKey]['costo_estimado'] += $cost;
            $groups[$gKey]['items'][] = $nov;
        }

        krsort($groups);
        arsort($byCategory);

        return [
            'group_by' => $groupBy,
            'kpis' => $kpis,
            'groups' => array_values($groups),
            'by_category' => $byCategory,
            'items' => $items,
        ];
    }
}
