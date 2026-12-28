<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\CashReceipt;
use App\Models\Inventory;
use App\Models\LegalContract;
use App\Models\LegalDocumentTemplate;
use App\Models\SignatureAuditLog;
use App\Models\SignatureEnvelope;
use App\Models\SignatureSigner;
use App\Models\User;
use App\Services\CorporateSignatureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DigitalSignatureController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function ensureTables(): void
    {
        SignatureEnvelope::ensureSchemaReady();
        LegalContract::ensureSchemaReady();
        LegalDocumentTemplate::ensureSchemaReady();
        Inventory::ensureSchemaReady();
    }

    /**
     * Panel Central de Firmas Electrónicas (Ley 527 de 1999 · Decreto 2364 de 2012 · CGP Art. 244).
     */
    public function index(Request $request)
    {
        $this->ensureTables();

        if ($request->ajax()) {
            $showTrashed = $request->get('trashed') === '1';
            $query = ($showTrashed ? SignatureEnvelope::onlyTrashed() : SignatureEnvelope::query())
                ->with('signers');

            if ($request->filled('status') && $request->get('status') !== 'all') {
                $query->where('status', $request->get('status'));
            }
            if ($request->filled('document_type') && $request->get('document_type') !== 'all') {
                $query->where('document_type', $request->get('document_type'));
            }

            $query->latest('id');

            return DataTables::of($query)
                ->filter(function ($q) use ($request) {
                    $search = trim((string) data_get($request->all(), 'search.value', ''));
                    if ($search !== '') {
                        $like = '%' . $search . '%';
                        $q->where(function ($sub) use ($like) {
                            $sub->where('code', 'like', $like)
                                ->orWhere('title', 'like', $like)
                                ->orWhere('document_type', 'like', $like)
                                ->orWhere('status', 'like', $like);
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('code_col', function (SignatureEnvelope $row) {
                    $url = route('backoffice.juridica.firmas.show', $row->id);
                    $tm = $row->docTypeMeta();
                    return '<a href="' . $url . '" style="font-family:monospace;font-weight:800;font-size:12.5px;color:#0f172a;">' . e($row->code) . '</a>'
                        . '<div style="margin-top:4px;"><span style="display:inline-block;background:' . $tm['bg'] . ';color:' . $tm['color'] . ';padding:2px 8px;border-radius:999px;font-size:10.8px;font-weight:800;">' . e($tm['label']) . '</span></div>';
                })
                ->addColumn('title_col', function (SignatureEnvelope $row) {
                    $url = route('backoffice.juridica.firmas.show', $row->id);
                    $otp = $row->require_otp ? '<span style="background:#eff6ff;color:#1d4ed8;font-size:10px;font-weight:800;padding:1px 6px;border-radius:6px;margin-left:5px;">OTP</span>' : '';
                    return '<a href="' . $url . '" style="font-weight:700;color:#0f172a;font-size:13.2px;">' . e(Str::limit($row->title, 62)) . '</a>' . $otp
                        . '<div style="font-size:11px;color:#64748b;margin-top:2px;font-family:monospace;">SHA-256: ' . e(substr((string) ($row->final_hash ?: $row->document_hash), 0, 18)) . '…</div>';
                })
                ->addColumn('progress_col', function (SignatureEnvelope $row) {
                    $total = max(1, $row->totalSignersCount());
                    $signed = $row->signedCount();
                    $pct = (int) round(($signed / $total) * 100);
                    return '<div style="font-size:12px;font-weight:800;color:#0f172a;">' . $signed . ' / ' . $row->totalSignersCount() . ' firmantes (' . $pct . '%)</div>'
                        . '<div style="height:6px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin-top:4px;"><div style="height:100%;width:' . $pct . '%;background:#15803d;"></div></div>';
                })
                ->addColumn('dates_col', function (SignatureEnvelope $row) {
                    $c = $row->created_at ? $row->created_at->format('d/m/Y H:i') : '—';
                    $e = $row->completed_at
                        ? '<span style="color:#166534;font-weight:700;">Sellado: ' . $row->completed_at->format('d/m/Y') . '</span>'
                        : ($row->expires_at ? 'Vence: ' . $row->expires_at->format('d/m/Y') : 'Sin vencimiento');
                    return '<div style="font-size:11.5px;color:#334155;">' . $c . '</div><div style="font-size:11px;color:#64748b;margin-top:2px;">' . $e . '</div>';
                })
                ->addColumn('status_col', function (SignatureEnvelope $row) {
                    $meta = $row->statusMeta();
                    return '<span style="display:inline-block;background:' . $meta['bg'] . ';color:' . $meta['color'] . ';padding:4px 10px;border-radius:999px;font-size:11.2px;font-weight:800;">' . e($meta['label']) . '</span>';
                })
                ->addColumn('action', function (SignatureEnvelope $row) use ($showTrashed) {
                    if ($showTrashed) {
                        return '<button type="button" class="btn-small green darken-2 white-text btnRestoreEnvelope" data-id="' . $row->id . '">Restaurar</button>';
                    }
                    $showUrl = route('backoffice.juridica.firmas.show', $row->id);
                    $certUrl = route('backoffice.juridica.firmas.certificate', $row->id);
                    $verifyUrl = route('frontoffice.firma.verify', $row->code);
                    return '<div style="display:inline-flex;gap:5px;align-items:center;justify-content:center;">'
                        . '<a href="' . $showUrl . '" title="Gestionar sobre y enlaces de firma" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#dcfce7;color:#166534;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">visibility</i></a>'
                        . '<a href="' . $certUrl . '" target="_blank" title="Certificado Oficial de Firma y Auditoría" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#dbeafe;color:#1d4ed8;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">verified_user</i></a>'
                        . '<a href="' . $verifyUrl . '" target="_blank" title="Verificar validez pública QR" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#f3e8ff;color:#6d28d9;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">open_in_new</i></a>'
                        . '<button type="button" class="btnDeleteEnvelope" data-id="' . $row->id . '" data-code="' . e($row->code) . '" title="Mover a papelera" style="border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#fee2e2;color:#b91c1c;border-radius:8px;"><i class="material-icons" style="font-size:16px;">delete</i></button>'
                        . '</div>';
                })
                ->rawColumns(['code_col', 'title_col', 'progress_col', 'dates_col', 'status_col', 'action'])
                ->make(true);
        }

        $stats = [
            'total' => SignatureEnvelope::count(),
            'pendientes' => SignatureEnvelope::whereIn('status', ['pendiente', 'parcialmente_firmado'])->count(),
            'completados' => SignatureEnvelope::where('status', 'completado')->count(),
            'firmantes_ok' => SignatureSigner::where('status', 'firmado')->count(),
            'trashed' => SignatureEnvelope::onlyTrashed()->count(),
        ];

        return view('theme.backoffice.pages.juridica.firmas.index', [
            'stats' => $stats,
            'statusMeta' => SignatureEnvelope::STATUS_META,
            'docTypes' => SignatureEnvelope::DOC_TYPES,
            'managerSig' => CorporateSignatureService::payload(),
        ]);
    }

    /**
     * Guarda o actualiza la Firma Institucional Oficial del Gerente General (Fernando Pérez),
     * sincronizada automáticamente con Firmas Electrónicas, Carnets Corporativos y Recibos de Caja.
     */
    public function saveManagerSignature(Request $request)
    {
        CorporateSignatureService::save(
            $request->file('signature_file'),
            $request->input('signature_drawn'),
            $request->boolean('clear_signature'),
            $request->input('signer_title')
        );

        return redirect()
            ->route('backoffice.juridica.firmas.index')
            ->with('success', 'Firma oficial del Gerente General (Fernando Pérez) actualizada y sincronizada con Carnets Corporativos y Recibos de Caja.');
    }

    /**
     * Asistente de nuevo sobre de firma (integrado con Contrataciones, Inventarios, Modelos o Libre).
     */
    public function create(Request $request)
    {
        $this->ensureTables();

        $source = $request->get('source', 'contrato');
        $sourceId = (int) $request->get('id', 0);

        $prefill = [
            'document_type' => array_key_exists($source, SignatureEnvelope::DOC_TYPES) ? $source : 'libre',
            'signable_type' => null,
            'signable_id' => null,
            'title' => '',
            'document_html_snapshot' => '',
            'signers' => [],
        ];

        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $agName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
        $agRep = optional(optional($agency)->ceo)->fullname ?: 'Fernando Andrés Pérez Alarcón';
        $agEmail = optional($agency)->email ?: 'gerente@consultamisinmuebles.com';
        $agPhone = optional($agency)->phone ?: '3203052255';

        if ($source === 'contrato' && $sourceId > 0) {
            $c = LegalContract::withTrashed()->find($sourceId);
            if ($c) {
                $tMeta = $c->typeMeta();
                $parties = $c->partiesArray();
                $p1 = $parties['primary'] ?? [];
                $p2 = $parties['secondary'] ?? [];
                $gu = $parties['guarantor'] ?? [];

                $prefill['document_type'] = 'contrato';
                $prefill['signable_type'] = LegalContract::class;
                $prefill['signable_id'] = $c->id;
                $prefill['title'] = $c->code . ' · ' . $c->title;
                $prefill['document_html_snapshot'] = (string) ($c->rendered_html ?? '');

                $prefill['signers'][] = [
                    'role_label' => $p1['role'] ?? $tMeta['primary_role'],
                    'name' => $p1['name'] ?? '',
                    'doc_type' => $p1['doc_type'] ?? 'C.C.',
                    'doc_number' => $p1['doc_number'] ?? '',
                    'email' => $p1['email'] ?? '',
                    'phone' => $p1['phone'] ?? '',
                ];
                $hasSecondaryParty = !empty($p2['name']);
                if ($hasSecondaryParty || in_array($c->contract_type, ['venta', 'arriendo'], true)) {
                    $prefill['signers'][] = [
                        'role_label' => $p2['role'] ?? $tMeta['secondary_role'],
                        'name' => $p2['name'] ?? '',
                        'doc_type' => $p2['doc_type'] ?? 'C.C.',
                        'doc_number' => $p2['doc_number'] ?? '',
                        'email' => $p2['email'] ?? '',
                        'phone' => $p2['phone'] ?? '',
                    ];
                }
                if (!empty($gu['name'])) {
                    $prefill['signers'][] = [
                        'role_label' => 'Deudor Solidario / Codeudor',
                        'name' => $gu['name'],
                        'doc_type' => $gu['doc_type'] ?? 'C.C.',
                        'doc_number' => $gu['doc_number'] ?? '',
                        'email' => $gu['email'] ?? '',
                        'phone' => $gu['phone'] ?? '',
                    ];
                }
                $agencyRoleLabel = (in_array($c->contract_type, ['corretaje', 'avaluo'], true) || ($c->contract_type === 'servicios_profesionales' && !$hasSecondaryParty))
                    ? $tMeta['secondary_role']
                    : 'Agencia Inmobiliaria / Coordinación';
                $prefill['signers'][] = [
                    'role_label' => $agencyRoleLabel,
                    'name' => $agRep . ' (' . $agName . ')',
                    'doc_type' => 'NIT',
                    'doc_number' => optional($agency)->nit ?: '901.575.056-8',
                    'email' => $agEmail,
                    'phone' => $agPhone,
                ];
            }
        } elseif ($source === 'constancia' && $sourceId > 0) {
            \App\Models\LegalCertificate::ensureSchemaReady();
            $cert = \App\Models\LegalCertificate::withTrashed()->find($sourceId);
            if ($cert) {
                $tMeta = $cert->typeMeta();
                $sub = $cert->subjectArray();
                $prefill['document_type'] = 'constancia';
                $prefill['signable_type'] = \App\Models\LegalCertificate::class;
                $prefill['signable_id'] = $cert->id;
                $prefill['title'] = $cert->code . ' · ' . $cert->title;
                $prefill['document_html_snapshot'] = (string) ($cert->body_html ?? '');
                $prefill['signers'] = [
                    [
                        'role_label' => $cert->signer_title ?: 'Gerente General / Emisor',
                        'name' => $cert->signer_name ?: $agRep,
                        'doc_type' => 'NIT',
                        'doc_number' => optional($agency)->nit ?: '901.575.056-8',
                        'email' => $agEmail,
                        'phone' => $agPhone,
                    ],
                ];
                if (!empty($sub['name'])) {
                    $prefill['signers'][] = [
                        'role_label' => $sub['role'] ?? $tMeta['subject_role'],
                        'name' => $sub['name'] ?? '',
                        'doc_type' => $sub['doc_type'] ?? 'C.C.',
                        'doc_number' => $sub['doc_number'] ?? '',
                        'email' => $sub['email'] ?? '',
                        'phone' => $sub['phone'] ?? '',
                    ];
                }
            }
        } elseif ($source === 'inventario' && $sourceId > 0) {
            $inv = Inventory::withTrashed()->find($sourceId);
            if ($inv) {
                $parties = $inv->partiesArray();
                $prefill['document_type'] = 'inventario';
                $prefill['signable_type'] = Inventory::class;
                $prefill['signable_id'] = $inv->id;
                $prefill['title'] = 'Acta de Inventario ' . $inv->code . ' · ' . ($inv->property_name ?: $inv->name);
                $m = $inv->summaryMetrics();
                $prefill['document_html_snapshot'] = '<h3 style="text-align:center;">ACTA OFICIAL DE INVENTARIO DE INMUEBLE · ' . e($inv->code) . '</h3>'
                    . '<p><strong>Inmueble:</strong> ' . e($inv->property_name ?: $inv->name) . ' (Código: ' . e($inv->property_code ?: '—') . ') · <strong>Dirección:</strong> ' . e($inv->property_address ?: '—') . '</p>'
                    . '<p><strong>Fecha Inicial:</strong> ' . e($inv->initial_date ?: '—') . ' · <strong>Fecha Final:</strong> ' . e($inv->final_date ?: 'Pendiente') . '</p>'
                    . '<p><strong>Resumen verificado:</strong> ' . $m['enabled_spaces'] . ' espacios inspeccionados · ' . $m['total_items'] . ' ítems detallados (Entrega Inicial: B=' . $m['init_b'] . ', R=' . $m['init_r'] . ', M=' . $m['init_m'] . '). Huella SHA-256 del acta: <code>' . e($inv->verification_hash) . '</code>.</p>'
                    . '<p>' . nl2br(e($inv->legalClause())) . '</p>';

                $prefill['signers'] = [
                    [
                        'role_label' => 'Entrega en Representación del Arrendador',
                        'name' => $parties['landlord']['name'] ?? ($parties['owner']['name'] ?? ''),
                        'doc_type' => 'C.C.',
                        'doc_number' => $parties['landlord']['doc_number'] ?? '',
                        'email' => $parties['landlord']['email'] ?? '',
                        'phone' => $parties['landlord']['phone'] ?? '',
                    ],
                    [
                        'role_label' => 'Recibe en Representación de los Arrendatarios',
                        'name' => $parties['tenant']['name'] ?? '',
                        'doc_type' => 'C.C.',
                        'doc_number' => $parties['tenant']['doc_number'] ?? '',
                        'email' => $parties['tenant']['email'] ?? '',
                        'phone' => $parties['tenant']['phone'] ?? '',
                    ],
                    [
                        'role_label' => 'Recibe el Inmueble por la Agencia Inmobiliaria',
                        'name' => $parties['agency_receiver']['name'] ?? $agRep,
                        'doc_type' => 'C.C.',
                        'doc_number' => $parties['agency_receiver']['doc_number'] ?? '',
                        'email' => $agEmail,
                        'phone' => $agPhone,
                    ],
                    [
                        'role_label' => 'Entrega el Inmueble a la Agencia Inmobiliaria',
                        'name' => $parties['agency_deliverer']['name'] ?? '',
                        'doc_type' => 'C.C.',
                        'doc_number' => $parties['agency_deliverer']['doc_number'] ?? '',
                        'email' => '',
                        'phone' => '',
                    ],
                ];
            }
        } elseif ($source === 'recibo_caja' && $sourceId > 0) {
            $rc = CashReceipt::withTrashed()->find($sourceId);
            if ($rc) {
                $rcNum = str_pad((string) $rc->id, 5, '0', STR_PAD_LEFT);
                $prefill['document_type'] = 'recibo_caja';
                $prefill['signable_type'] = CashReceipt::class;
                $prefill['signable_id'] = $rc->id;
                $prefill['title'] = 'Recibo de Caja N.° ' . $rcNum . ' · ' . $rc->received_from;
                $prefill['document_html_snapshot'] = '<h3 style="text-align:center;">RECIBO DE CAJA OFICIAL N.° ' . e($rcNum) . ' · ' . e($agName) . '</h3>'
                    . '<p><strong>NIT:</strong> 901.575.056-8 · <strong>Fecha:</strong> ' . e((string) $rc->date) . '</p>'
                    . '<p><strong>Recibí de:</strong> ' . e($rc->received_from) . ' · <strong>C.C. / NIT:</strong> ' . e($rc->document_number) . '</p>'
                    . '<p><strong>Por concepto de:</strong> ' . e($rc->concept) . '</p>'
                    . '<p><strong>Total:</strong> $ ' . number_format((float) $rc->total, 0, ',', '.')
                    . ' &nbsp;|&nbsp; <strong>Abono recibido:</strong> $ ' . number_format((float) $rc->payment, 0, ',', '.')
                    . ' &nbsp;|&nbsp; <strong>Saldo pendiente:</strong> $ ' . number_format((float) $rc->balance, 0, ',', '.') . '</p>'
                    . '<p style="font-size:12px;color:#475569;">Soporte contable y comprobante de pago expedido por Consulta Mis Inmuebles S.A.S. con firma autorizada del Gerente General (Fernando Pérez) y validación electrónica Ley 527 de 1999.</p>';

                $prefill['signers'] = [
                    [
                        'role_label' => 'Pagador / Cliente (Recibí Conforme)',
                        'name' => (string) $rc->received_from,
                        'doc_type' => 'C.C.',
                        'doc_number' => (string) $rc->document_number,
                        'email' => '',
                        'phone' => '',
                    ],
                    [
                        'role_label' => 'Gerente General · Recibido por Inmobiliaria',
                        'name' => CorporateSignatureService::MANAGER_NAME . ' (' . $agName . ')',
                        'doc_type' => 'NIT',
                        'doc_number' => '901.575.056-8',
                        'email' => $agEmail,
                        'phone' => $agPhone,
                    ],
                ];
            }
        } elseif ($source === 'modelo' && $sourceId > 0) {
            $tpl = LegalDocumentTemplate::withTrashed()->find($sourceId);
            if ($tpl) {
                $prefill['document_type'] = 'modelo';
                $prefill['signable_type'] = LegalDocumentTemplate::class;
                $prefill['signable_id'] = $tpl->id;
                $prefill['title'] = $tpl->code . ' · ' . $tpl->title;
                $prefill['document_html_snapshot'] = (string) ($tpl->body_html ?? '');
            }
        }

        if (empty($prefill['signers'])) {
            $prefill['signers'] = [
                ['role_label' => 'Parte Principal / Propietario', 'name' => '', 'doc_type' => 'C.C.', 'doc_number' => '', 'email' => '', 'phone' => ''],
                ['role_label' => 'Contraparte / Cliente', 'name' => '', 'doc_type' => 'C.C.', 'doc_number' => '', 'email' => '', 'phone' => ''],
            ];
        }

        return view('theme.backoffice.pages.juridica.firmas.create', [
            'prefill' => $prefill,
            'contracts' => LegalContract::latest('id')->limit(150)->get(['id', 'code', 'title']),
            'inventories' => Inventory::latest('id')->limit(150)->get(['id', 'code', 'name', 'property_name']),
            'cashReceipts' => CashReceipt::latest('id')->limit(150)->get(['id', 'received_from', 'concept', 'payment', 'date']),
            'users' => User::orderBy('fullname')->limit(400)->get(['id', 'name', 'last_name', 'fullname', 'document', 'email', 'phone']),
            'docTypes' => SignatureEnvelope::DOC_TYPES,
        ]);
    }

    /**
     * Crea el sobre de firma electrónica, genera tokens individuales y sella el hash SHA-256 inicial.
     */
    public function store(Request $request)
    {
        $this->ensureTables();

        $validated = $request->validate([
            'title' => 'required|string|max:250',
            'document_type' => 'required|in:contrato,constancia,inventario,recibo_caja,modelo,libre',
            'signable_type' => 'nullable|string|max:120',
            'signable_id' => 'nullable|integer',
            'document_html_snapshot' => 'nullable|string',
            'message' => 'nullable|string|max:1000',
            'expires_days' => 'nullable|integer|min:1|max:180',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'signers' => 'required|array|min:1',
            'signers.*.role_label' => 'required|string|max:120',
            'signers.*.name' => 'required|string|max:180',
            'signers.*.doc_type' => 'nullable|string|max:30',
            'signers.*.doc_number' => 'nullable|string|max:60',
            'signers.*.email' => 'nullable|email|max:180',
            'signers.*.phone' => 'nullable|string|max:40',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment') && $request->file('attachment')->isValid()) {
            $dir = public_path('archives/juridica/firmas');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('attachment');
            $fname = 'firma-' . time() . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $fname);
            $attachmentPath = 'archives/juridica/firmas/' . $fname;
        }

        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $days = (int) ($validated['expires_days'] ?? 15);

        $envelope = new SignatureEnvelope([
            'code' => SignatureEnvelope::generateCode(),
            'title' => trim($validated['title']),
            'document_type' => $validated['document_type'],
            'signable_type' => $validated['signable_type'] ?: null,
            'signable_id' => $validated['signable_id'] ?: null,
            'agency_id' => optional($agency)->id,
            'document_html_snapshot' => $validated['document_html_snapshot'] ?? null,
            'attachment_path' => $attachmentPath,
            'require_otp' => $request->boolean('require_otp'),
            'status' => 'pendiente',
            'message' => $validated['message'] ?? null,
            'expires_at' => now()->addDays($days),
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);
        $envelope->computeDocumentHash();
        $envelope->save();

        $order = 1;
        foreach ($validated['signers'] as $s) {
            if (trim((string) ($s['name'] ?? '')) === '') continue;
            SignatureSigner::create([
                'envelope_id' => $envelope->id,
                'signing_order' => $order++,
                'role_label' => trim($s['role_label']),
                'name' => trim($s['name']),
                'doc_type' => trim((string) ($s['doc_type'] ?? 'C.C.')) ?: 'C.C.',
                'doc_number' => trim((string) ($s['doc_number'] ?? '')) ?: null,
                'email' => trim((string) ($s['email'] ?? '')) ?: null,
                'phone' => trim((string) ($s['phone'] ?? '')) ?: null,
                'token' => SignatureSigner::generateToken(),
                'status' => 'pendiente',
            ]);
        }

        SignatureAuditLog::record(
            $envelope->id,
            'sobre_creado',
            'Sobre de firma electrónica creado por ' . (optional(auth()->user())->fullname ?: 'Administrador') . ' con ' . ($order - 1) . ' firmante(s). Hash documento: ' . $envelope->document_hash
        );

        // Actualizar estado del documento origen si aplica
        if ($envelope->signable_type === LegalContract::class && $envelope->signable_id) {
            LegalContract::where('id', $envelope->signable_id)->whereIn('status', ['borrador', 'en_revision'])->update(['status' => 'enviado_firma']);
        } elseif ($envelope->signable_type === Inventory::class && $envelope->signable_id) {
            Inventory::where('id', $envelope->signable_id)->whereIn('status', ['borrador', 'entrega_inicial'])->update(['status' => 'en_firma']);
        }

        return redirect()
            ->route('backoffice.juridica.firmas.show', $envelope->id)
            ->with('success', 'Sobre de firma ' . $envelope->code . ' creado. Envía los enlaces seguros por WhatsApp o correo a cada firmante.');
    }

    /**
     * Expediente forense del sobre de firma electrónica.
     */
    public function show($id)
    {
        $this->ensureTables();

        $envelope = SignatureEnvelope::withTrashed()
            ->with(['signers', 'auditLogs.signer', 'agency'])
            ->findOrFail($id);

        $qrSvg = $this->generateVerifyQr($envelope);

        return view('theme.backoffice.pages.juridica.firmas.show', [
            'envelope' => $envelope,
            'qrSvg' => $qrSvg,
        ]);
    }

    /**
     * Envía invitación formal por correo electrónico al firmante.
     */
    public function sendEmailInvite($envelopeId, $signerId)
    {
        $this->ensureTables();
        $envelope = SignatureEnvelope::findOrFail($envelopeId);
        $signer = SignatureSigner::where('envelope_id', $envelope->id)->findOrFail($signerId);

        if (empty($signer->email)) {
            return response()->json(['success' => false, 'message' => 'Este firmante no tiene correo electrónico registrado.'], 422);
        }

        $signUrl = $signer->publicSigningUrl();
        $body = "Hola {$signer->name},\n\n"
            . "Consulta Mis Inmuebles S.A.S. (NIT 901.575.056-8) te invita a revisar y firmar electrónicamente el documento:\n"
            . "Documento: {$envelope->title}\n"
            . "Radicado: {$envelope->code}\n"
            . "Calidad / Rol: {$signer->role_label}\n"
            . ($envelope->message ? "\nMensaje: {$envelope->message}\n" : '')
            . "\nEnlace personal y seguro de firma electrónica (Ley 527 de 1999 y Decreto 2364 de 2012):\n"
            . $signUrl . "\n\n"
            . "Atentamente,\nConsulta Mis Inmuebles S.A.S.\nWhatsApp: +57 320 305 2255";

        try {
            Mail::raw($body, function ($msg) use ($signer, $envelope) {
                $msg->to($signer->email, $signer->name)
                    ->subject('Solicitud de Firma Electrónica · ' . $envelope->code . ' · Consulta Mis Inmuebles');
            });
            SignatureAuditLog::record($envelope->id, 'invitacion_enviada', 'Invitación enviada por correo electrónico a ' . $signer->email, $signer->id);
            return response()->json(['success' => true, 'message' => 'Invitación enviada correctamente a ' . $signer->email]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'No se pudo enviar el correo (' . Str::limit($e->getMessage(), 90) . '). Puedes compartir el enlace por WhatsApp o copiarlo directamente.'], 500);
        }
    }

    /**
     * Certificado Oficial de Firma Electrónica y Evidencia Forense (Papelería Corporativa + Marca de Agua + QR).
     */
    public function certificate($id)
    {
        $this->ensureTables();
        $envelope = SignatureEnvelope::withTrashed()
            ->with(['signers', 'auditLogs.signer', 'agency'])
            ->findOrFail($id);

        SignatureAuditLog::record($envelope->id, 'certificado_visualizado', 'Certificado oficial de firma electrónica consultado/impreso.');

        return view('theme.backoffice.pages.juridica.firmas.certificate', [
            'envelope' => $envelope,
            'agency' => $envelope->agency ?: Agency::where('active', 'Si')->orWhere('id', 1)->first(),
            'qrSvg' => $this->generateVerifyQr($envelope),
        ]);
    }

    public function cancel($id)
    {
        $this->ensureTables();
        $envelope = SignatureEnvelope::findOrFail($id);
        $envelope->status = 'anulado';
        $envelope->updated_by = auth()->id();
        $envelope->save();

        SignatureAuditLog::record($envelope->id, 'sobre_anulado', 'Sobre de firma anulado desde administración.');

        return response()->json(['success' => true, 'message' => 'Sobre de firma anulado correctamente.']);
    }

    public function destroy($id)
    {
        $this->ensureTables();
        $envelope = SignatureEnvelope::findOrFail($id);
        $envelope->delete();
        return response()->json(['success' => true, 'message' => 'Sobre enviado a la papelera.']);
    }

    public function restoreAjax($id)
    {
        $this->ensureTables();
        $envelope = SignatureEnvelope::onlyTrashed()->findOrFail($id);
        $envelope->restore();
        return response()->json(['success' => true, 'message' => 'Sobre restaurado correctamente.']);
    }

    protected function generateVerifyQr(SignatureEnvelope $envelope): ?string
    {
        try {
            if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                $url = route('frontoffice.firma.verify', $envelope->code);
                return (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(86)->margin(1)->generate($url);
            }
        } catch (\Throwable $e) {
        }
        return null;
    }
}
