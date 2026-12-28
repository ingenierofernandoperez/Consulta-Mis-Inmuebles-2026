<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\LegalContract;
use App\Models\LegalDocumentTemplate;
use App\Services\LegalDocumentCatalogSeeder;
use App\Services\LegalTemplateEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class LegalDocumentTemplateController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Asegura que AMBAS tablas del módulo de Jurídica existan antes de cualquier acción.
     */
    protected function ensureTables(bool $syncCatalog = false): void
    {
        LegalDocumentTemplate::ensureSchemaReady();
        LegalContract::ensureSchemaReady();
        if ($syncCatalog) {
            LegalDocumentCatalogSeeder::syncFullIndex(false);
        }
    }

    /**
     * Panel maestro de Modelos Jurídicos Dinámicos (Índice General + Parametrización).
     */
    public function index(Request $request)
    {
        $this->ensureTables(true);

        if ($request->ajax()) {
            $showTrashed = $request->get('trashed') === '1';
            $query = $showTrashed
                ? LegalDocumentTemplate::onlyTrashed()
                : LegalDocumentTemplate::query();

            if ($request->filled('part_number') && $request->get('part_number') !== 'all') {
                $query->where('part_number', (int) $request->get('part_number'));
            }
            if ($request->filled('status') && $request->get('status') !== 'all') {
                if ($request->get('status') === 'ready') {
                    $query->whereIn('status', ['parametrizado', 'publicado']);
                } else {
                    $query->where('status', $request->get('status'));
                }
            }
            if ($request->filled('contracting_category') && $request->get('contracting_category') !== 'all') {
                $query->where('contracting_category', $request->get('contracting_category'));
            }
            if ($request->get('core_only') === '1') {
                $query->where('is_real_estate_core', true);
            }

            $query->orderByRaw("CASE WHEN status = 'publicado' THEN 0 WHEN status = 'parametrizado' THEN 1 ELSE 2 END")
                ->orderBy('part_number')
                ->orderBy('id');

            return DataTables::of($query)
                ->filter(function ($q) use ($request) {
                    $search = trim((string) data_get($request->all(), 'search.value', ''));
                    if ($search !== '') {
                        $like = '%' . $search . '%';
                        $q->where(function ($sub) use ($like, $search) {
                            $sub->where('code', 'like', $like)
                                ->orWhere('title', 'like', $like)
                                ->orWhere('part_name', 'like', $like)
                                ->orWhere('title_section', 'like', $like)
                                ->orWhere('sub_section', 'like', $like)
                                ->orWhere('area_tag', 'like', $like)
                                ->orWhere('legal_basis', 'like', $like);
                            if (ctype_digit($search)) {
                                $sub->orWhere('source_page', (int) $search);
                            }
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('code_col', function (LegalDocumentTemplate $row) {
                    $page = $row->source_page
                        ? '<div style="font-size:11px;color:#64748b;margin-top:3px;">Pág. ' . (int) $row->source_page . '</div>'
                        : '<div style="font-size:11px;color:#6d28d9;margin-top:3px;">Anexo</div>';
                    $coreStar = $row->is_real_estate_core
                        ? '<span title="Modelo clave inmobiliario / notarial" style="display:inline-block;margin-top:4px;background:#fef3c7;color:#92400e;font-size:10px;font-weight:800;padding:1px 7px;border-radius:999px;">★ Inmobiliario</span>'
                        : '';
                    return '<div style="font-family:monospace;font-weight:800;font-size:12px;color:#0f172a;">' . e($row->code ?: ('JUR-' . $row->id)) . '</div>' . $page . $coreStar;
                })
                ->addColumn('title_col', function (LegalDocumentTemplate $row) {
                    $crumbs = [];
                    if ($row->part_name) {
                        $crumbs[] = e(Str::limit($row->part_name, 42));
                    }
                    if ($row->title_section) {
                        $crumbs[] = e(Str::limit($row->title_section, 42));
                    }
                    if ($row->sub_section) {
                        $crumbs[] = e(Str::limit($row->sub_section, 48));
                    }
                    $crumbHtml = !empty($crumbs)
                        ? '<div style="font-size:11.5px;color:#64748b;margin-top:3px;">' . implode(' <span style="color:#cbd5e1;">›</span> ', $crumbs) . '</div>'
                        : '';
                    $itemPrefix = $row->item_number ? '<span style="color:#1b5e20;font-weight:800;margin-right:4px;">' . e($row->item_number) . '</span>' : '';
                    $showUrl = route('backoffice.juridica.documentos.show', $row->id);
                    return '<a href="' . $showUrl . '" style="font-weight:700;color:#0f172a;font-size:13.5px;line-height:1.35;display:inline-block;">'
                        . $itemPrefix . e($row->title) . '</a>' . $crumbHtml;
                })
                ->addColumn('category_col', function (LegalDocumentTemplate $row) {
                    $badges = '';
                    if ($row->contracting_category && isset(LegalContract::CONTRACT_TYPES[$row->contracting_category])) {
                        $meta = LegalContract::CONTRACT_TYPES[$row->contracting_category];
                        $badges .= '<span style="display:inline-block;background:' . $meta['bg'] . ';color:' . $meta['color'] . ';padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;margin-bottom:4px;">'
                            . e($meta['label']) . '</span><br>';
                    }
                    if ($row->area_tag) {
                        $badges .= '<span style="display:inline-block;background:#f1f5f9;color:#334155;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;">'
                            . e($row->area_tag) . '</span>';
                    }
                    return $badges ?: '<span style="color:#94a3b8;font-size:11.5px;">General</span>';
                })
                ->addColumn('status_col', function (LegalDocumentTemplate $row) {
                    $meta = $row->statusMeta();
                    $varsCount = count($row->variablesArray());
                    $varsBadge = $varsCount > 0
                        ? '<div style="font-size:11px;color:#166534;font-weight:700;margin-top:4px;">{{ ' . $varsCount . ' variables }}</div>'
                        : '<div style="font-size:11px;color:#94a3b8;margin-top:4px;">Sin cuerpo aún</div>';
                    return '<span style="display:inline-flex;align-items:center;gap:4px;background:' . $meta['bg'] . ';color:' . $meta['color'] . ';padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:800;">'
                        . e($meta['label']) . '</span>' . $varsBadge;
                })
                ->addColumn('usage_col', function (LegalDocumentTemplate $row) {
                    return '<div style="font-weight:800;color:#0f172a;font-size:12.5px;">v' . (int) $row->version . '</div>'
                        . '<div style="font-size:11px;color:#64748b;">' . (int) $row->usage_count . ' usos</div>';
                })
                ->addColumn('action', function (LegalDocumentTemplate $row) use ($showTrashed) {
                    if ($showTrashed) {
                        return '<button type="button" class="btn-small green darken-2 white-text btnRestoreTemplate" data-id="' . $row->id . '" style="border-radius:8px;padding:0 10px;text-transform:none;">'
                            . '<i class="material-icons left" style="margin-right:4px;font-size:16px;">restore</i>Restaurar</button>';
                    }
                    $showUrl = route('backoffice.juridica.documentos.show', $row->id);
                    $editUrl = route('backoffice.juridica.documentos.edit', $row->id);
                    $useUrl = route('backoffice.juridica.contrataciones.create', [
                        'template_id' => $row->id,
                        'type' => $row->contracting_category ?: 'venta',
                    ]);
                    $editTitle = $row->hasBody() ? 'Editar y parametrizar plantilla' : 'Cargar y dinamizar modelo';
                    $editColor = $row->hasBody() ? '#1d4ed8' : '#15803d';

                    $btns = '<div style="display:inline-flex;gap:5px;align-items:center;justify-content:center;flex-wrap:wrap;">';
                    $btns .= '<a href="' . $editUrl . '" title="' . $editTitle . '" style="display:inline-flex;align-items:center;gap:3px;background:' . $editColor . ';color:#fff;padding:5px 9px;border-radius:8px;font-size:11.5px;font-weight:700;text-decoration:none;">'
                        . '<i class="material-icons" style="font-size:15px;">' . ($row->hasBody() ? 'tune' : 'note_add') . '</i>'
                        . ($row->hasBody() ? 'Dinamizar' : 'Cargar') . '</a>';
                    $btns .= '<a href="' . $showUrl . '" title="Ver ficha y probar variables" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#f1f5f9;color:#0f172a;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">visibility</i></a>';
                    if ($row->hasBody()) {
                        $btns .= '<a href="' . $useUrl . '" title="Usar en nueva contratación" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#fef3c7;color:#92400e;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">gavel</i></a>';
                    }
                    $btns .= '<button type="button" class="btnDuplicateTemplate" data-id="' . $row->id . '" title="Duplicar modelo" style="border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#eff6ff;color:#1d4ed8;border-radius:8px;"><i class="material-icons" style="font-size:16px;">content_copy</i></button>';
                    $btns .= '<button type="button" class="btnDeleteTemplate" data-id="' . $row->id . '" data-title="' . e($row->title) . '" title="Mover a papelera" style="border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#fee2e2;color:#b91c1c;border-radius:8px;"><i class="material-icons" style="font-size:16px;">delete</i></button>';
                    $btns .= '</div>';
                    return $btns;
                })
                ->rawColumns(['code_col', 'title_col', 'category_col', 'status_col', 'usage_col', 'action'])
                ->make(true);
        }

        $stats = $this->buildStats();

        return view('theme.backoffice.pages.juridica.documentos.index', [
            'stats' => $stats,
            'parts' => LegalDocumentTemplate::PARTS,
            'contractTypes' => LegalContract::CONTRACT_TYPES,
            'statusMeta' => LegalDocumentTemplate::STATUS_META,
        ]);
    }

    /**
     * Formulario de creación de un nuevo modelo jurídico dinámico.
     */
    public function create()
    {
        $this->ensureTables();

        $template = new LegalDocumentTemplate([
            'part_number' => 1,
            'status' => 'pendiente_modelo',
            'active' => 'Si',
            'is_real_estate_core' => true,
        ]);

        return view('theme.backoffice.pages.juridica.documentos.create', [
            'template' => $template,
            'parts' => LegalDocumentTemplate::PARTS,
            'variableGroups' => LegalTemplateEngine::standardVariableGroups(),
            'contractTypes' => LegalContract::CONTRACT_TYPES,
            'statusMeta' => LegalDocumentTemplate::STATUS_META,
        ]);
    }

    /**
     * Guarda un nuevo modelo jurídico dinámico.
     */
    public function store(Request $request)
    {
        $this->ensureTables();

        $data = $request->validate([
            'code' => 'nullable|string|max:32',
            'title' => 'required|string|max:340',
            'part_number' => 'required|integer|min:1|max:12',
            'title_section' => 'nullable|string|max:200',
            'sub_section' => 'nullable|string|max:220',
            'item_number' => 'nullable|string|max:30',
            'source_page' => 'nullable|integer|min:0|max:9999',
            'area_tag' => 'nullable|string|max:80',
            'contracting_category' => 'nullable|in:venta,arriendo,corretaje,avaluo,servicios_profesionales',
            'status' => 'required|in:pendiente_modelo,parametrizado,publicado',
            'legal_basis' => 'nullable|string|max:255',
            'body_html' => 'nullable|string',
            'notes' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
        ]);

        $partNum = (int) $data['part_number'];
        $bodyHtml = $data['body_html'] ?? null;
        $hasBody = trim(strip_tags((string) $bodyHtml)) !== '';
        $status = $data['status'];
        if ($hasBody && $status === 'pendiente_modelo') {
            $status = 'parametrizado';
        }

        $code = trim((string) ($data['code'] ?? ''));
        if ($code === '') {
            $next = LegalDocumentTemplate::withTrashed()->count() + 1;
            $code = 'JUR-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            while (LegalDocumentTemplate::withTrashed()->where('code', $code)->exists()) {
                $next++;
                $code = 'JUR-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            }
        }

        $vars = $hasBody ? LegalTemplateEngine::extractVariables($bodyHtml) : [];

        $template = LegalDocumentTemplate::create([
            'code' => $code,
            'title' => trim($data['title']),
            'slug' => LegalDocumentTemplate::generateUniqueSlug($data['title']),
            'part_number' => $partNum,
            'part_name' => LegalDocumentTemplate::PARTS[$partNum] ?? ('Parte ' . $partNum),
            'title_section' => $data['title_section'] ?? null,
            'sub_section' => $data['sub_section'] ?? null,
            'item_number' => $data['item_number'] ?? null,
            'source_page' => $data['source_page'] ?? null,
            'area_tag' => $data['area_tag'] ?? null,
            'contracting_category' => $data['contracting_category'] ?? null,
            'is_real_estate_core' => $request->boolean('is_real_estate_core'),
            'status' => $status,
            'legal_basis' => $data['legal_basis'] ?? null,
            'body_html' => $bodyHtml,
            'variables_schema' => !empty($vars) ? json_encode($vars, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'notes' => $data['notes'] ?? null,
            'version' => 1,
            'usage_count' => 0,
            'active' => $data['active'] ?? 'Si',
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('backoffice.juridica.documentos.show', $template->id)
            ->with('success', 'Modelo jurídico "' . $template->title . '" creado correctamente (' . $template->code . ').');
    }

    /**
     * Ficha del modelo, variables detectadas y generador rápido interactivo.
     */
    public function show($id)
    {
        $this->ensureTables(true);

        $template = LegalDocumentTemplate::withTrashed()->findOrFail($id);
        $variables = $template->variablesArray();
        try {
            $recentContracts = $template->contracts()->latest()->limit(8)->get();
        } catch (\Throwable $e) {
            $recentContracts = collect();
        }

        // Valores base por defecto de la agencia para probar el modelo al instante
        $defaultContext = $this->defaultAgencyContext();

        return view('theme.backoffice.pages.juridica.documentos.show', [
            'template' => $template,
            'variables' => $variables,
            'defaultContext' => $defaultContext,
            'recentContracts' => $recentContracts,
            'contractTypes' => LegalContract::CONTRACT_TYPES,
            'statusMeta' => LegalDocumentTemplate::STATUS_META,
        ]);
    }

    /**
     * Estudio de parametrización y dinamización del modelo jurídico.
     */
    public function edit($id)
    {
        $this->ensureTables(true);

        $template = LegalDocumentTemplate::withTrashed()->findOrFail($id);

        return view('theme.backoffice.pages.juridica.documentos.edit', [
            'template' => $template,
            'parts' => LegalDocumentTemplate::PARTS,
            'variableGroups' => LegalTemplateEngine::standardVariableGroups(),
            'contractTypes' => LegalContract::CONTRACT_TYPES,
            'statusMeta' => LegalDocumentTemplate::STATUS_META,
        ]);
    }

    /**
     * Actualiza metadatos, cuerpo dinámico y esquema de variables detectadas.
     */
    public function update(Request $request, $id)
    {
        $this->ensureTables();

        $template = LegalDocumentTemplate::withTrashed()->findOrFail($id);

        $data = $request->validate([
            'code' => 'nullable|string|max:32',
            'title' => 'required|string|max:340',
            'part_number' => 'required|integer|min:1|max:12',
            'title_section' => 'nullable|string|max:200',
            'sub_section' => 'nullable|string|max:220',
            'item_number' => 'nullable|string|max:30',
            'source_page' => 'nullable|integer|min:0|max:9999',
            'area_tag' => 'nullable|string|max:80',
            'contracting_category' => 'nullable|in:venta,arriendo,corretaje,avaluo,servicios_profesionales',
            'status' => 'required|in:pendiente_modelo,parametrizado,publicado',
            'legal_basis' => 'nullable|string|max:255',
            'body_html' => 'nullable|string',
            'notes' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
        ]);

        $partNum = (int) $data['part_number'];
        $bodyHtml = $data['body_html'] ?? null;
        $hasBody = trim(strip_tags((string) $bodyHtml)) !== '';
        $bodyChanged = trim((string) $bodyHtml) !== trim((string) $template->body_html);

        $status = $data['status'];
        if ($hasBody && $status === 'pendiente_modelo') {
            $status = 'parametrizado';
        } elseif (!$hasBody && $status !== 'pendiente_modelo') {
            $status = 'pendiente_modelo';
        }

        $vars = $hasBody ? LegalTemplateEngine::extractVariables($bodyHtml) : [];

        $template->fill([
            'code' => trim((string) ($data['code'] ?? '')) ?: $template->code,
            'title' => trim($data['title']),
            'slug' => LegalDocumentTemplate::generateUniqueSlug($data['title'], $template->id),
            'part_number' => $partNum,
            'part_name' => LegalDocumentTemplate::PARTS[$partNum] ?? ('Parte ' . $partNum),
            'title_section' => $data['title_section'] ?? null,
            'sub_section' => $data['sub_section'] ?? null,
            'item_number' => $data['item_number'] ?? null,
            'source_page' => $data['source_page'] ?? null,
            'area_tag' => $data['area_tag'] ?? null,
            'contracting_category' => $data['contracting_category'] ?? null,
            'is_real_estate_core' => $request->boolean('is_real_estate_core'),
            'status' => $status,
            'legal_basis' => $data['legal_basis'] ?? null,
            'body_html' => $bodyHtml,
            'variables_schema' => !empty($vars) ? json_encode($vars, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'notes' => $data['notes'] ?? null,
            'version' => $bodyChanged ? ((int) $template->version + 1) : (int) $template->version,
            'active' => $data['active'] ?? $template->active,
            'updated_by' => auth()->id(),
        ]);
        $template->save();

        return redirect()
            ->route('backoffice.juridica.documentos.show', $template->id)
            ->with('success', 'Modelo "' . $template->title . '" actualizado (v' . $template->version . ' · ' . count($vars) . ' variables detectadas).');
    }

    /**
     * AJAX: Compila vista previa en vivo con valores diligenciados o un HTML en edición.
     */
    public function previewCompile(Request $request, $id)
    {
        $this->ensureTables();
        $template = LegalDocumentTemplate::withTrashed()->findOrFail($id);

        $rawHtml = $request->filled('body_html') ? (string) $request->input('body_html') : (string) ($template->body_html ?? '');
        $values = $request->input('values', []);
        if (!is_array($values)) {
            $values = [];
        }

        $context = array_merge($this->defaultAgencyContext(), array_filter($values, function ($v) {
            return $v !== null && trim((string) $v) !== '';
        }));

        $compiled = LegalTemplateEngine::compile($rawHtml, $context, true);
        $vars = LegalTemplateEngine::extractVariables($rawHtml);
        $missing = 0;
        foreach ($vars as $v) {
            if (empty($context[$v['key']])) {
                $missing++;
            }
        }

        return response()->json([
            'success' => true,
            'html' => $compiled,
            'variables' => $vars,
            'missing_count' => $missing,
        ]);
    }

    /**
     * Vista imprimible rápida desde la ficha del modelo (con variables rellenadas).
     */
    public function quickPrint(Request $request, $id)
    {
        $this->ensureTables();
        $template = LegalDocumentTemplate::withTrashed()->findOrFail($id);

        $values = $request->input('values', []);
        if (!is_array($values)) {
            $values = [];
        }
        $context = array_merge($this->defaultAgencyContext(), array_filter($values, function ($v) {
            return $v !== null && trim((string) $v) !== '';
        }));

        $compiledHtml = LegalTemplateEngine::compile((string) ($template->body_html ?? ''), $context, false);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        $virtualContract = new LegalContract([
            'code' => $template->code . '-' . date('Ymd'),
            'contract_type' => $template->contracting_category ?: 'venta',
            'title' => $template->title,
            'rendered_html' => $compiledHtml,
            'status' => 'borrador',
        ]);
        $virtualContract->refreshVerificationHash();

        return view('theme.backoffice.pages.juridica.contrataciones.print', [
            'contract' => $virtualContract,
            'agency' => $agency,
            'template' => $template,
            'qrSvg' => null,
            'isQuickPreview' => true,
        ]);
    }

    /**
     * Descarga rápida en formato Word (.doc) desde la ficha del modelo.
     */
    public function quickExportWord(Request $request, $id)
    {
        $this->ensureTables();
        $template = LegalDocumentTemplate::withTrashed()->findOrFail($id);

        $values = $request->input('values', []);
        if (!is_array($values)) {
            $values = [];
        }
        $context = array_merge($this->defaultAgencyContext(), array_filter($values, function ($v) {
            return $v !== null && trim((string) $v) !== '';
        }));

        $compiledHtml = LegalTemplateEngine::compile((string) ($template->body_html ?? ''), $context, false);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $agencyName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
        $agencyNit = optional($agency)->nit ?: '901.575.056-8';

        $docHtml = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">'
            . '<head><meta charset="utf-8"><title>' . e($template->title) . '</title>'
            . '<style>body{font-family:Georgia,serif;font-size:11.5pt;line-height:1.55;color:#111;margin:2.2cm;}h1,h2,h3{color:#0f291e;font-family:Arial,sans-serif;}p{text-align:justify;margin-bottom:10pt;}</style>'
            . '</head><body>'
            . '<div style="border-bottom:2px solid #1b5e20;padding-bottom:8px;margin-bottom:16px;font-family:Arial,sans-serif;font-size:9pt;color:#475569;">'
            . '<strong>' . e($agencyName) . '</strong> · NIT ' . e($agencyNit) . ' · Modelo ' . e($template->code) . ' (v' . (int) $template->version . ')'
            . '</div>'
            . $compiledHtml
            . '</body></html>';

        $filename = Str::slug($template->code . '-' . Str::limit($template->title, 50, '')) . '.doc';

        return response($docHtml, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Sincroniza (idempotente) todo el Índice General del PDF en base de datos.
     */
    public function syncIndex()
    {
        $this->ensureTables();
        $res = LegalDocumentCatalogSeeder::syncFullIndex(true);
        return redirect()
            ->route('backoffice.juridica.documentos.index')
            ->with('success', 'Índice Jurídico sincronizado: ' . $res['created'] . ' nuevos títulos agregados · ' . $res['total'] . ' modelos totales en biblioteca.');
    }

    /**
     * Duplica un modelo jurídico para crear variantes personalizadas.
     */
    public function duplicate($id)
    {
        $this->ensureTables();
        $source = LegalDocumentTemplate::withTrashed()->findOrFail($id);

        $next = LegalDocumentTemplate::withTrashed()->count() + 1;
        $code = 'JUR-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        while (LegalDocumentTemplate::withTrashed()->where('code', $code)->exists()) {
            $next++;
            $code = 'JUR-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        }

        $copy = $source->replicate();
        $copy->code = $code;
        $copy->title = Str::limit($source->title, 320, '') . ' (Copia)';
        $copy->slug = LegalDocumentTemplate::generateUniqueSlug($copy->title);
        $copy->usage_count = 0;
        $copy->version = 1;
        $copy->created_by = auth()->id();
        $copy->updated_by = auth()->id();
        $copy->save();

        return response()->json([
            'success' => true,
            'message' => 'Modelo duplicado como ' . $copy->code,
            'id' => $copy->id,
            'edit_url' => route('backoffice.juridica.documentos.edit', $copy->id),
        ]);
    }

    public function toggleActive($id)
    {
        $this->ensureTables();
        $template = LegalDocumentTemplate::findOrFail($id);
        $template->active = $template->active === 'Si' ? 'No' : 'Si';
        $template->updated_by = auth()->id();
        $template->save();

        return response()->json([
            'success' => true,
            'active' => $template->active,
            'message' => $template->active === 'Si' ? 'Modelo activado.' : 'Modelo desactivado.',
        ]);
    }

    public function destroy($id)
    {
        $this->ensureTables();
        $template = LegalDocumentTemplate::findOrFail($id);
        $template->delete();

        return response()->json([
            'success' => true,
            'message' => 'Modelo enviado a la papelera.',
        ]);
    }

    public function restoreAjax($id)
    {
        $this->ensureTables();
        $template = LegalDocumentTemplate::onlyTrashed()->findOrFail($id);
        $template->restore();

        return response()->json([
            'success' => true,
            'message' => 'Modelo restaurado correctamente.',
        ]);
    }

    protected function buildStats(): array
    {
        $total = LegalDocumentTemplate::count();
        $pendientes = LegalDocumentTemplate::where('status', 'pendiente_modelo')->count();
        $parametrizados = LegalDocumentTemplate::where('status', 'parametrizado')->count();
        $publicados = LegalDocumentTemplate::where('status', 'publicado')->count();
        $core = LegalDocumentTemplate::where('is_real_estate_core', true)->count();
        $trashed = LegalDocumentTemplate::onlyTrashed()->count();

        $byPart = LegalDocumentTemplate::select('part_number', DB::raw('COUNT(*) as total'))
            ->groupBy('part_number')
            ->pluck('total', 'part_number')
            ->all();

        $byCategory = LegalDocumentTemplate::whereNotNull('contracting_category')
            ->select('contracting_category', DB::raw('COUNT(*) as total'))
            ->groupBy('contracting_category')
            ->pluck('total', 'contracting_category')
            ->all();

        return [
            'total' => $total,
            'pendientes' => $pendientes,
            'parametrizados' => $parametrizados,
            'publicados' => $publicados,
            'listos' => $parametrizados + $publicados,
            'core' => $core,
            'trashed' => $trashed,
            'by_part' => $byPart,
            'by_category' => $byCategory,
        ];
    }

    protected function defaultAgencyContext(): array
    {
        $dummy = new LegalContract(['contract_type' => 'venta', 'code' => 'VISTA-PREVIA']);
        return LegalTemplateEngine::buildContextFromContract($dummy);
    }
}
