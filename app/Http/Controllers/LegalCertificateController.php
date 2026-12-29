<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Inventory;
use App\Models\LegalCertificate;
use App\Models\LegalContract;
use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\PropertyPublicService;
use App\Models\SignatureEnvelope;
use App\Models\User;
use App\Services\CorporateSignatureService;
use App\Services\LegalCertificateComposer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class LegalCertificateController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified'])->except(['verifyPublic']);
    }

    protected function ensureTables(): void
    {
        LegalCertificate::ensureSchemaReady();
        SignatureEnvelope::ensureSchemaReady();
    }

    /**
     * Panel principal de Constancias, Certificados y Paz y Salvos.
     */
    public function index(Request $request)
    {
        $this->ensureTables();

        if ($request->ajax()) {
            $showTrashed = $request->get('trashed') === '1';
            $query = ($showTrashed ? LegalCertificate::onlyTrashed() : LegalCertificate::query())
                ->with(['property', 'contract']);

            if ($request->filled('certificate_type') && $request->get('certificate_type') !== 'all') {
                $query->where('certificate_type', $request->get('certificate_type'));
            }
            if ($request->filled('has_ph') && $request->get('has_ph') !== 'all') {
                $query->where('has_ph', $request->get('has_ph'));
            }
            if ($request->filled('status') && $request->get('status') !== 'all') {
                $query->where('status', $request->get('status'));
            }

            $query->latest('id');

            return DataTables::of($query)
                ->filter(function ($q) use ($request) {
                    $search = trim((string) data_get($request->all(), 'search.value', ''));
                    if ($search !== '') {
                        $like = '%' . $search . '%';
                        $q->where(function ($sub) use ($like) {
                            $sub->where('code', 'like', $like)
                                ->orWhere('verification_code', 'like', $like)
                                ->orWhere('title', 'like', $like)
                                ->orWhere('directed_to', 'like', $like)
                                ->orWhere('subject_json', 'like', $like)
                                ->orWhere('property_json', 'like', $like);
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('code_col', function (LegalCertificate $row) {
                    $tMeta = $row->typeMeta();
                    $showUrl = route('backoffice.juridica.constancias.show', $row->id);
                    $phChip = $row->has_ph === 'Si'
                        ? '<span style="display:inline-block;background:#e0f2fe;color:#0369a1;padding:1px 7px;border-radius:999px;font-size:10px;font-weight:800;margin-left:4px;">Con P.H.</span>'
                        : '<span style="display:inline-block;background:#f1f5f9;color:#475569;padding:1px 7px;border-radius:999px;font-size:10px;font-weight:700;margin-left:4px;">Sin P.H.</span>';
                    return '<a href="' . $showUrl . '" style="font-family:monospace;font-weight:800;font-size:12px;color:#0f172a;">' . e($row->code) . '</a>'
                        . '<div style="margin-top:4px;"><span style="display:inline-block;background:' . $tMeta['bg'] . ';color:' . $tMeta['color'] . ';padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:800;">'
                        . e($tMeta['short']) . '</span>' . $phChip . '</div>';
                })
                ->addColumn('title_col', function (LegalCertificate $row) {
                    $showUrl = route('backoffice.juridica.constancias.show', $row->id);
                    $pArr = $row->propertyArray();
                    $propAddr = $pArr['address'] ?? optional($row->property)->address ?? '';
                    $propLine = $propAddr !== ''
                        ? '<div style="font-size:11.5px;color:#15803d;font-weight:700;margin-top:3px;">Inmueble: ' . e(Str::limit($propAddr, 55)) . '</div>'
                        : '';
                    $dirLine = $row->directed_to
                        ? '<div style="font-size:11px;color:#64748b;margin-top:2px;">Dirigida a: ' . e(Str::limit($row->directed_to, 50)) . '</div>'
                        : '';
                    return '<a href="' . $showUrl . '" style="font-weight:700;color:#0f172a;font-size:13.2px;">' . e($row->title) . '</a>' . $propLine . $dirLine;
                })
                ->addColumn('subject_col', function (LegalCertificate $row) {
                    $sub = $row->subjectArray();
                    $cod = $row->coDebtorArray();
                    $html = '<div style="font-size:12.3px;font-weight:700;color:#0f172a;">' . e(Str::limit($sub['name'] ?? 'Sin definir', 34)) . '</div>';
                    if (!empty($sub['doc_number'])) {
                        $html .= '<div style="font-size:11px;color:#64748b;">' . e(($sub['doc_type'] ?? 'C.C.') . ' ' . $sub['doc_number']) . '</div>';
                    }
                    if (!empty($cod['name'])) {
                        $html .= '<div style="font-size:10.8px;color:#92400e;margin-top:2px;">Codeudor: ' . e(Str::limit($cod['name'], 28)) . '</div>';
                    }
                    return $html;
                })
                ->addColumn('date_col', function (LegalCertificate $row) {
                    $iss = $row->issued_date ? date('d/m/Y', strtotime($row->issued_date)) : '—';
                    $val = $row->valid_until ? date('d/m/Y', strtotime($row->valid_until)) : 'Sin límite';
                    return '<div style="font-size:12px;color:#0f172a;"><strong>' . $iss . '</strong></div>'
                        . '<div style="font-size:10.8px;color:#64748b;margin-top:2px;">Vig.: ' . $val . '</div>';
                })
                ->addColumn('status_col', function (LegalCertificate $row) {
                    $st = $row->statusMeta();
                    return '<span style="display:inline-block;background:' . $st['bg'] . ';color:' . $st['color'] . ';padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;">'
                        . e($st['label']) . '</span>'
                        . '<div style="font-family:monospace;font-size:10px;color:#64748b;margin-top:3px;">' . e($row->verification_code) . '</div>';
                })
                ->addColumn('action', function (LegalCertificate $row) use ($showTrashed) {
                    if ($showTrashed) {
                        return '<button type="button" class="btn-small green darken-2 white-text btnRestoreCert" data-id="' . $row->id . '" style="border-radius:8px;padding:0 10px;text-transform:none;">Restaurar</button>';
                    }
                    $showUrl = route('backoffice.juridica.constancias.show', $row->id);
                    $editUrl = route('backoffice.juridica.constancias.edit', $row->id);
                    $printUrl = route('backoffice.juridica.constancias.print', $row->id);
                    $wordUrl = route('backoffice.juridica.constancias.word', $row->id);

                    return '<div style="display:inline-flex;gap:5px;align-items:center;justify-content:center;">'
                        . '<a href="' . $showUrl . '" title="Ver expediente y QR" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#dcfce7;color:#166534;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">visibility</i></a>'
                        . '<a href="' . $editUrl . '" title="Editar constancia" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#dbeafe;color:#1d4ed8;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">edit</i></a>'
                        . '<a href="' . $printUrl . '" target="_blank" title="Imprimir / PDF Oficial" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#f1f5f9;color:#0f172a;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">print</i></a>'
                        . '<a href="' . $wordUrl . '" title="Descargar Word (.doc)" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#ede9fe;color:#5b21b6;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">description</i></a>'
                        . '<button type="button" class="btnDeleteCert" data-id="' . $row->id . '" data-code="' . e($row->code) . '" title="Enviar a papelera" style="border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#fee2e2;color:#b91c1c;border-radius:8px;"><i class="material-icons" style="font-size:16px;">delete</i></button>'
                        . '</div>';
                })
                ->rawColumns(['code_col', 'title_col', 'subject_col', 'date_col', 'status_col', 'action'])
                ->make(true);
        }

        $stats = [
            'total' => LegalCertificate::count(),
            'emitido' => LegalCertificate::where('status', 'emitido')->count(),
            'paz_salvos' => LegalCertificate::whereIn('certificate_type', ['paz_salvo_arriendo_sin_ph', 'paz_salvo_arriendo_con_ph', 'paz_salvo_administracion_ph', 'paz_salvo_honorarios_servicio'])->count(),
            'con_ph' => LegalCertificate::where('has_ph', 'Si')->count(),
            'sin_ph' => LegalCertificate::where('has_ph', 'No')->count(),
            'trashed' => LegalCertificate::onlyTrashed()->count(),
        ];

        $groupedTypes = [];
        foreach (LegalCertificate::TYPES as $key => $meta) {
            $groupedTypes[$meta['group']][$key] = $meta;
        }

        return view('theme.backoffice.pages.juridica.constancias.index', [
            'stats' => $stats,
            'types' => LegalCertificate::TYPES,
            'groupedTypes' => $groupedTypes,
            'statusMeta' => LegalCertificate::STATUS_META,
            'initialType' => $request->get('type', 'all'),
        ]);
    }

    /**
     * Asistente de generación de Constancias y Paz y Salvos (con auto-relleno por inmueble/contrato/inventario/usuario).
     */
    public function create(Request $request)
    {
        $this->ensureTables();

        $type = (string) $request->get('type', 'paz_salvo_arriendo_sin_ph');
        if (!array_key_exists($type, LegalCertificate::TYPES)) {
            $type = 'paz_salvo_arriendo_sin_ph';
        }
        $meta = LegalCertificate::TYPES[$type];
        $hasPh = $meta['default_ph'] ?? 'No';

        $propertyId = $request->filled('property_id') ? (int) $request->get('property_id') : null;
        $copropiedadId = $request->filled('copropiedad_id') ? (int) $request->get('copropiedad_id') : null;
        $contractId = $request->filled('contract_id') ? (int) $request->get('contract_id') : null;
        $inventoryId = $request->filled('inventory_id') ? (int) $request->get('inventory_id') : null;
        $subjectUserId = $request->filled('user_id') ? (int) $request->get('user_id') : null;

        $subject = [];
        $coDebtor = [];
        $owner = [];
        $propArr = [];
        $details = [];
        $checklist = [
            'canons_ok' => true,
            'services_ok' => true,
            'inventory_ok' => true,
            'keys_ok' => true,
            'policy_ok' => true,
            'ph_admin_ok' => ($hasPh === 'Si'),
            'ph_fines_ok' => ($hasPh === 'Si'),
            'public_services' => [],
        ];

        // Pre-llenado desde Contrato Jurídico si viene ?contract_id=
        if ($contractId) {
            $ctr = LegalContract::withTrashed()->find($contractId);
            if ($ctr) {
                $parties = $ctr->partiesArray();
                $fin = $ctr->financialArray();
                if (!$propertyId && $ctr->property_id) {
                    $propertyId = (int) $ctr->property_id;
                }
                if (!empty($parties['secondary'])) {
                    $subject = $parties['secondary'];
                }
                if (!empty($parties['primary'])) {
                    $owner = $parties['primary'];
                }
                if (!empty($parties['guarantor'])) {
                    $coDebtor = $parties['guarantor'];
                }
                if (!$subjectUserId && $ctr->secondary_party_user_id) {
                    $subjectUserId = (int) $ctr->secondary_party_user_id;
                }
                $details['contract_code'] = $ctr->code;
                $details['monthly_canon'] = (float) $ctr->amount;
                $details['period_from'] = $ctr->start_date;
                $details['period_to'] = $ctr->end_date ?: date('Y-m-d');
                $details['destinacion'] = $fin['destinacion'] ?? 'Vivienda Urbana (Ley 820 de 2003)';
                $details['service_name'] = $fin['service_name'] ?? $ctr->title;
                $details['commission_amount'] = (float) $ctr->commission_amount;
                if (!empty($fin['admin_fee']) && (float) $fin['admin_fee'] > 0 && $type === 'paz_salvo_arriendo_sin_ph') {
                    $type = 'paz_salvo_arriendo_con_ph';
                    $meta = LegalCertificate::TYPES[$type];
                    $hasPh = 'Si';
                    $checklist['ph_admin_ok'] = true;
                    $checklist['ph_fines_ok'] = true;
                }
            }
        }

        // Pre-llenado desde Inventario si viene ?inventory_id=
        if ($inventoryId) {
            $inv = Inventory::withTrashed()->find($inventoryId);
            if ($inv) {
                $details['inventory_code'] = $inv->code;
                if (!$propertyId && $inv->property_id) {
                    $propertyId = (int) $inv->property_id;
                }
            }
        }

        // Pre-llenado desde Inmueble + Servicios Públicos Domiciliarios
        if ($propertyId) {
            $prop = Property::with(['category', 'stratum', 'city', 'state'])->find($propertyId);
            if ($prop) {
                $propArr = $this->extractPropertySnapshot($prop);
                $checklist['public_services'] = $this->loadPropertyPublicServices($prop->id);
                if ((float) ($prop->administration_price ?? 0) > 0 || !empty($propArr['ph_name'])) {
                    if ($type === 'paz_salvo_arriendo_sin_ph') {
                        $type = 'paz_salvo_arriendo_con_ph';
                        $meta = LegalCertificate::TYPES[$type];
                    }
                    $hasPh = 'Si';
                    $checklist['ph_admin_ok'] = true;
                    $checklist['ph_fines_ok'] = true;
                }
                if (empty($details['monthly_canon']) && (float) ($prop->rental_price ?? 0) > 0) {
                    $details['monthly_canon'] = (float) $prop->rental_price;
                }
                if (empty($subject) && $prop->tenant_id) {
                    $subjectUserId = (int) $prop->tenant_id;
                }
            }
        }

        // Pre-llenado directo desde Copropiedad P.H. (?copropiedad_id=)
        if ($copropiedadId) {
            \App\Models\Complex::ensureSchemaReady();
            $cop = \App\Models\Complex::with(['city', 'state'])->find($copropiedadId);
            if ($cop) {
                $propArr['copropiedad_id'] = $cop->id;
                $propArr['ph_name'] = $cop->complex_name;
                $propArr['ph_nit'] = (string) ($cop->nit ?? '');
                $propArr['ph_admin_name'] = (string) ($cop->admin_name ?? '');
                if (empty($propArr['city']) && optional($cop->city)->city_name) {
                    $propArr['city'] = $cop->city->city_name;
                }
                if (empty($propArr['state']) && optional($cop->state)->state_name) {
                    $propArr['state'] = $cop->state->state_name;
                }
                $hasPh = 'Si';
                $checklist['ph_admin_ok'] = true;
                $checklist['ph_fines_ok'] = true;
            }
        }

        if ($subjectUserId && empty($subject['name'])) {
            $u = User::with('typedocument')->find($subjectUserId);
            if ($u) {
                $subject = [
                    'name' => trim((string) ($u->fullname ?: trim($u->name . ' ' . $u->last_name))),
                    'doc_type' => optional($u->typedocument)->prefix ?: 'C.C.',
                    'doc_number' => (string) ($u->document ?? ''),
                    'phone' => (string) ($u->phone ?? ''),
                    'email' => (string) ($u->email ?? ''),
                ];
            }
        }

        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $corpSig = CorporateSignatureService::load();

        $certificate = new LegalCertificate([
            'certificate_type' => $type,
            'has_ph' => $hasPh,
            'title' => $meta['label'],
            'directed_to' => 'A QUIEN INTERESE',
            'city_issued' => optional(optional($agency)->city)->city_name ?: 'Ibagué',
            'issued_date' => date('Y-m-d'),
            'valid_until' => date('Y-m-d', strtotime('+30 days')),
            'agency_id' => optional($agency)->id,
            'property_id' => $propertyId,
            'contract_id' => $contractId,
            'inventory_id' => $inventoryId,
            'subject_user_id' => $subjectUserId,
            'subject_json' => json_encode($subject, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'co_debtor_json' => json_encode($coDebtor, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'owner_json' => json_encode($owner, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'property_json' => json_encode($propArr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'checklist_json' => json_encode($checklist, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'details_json' => json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'legal_basis' => $meta['law'],
            'include_manager_signature' => 'Si',
            'signer_name' => $corpSig['signer_name'] ?: CorporateSignatureService::MANAGER_NAME,
            'signer_title' => $corpSig['signer_title'] ?: CorporateSignatureService::MANAGER_TITLE,
            'status' => 'emitido',
        ]);

        return view('theme.backoffice.pages.juridica.constancias.create', array_merge(
            ['certificate' => $certificate],
            $this->formLookups()
        ));
    }

    /**
     * Guarda una nueva constancia/paz y salvo y genera código QR y SHA-256.
     */
    public function store(Request $request)
    {
        $this->ensureTables();
        $validated = $this->validateCertificate($request);

        $cert = new LegalCertificate();
        $cert->code = LegalCertificate::generateCode($validated['certificate_type']);
        $cert->verification_code = LegalCertificate::generateVerificationCode();
        $cert->created_by = auth()->id();

        $this->hydrateAndSave($cert, $request, $validated);

        return redirect()
            ->route('backoffice.juridica.constancias.show', $cert->id)
            ->with('success', 'Constancia ' . $cert->code . ' emitida y registrada con verificación QR (' . $cert->verification_code . ').');
    }

    /**
     * Expediente ejecutivo de la constancia con PDF, Word, Firma Electrónica y QR.
     */
    public function show($id)
    {
        $this->ensureTables();

        $cert = LegalCertificate::withTrashed()
            ->with(['agency', 'property', 'contract', 'inventory', 'subjectUser', 'coDebtorUser', 'ownerUser'])
            ->findOrFail($id);

        $qrSvg = $this->generateQrSvg($cert->publicVerifyUrl(), 96);

        try {
            $envelopes = $cert->signatureEnvelopes()->with('signers')->get();
        } catch (\Throwable $e) {
            $envelopes = collect();
        }

        return view('theme.backoffice.pages.juridica.constancias.show', [
            'certificate' => $cert,
            'types' => LegalCertificate::TYPES,
            'statusMeta' => LegalCertificate::STATUS_META,
            'envelopes' => $envelopes,
            'qrSvg' => $qrSvg,
        ]);
    }

    /**
     * Edición de constancia existente.
     */
    public function edit($id)
    {
        $this->ensureTables();

        $cert = LegalCertificate::withTrashed()->findOrFail($id);

        return view('theme.backoffice.pages.juridica.constancias.edit', array_merge(
            ['certificate' => $cert],
            $this->formLookups()
        ));
    }

    /**
     * Actualiza la constancia y refresca su sello de integridad SHA-256.
     */
    public function update(Request $request, $id)
    {
        $this->ensureTables();

        $cert = LegalCertificate::withTrashed()->findOrFail($id);
        $validated = $this->validateCertificate($request);

        $this->hydrateAndSave($cert, $request, $validated);

        return redirect()
            ->route('backoffice.juridica.constancias.show', $cert->id)
            ->with('success', 'Constancia ' . $cert->code . ' actualizada correctamente.');
    }

    /**
     * AJAX: Compila en vivo el texto jurídico oficial con los datos actuales del formulario.
     */
    public function compileAjax(Request $request)
    {
        $this->ensureTables();

        $type = (string) $request->input('certificate_type', 'paz_salvo_arriendo_sin_ph');
        $meta = LegalCertificate::TYPES[$type] ?? LegalCertificate::TYPES['constancia_personalizada'];
        $agencyId = $request->input('agency_id');
        $agency = $agencyId ? Agency::find($agencyId) : Agency::where('active', 'Si')->orWhere('id', 1)->first();

        $chk = $request->input('checklist', []);
        if (!is_array($chk)) $chk = [];
        $propId = (int) $request->input('property_id', 0);
        if ($propId > 0 && empty($chk['public_services'])) {
            $chk['public_services'] = $this->loadPropertyPublicServices($propId);
        }

        $html = LegalCertificateComposer::compileHtml([
            'code' => $request->input('code') ?: LegalCertificate::generateCode($type),
            'certificate_type' => $type,
            'has_ph' => $request->input('has_ph', $meta['default_ph'] ?? 'No'),
            'title' => $request->input('title') ?: $meta['label'],
            'directed_to' => $request->input('directed_to') ?: 'A QUIEN INTERESE',
            'city_issued' => $request->input('city_issued') ?: 'Ibagué',
            'issued_date' => $request->input('issued_date') ?: date('Y-m-d'),
            'valid_until' => $request->input('valid_until'),
            'subject' => $request->input('subject', []),
            'co_debtor' => $request->input('co_debtor', []),
            'owner' => $request->input('owner', []),
            'property' => $request->input('property', []),
            'checklist' => $chk,
            'details' => $request->input('details', []),
            'observations' => $request->input('observations', ''),
        ], $agency);

        return response()->json([
            'success' => true,
            'html' => $html,
            'legal_basis' => $meta['law'],
        ]);
    }

    /**
     * AJAX: Cambio rápido de estado (borrador / emitido / anulado).
     */
    public function updateStatus(Request $request, $id)
    {
        $this->ensureTables();
        $request->validate(['status' => 'required|in:borrador,emitido,anulado']);

        $cert = LegalCertificate::findOrFail($id);
        $cert->status = $request->input('status');
        if ($cert->status === 'emitido' && !$cert->emitted_at) {
            $cert->emitted_at = now();
        }
        $cert->updated_by = auth()->id();
        $cert->refreshVerificationHash();
        $cert->save();

        return response()->json([
            'success' => true,
            'status' => $cert->status,
            'meta' => $cert->statusMeta(),
            'hash' => $cert->verification_hash,
            'message' => 'Estado actualizado a "' . $cert->statusMeta()['label'] . '".',
        ]);
    }

    /**
     * Vista imprimible oficial con membrete CMI, marca de agua, paginación, firma Gerente y QR.
     */
    public function printPdf($id)
    {
        $this->ensureTables();

        $cert = LegalCertificate::withTrashed()
            ->with(['agency', 'property', 'contract', 'inventory'])
            ->findOrFail($id);

        $agency = $cert->agency ?: Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $corpSig = CorporateSignatureService::payload();
        $qrSvg = $this->generateQrSvg($cert->publicVerifyUrl(), 92);

        try {
            $latestEnvelope = $cert->signatureEnvelopes()->with('signers')->first();
        } catch (\Throwable $e) {
            $latestEnvelope = null;
        }

        return view('theme.backoffice.pages.juridica.constancias.print', [
            'certificate' => $cert,
            'agency' => $agency,
            'corpSig' => $corpSig,
            'latestEnvelope' => $latestEnvelope,
            'qrSvg' => $qrSvg,
        ]);
    }

    /**
     * Exporta la constancia editable en Microsoft Word (.doc).
     */
    public function exportWord($id)
    {
        $this->ensureTables();

        $cert = LegalCertificate::withTrashed()->with('agency')->findOrFail($id);
        $agency = $cert->agency ?: Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $agencyName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
        $agencyNit = optional($agency)->nit ?: '901.575.056-8';
        $agencyAddr = optional($agency)->address ?: 'Cra 3 # 8-39 Edificio El Escorial Of. T6, Ibagué';

        $signerName = $cert->signer_name ?: CorporateSignatureService::MANAGER_NAME;
        $signerTitle = $cert->signer_title ?: CorporateSignatureService::MANAGER_TITLE;
        $tMeta = $cert->typeMeta();

        $docHtml = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">'
            . '<head><meta charset="utf-8"><title>' . e($cert->code . ' - ' . $cert->title) . '</title>'
            . '<style>body{font-family:Georgia,serif;font-size:11pt;line-height:1.58;color:#111;margin:2.2cm;}h2,h3{font-family:Arial,sans-serif;color:#0f291e;}p{text-align:justify;margin-bottom:10pt;}table{width:100%;border-collapse:collapse;}td,th{border:1px solid #cbd5e1;padding:5px 8px;font-size:9.5pt;}</style>'
            . '</head><body>'
            . '<div style="border-bottom:2px solid #1b5e20;padding-bottom:8px;margin-bottom:18px;font-family:Arial,sans-serif;font-size:9pt;color:#334155;">'
            . '<strong>' . e($agencyName) . '</strong> · NIT ' . e($agencyNit) . ' · ' . e($agencyAddr) . '<br>'
            . 'Radicado: <strong>' . e($cert->code) . '</strong> · ' . e($tMeta['label']) . ' · Régimen: <strong>' . ($cert->has_ph === 'Si' ? 'Con Propiedad Horizontal (Ley 675/2001)' : 'Sin Propiedad Horizontal') . '</strong>'
            . '</div>'
            . ($cert->body_html ?: '<p>Constancia sin contenido compilado.</p>')
            . '<div style="margin-top:42px;width:300px;border-top:1px solid #111;padding-top:6px;font-family:Arial,sans-serif;font-size:9.5pt;">'
            . '<strong>' . e($signerName) . '</strong><br>'
            . e($signerTitle) . '<br>'
            . '<em>' . e($agencyName) . ' · NIT ' . e($agencyNit) . '</em>'
            . '</div>'
            . '<div style="margin-top:26px;padding-top:8px;border-top:1px dashed #94a3b8;font-family:monospace;font-size:8pt;color:#64748b;">'
            . 'Código de Verificación Pública: ' . e($cert->verification_code) . ' · URL: ' . e($cert->publicVerifyUrl()) . '<br>'
            . 'Integridad SHA-256: ' . e($cert->verification_hash ?: 'PENDIENTE')
            . '</div></body></html>';

        $filename = Str::slug($cert->code . '-' . Str::limit($cert->title, 45, '')) . '.doc';

        return response($docHtml, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function destroy($id)
    {
        $this->ensureTables();
        $cert = LegalCertificate::findOrFail($id);
        $cert->delete();

        return response()->json(['success' => true, 'message' => 'Constancia enviada a la papelera.']);
    }

    public function restoreAjax($id)
    {
        $this->ensureTables();
        $cert = LegalCertificate::onlyTrashed()->findOrFail($id);
        $cert->restore();

        return response()->json(['success' => true, 'message' => 'Constancia restaurada correctamente.']);
    }

    /**
     * Verificador público de autenticidad QR de Constancias y Paz y Salvos.
     */
    public function verifyPublic(Request $request, ?string $code = null)
    {
        $this->ensureTables();

        $searchCode = strtoupper(trim((string) ($code ?: $request->get('codigo', ''))));
        $searched = ($searchCode !== '');
        $certificate = null;

        if ($searched) {
            $certificate = LegalCertificate::with(['agency', 'property'])
                ->where(function ($q) use ($searchCode) {
                    $q->where('verification_code', $searchCode)
                        ->orWhere('code', $searchCode);
                })
                ->first();
        }

        $cmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.frontoffice.pages.constancias.verify', [
            'searchCode' => $searchCode,
            'searched' => $searched,
            'certificate' => $certificate,
            'cmi' => $cmi,
        ]);
    }

    // INTERNOS

    protected function validateCertificate(Request $request): array
    {
        $validTypes = implode(',', array_keys(LegalCertificate::TYPES));
        return $request->validate([
            'certificate_type' => 'required|in:' . $validTypes,
            'has_ph' => 'required|in:Si,No',
            'title' => 'required|string|max:250',
            'directed_to' => 'nullable|string|max:220',
            'city_issued' => 'nullable|string|max:100',
            'issued_date' => 'required|date',
            'valid_until' => 'nullable|date',
            'agency_id' => 'nullable|integer',
            'property_id' => 'nullable|integer',
            'contract_id' => 'nullable|integer',
            'inventory_id' => 'nullable|integer',
            'subject_user_id' => 'nullable|integer',
            'co_debtor_user_id' => 'nullable|integer',
            'owner_user_id' => 'nullable|integer',
            'legal_basis' => 'nullable|string|max:320',
            'body_html' => 'nullable|string',
            'observations' => 'nullable|string',
            'include_manager_signature' => 'nullable|in:Si,No',
            'signer_name' => 'nullable|string|max:160',
            'signer_title' => 'nullable|string|max:180',
            'status' => 'required|in:borrador,emitido,anulado',
        ]);
    }

    protected function hydrateAndSave(LegalCertificate $cert, Request $request, array $validated): void
    {
        $meta = LegalCertificate::TYPES[$validated['certificate_type']] ?? LegalCertificate::TYPES['constancia_personalizada'];
        $subject = is_array($request->input('subject')) ? $request->input('subject') : [];
        $coDebtor = is_array($request->input('co_debtor')) ? $request->input('co_debtor') : [];
        $owner = is_array($request->input('owner')) ? $request->input('owner') : [];
        $propArr = is_array($request->input('property')) ? $request->input('property') : [];
        $checklist = is_array($request->input('checklist')) ? $request->input('checklist') : [];
        $details = is_array($request->input('details')) ? $request->input('details') : [];

        $propId = !empty($validated['property_id']) ? (int) $validated['property_id'] : null;
        if ($propId && empty($checklist['public_services'])) {
            $checklist['public_services'] = $this->loadPropertyPublicServices($propId);
        }

        $agencyId = !empty($validated['agency_id'])
            ? (int) $validated['agency_id']
            : optional(Agency::where('active', 'Si')->orWhere('id', 1)->first())->id;
        $agency = $agencyId ? Agency::find($agencyId) : null;
        $corpSig = CorporateSignatureService::load();

        $bodyHtml = trim((string) ($validated['body_html'] ?? ''));
        if ($bodyHtml === '') {
            $bodyHtml = LegalCertificateComposer::compileHtml([
                'code' => $cert->code,
                'certificate_type' => $validated['certificate_type'],
                'has_ph' => $validated['has_ph'],
                'title' => trim($validated['title']),
                'directed_to' => trim((string) ($validated['directed_to'] ?? 'A QUIEN INTERESE')),
                'city_issued' => trim((string) ($validated['city_issued'] ?? 'Ibagué')),
                'issued_date' => $validated['issued_date'],
                'valid_until' => $validated['valid_until'] ?? null,
                'subject' => $subject,
                'co_debtor' => $coDebtor,
                'owner' => $owner,
                'property' => $propArr,
                'checklist' => $checklist,
                'details' => $details,
                'observations' => $validated['observations'] ?? '',
            ], $agency);
        }

        $cert->fill([
            'certificate_type' => $validated['certificate_type'],
            'has_ph' => $validated['has_ph'],
            'title' => trim($validated['title']),
            'directed_to' => trim((string) ($validated['directed_to'] ?? '')) ?: 'A QUIEN INTERESE',
            'city_issued' => trim((string) ($validated['city_issued'] ?? '')) ?: 'Ibagué',
            'issued_date' => $validated['issued_date'],
            'valid_until' => $validated['valid_until'] ?: null,
            'agency_id' => $agencyId,
            'property_id' => $propId,
            'contract_id' => !empty($validated['contract_id']) ? (int) $validated['contract_id'] : null,
            'inventory_id' => !empty($validated['inventory_id']) ? (int) $validated['inventory_id'] : null,
            'subject_user_id' => !empty($validated['subject_user_id']) ? (int) $validated['subject_user_id'] : null,
            'co_debtor_user_id' => !empty($validated['co_debtor_user_id']) ? (int) $validated['co_debtor_user_id'] : null,
            'owner_user_id' => !empty($validated['owner_user_id']) ? (int) $validated['owner_user_id'] : null,
            'subject_json' => json_encode($subject, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'co_debtor_json' => json_encode($coDebtor, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'owner_json' => json_encode($owner, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'property_json' => json_encode($propArr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'checklist_json' => json_encode($checklist, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'details_json' => json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'legal_basis' => trim((string) ($validated['legal_basis'] ?? '')) ?: $meta['law'],
            'body_html' => $bodyHtml,
            'observations' => $validated['observations'] ?? null,
            'include_manager_signature' => $validated['include_manager_signature'] ?? 'Si',
            'signer_name' => trim((string) ($validated['signer_name'] ?? '')) ?: ($corpSig['signer_name'] ?: CorporateSignatureService::MANAGER_NAME),
            'signer_title' => trim((string) ($validated['signer_title'] ?? '')) ?: ($corpSig['signer_title'] ?: CorporateSignatureService::MANAGER_TITLE),
            'status' => $validated['status'],
            'updated_by' => auth()->id(),
        ]);

        if ($cert->status === 'emitido' && !$cert->emitted_at) {
            $cert->emitted_at = now();
        }

        $cert->refreshVerificationHash();
        $cert->save();
    }

    protected function extractPropertySnapshot(Property $p, array $neighborhoodMap = []): array
    {
        $nb = '';
        if (!empty($neighborhoodMap) && isset($neighborhoodMap[$p->neighborhood_code])) {
            $nb = (string) $neighborhoodMap[$p->neighborhood_code];
        } else {
            try {
                $nb = (string) (optional($p->neighborhoodByCode)->neighborhood_name ?: optional($p->neighborhood)->neighborhood_name ?: '');
            } catch (\Throwable $e) {
            }
        }

        $cop = method_exists($p, 'resolvedCopropiedad') ? $p->resolvedCopropiedad() : null;

        return [
            'code' => (string) ($p->code ?? ''),
            'category' => (string) (optional($p->category)->name ?? 'Inmueble'),
            'address' => (string) ($p->address ?? $p->title ?? ''),
            'neighborhood' => $nb,
            'city' => (string) (optional($p->city)->city_name ?? 'Ibagué'),
            'state' => (string) (optional($p->state)->state_name ?? 'Tolima'),
            'enrollment' => (string) ($p->enrollment ?? ''),
            'stratum' => (string) (optional($p->stratum)->name ?? ''),
            'has_admin_fee' => ((float) ($p->administration_price ?? 0) > 0) || ($cop !== null),
            'copropiedad_id' => $cop ? (int) $cop->id : null,
            'ph_name' => $cop ? (string) $cop->complex_name : '',
            'ph_nit' => $cop ? (string) ($cop->nit ?? '') : '',
            'ph_admin_name' => $cop ? (string) ($cop->admin_name ?? '') : '',
        ];
    }

    protected function loadPropertyPublicServices(int $propertyId): array
    {
        $items = [];
        try {
            if (class_exists(PropertyPublicService::class)) {
                PropertyPublicService::ensureSchemaReady();
                $rows = PropertyPublicService::where('property_id', $propertyId)->orderBy('id')->get();
                foreach ($rows as $r) {
                    $tMeta = PropertyPublicService::SERVICE_TYPES[$r->service_type] ?? null;
                    $items[] = [
                        'service_type' => (string) $r->service_type,
                        'type_label' => is_array($tMeta) ? ($tMeta['label'] ?? ucfirst((string) $r->service_type)) : ucfirst((string) $r->service_type),
                        'provider_name' => (string) ($r->provider_name ?? ''),
                        'account_code' => (string) ($r->account_code ?? ''),
                        'meter_number' => (string) ($r->meter_number ?? ''),
                        'status' => (string) ($r->payment_status ?: 'Al día'),
                    ];
                }
            }
        } catch (\Throwable $e) {
        }
        return $items;
    }

    protected function formLookups(): array
    {
        $properties = Property::with(['category', 'stratum', 'city', 'state'])
            ->orderByDesc('id')
            ->limit(400)
            ->get();

        $neighborhoodMap = [];
        try {
            $neighborhoodMap = Neighborhood::pluck('neighborhood_name', 'neighborhood_code')->all();
        } catch (\Throwable $e) {
        }

        $pubServicesByProp = [];
        try {
            if (class_exists(PropertyPublicService::class)) {
                PropertyPublicService::ensureSchemaReady();
                $allPs = PropertyPublicService::orderBy('id')->get();
                foreach ($allPs as $ps) {
                    $tMeta = PropertyPublicService::SERVICE_TYPES[$ps->service_type] ?? null;
                    $pubServicesByProp[(int) $ps->property_id][] = [
                        'service_type' => (string) $ps->service_type,
                        'type_label' => is_array($tMeta) ? ($tMeta['label'] ?? ucfirst((string) $ps->service_type)) : ucfirst((string) $ps->service_type),
                        'provider_name' => (string) ($ps->provider_name ?? ''),
                        'account_code' => (string) ($ps->account_code ?? ''),
                        'status' => (string) ($ps->payment_status ?: 'Al día'),
                    ];
                }
            }
        } catch (\Throwable $e) {
        }

        $propertiesPayload = [];
        foreach ($properties as $p) {
            $snap = $this->extractPropertySnapshot($p, $neighborhoodMap);
            $snap['id'] = $p->id;
            $snap['rental_price'] = (float) ($p->rental_price ?? 0);
            $snap['admin_price'] = (float) ($p->administration_price ?? 0);
            $snap['owner_id'] = $p->owner_id;
            $snap['tenant_id'] = $p->tenant_id;
            $snap['debtor_id'] = $p->debtor_id;
            $snap['public_services'] = $pubServicesByProp[$p->id] ?? [];
            $propertiesPayload[$p->id] = $snap;
        }

        $users = collect();
        $usersPayload = [];
        try {
            $users = User::with('typedocument')
                ->orderBy('fullname')
                ->limit(600)
                ->get(['id', 'name', 'last_name', 'fullname', 'type_document_id', 'document', 'phone', 'email', 'fulladdress']);
            foreach ($users as $u) {
                $usersPayload[$u->id] = [
                    'id' => $u->id,
                    'name' => trim((string) ($u->fullname ?: trim($u->name . ' ' . $u->last_name))),
                    'doc_type' => optional($u->typedocument)->prefix ?: (optional($u->typedocument)->name ?: 'C.C.'),
                    'doc_number' => (string) ($u->document ?? ''),
                    'phone' => (string) ($u->phone ?? ''),
                    'email' => (string) ($u->email ?? ''),
                ];
            }
        } catch (\Throwable $e) {
        }

        $contracts = collect();
        $contractsPayload = [];
        try {
            LegalContract::ensureSchemaReady();
            $contracts = LegalContract::orderByDesc('id')->limit(250)->get();
            foreach ($contracts as $c) {
                $p = $c->partiesArray();
                $f = $c->financialArray();
                $contractsPayload[$c->id] = [
                    'id' => $c->id,
                    'code' => $c->code,
                    'title' => $c->title,
                    'contract_type' => $c->contract_type,
                    'property_id' => $c->property_id,
                    'amount' => (float) $c->amount,
                    'commission_amount' => (float) $c->commission_amount,
                    'start_date' => $c->start_date,
                    'end_date' => $c->end_date,
                    'primary' => $p['primary'] ?? [],
                    'secondary' => $p['secondary'] ?? [],
                    'guarantor' => $p['guarantor'] ?? [],
                    'destinacion' => $f['destinacion'] ?? '',
                    'admin_fee' => (float) ($f['admin_fee'] ?? 0),
                    'service_name' => $f['service_name'] ?? '',
                ];
            }
        } catch (\Throwable $e) {
        }

        $inventories = collect();
        try {
            $inventories = Inventory::orderByDesc('id')->limit(250)->get(['id', 'code', 'property_id', 'property_name', 'name']);
        } catch (\Throwable $e) {
        }

        $groupedTypes = [];
        foreach (LegalCertificate::TYPES as $key => $meta) {
            $groupedTypes[$meta['group']][$key] = $meta;
        }

        $copropiedades = collect();
        $copropiedadesPayload = [];
        try {
            (new \App\Services\ColombiaCopropiedadesCatalogService())->ensureCatalogBootstrapped();
            $tolimaCode = optional(\App\Models\State::where('state_name', 'LIKE', '%Tolima%')->first(['state_code']))->state_code;
            $copQ = \App\Models\Complex::with(['city', 'state', 'type_complex'])
                ->where(function ($w) {
                    $w->where('active', 'Si')->orWhereNull('active');
                });
            if ($tolimaCode) {
                $copQ->orderByRaw('CASE WHEN state_code = ? THEN 0 ELSE 1 END ASC', [$tolimaCode]);
            }
            $copropiedades = $copQ->orderBy('complex_name', 'ASC')->get();
            foreach ($copropiedades as $cItem) {
                $copropiedadesPayload[$cItem->id] = $cItem->toPhSnapshot();
            }
        } catch (\Throwable $e) {
        }

        return [
            'types' => LegalCertificate::TYPES,
            'groupedTypes' => $groupedTypes,
            'statusMeta' => LegalCertificate::STATUS_META,
            'properties' => $properties,
            'propertiesPayload' => $propertiesPayload,
            'copropiedades' => $copropiedades,
            'copropiedadesPayload' => $copropiedadesPayload,
            'users' => $users,
            'usersPayload' => $usersPayload,
            'contracts' => $contracts,
            'contractsPayload' => $contractsPayload,
            'inventories' => $inventories,
            'agencies' => Agency::orderBy('id')->get(),
        ];
    }

    protected function generateQrSvg(string $content, int $size = 90): ?string
    {
        try {
            if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                return (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size($size)->margin(1)->generate($content);
            }
        } catch (\Throwable $e) {
        }
        return null;
    }
}
