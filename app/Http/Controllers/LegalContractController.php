<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\LegalContract;
use App\Models\LegalDocumentTemplate;
use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\Service;
use App\Models\SignatureEnvelope;
use App\Models\User;
use App\Services\LegalDocumentCatalogSeeder;
use App\Services\LegalTemplateEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class LegalContractController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function ensureTables(bool $syncCatalog = false): void
    {
        LegalContract::ensureSchemaReady();
        LegalDocumentTemplate::ensureSchemaReady();
        SignatureEnvelope::ensureSchemaReady();
        if ($syncCatalog) {
            LegalDocumentCatalogSeeder::syncFullIndex(false);
        }
    }

    /**
     * Panel de Contrataciones (Venta, Arriendo, Corretajes y Avalúos R.A.A.).
     */
    public function index(Request $request)
    {
        $this->ensureTables(true);

        if ($request->ajax()) {
            $showTrashed = $request->get('trashed') === '1';
            $query = ($showTrashed ? LegalContract::onlyTrashed() : LegalContract::query())
                ->with(['template', 'property', 'service', 'agent']);

            if ($request->filled('contract_type') && $request->get('contract_type') !== 'all') {
                $query->where('contract_type', $request->get('contract_type'));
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
                                ->orWhere('title', 'like', $like)
                                ->orWhere('contract_type', 'like', $like)
                                ->orWhere('status', 'like', $like)
                                ->orWhere('parties_json', 'like', $like);
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('code_col', function (LegalContract $row) {
                    $tMeta = $row->typeMeta();
                    $showUrl = route('backoffice.juridica.contrataciones.show', $row->id);
                    return '<a href="' . $showUrl . '" style="font-family:monospace;font-weight:800;font-size:12.5px;color:#0f172a;">' . e($row->code) . '</a>'
                        . '<div style="margin-top:4px;"><span style="display:inline-block;background:' . $tMeta['bg'] . ';color:' . $tMeta['color'] . ';padding:2px 9px;border-radius:999px;font-size:11px;font-weight:800;">'
                        . e($tMeta['label']) . '</span></div>';
                })
                ->addColumn('title_col', function (LegalContract $row) {
                    $showUrl = route('backoffice.juridica.contrataciones.show', $row->id);
                    $propLine = '';
                    if ($row->property) {
                        $propLine = '<div style="font-size:11.5px;color:#15803d;font-weight:700;margin-top:3px;">Inmueble ' . e($row->property->code) . ' · ' . e(Str::limit($row->property->address ?: $row->property->title, 52)) . '</div>';
                    }
                    $finArr = $row->financialArray();
                    $srvLabel = optional($row->service)->name ?: ($finArr['service_name'] ?? '');
                    $srvLine = $srvLabel !== ''
                        ? '<div style="font-size:11.5px;color:#0f766e;font-weight:700;margin-top:3px;">Servicio: ' . e(Str::limit($srvLabel, 58)) . '</div>'
                        : '';
                    $tplLine = $row->template
                        ? '<div style="font-size:11px;color:#64748b;margin-top:2px;">Plantilla: ' . e($row->template->code) . ' — ' . e(Str::limit($row->template->title, 48)) . '</div>'
                        : '';
                    return '<a href="' . $showUrl . '" style="font-weight:700;color:#0f172a;font-size:13.5px;">' . e($row->title) . '</a>' . $srvLine . $propLine . $tplLine;
                })
                ->addColumn('parties_col', function (LegalContract $row) {
                    $p = $row->partiesArray();
                    $p1 = $p['primary']['name'] ?? 'Sin definir';
                    $p2 = $p['secondary']['name'] ?? '';
                    $html = '<div style="font-size:12px;color:#0f172a;"><strong>1:</strong> ' . e(Str::limit($p1, 32)) . '</div>';
                    if ($p2 !== '') {
                        $html .= '<div style="font-size:12px;color:#475569;margin-top:2px;"><strong>2:</strong> ' . e(Str::limit($p2, 32)) . '</div>';
                    }
                    return $html;
                })
                ->addColumn('amount_col', function (LegalContract $row) {
                    $html = '<div style="font-weight:800;color:#0f172a;font-size:13px;">' . e($row->formattedAmount()) . '</div>';
                    $finArr = $row->financialArray();
                    $pctVal = isset($finArr['commission_pct']) && is_numeric($finArr['commission_pct']) ? (float) $finArr['commission_pct'] : 0;
                    if ((float) $row->commission_amount > 0) {
                        $pctBadge = $pctVal > 0 ? ' (' . rtrim(rtrim(number_format($pctVal, 2, '.', ''), '0'), '.') . '%)' : '';
                        $html .= '<div style="font-size:11px;color:#166534;font-weight:700;margin-top:2px;">Comisión: ' . e($row->formattedCommission()) . $pctBadge . '</div>';
                    } elseif ($pctVal > 0) {
                        $html .= '<div style="font-size:11px;color:#166534;font-weight:700;margin-top:2px;">Comisión: ' . rtrim(rtrim(number_format($pctVal, 2, '.', ''), '0'), '.') . '%</div>';
                    }
                    return $html;
                })
                ->addColumn('dates_col', function (LegalContract $row) {
                    $start = $row->start_date ? date('d/m/Y', strtotime($row->start_date)) : '—';
                    $end = $row->end_date ? date('d/m/Y', strtotime($row->end_date)) : '—';
                    return '<div style="font-size:12px;color:#334155;">Inicio: <strong>' . $start . '</strong></div>'
                        . '<div style="font-size:11.5px;color:#64748b;margin-top:2px;">Fin: ' . $end . '</div>';
                })
                ->addColumn('status_col', function (LegalContract $row) {
                    $meta = $row->statusMeta();
                    $signed = $row->signed_at
                        ? '<div style="font-size:10.5px;color:#166534;margin-top:3px;">Firmado ' . $row->signed_at->format('d/m/Y') . '</div>'
                        : '';
                    return '<span style="display:inline-block;background:' . $meta['bg'] . ';color:' . $meta['color'] . ';padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:800;">'
                        . e($meta['label']) . '</span>' . $signed;
                })
                ->addColumn('action', function (LegalContract $row) use ($showTrashed) {
                    if ($showTrashed) {
                        return '<button type="button" class="btn-small green darken-2 white-text btnRestoreContract" data-id="' . $row->id . '" style="border-radius:8px;padding:0 10px;text-transform:none;">Restaurar</button>';
                    }
                    $showUrl = route('backoffice.juridica.contrataciones.show', $row->id);
                    $editUrl = route('backoffice.juridica.contrataciones.edit', $row->id);
                    $printUrl = route('backoffice.juridica.contrataciones.print', $row->id);
                    $wordUrl = route('backoffice.juridica.contrataciones.word', $row->id);

                    return '<div style="display:inline-flex;gap:5px;align-items:center;justify-content:center;">'
                        . '<a href="' . $showUrl . '" title="Ver expediente jurídico" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#dcfce7;color:#166534;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">visibility</i></a>'
                        . '<a href="' . $editUrl . '" title="Editar contratación" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#dbeafe;color:#1d4ed8;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">edit</i></a>'
                        . '<a href="' . $printUrl . '" target="_blank" title="Imprimir / PDF notarial" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#f1f5f9;color:#0f172a;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">print</i></a>'
                        . '<a href="' . $wordUrl . '" title="Descargar Word (.doc)" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#ede9fe;color:#5b21b6;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">description</i></a>'
                        . '<button type="button" class="btnDeleteContract" data-id="' . $row->id . '" data-code="' . e($row->code) . '" title="Enviar a papelera" style="border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#fee2e2;color:#b91c1c;border-radius:8px;"><i class="material-icons" style="font-size:16px;">delete</i></button>'
                        . '</div>';
                })
                ->rawColumns(['code_col', 'title_col', 'parties_col', 'amount_col', 'dates_col', 'status_col', 'action'])
                ->make(true);
        }

        $stats = $this->buildStats();

        return view('theme.backoffice.pages.juridica.contrataciones.index', [
            'stats' => $stats,
            'contractTypes' => LegalContract::CONTRACT_TYPES,
            'statusMeta' => LegalContract::STATUS_META,
            'initialType' => $request->get('type', 'all'),
        ]);
    }

    /**
     * Asistente inteligente de nueva contratación (Venta, Arriendo, Corretaje o Avalúo R.A.A.).
     */
    public function create(Request $request)
    {
        LegalContract::ensureSchemaReady();
        LegalDocumentTemplate::ensureSchemaReady();
        LegalDocumentCatalogSeeder::syncFullIndex(false);

        $type = $request->get('type', $request->filled('service_id') ? 'servicios_profesionales' : 'venta');
        if (!array_key_exists($type, LegalContract::CONTRACT_TYPES)) {
            $type = 'venta';
        }

        $templateId = $request->get('template_id');
        if (!$templateId) {
            $defaultTpl = LegalDocumentTemplate::where('contracting_category', $type)
                ->where('status', 'publicado')
                ->orderBy('id')
                ->first();
            $templateId = optional($defaultTpl)->id;
        }

        $prefillTitle = null;
        $prefillAmount = 0;
        $prefillFinancial = [];
        $serviceId = $request->filled('service_id') ? (int) $request->get('service_id') : null;
        if ($serviceId) {
            $srv = Service::with('type_service')->find($serviceId);
            if ($srv) {
                $prof = method_exists($srv, 'legalProfile') ? $srv->legalProfile() : [];
                $prefillTitle = 'Contrato de Prestación de Servicio · ' . $srv->name;
                $prefillAmount = is_numeric($srv->price) ? (float) $srv->price : 0;
                $delivArr = is_array($prof['deliverables'] ?? null) ? $prof['deliverables'] : [];
                $prefillFinancial = [
                    'service_id' => $srv->id,
                    'service_name' => $srv->name,
                    'service_category' => optional($srv->type_service)->name ?: 'Servicios Profesionales',
                    'service_scope' => trim(strip_tags((string) ($prof['subtitle'] ?? $srv->short_description ?? $srv->description ?? ''))),
                    'service_deliverables' => !empty($delivArr) ? implode('; ', $delivArr) : '',
                    'delivery_days' => $prof['sla'] ?? '5 días hábiles',
                ];
            }
        }

        $contract = new LegalContract([
            'contract_type' => $type,
            'title' => $prefillTitle,
            'template_id' => $templateId,
            'property_id' => $request->get('property_id'),
            'service_id' => $serviceId,
            'amount' => $prefillAmount,
            'financial_json' => !empty($prefillFinancial) ? json_encode($prefillFinancial, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'status' => 'borrador',
            'start_date' => date('Y-m-d'),
            'agent_id' => auth()->id(),
        ]);

        return view('theme.backoffice.pages.juridica.contrataciones.create', array_merge(
            ['contract' => $contract],
            $this->formLookups()
        ));
    }

    /**
     * Guarda la contratación y compila el documento jurídico con sello SHA-256.
     */
    public function store(Request $request)
    {
        LegalContract::ensureSchemaReady();
        LegalDocumentTemplate::ensureSchemaReady();

        $validated = $this->validateContract($request);

        $contract = new LegalContract();
        $contract->code = LegalContract::generateCode($validated['contract_type']);
        $contract->created_by = auth()->id();

        $this->hydrateAndSave($contract, $request, $validated);

        if ($contract->template_id) {
            LegalDocumentTemplate::where('id', $contract->template_id)->increment('usage_count');
        }

        return redirect()
            ->route('backoffice.juridica.contrataciones.show', $contract->id)
            ->with('success', 'Contratación ' . $contract->code . ' creada y documento jurídico compilado correctamente.');
    }

    /**
     * Expediente ejecutivo de la contratación con trazabilidad, firma y exportación.
     */
    public function show($id)
    {
        $this->ensureTables();

        $contract = LegalContract::withTrashed()
            ->with(['template', 'property', 'service', 'agency', 'agent', 'primaryPartyUser', 'secondaryPartyUser', 'guarantorUser'])
            ->findOrFail($id);

        $qrSvg = $this->generateVerificationQr($contract);

        try {
            $envelopes = $contract->signatureEnvelopes()->with('signers')->get();
        } catch (\Throwable $e) {
            $envelopes = collect();
        }

        return view('theme.backoffice.pages.juridica.contrataciones.show', [
            'contract' => $contract,
            'contractTypes' => LegalContract::CONTRACT_TYPES,
            'statusMeta' => LegalContract::STATUS_META,
            'envelopes' => $envelopes,
            'qrSvg' => $qrSvg,
        ]);
    }

    /**
     * Formulario de edición de contratación.
     */
    public function edit($id)
    {
        $this->ensureTables(true);

        $contract = LegalContract::withTrashed()->findOrFail($id);

        return view('theme.backoffice.pages.juridica.contrataciones.edit', array_merge(
            ['contract' => $contract],
            $this->formLookups()
        ));
    }

    /**
     * Actualiza la contratación y regenera su huella de integridad SHA-256.
     */
    public function update(Request $request, $id)
    {
        $this->ensureTables();

        $contract = LegalContract::withTrashed()->findOrFail($id);
        $validated = $this->validateContract($request);

        $this->hydrateAndSave($contract, $request, $validated);

        return redirect()
            ->route('backoffice.juridica.contrataciones.show', $contract->id)
            ->with('success', 'Contratación ' . $contract->code . ' actualizada correctamente.');
    }

    /**
     * AJAX: Compila en tiempo real el documento seleccionado con los datos actuales del formulario.
     */
    public function compileAjax(Request $request)
    {
        $this->ensureTables();

        $templateId = (int) $request->input('template_id');
        $template = LegalDocumentTemplate::withTrashed()->find($templateId);

        if (!$template) {
            return response()->json(['success' => false, 'message' => 'Selecciona un modelo jurídico válido.'], 422);
        }
        if (!$template->hasBody()) {
            return response()->json([
                'success' => false,
                'message' => 'El modelo "' . $template->title . '" está en estado "Pendiente de Modelo". Cárgalo primero en Documentos Dinámicos o elige una plantilla con estado "Dinámico Listo".',
            ], 422);
        }

        $type = $request->input('contract_type', 'venta');
        $amount = $this->parseMoney($request->input('amount', 0));
        $comm = $this->parseMoney($request->input('commission_amount', 0));
        $finInput = $request->input('financial', []);
        if (!is_array($finInput)) $finInput = [];
        if (isset($finInput['service_commission_fixed'])) {
            $finInput['service_commission_fixed'] = $this->parseMoney($finInput['service_commission_fixed']);
        }
        $comm = $this->resolveCommissionAmount($type, $amount, $comm, $finInput);

        $draft = new LegalContract([
            'code' => $request->input('code') ?: LegalContract::generateCode($type),
            'contract_type' => $type,
            'title' => $request->input('title') ?: $template->title,
            'template_id' => $template->id,
            'property_id' => $request->input('property_id') ?: null,
            'service_id' => $request->input('service_id') ?: null,
            'agency_id' => $request->input('agency_id') ?: null,
            'amount' => $amount,
            'commission_amount' => $comm,
            'start_date' => $request->input('start_date') ?: date('Y-m-d'),
            'end_date' => $request->input('end_date') ?: null,
            'parties_json' => json_encode($request->input('parties', []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'financial_json' => json_encode($finInput, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'variables_data' => json_encode($request->input('variables_data', []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);

        $agency = $draft->agency_id ? Agency::find($draft->agency_id) : Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $property = $draft->property_id ? Property::with(['category', 'stratum', 'city', 'state'])->find($draft->property_id) : null;

        $context = LegalTemplateEngine::buildContextFromContract($draft, $agency, $property);
        $compiled = LegalTemplateEngine::compile((string) $template->body_html, $context, true);

        $vars = $template->variablesArray();
        $missing = 0;
        foreach ($vars as $v) {
            if (empty($context[$v['key']])) {
                $missing++;
            }
        }

        return response()->json([
            'success' => true,
            'html' => $compiled,
            'amount_words' => LegalTemplateEngine::copToWords($amount),
            'commission_words' => LegalTemplateEngine::copToWords($comm),
            'missing_count' => $missing,
            'template_title' => $template->title,
            'legal_basis' => $template->legal_basis,
        ]);
    }

    /**
     * AJAX: Transición rápida del estado del contrato en el pipeline jurídico.
     */
    public function updateStatus(Request $request, $id)
    {
        $this->ensureTables();
        $request->validate([
            'status' => 'required|in:borrador,en_revision,enviado_firma,vigente,finalizado,anulado',
        ]);

        $contract = LegalContract::findOrFail($id);
        $contract->status = $request->input('status');
        if ($contract->status === 'vigente' && !$contract->signed_at) {
            $contract->signed_at = now();
        }
        $contract->updated_by = auth()->id();
        $contract->refreshVerificationHash();
        $contract->save();

        return response()->json([
            'success' => true,
            'status' => $contract->status,
            'meta' => $contract->statusMeta(),
            'signed_at' => $contract->signed_at ? $contract->signed_at->format('d/m/Y H:i') : null,
            'hash' => $contract->verification_hash,
            'message' => 'Estado actualizado a "' . $contract->statusMeta()['label'] . '".',
        ]);
    }

    /**
     * Vista imprimible notarial (PDF vía navegador) con membrete, firmas y sello SHA-256 + QR.
     */
    public function print($id)
    {
        $this->ensureTables();

        $contract = LegalContract::withTrashed()
            ->with(['template', 'property', 'service', 'agency', 'agent'])
            ->findOrFail($id);

        $agency = $contract->agency ?: Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $qrSvg = $this->generateVerificationQr($contract);

        try {
            $latestEnvelope = $contract->signatureEnvelopes()->with('signers')->first();
        } catch (\Throwable $e) {
            $latestEnvelope = null;
        }

        return view('theme.backoffice.pages.juridica.contrataciones.print', [
            'contract' => $contract,
            'agency' => $agency,
            'template' => $contract->template,
            'latestEnvelope' => $latestEnvelope,
            'qrSvg' => $qrSvg,
            'isQuickPreview' => false,
        ]);
    }

    /**
     * Descarga editable en Microsoft Word (.doc) del contrato compilado.
     */
    public function exportWord($id)
    {
        $this->ensureTables();

        $contract = LegalContract::withTrashed()
            ->with(['template', 'property', 'agency'])
            ->findOrFail($id);

        $agency = $contract->agency ?: Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $agencyName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
        $agencyNit = optional($agency)->nit ?: '901.575.056-8';
        $agencyAddr = optional($agency)->address ?: 'Cra 3 # 8-39 Edificio El Escorial Of. T6, Ibagué';

        $parties = $contract->partiesArray();
        $p1 = $parties['primary'] ?? [];
        $p2 = $parties['secondary'] ?? [];
        $gu = $parties['guarantor'] ?? [];
        $tMeta = $contract->typeMeta();

        $body = $contract->rendered_html ?: '<p>Documento sin contenido compilado aún.</p>';
        // Limpiar badges de variables faltantes para impresión limpia en Word
        $body = preg_replace('/<span class="jur-var-missing"[^>]*>\[[^\]]+\]<\/span>/', '_______________________', $body);

        $isAgencyProvider = in_array($contract->contract_type, ['corretaje', 'avaluo', 'servicios_profesionales'], true);
        $p2Name = trim((string) ($p2['name'] ?? ''));
        $p2Doc = trim((string) ($p2['doc_number'] ?? ''));
        $sigRows = '<tr>'
            . '<td style="width:50%;padding:28px 16px 8px 0;vertical-align:top;">'
            . '<div style="border-top:1px solid #111;padding-top:6px;">'
            . '<strong>' . e($p1['name'] ?? '____________________________') . '</strong><br>'
            . e(($p1['doc_type'] ?? 'C.C.') . ' ' . ($p1['doc_number'] ?? '________________')) . '<br>'
            . '<em>' . e($p1['role'] ?? $tMeta['primary_role']) . '</em>'
            . '</div></td>'
            . '<td style="width:50%;padding:28px 0 8px 16px;vertical-align:top;">'
            . '<div style="border-top:1px solid #111;padding-top:6px;">'
            . '<strong>' . e($p2Name !== '' ? $p2Name : ($isAgencyProvider ? $agencyName : '____________________________')) . '</strong><br>'
            . e(($p2['doc_type'] ?? ($isAgencyProvider && $p2Name === '' ? 'NIT' : 'C.C. / NIT')) . ' ' . ($p2Doc !== '' ? $p2Doc : ($isAgencyProvider && $p2Name === '' ? $agencyNit : '________________'))) . '<br>'
            . '<em>' . e($p2['role'] ?? $tMeta['secondary_role']) . '</em>'
            . '</div></td></tr>';

        if (!empty($gu['name'])) {
            $sigRows .= '<tr><td style="width:50%;padding:28px 16px 8px 0;vertical-align:top;">'
                . '<div style="border-top:1px solid #111;padding-top:6px;">'
                . '<strong>' . e($gu['name']) . '</strong><br>'
                . e(($gu['doc_type'] ?? 'C.C.') . ' ' . ($gu['doc_number'] ?? '')) . '<br>'
                . '<em>DEUDOR SOLIDARIO / CODEUDOR</em>'
                . '</div></td><td></td></tr>';
        }

        $docHtml = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">'
            . '<head><meta charset="utf-8"><title>' . e($contract->code . ' - ' . $contract->title) . '</title>'
            . '<style>body{font-family:Georgia,serif;font-size:11pt;line-height:1.55;color:#111;margin:2.2cm;}h1,h2,h3{font-family:Arial,sans-serif;color:#0f291e;}p{text-align:justify;margin-bottom:10pt;}</style>'
            . '</head><body>'
            . '<div style="border-bottom:2px solid #1b5e20;padding-bottom:8px;margin-bottom:18px;font-family:Arial,sans-serif;font-size:9pt;color:#334155;">'
            . '<strong>' . e($agencyName) . '</strong> · NIT ' . e($agencyNit) . ' · ' . e($agencyAddr) . '<br>'
            . 'Radicado Jurídico: <strong>' . e($contract->code) . '</strong> · ' . e($tMeta['full_label'])
            . '</div>'
            . $body
            . '<table style="width:100%;margin-top:30px;border-collapse:collapse;font-family:Arial,sans-serif;font-size:9.5pt;">' . $sigRows . '</table>'
            . '<div style="margin-top:26px;padding-top:8px;border-top:1px dashed #94a3b8;font-family:monospace;font-size:8pt;color:#64748b;">'
            . 'Integridad SHA-256: ' . e($contract->verification_hash ?: 'PENDIENTE') . ' · Generado por Módulo Jurídico Consulta Mis Inmuebles'
            . '</div>'
            . '</body></html>';

        $filename = Str::slug($contract->code . '-' . Str::limit($contract->title, 45, '')) . '.doc';

        return response($docHtml, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function destroy($id)
    {
        $this->ensureTables();
        $contract = LegalContract::findOrFail($id);
        $contract->delete();

        return response()->json([
            'success' => true,
            'message' => 'Contratación enviada a la papelera.',
        ]);
    }

    public function restoreAjax($id)
    {
        $this->ensureTables();
        $contract = LegalContract::onlyTrashed()->findOrFail($id);
        $contract->restore();

        return response()->json([
            'success' => true,
            'message' => 'Contratación restaurada correctamente.',
        ]);
    }

    protected function validateContract(Request $request): array
    {
        return $request->validate([
            'contract_type' => 'required|in:venta,arriendo,corretaje,avaluo,servicios_profesionales',
            'title' => 'required|string|max:250',
            'template_id' => 'nullable|integer',
            'property_id' => 'nullable|integer',
            'service_id' => 'nullable|integer',
            'agency_id' => 'nullable|integer',
            'agent_id' => 'nullable|integer',
            'primary_party_user_id' => 'nullable|integer',
            'secondary_party_user_id' => 'nullable|integer',
            'guarantor_user_id' => 'nullable|integer',
            'amount' => 'nullable',
            'commission_amount' => 'nullable',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'required|in:borrador,en_revision,enviado_firma,vigente,finalizado,anulado',
            'rendered_html' => 'nullable|string',
            'observations' => 'nullable|string',
            'attachment' => 'nullable|file|cmi_image_or_doc:pdf,doc,docx|max:20480',
        ]);
    }

    protected function hydrateAndSave(LegalContract $contract, Request $request, array $validated): void
    {
        $amount = $this->parseMoney($request->input('amount', 0));
        $commission = $this->parseMoney($request->input('commission_amount', 0));
        $parties = $request->input('parties', []);
        $financial = $request->input('financial', []);
        $variables = $request->input('variables_data', []);

        if (!is_array($parties)) $parties = [];
        if (!is_array($financial)) $financial = [];
        if (!is_array($variables)) $variables = [];

        // Normalizar valores monetarios internos dentro de financial
        if (isset($financial['arras_amount'])) {
            $financial['arras_amount'] = $this->parseMoney($financial['arras_amount']);
        }
        if (isset($financial['admin_fee'])) {
            $financial['admin_fee'] = $this->parseMoney($financial['admin_fee']);
        }
        if (isset($financial['service_commission_fixed'])) {
            $financial['service_commission_fixed'] = $this->parseMoney($financial['service_commission_fixed']);
        }
        $commission = $this->resolveCommissionAmount($validated['contract_type'], $amount, $commission, $financial);

        $serviceId = !empty($validated['service_id']) ? (int) $validated['service_id'] : null;
        if ($serviceId) {
            $financial['service_id'] = $serviceId;
            if (empty($financial['service_name'])) {
                $srvObj = Service::find($serviceId);
                if ($srvObj) {
                    $financial['service_name'] = $srvObj->name;
                }
            }
        }

        $fillData = [
            'contract_type' => $validated['contract_type'],
            'title' => trim($validated['title']),
            'template_id' => $validated['template_id'] ?: null,
            'property_id' => $validated['property_id'] ?: null,
            'agency_id' => $validated['agency_id'] ?: optional(Agency::where('active', 'Si')->orWhere('id', 1)->first())->id,
            'agent_id' => $validated['agent_id'] ?: auth()->id(),
            'primary_party_user_id' => $validated['primary_party_user_id'] ?: null,
            'secondary_party_user_id' => $validated['secondary_party_user_id'] ?: null,
            'guarantor_user_id' => $validated['guarantor_user_id'] ?: null,
            'parties_json' => json_encode($parties, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'financial_json' => json_encode($financial, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'variables_data' => json_encode($variables, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'amount' => $amount,
            'commission_amount' => $commission,
            'start_date' => $validated['start_date'] ?: null,
            'end_date' => $validated['end_date'] ?: null,
            'status' => $validated['status'],
            'observations' => $validated['observations'] ?? null,
            'updated_by' => auth()->id(),
        ];
        if (Schema::hasColumn('legal_contracts', 'service_id')) {
            $fillData['service_id'] = $serviceId;
        }
        $contract->fill($fillData);

        // Compilar automáticamente si no enviaron HTML editado pero sí eligieron una plantilla con cuerpo
        $rendered = trim((string) ($validated['rendered_html'] ?? ''));
        if ($rendered === '' && $contract->template_id) {
            $tpl = LegalDocumentTemplate::withTrashed()->find($contract->template_id);
            if ($tpl && $tpl->hasBody()) {
                $ctx = LegalTemplateEngine::buildContextFromContract($contract);
                $rendered = LegalTemplateEngine::compile((string) $tpl->body_html, $ctx, true);
            }
        }
        $contract->rendered_html = $rendered !== '' ? $rendered : null;

        if ($contract->status === 'vigente' && !$contract->signed_at) {
            $contract->signed_at = now();
        }

        // Adjunto opcional (escritura, certificado tradición, cédula, póliza, PDF firmado)
        if ($request->hasFile('attachment') && $request->file('attachment')->isValid()) {
            $dir = public_path('archives/juridica/contracts');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('attachment');
            $safeName = Str::slug($contract->code) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $safeName);

            $attachments = $contract->attachmentsArray();
            $attachments[] = [
                'name' => $file->getClientOriginalName(),
                'path' => 'archives/juridica/contracts/' . $safeName,
                'uploaded_at' => now()->format('d/m/Y H:i'),
            ];
            $contract->attachments_json = json_encode($attachments, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $contract->refreshVerificationHash();
        $contract->save();
    }

    protected function formLookups(): array
    {
        $templates = LegalDocumentTemplate::where('active', 'Si')
            ->orderByRaw("CASE WHEN status = 'publicado' THEN 0 WHEN status = 'parametrizado' THEN 1 ELSE 2 END")
            ->orderByDesc('is_real_estate_core')
            ->orderBy('part_number')
            ->orderBy('id')
            ->get(['id', 'code', 'title', 'contracting_category', 'status', 'part_number', 'legal_basis']);

        $properties = Property::with(['category', 'stratum', 'city', 'state'])
            ->orderByDesc('id')
            ->limit(400)
            ->get();

        $neighborhoodMap = [];
        try {
            $neighborhoodMap = Neighborhood::pluck('neighborhood_name', 'neighborhood_code')->all();
        } catch (\Throwable $e) {
            $neighborhoodMap = [];
        }

        $propertiesPayload = [];
        foreach ($properties as $p) {
            $propertiesPayload[$p->id] = [
                'id' => $p->id,
                'code' => (string) ($p->code ?? ''),
                'title' => (string) ($p->title ?? ''),
                'category' => (string) (optional($p->category)->name ?? ''),
                'address' => (string) ($p->address ?? ''),
                'neighborhood' => (string) ($neighborhoodMap[$p->neighborhood_code] ?? ''),
                'city' => (string) (optional($p->city)->city_name ?? ''),
                'state' => (string) (optional($p->state)->state_name ?? ''),
                'stratum' => (string) (optional($p->stratum)->name ?? ''),
                'area' => (string) (($p->total_area ?: $p->area) ? (($p->total_area ?: $p->area) . ' m²') : ''),
                'enrollment' => (string) ($p->enrollment ?? ''),
                'sale_price' => (float) ($p->sale_price ?? 0),
                'rental_price' => (float) ($p->rental_price ?? 0),
                'admin_price' => (float) ($p->administration_price ?? 0),
                'owner_id' => $p->owner_id,
                'tenant_id' => $p->tenant_id,
                'debtor_id' => $p->debtor_id,
                'agent_id' => $p->agent_id,
            ];
        }

        try {
            $users = User::with('typedocument')
                ->orderBy('fullname')
                ->limit(600)
                ->get(['id', 'name', 'last_name', 'fullname', 'type_document_id', 'document', 'phone', 'email', 'fulladdress']);
        } catch (\Throwable $e) {
            $users = collect();
        }

        $usersPayload = [];
        foreach ($users as $u) {
            $full = trim((string) ($u->fullname ?: trim($u->name . ' ' . $u->last_name)));
            $usersPayload[$u->id] = [
                'id' => $u->id,
                'name' => $full,
                'doc_type' => optional($u->typedocument)->prefix ?: (optional($u->typedocument)->name ?: 'C.C.'),
                'doc_number' => (string) ($u->document ?? ''),
                'phone' => (string) ($u->phone ?? ''),
                'email' => (string) ($u->email ?? ''),
                'address' => (string) ($u->fulladdress ?? ''),
            ];
        }

        $agencies = Agency::orderBy('id')->get();

        $services = collect();
        $servicesPayload = [];
        try {
            $services = Service::with('type_service')
                ->where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })
                ->orderBy('name', 'ASC')
                ->get();

            foreach ($services as $srv) {
                $prof = method_exists($srv, 'legalProfile') ? $srv->legalProfile() : [];
                $deliv = is_array($prof['deliverables'] ?? null) ? $prof['deliverables'] : [];
                $scopeRaw = trim(strip_tags((string) ($prof['subtitle'] ?? $srv->short_description ?? '')));
                if ($scopeRaw === '') {
                    $scopeRaw = Str::limit(trim(strip_tags((string) ($srv->description ?? ''))), 280);
                }
                $servicesPayload[$srv->id] = [
                    'id' => $srv->id,
                    'name' => (string) $srv->name,
                    'category' => (string) (optional($srv->type_service)->name ?: 'Servicios Profesionales'),
                    'price' => is_numeric($srv->price) ? (float) $srv->price : 0,
                    'price_note' => (string) ($prof['price_note'] ?? ''),
                    'scope' => $scopeRaw,
                    'deliverables' => !empty($deliv) ? implode('; ', $deliv) : '',
                    'sla' => (string) ($prof['sla'] ?? '5 días hábiles'),
                ];
            }
        } catch (\Throwable $e) {
            $services = collect();
            $servicesPayload = [];
        }

        return [
            'templates' => $templates,
            'properties' => $properties,
            'propertiesPayload' => $propertiesPayload,
            'services' => $services,
            'servicesPayload' => $servicesPayload,
            'serviceModalities' => LegalContract::SERVICE_MODALITIES,
            'users' => $users,
            'usersPayload' => $usersPayload,
            'agencies' => $agencies,
            'contractTypes' => LegalContract::CONTRACT_TYPES,
            'appraisalCategories' => LegalContract::APPRAISAL_CATEGORIES,
            'statusMeta' => LegalContract::STATUS_META,
        ];
    }

    protected function buildStats(): array
    {
        $total = LegalContract::count();
        $venta = LegalContract::where('contract_type', 'venta')->count();
        $arriendo = LegalContract::where('contract_type', 'arriendo')->count();
        $corretaje = LegalContract::where('contract_type', 'corretaje')->count();
        $avaluo = LegalContract::where('contract_type', 'avaluo')->count();
        $serviciosProf = LegalContract::where('contract_type', 'servicios_profesionales')->count();
        $vigentes = LegalContract::where('status', 'vigente')->count();
        $enFirma = LegalContract::whereIn('status', ['en_revision', 'enviado_firma'])->count();
        $totalAmount = (float) LegalContract::where('status', '!=', 'anulado')->sum('amount');
        $totalCommission = (float) LegalContract::where('status', '!=', 'anulado')->sum('commission_amount');
        $trashed = LegalContract::onlyTrashed()->count();

        return [
            'total' => $total,
            'venta' => $venta,
            'arriendo' => $arriendo,
            'corretaje' => $corretaje,
            'avaluo' => $avaluo,
            'servicios_profesionales' => $serviciosProf,
            'vigentes' => $vigentes,
            'en_firma' => $enFirma,
            'total_amount' => $totalAmount,
            'total_commission' => $totalCommission,
            'trashed' => $trashed,
        ];
    }

    protected function resolveCommissionAmount(string $contractType, float $amount, float $commission, array $financial): float
    {
        if ($contractType !== 'servicios_profesionales') {
            return $commission;
        }
        $mode = (string) ($financial['service_commission_mode'] ?? '');
        if ($mode === 'no_aplica') {
            return 0.0;
        }
        $pct = isset($financial['commission_pct']) && is_numeric($financial['commission_pct']) ? (float) $financial['commission_pct'] : 0.0;
        $fixed = isset($financial['service_commission_fixed']) && is_numeric($financial['service_commission_fixed']) ? (float) $financial['service_commission_fixed'] : 0.0;

        if ($commission > 0) {
            return $commission;
        }
        if ($mode === 'mixta') {
            return round($amount * ($pct / 100)) + $fixed;
        }
        if ($mode === 'monto_fijo') {
            return $fixed;
        }
        if ($pct > 0 && $amount > 0) {
            return round($amount * ($pct / 100));
        }
        return $fixed > 0 ? $fixed : 0.0;
    }

    protected function parseMoney($raw): float
    {
        if (is_numeric($raw)) {
            return (float) $raw;
        }
        $clean = preg_replace('/[^0-9,\.]/', '', (string) $raw);
        if ($clean === '' || $clean === null) {
            return 0.0;
        }
        // Si tiene puntos de miles estilo Colombia (ej: 250.000.000) y sin coma decimal
        if (substr_count($clean, '.') > 1 && strpos($clean, ',') === false) {
            $clean = str_replace('.', '', $clean);
        } elseif (strpos($clean, '.') !== false && strpos($clean, ',') !== false) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (strpos($clean, ',') !== false) {
            $clean = str_replace(',', '.', $clean);
        } elseif (preg_match('/^\d+\.\d{3}$/', $clean)) {
            $clean = str_replace('.', '', $clean);
        }
        return (float) $clean;
    }

    protected function generateVerificationQr(LegalContract $contract): ?string
    {
        try {
            if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                $payload = 'CMI-JURIDICA|' . $contract->code . '|' . substr((string) $contract->verification_hash, 0, 16);
                return (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(86)->margin(1)->generate($payload);
            }
        } catch (\Throwable $e) {
            // Silently ignore if imagick/gd qr fails
        }
        return null;
    }
}
