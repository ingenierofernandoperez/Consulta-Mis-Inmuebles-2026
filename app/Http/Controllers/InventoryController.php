<?php

namespace App\Http\Controllers;

use App\Exports\InventoryExport;
use App\Imports\InventoryImport;
use App\Models\Agency;
use App\Models\Inventory;
use App\Models\LegalContract;
use App\Models\Property;
use App\Models\SignatureEnvelope;
use App\Models\TypeInventory;
use App\Models\User;
use App\Services\InventoryCatalogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class InventoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function ensureTables(): void
    {
        Inventory::ensureSchemaReady();
        SignatureEnvelope::ensureSchemaReady();
        LegalContract::ensureSchemaReady();
    }

    /**
     * Panel maestro de Actas Dinámicas de Inventario de Inmuebles.
     */
    public function index(Request $request)
    {
        $this->ensureTables();

        if ($request->ajax()) {
            $showTrashed = $request->get('trashed') === '1';
            $query = ($showTrashed ? Inventory::onlyTrashed() : Inventory::query())
                ->with(['property', 'contract']);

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
                                ->orWhere('name', 'like', $like)
                                ->orWhere('property_name', 'like', $like)
                                ->orWhere('property_code', 'like', $like)
                                ->orWhere('property_address', 'like', $like)
                                ->orWhere('parties_json', 'like', $like);
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('code_col', function (Inventory $row) {
                    $url = route('backoffice.inventory.show', $row->id);
                    $code = $row->code ?: ('INV-' . $row->id);
                    $propCode = $row->property_code ? '<div style="font-size:11px;color:#15803d;font-weight:700;margin-top:2px;">Inm: ' . e($row->property_code) . '</div>' : '';
                    return '<a href="' . $url . '" style="font-family:monospace;font-weight:800;font-size:12.5px;color:#0f172a;">' . e($code) . '</a>' . $propCode;
                })
                ->addColumn('property_col', function (Inventory $row) {
                    $url = route('backoffice.inventory.show', $row->id);
                    $title = $row->name ?: ($row->property_name ?: 'Acta de Inventario #' . $row->id);
                    $addr = $row->property_address ?: optional($row->property)->address;
                    return '<a href="' . $url . '" style="font-weight:700;color:#0f172a;font-size:13.2px;">' . e(Str::limit($title, 62)) . '</a>'
                        . ($addr ? '<div style="font-size:11.5px;color:#64748b;margin-top:2px;">' . e(Str::limit($addr, 68)) . '</div>' : '');
                })
                ->addColumn('parties_col', function (Inventory $row) {
                    $p = $row->partiesArray();
                    $arr = $p['landlord']['name'] ?? ($p['owner']['name'] ?? '');
                    $ten = $p['tenant']['name'] ?? '';
                    $html = '';
                    if ($arr !== '') $html .= '<div style="font-size:11.8px;color:#0f172a;"><strong>Arrendador:</strong> ' . e(Str::limit($arr, 28)) . '</div>';
                    if ($ten !== '') $html .= '<div style="font-size:11.8px;color:#475569;margin-top:2px;"><strong>Arrendatario:</strong> ' . e(Str::limit($ten, 28)) . '</div>';
                    return $html ?: '<span style="color:#94a3b8;font-size:11.5px;">Sin partes aún</span>';
                })
                ->addColumn('dates_col', function (Inventory $row) {
                    $ini = $row->initial_date ? date('d/m/Y', strtotime($row->initial_date)) : '—';
                    $fin = $row->final_date ? date('d/m/Y', strtotime($row->final_date)) : 'Pendiente';
                    return '<div style="font-size:11.8px;color:#0f172a;">Inicial: <strong>' . $ini . '</strong></div>'
                        . '<div style="font-size:11.5px;color:#64748b;margin-top:2px;">Final: ' . $fin . '</div>';
                })
                ->addColumn('summary_col', function (Inventory $row) {
                    $m = $row->summaryMetrics();
                    $det = count($m['deteriorations']);
                    $html = '<div style="font-size:11.5px;font-weight:700;color:#0f172a;">' . $m['enabled_spaces'] . ' áreas · ' . $m['total_items'] . ' ítems</div>';
                    if ($det > 0) {
                        $html .= '<span style="display:inline-block;margin-top:3px;background:#fee2e2;color:#991b1b;padding:1px 7px;border-radius:999px;font-size:10.5px;font-weight:800;">' . $det . ' novedad(es)</span>';
                    } else {
                        $html .= '<span style="display:inline-block;margin-top:3px;background:#ecfdf5;color:#166534;padding:1px 7px;border-radius:999px;font-size:10.5px;font-weight:700;">B:' . $m['init_b'] . ' R:' . $m['init_r'] . ' M:' . $m['init_m'] . '</span>';
                    }
                    return $html;
                })
                ->addColumn('status_col', function (Inventory $row) {
                    $meta = $row->statusMeta();
                    return '<span style="display:inline-block;background:' . $meta['bg'] . ';color:' . $meta['color'] . ';padding:4px 10px;border-radius:999px;font-size:11.2px;font-weight:800;">' . e($meta['label']) . '</span>';
                })
                ->addColumn('action', function (Inventory $row) use ($showTrashed) {
                    if ($showTrashed) {
                        return '<button type="button" class="btn-small green darken-2 white-text btnRestoreInventory" data-id="' . $row->id . '">Restaurar</button>';
                    }
                    $showUrl = route('backoffice.inventory.show', $row->id);
                    $editUrl = route('backoffice.inventory.edit', $row->id);
                    $printUrl = route('backoffice.inventory.print_item', $row->id);
                    $signUrl = route('backoffice.juridica.firmas.create', ['source' => 'inventario', 'id' => $row->id]);

                    return '<div style="display:inline-flex;gap:5px;align-items:center;justify-content:center;">'
                        . '<a href="' . $showUrl . '" title="Ver acta y resumen" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#dcfce7;color:#166534;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">visibility</i></a>'
                        . '<a href="' . $editUrl . '" title="Diligenciar / Editar inventario" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#dbeafe;color:#1d4ed8;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">edit</i></a>'
                        . '<a href="' . $printUrl . '" target="_blank" title="Imprimir / PDF Oficial con Marca de Agua" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#f1f5f9;color:#0f172a;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">print</i></a>'
                        . '<a href="' . $signUrl . '" title="Solicitar Firmas Electrónicas" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#fef3c7;color:#92400e;border-radius:8px;text-decoration:none;"><i class="material-icons" style="font-size:17px;">border_color</i></a>'
                        . '<button type="button" class="btnDeleteInventory" data-id="' . $row->id . '" data-name="' . e($row->name ?: $row->code) . '" title="Mover a papelera" style="border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:#fee2e2;color:#b91c1c;border-radius:8px;"><i class="material-icons" style="font-size:16px;">delete</i></button>'
                        . '</div>';
                })
                ->rawColumns(['code_col', 'property_col', 'parties_col', 'dates_col', 'summary_col', 'status_col', 'action'])
                ->make(true);
        }

        $stats = [
            'total' => Inventory::count(),
            'firmados' => Inventory::whereIn('status', ['firmado', 'cerrado'])->count(),
            'en_firma' => Inventory::where('status', 'en_firma')->count(),
            'restitucion' => Inventory::where('status', 'restitucion')->count(),
            'trashed' => Inventory::onlyTrashed()->count(),
        ];

        return view('theme.backoffice.pages.inventory.index', [
            'stats' => $stats,
            'statusMeta' => Inventory::STATUS_META,
        ]);
    }

    /**
     * Asistente de nueva Acta Dinámica de Inventario de Inmueble.
     */
    public function create(Request $request)
    {
        $this->ensureTables();

        $inventory = new Inventory([
            'initial_date' => date('Y-m-d'),
            'inventory_type' => 'entrega_inicial',
            'status' => 'entrega_inicial',
            'active' => 'Si',
            'property_id' => $request->get('property_id'),
            'contract_id' => $request->get('contract_id'),
        ]);

        return view('theme.backoffice.pages.inventory.create', array_merge(
            ['inventory' => $inventory],
            $this->formLookups()
        ));
    }

    /**
     * Guarda una nueva Acta Dinámica de Inventario.
     */
    public function store(Request $request)
    {
        $this->ensureTables();
        $validated = $this->validateInventory($request);

        $inventory = new Inventory();
        $inventory->code = Inventory::generateCode();
        $inventory->created_by = auth()->id();

        $this->hydrateAndSave($inventory, $request, $validated);

        return redirect()
            ->route('backoffice.inventory.show', $inventory->id)
            ->with('success', 'Acta de Inventario ' . $inventory->code . ' creada correctamente.');
    }

    /**
     * Expediente del Inventario con estadísticas, novedades, galería y estado de firmas electrónicas.
     */
    public function show($id)
    {
        $this->ensureTables();

        $inventory = $this->findInventory($id);
        $inventory->load(['property', 'contract', 'agency', 'type_inventory']);

        try {
            $envelopes = $inventory->signatureEnvelopes()->with('signers')->get();
        } catch (\Throwable $e) {
            $envelopes = collect();
        }

        $qrSvg = $this->generateQr($inventory);

        return view('theme.backoffice.pages.inventory.show', [
            'inventory' => $inventory,
            'summary' => $inventory->summaryMetrics(),
            'envelopes' => $envelopes,
            'statusMeta' => Inventory::STATUS_META,
            'qrSvg' => $qrSvg,
        ]);
    }

    /**
     * Edición dinámica completa del Acta de Inventario (entrega inicial y/o restitución final).
     */
    public function edit($id)
    {
        $this->ensureTables();
        $inventory = $this->findInventory($id);

        return view('theme.backoffice.pages.inventory.edit', array_merge(
            ['inventory' => $inventory],
            $this->formLookups()
        ));
    }

    /**
     * Actualiza el Acta Dinámica de Inventario y recalcula su sello SHA-256.
     */
    public function update(Request $request, $id)
    {
        $this->ensureTables();
        $inventory = $this->findInventory($id);
        $validated = $this->validateInventory($request);

        $this->hydrateAndSave($inventory, $request, $validated);

        return redirect()
            ->route('backoffice.inventory.show', $inventory->id)
            ->with('success', 'Acta de Inventario ' . $inventory->code . ' actualizada correctamente.');
    }

    /**
     * Formato Oficial Imprimible / PDF con Encabezado Corporativo, Marca de Agua y Pie Paginado.
     */
    public function printItem($id)
    {
        $this->ensureTables();
        $inventory = $this->findInventory($id);
        $inventory->load(['property', 'contract', 'agency']);
        $agency = $inventory->agency ?: Agency::where('active', 'Si')->orWhere('id', 1)->first();

        try {
            $latestEnvelope = $inventory->signatureEnvelopes()->with('signers')->first();
        } catch (\Throwable $e) {
            $latestEnvelope = null;
        }

        return view('theme.backoffice.pages.inventory.print', [
            'inventory' => $inventory,
            'agency' => $agency,
            'latestEnvelope' => $latestEnvelope,
            'qrSvg' => $this->generateQr($inventory),
        ]);
    }

    /**
     * Compatibilidad con ruta legacy /inventory/print.
     */
    public function print()
    {
        return redirect()->route('backoffice.inventory.index');
    }

    /**
     * AJAX: Cambia estado del inventario en el pipeline.
     */
    public function updateStatus(Request $request, $id)
    {
        $this->ensureTables();
        $request->validate([
            'status' => 'required|in:borrador,entrega_inicial,en_firma,firmado,restitucion,cerrado',
        ]);
        $inventory = $this->findInventory($id);
        $inventory->status = $request->input('status');
        $inventory->updated_by = auth()->id();
        $inventory->refreshVerificationHash();
        $inventory->save();

        return response()->json([
            'success' => true,
            'status' => $inventory->status,
            'meta' => $inventory->statusMeta(),
            'message' => 'Estado del inventario actualizado a "' . $inventory->statusMeta()['label'] . '".',
        ]);
    }

    /**
     * Duplica un acta de inventario para reutilizar su configuración de espacios.
     */
    public function duplicate($id)
    {
        $this->ensureTables();
        $src = $this->findInventory($id);
        $copy = $src->replicate();
        $copy->code = Inventory::generateCode();
        $copy->name = Str::limit($src->name ?: 'Inventario', 210, '') . ' (Copia)';
        $copy->slug = Inventory::generateUniqueSlug($copy->name);
        $copy->status = 'borrador';
        $copy->created_by = auth()->id();
        $copy->updated_by = auth()->id();
        $copy->refreshVerificationHash();
        $copy->save();

        return response()->json([
            'success' => true,
            'id' => $copy->id,
            'message' => 'Inventario duplicado como ' . $copy->code,
        ]);
    }

    public function destroy($id)
    {
        $this->ensureTables();
        $inventory = $this->findInventory($id);
        $inventory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Acta de inventario enviada a la papelera.',
        ]);
    }

    public function restoreAjax($id)
    {
        $this->ensureTables();
        $inventory = Inventory::onlyTrashed()->findOrFail($id);
        $inventory->restore();

        return response()->json([
            'success' => true,
            'message' => 'Acta de inventario restaurada correctamente.',
        ]);
    }

    public function restore()
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(
            Inventory::class,
            'Inventarios de Inmuebles',
            'backoffice.inventory.index',
            'backoffice.inventory.make_restore'
        );
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore(
            $request,
            Inventory::class,
            'backoffice.inventory.index',
            'Inventarios de Inmuebles',
            $id
        );
    }

    public function import()
    {
        return view('theme.backoffice.pages.inventory.import');
    }

    public function make_import(Request $request)
    {
        Excel::import(new InventoryImport, $request->file('excel'));
        return redirect()->route('backoffice.inventory.index')->with('success', 'Inventarios importados correctamente.');
    }

    public function export()
    {
        return Excel::download(new InventoryExport, 'Inventarios-' . date('Y-m-d') . '.xlsx');
    }

    protected function findInventory($id): Inventory
    {
        if ($id instanceof Inventory) {
            return $id;
        }
        if (ctype_digit((string) $id)) {
            $found = Inventory::withTrashed()->find((int) $id);
            if ($found) return $found;
        }
        return Inventory::withTrashed()->where('slug', $id)->firstOrFail();
    }

    protected function validateInventory(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:250',
            'property_id' => 'nullable|integer',
            'contract_id' => 'nullable|integer',
            'agency_id' => 'nullable|integer',
            'type_inventory_id' => 'nullable|integer',
            'landlord_user_id' => 'nullable|integer',
            'tenant_user_id' => 'nullable|integer',
            'owner_user_id' => 'nullable|integer',
            'inventory_type' => 'nullable|in:entrega_inicial,entrega_final,mixto',
            'initial_date' => 'nullable|date',
            'final_date' => 'nullable|date',
            'property_name' => 'nullable|string|max:250',
            'property_code' => 'nullable|string|max:60',
            'property_address' => 'nullable|string|max:250',
            'status' => 'nullable|in:borrador,entrega_inicial,en_firma,firmado,restitucion,cerrado',
            'legal_clause_text' => 'nullable|string',
            'observations' => 'nullable|string',
            'spaces_payload' => 'nullable|string',
            'utilities_payload' => 'nullable|string',
            'keys_payload' => 'nullable|string',
            'video_url' => 'nullable|string|max:500',
        ]);
    }

    protected function hydrateAndSave(Inventory $inventory, Request $request, array $validated): void
    {
        $parties = $request->input('parties', []);
        if (!is_array($parties)) $parties = [];

        $spaces = json_decode((string) ($validated['spaces_payload'] ?? ''), true);
        if (!is_array($spaces) || empty($spaces)) {
            $spaces = $inventory->exists ? $inventory->spacesArray() : InventoryCatalogService::defaultSpaces();
        }

        $utilities = json_decode((string) ($validated['utilities_payload'] ?? ''), true);
        if (!is_array($utilities) || empty($utilities)) {
            $utilities = $inventory->exists ? $inventory->utilitiesArray() : InventoryCatalogService::defaultUtilities();
        }

        $keys = json_decode((string) ($validated['keys_payload'] ?? ''), true);
        if (!is_array($keys) || empty($keys)) {
            $keys = $inventory->exists ? $inventory->keysArray() : InventoryCatalogService::defaultKeys();
        }

        $evidences = $inventory->evidencesArray();
        $evidences['video_url'] = trim((string) ($validated['video_url'] ?? ($evidences['video_url'] ?? '')));
        $photos = $evidences['photos'] ?? [];

        if ($request->hasFile('evidence_photos')) {
            $dir = public_path('archives/inventories/evidences');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            foreach ((array) $request->file('evidence_photos') as $file) {
                if ($file && \App\Support\ImageUploadHelper::isValidUploadedFile($file)) {
                    $base = Str::slug($inventory->code ?: 'inv') . '-' . uniqid();
                    $fname = \App\Support\ImageUploadHelper::moveAndProcess($file, $dir, $base, [
                        'max_width' => 1600,
                        'max_height' => null,
                        'quality' => 88,
                    ]);
                    $photos[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => 'archives/inventories/evidences/' . $fname,
                        'uploaded_at' => now()->format('d/m/Y H:i'),
                    ];
                }
            }
        }
        $evidences['photos'] = $photos;

        $agencyId = $validated['agency_id'] ?? null;
        if (!$agencyId) {
            try {
                $agencyId = optional(Agency::where('active', 'Si')->orWhere('id', 1)->first())->id;
            } catch (\Throwable $e) {
                $agencyId = null;
            }
        }

        $inventory->fill([
            'name' => trim($validated['name']),
            'slug' => $inventory->exists
                ? Inventory::generateUniqueSlug($validated['name'], $inventory->id)
                : Inventory::generateUniqueSlug($validated['name']),
            'property_id' => $validated['property_id'] ?: null,
            'contract_id' => $validated['contract_id'] ?: null,
            'agency_id' => $agencyId,
            'type_inventory_id' => $validated['type_inventory_id'] ?: null,
            'landlord_user_id' => $validated['landlord_user_id'] ?: null,
            'tenant_user_id' => $validated['tenant_user_id'] ?: null,
            'owner_user_id' => $validated['owner_user_id'] ?: null,
            'inventory_type' => $validated['inventory_type'] ?: 'entrega_inicial',
            'initial_date' => $validated['initial_date'] ?: null,
            'final_date' => $validated['final_date'] ?: null,
            'property_name' => $validated['property_name'] ?? null,
            'property_code' => $validated['property_code'] ?? null,
            'property_address' => $validated['property_address'] ?? null,
            'parties_json' => json_encode($parties, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'spaces_json' => json_encode($spaces, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'utilities_json' => json_encode($utilities, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'keys_json' => json_encode($keys, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'evidences_json' => json_encode($evidences, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'legal_clause_text' => $validated['legal_clause_text'] ?: InventoryCatalogService::defaultLegalClause(),
            'observations' => $validated['observations'] ?? null,
            'status' => $validated['status'] ?: 'entrega_inicial',
            'active' => 'Si',
            'updated_by' => auth()->id(),
        ]);

        $inventory->refreshVerificationHash();
        $inventory->save();

        try {
            \App\Support\BarcodeService::generateForInventory($inventory, true);
        } catch (\Throwable $e) {
            Log::warning('Error generando código de barras de inventario #' . $inventory->id . ': ' . $e->getMessage());
        }
    }

    protected function formLookups(): array
    {
        try {
            $properties = Property::with(['category', 'city', 'state'])->orderByDesc('id')->limit(400)->get();
        } catch (\Throwable $e) {
            $properties = collect();
        }

        $propertiesPayload = [];
        foreach ($properties as $p) {
            $propertiesPayload[$p->id] = [
                'id' => $p->id,
                'code' => (string) ($p->code ?? ''),
                'title' => (string) ($p->title ?? ''),
                'category' => (string) (optional($p->category)->name ?? ''),
                'address' => (string) ($p->address ?? ''),
                'city' => (string) (optional($p->city)->city_name ?? ''),
                'bedrooms' => (int) ($p->bedrooms ?? 0),
                'bathrooms' => (int) ($p->bathrooms ?? 0),
                'garages' => (int) ($p->garages ?? 0),
                'owner_id' => $p->owner_id,
                'tenant_id' => $p->tenant_id,
            ];
        }

        try {
            $users = User::with('typedocument')->orderBy('fullname')->limit(600)->get(['id', 'name', 'last_name', 'fullname', 'code', 'type_document_id', 'document', 'phone', 'email']);
        } catch (\Throwable $e) {
            $users = collect();
        }

        $usersPayload = [];
        foreach ($users as $u) {
            $usersPayload[$u->id] = [
                'id' => $u->id,
                'name' => trim((string) ($u->fullname ?: trim($u->name . ' ' . $u->last_name))),
                'code' => (string) ($u->code ?: ('USR-' . $u->id)),
                'doc_type' => optional($u->typedocument)->prefix ?: 'C.C.',
                'doc_number' => (string) ($u->document ?? ''),
                'phone' => (string) ($u->phone ?? ''),
                'email' => (string) ($u->email ?? ''),
            ];
        }

        try {
            $contracts = LegalContract::latest('id')->limit(200)->get(['id', 'code', 'title', 'contract_type']);
        } catch (\Throwable $e) {
            $contracts = collect();
        }

        try {
            $agencies = Agency::orderBy('id')->get();
        } catch (\Throwable $e) {
            $agencies = collect();
        }

        try {
            $typeInventories = TypeInventory::where('active', 'Si')->get();
        } catch (\Throwable $e) {
            $typeInventories = collect();
        }

        return [
            'properties' => $properties,
            'propertiesPayload' => $propertiesPayload,
            'users' => $users,
            'usersPayload' => $usersPayload,
            'contracts' => $contracts,
            'agencies' => $agencies,
            'typeInventories' => $typeInventories,
            'statusMeta' => Inventory::STATUS_META,
            'defaultLegalClause' => InventoryCatalogService::defaultLegalClause(),
        ];
    }

    protected function generateQr(Inventory $inventory): ?string
    {
        try {
            if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                $payload = 'CMI-INV|' . $inventory->code . '|' . substr((string) $inventory->verification_hash, 0, 16);
                return (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(80)->margin(1)->generate($payload);
            }
        } catch (\Throwable $e) {
        }
        return null;
    }
}
