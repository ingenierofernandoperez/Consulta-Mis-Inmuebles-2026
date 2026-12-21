<?php

namespace App\Http\Controllers;

use App\Exports\BankExport;
use App\Http\Requests\Bank\StoreRequest;
use App\Http\Requests\Bank\UpdateRequest;
use App\Imports\BankImport;
use App\Models\Bank;
use App\Models\TypeAccountBank;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class BankController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        Bank::ensureSchemaReady();

        if (!$request->ajax()) {
            Bank::seedColombiaBanks(false);
        }

        if ($request->ajax()) {
            $banks = Bank::withTrashed()
                ->withCount('agencies')
                ->orderBy('name', 'ASC')
                ->get();

            return DataTables::of($banks)
                ->addIndexColumn()
                ->addColumn('entity_col', function (Bank $b) {
                    $logoUrl = $b->logoUrl();
                    $avatar = $logoUrl
                        ? '<img src="' . e($logoUrl) . '" alt="' . e($b->name) . '" style="width:42px;height:42px;border-radius:10px;object-fit:contain;background:#fff;border:1px solid #e2e8f0;padding:3px;flex-shrink:0;">'
                        : '<span style="width:42px;height:42px;border-radius:10px;background:' . e($b->brandColor()) . ';color:#fff;font-weight:900;font-size:13px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">' . e($b->initials()) . '</span>';

                    $trashed = $b->trashed()
                        ? ' <span style="background:#fee2e2;color:#991b1b;padding:2px 7px;border-radius:999px;font-size:10px;font-weight:800;">En papelera</span>'
                        : '';
                    $web = !empty($b->website)
                        ? '<a href="' . e($b->website) . '" target="_blank" rel="noopener noreferrer" style="font-size:11px;color:#0284c7;">' . e(preg_replace('/^https?:\/\/(www\.)?/i', '', $b->website)) . ' ↗</a>'
                        : '<span style="font-size:11px;color:#94a3b8;">Sin sitio web</span>';

                    return '<div style="display:flex;align-items:center;gap:11px;text-align:left;">'
                        . $avatar
                        . '<div style="min-width:0;">'
                        . '<strong style="color:#0f172a;font-size:13.5px;">' . e($b->name) . '</strong>' . $trashed
                        . '<div>' . $web . '</div>'
                        . '</div></div>';
                })
                ->addColumn('type_col', function (Bank $b) {
                    $badge = $b->entityBadge();
                    return '<span style="display:inline-flex;align-items:center;gap:4px;background:' . $badge['bg'] . ';color:' . $badge['color'] . ';padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;white-space:nowrap;">'
                        . '<i class="material-icons" style="font-size:14px;">' . $badge['icon'] . '</i> ' . e($b->entity_type ?: 'Banco')
                        . '</span>';
                })
                ->addColumn('code_col', function (Bank $b) {
                    if (empty($b->code)) {
                        return '<span style="color:#94a3b8;font-size:12px;">—</span>';
                    }
                    return '<code style="background:#f1f5f9;color:#0f172a;padding:3px 8px;border-radius:7px;font-weight:800;font-size:12px;">' . e($b->code) . '</code>';
                })
                ->addColumn('usage_col', function (Bank $b) {
                    $agCount = (int) ($b->agencies_count ?? 0);
                    $gwCount = $b->relatedGateways()->count();
                    return '<div style="font-size:11.5px;color:#475569;">'
                        . '<span>Agencias: <strong>' . $agCount . '</strong></span> · '
                        . '<span>Pasarelas: <strong>' . $gwCount . '</strong></span>'
                        . '</div>';
                })
                ->addColumn('active_col', function (Bank $b) {
                    $isOn = $b->active === 'Si' && !$b->trashed();
                    $bg = $isOn ? '#dcfce7' : '#f1f5f9';
                    $fg = $isOn ? '#166534' : '#64748b';
                    $lbl = $isOn ? 'Activo' : 'Inactivo';
                    return '<button type="button" class="btnToggleActive" data-id="' . $b->id . '" ' . ($b->trashed() ? 'disabled' : '') . ' style="border:none;cursor:pointer;background:' . $bg . ';color:' . $fg . ';padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;">' . $lbl . '</button>';
                })
                ->addColumn('action', function (Bank $b) {
                    $actions = '<div class="divAcciones" style="display:flex;gap:4px;justify-content:center;flex-wrap:wrap;">';
                    $actions .= '<a href="' . route('backoffice.bank.show', $b) . '" class="btn btn-small blue darken-1 white-text" title="Ver detalles" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">visibility</i></a>';
                    $actions .= '<a href="' . route('backoffice.bank.edit', $b) . '" class="btn btn-small amber darken-2 white-text" title="Editar" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">edit</i></a>';
                    if ($b->trashed()) {
                        $actions .= '<a href="javascript:void(0)" data-name="' . e($b->name) . '" data-id="' . $b->id . '" class="btn btn-small green darken-1 white-text botonRestaurar" title="Restaurar" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">restore</i></a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-name="' . e($b->name) . '" data-id="' . $b->id . '" class="btn btn-small red darken-1 white-text botonEliminar" title="Eliminar" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['entity_col', 'type_col', 'code_col', 'usage_col', 'active_col', 'action'])
                ->make(true);
        }

        $all = Bank::withTrashed()->get();
        $stats = [
            'total' => $all->count(),
            'bancos' => $all->whereNull('deleted_at')->where('entity_type', 'Banco')->count(),
            'digitales' => $all->whereNull('deleted_at')->whereIn('entity_type', ['Billetera Digital', 'Neobanco / Fintech'])->count(),
            'active' => $all->whereNull('deleted_at')->where('active', 'Si')->count(),
        ];
        $accountTypes = TypeAccountBank::where('active', 'Si')->orderBy('name', 'ASC')->get();

        return view('theme.backoffice.pages.bank.index', compact('stats', 'accountTypes'));
    }

    public function create()
    {
        $this->authorize('create', Bank::class);
        Bank::ensureSchemaReady();

        $bank = new Bank([
            'active' => 'Si',
            'entity_type' => 'Banco',
            'color' => '#1b5e20',
        ]);
        $entityTypes = array_keys(Bank::ENTITY_TYPES);

        return view('theme.backoffice.pages.bank.create', compact('bank', 'entityTypes'));
    }

    public function store(StoreRequest $request, Bank $bank)
    {
        $created = $bank->store($request);
        $this->handleLogoUpload($request, $created);
        $created->save();

        alert()->success('Éxito', 'La entidad bancaria "' . $created->name . '" se creó correctamente.');
        return redirect()->route('backoffice.bank.show', $created);
    }

    public function show($id)
    {
        Bank::ensureSchemaReady();
        $bank = Bank::withTrashed()->with('agencies')->findOrFail($id);
        $this->authorize('view', $bank);

        $relatedGateways = $bank->relatedGateways();
        $accountTypes = TypeAccountBank::where('active', 'Si')->orderBy('name', 'ASC')->get();

        return view('theme.backoffice.pages.bank.show', compact('bank', 'relatedGateways', 'accountTypes'));
    }

    public function edit($id)
    {
        Bank::ensureSchemaReady();
        $bank = Bank::withTrashed()->findOrFail($id);
        $this->authorize('update', $bank);

        $entityTypes = array_keys(Bank::ENTITY_TYPES);
        return view('theme.backoffice.pages.bank.edit', compact('bank', 'entityTypes'));
    }

    public function update(UpdateRequest $request, $id)
    {
        Bank::ensureSchemaReady();
        $bank = Bank::withTrashed()->findOrFail($id);
        $bank->my_update($request);
        $this->handleLogoUpload($request, $bank);
        $bank->save();

        alert()->success('Éxito', 'La entidad bancaria "' . $bank->name . '" se actualizó correctamente.');
        return redirect()->route('backoffice.bank.show', $bank);
    }

    public function destroy($id)
    {
        $bank = Bank::withTrashed()->findOrFail($id);
        $this->authorize('delete', $bank);

        if (!$bank->trashed()) {
            $bank->active = 'No';
            $bank->save();
            $bank->delete();
        }

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Entidad bancaria movida a la papelera exitosamente.'], 200);
        }

        alert()->success('Éxito', 'Entidad bancaria movida a la papelera.');
        return redirect()->route('backoffice.bank.index');
    }

    public function toggleActive($id)
    {
        $bank = Bank::findOrFail($id);
        $this->authorize('update', $bank);

        $bank->active = $bank->active === 'Si' ? 'No' : 'Si';
        $bank->save();

        return response()->json([
            'success' => true,
            'active' => $bank->active,
            'message' => $bank->active === 'Si'
                ? 'Entidad activada para Agencias, Usuarios y Pasarelas de Pago.'
                : 'Entidad desactivada temporalmente.',
        ]);
    }

    public function seedColombia()
    {
        $this->authorize('create', Bank::class);
        $res = Bank::seedColombiaBanks(true);

        if ($res['created'] > 0 || $res['updated'] > 0) {
            alert()->success(
                'Catálogo Bancario de Colombia Actualizado',
                "Se agregaron {$res['created']} entidades nuevas, se enriquecieron {$res['updated']} existentes y hay {$res['total']} entidades bancarias/billeteras disponibles."
            );
        } else {
            alert()->info('Catálogo completo', "Las {$res['total']} entidades bancarias y billeteras de Colombia ya están registradas y actualizadas.");
        }

        return redirect()->route('backoffice.bank.index');
    }

    public function restore()
    {
        $this->authorize('restore', Bank::class);
        $banks = Bank::onlyTrashed()->orderBy('deleted_at', 'DESC')->get();
        return view('theme.backoffice.pages.bank.restore', compact('banks'));
    }

    public function restoreAjax($id)
    {
        $bank = Bank::withTrashed()->findOrFail($id);
        $this->authorize('restore', $bank);

        $bank->restore();
        $bank->active = 'Si';
        $bank->save();

        return response()->json(['success' => true, 'message' => 'Entidad bancaria restaurada exitosamente.'], 200);
    }

    public function make_restore(Request $request)
    {
        $this->authorize('restore', Bank::class);
        $id = $request->input('id') ?? $request->input('bank_id');
        if ($id) {
            $bank = Bank::withTrashed()->findOrFail($id);
            $bank->restore();
            $bank->active = 'Si';
            $bank->save();
            alert()->success('Éxito', 'Entidad bancaria restaurada correctamente.');
        }
        return redirect()->route('backoffice.bank.index');
    }

    public function print()
    {
        $this->authorize('print', Bank::class);
        Bank::ensureSchemaReady();
        $banks = Bank::where('active', 'Si')->orderBy('entity_type', 'ASC')->orderBy('name', 'ASC')->get();
        $accountTypes = TypeAccountBank::where('active', 'Si')->orderBy('name', 'ASC')->get();
        return view('theme.backoffice.pages.bank.print', compact('banks', 'accountTypes'));
    }

    public function generate()
    {
        return $this->print();
    }

    public function export()
    {
        $this->authorize('export', Bank::class);
        return Excel::download(new BankExport, 'Bancos_Colombia_ConsultaMisInmuebles.xlsx');
    }

    public function import()
    {
        $this->authorize('import', Bank::class);
        return view('theme.backoffice.pages.bank.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', Bank::class);
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'excel.required' => 'Selecciona un archivo Excel o CSV para importar.',
            'excel.mimes' => 'El archivo debe ser .xlsx, .xls o .csv.',
        ]);

        Excel::import(new BankImport, $request->file('excel'));
        alert()->success('Éxito', 'Bancos importados correctamente.');
        return redirect()->route('backoffice.bank.index');
    }

    /**
     * Subida nativa y segura del logo del banco sin depender de Intervention\Image.
     */
    private function handleLogoUpload(Request $request, Bank $bank): void
    {
        if (!$request->hasFile('image')) {
            return;
        }

        $dir = public_path('images/banks/images');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $file = $request->file('image');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $slug = Str::slug($bank->slug ?: $bank->name) ?: ('banco-' . $bank->id);
        $filename = $slug . '.' . $ext;
        $file->move($dir, $filename);

        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;
        $this->optimizeLogo($fullPath, $ext);

        $bank->image = $filename;
    }

    private function optimizeLogo(string $path, string $ext): void
    {
        if (!function_exists('imagecreatetruecolor') || !is_file($path)) {
            return;
        }
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return;
        }

        try {
            $info = @getimagesize($path);
            if (!$info || empty($info[0]) || empty($info[1])) {
                return;
            }
            [$w, $h, $type] = $info;
            $maxDim = 420;
            if ($w <= $maxDim && $h <= $maxDim) {
                return;
            }
            $scale = min($maxDim / $w, $maxDim / $h);
            $newW = max(1, (int) round($w * $scale));
            $newH = max(1, (int) round($h * $scale));

            $src = match ($type) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
                IMAGETYPE_PNG => @imagecreatefrompng($path),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
                default => false,
            };
            if (!$src) {
                return;
            }

            $dst = imagecreatetruecolor($newW, $newH);
            if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
            }
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);

            if ($type === IMAGETYPE_JPEG) {
                @imagejpeg($dst, $path, 88);
            } elseif ($type === IMAGETYPE_PNG) {
                @imagepng($dst, $path, 8);
            } elseif ($type === IMAGETYPE_WEBP && function_exists('imagewebp')) {
                @imagewebp($dst, $path, 88);
            }

            imagedestroy($src);
            imagedestroy($dst);
        } catch (\Throwable $e) {
            // Keep uploaded file as-is
        }
    }
}
