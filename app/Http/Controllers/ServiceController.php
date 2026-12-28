<?php

namespace App\Http\Controllers;

use App\Exports\ServiceExport;
use App\Imports\ServiceImport;
use App\Models\Service;
use App\Models\TypePeriod;
use App\Models\TypeService;
use App\Models\User;
use App\Services\ServiceLegalCatalogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        Service::ensureSchemaReady();

        if (!$request->ajax()) {
            // Hidrata silenciosamente solo los campos legales vacíos (no sobreescribe ediciones manuales)
            ServiceLegalCatalogService::enrichAll(false);
        }

        if ($request->ajax()) {
            $services = Service::withTrashed()
                ->with(['type_service', 'type_period'])
                ->orderBy('id', 'DESC')
                ->get();

            return DataTables::of($services)
                ->addIndexColumn()
                ->addColumn('thumb', function (Service $s) {
                    $url = $s->imageUrl();
                    $style = ServiceLegalCatalogService::IMAGE_STYLES[$s->image_style ?: 'editorial-emerald'] ?? ServiceLegalCatalogService::IMAGE_STYLES['editorial-emerald'];
                    return '<div style="width:78px;height:48px;border-radius:9px;overflow:hidden;border:2px solid ' . e($style['ring']) . ';margin:0 auto;background:#0f172a;position:relative;">'
                        . '<img src="' . e($url) . '" alt="' . e($s->name) . '" style="width:100%;height:100%;object-fit:cover;display:block;">'
                        . '</div>';
                })
                ->addColumn('service_info', function (Service $s) {
                    $profile = $s->legalProfile();
                    $lawsCount = count($profile['legal_framework'] ?? []);
                    $delivCount = count($profile['deliverables'] ?? []);
                    $faqCount = count($profile['faqs'] ?? []);
                    $trashedBadge = $s->trashed()
                        ? ' <span style="background:#fee2e2;color:#991b1b;padding:2px 7px;border-radius:999px;font-size:10px;font-weight:800;">Papelera</span>'
                        : '';
                    $typeName = optional($s->type_service)->name ?: 'Sin categoría';
                    return '<div style="text-align:left;min-width:220px;">'
                        . '<div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">'
                        . '<strong style="color:#0f172a;font-size:13.5px;">' . e($s->name) . '</strong>' . $trashedBadge
                        . '</div>'
                        . '<div style="font-size:11.5px;color:#475569;margin-top:2px;">' . e(Str::limit($profile['subtitle'] ?: strip_tags((string) $s->description), 92)) . '</div>'
                        . '<div style="display:flex;flex-wrap:wrap;gap:5px;margin-top:5px;">'
                        . '<span style="background:#ecfdf5;color:#166534;border:1px solid #bbf7d0;padding:1px 7px;border-radius:999px;font-size:10.5px;font-weight:700;">' . e($typeName) . '</span>'
                        . '<span style="background:#fefce8;color:#854d0e;border:1px solid #fde047;padding:1px 7px;border-radius:999px;font-size:10.5px;font-weight:700;">⚖ ' . $lawsCount . ' normas</span>'
                        . '<span style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;padding:1px 7px;border-radius:999px;font-size:10.5px;font-weight:700;">✓ ' . $delivCount . ' entregables</span>'
                        . '<span style="background:#f5f3ff;color:#6d28d9;border:1px solid #ddd6fe;padding:1px 7px;border-radius:999px;font-size:10.5px;font-weight:700;">? ' . $faqCount . ' FAQs</span>'
                        . '</div></div>';
                })
                ->addColumn('legal_badge', function (Service $s) {
                    $profile = $s->legalProfile();
                    $upd = $profile['legal_updated_at'] ?? '2026-01-15';
                    return '<div style="text-align:center;">'
                        . '<span style="display:inline-block;background:#0f172a;color:#fde047;padding:3px 9px;border-radius:8px;font-size:11px;font-weight:800;">' . e(Str::limit($profile['badge'] ?? 'Actualizado', 34)) . '</span>'
                        . '<div style="font-size:10.5px;color:#64748b;margin-top:3px;">Rev. ' . e($upd) . '</div>'
                        . '</div>';
                })
                ->addColumn('price_col', function (Service $s) {
                    $price = $s->sale_price();
                    $period = optional($s->type_period)->name;
                    return '<strong style="color:#14532d;font-size:13px;white-space:nowrap;">' . e($price) . '</strong>'
                        . ($period ? '<div style="font-size:10.5px;color:#64748b;">' . e($period) . '</div>' : '');
                })
                ->addColumn('active_col', function (Service $s) {
                    $isOn = $s->active === 'Si' && !$s->trashed();
                    $bg = $isOn ? '#dcfce7' : '#f1f5f9';
                    $fg = $isOn ? '#166534' : '#64748b';
                    $lbl = $isOn ? 'Activo Web' : 'Oculto';
                    return '<button type="button" class="btnToggleActive" data-id="' . $s->id . '" ' . ($s->trashed() ? 'disabled' : '') . ' style="border:none;cursor:pointer;background:' . $bg . ';color:' . $fg . ';padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;">' . $lbl . '</button>';
                })
                ->addColumn('action', function (Service $s) {
                    $actions = '<div class="divAcciones" style="display:flex;gap:4px;justify-content:center;flex-wrap:wrap;">';
                    $actions .= '<a href="' . route('backoffice.service.show', $s) . '" class="btn btn-small blue darken-1 white-text" title="Ver ficha completa" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">visibility</i></a>';
                    $actions .= '<a href="' . route('backoffice.service.edit', $s) . '" class="btn btn-small amber darken-2 white-text" title="Editar contenido legal y foto" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">edit</i></a>';
                    if (!$s->trashed()) {
                        $actions .= '<a href="' . url('detalle-de-servicio/' . $s->slug) . '" target="_blank" class="btn btn-small teal darken-2 white-text" title="Ver en Sitio Web" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">public</i></a>';
                        $actions .= '<a href="javascript:void(0)" data-name="' . e($s->name) . '" data-id="' . $s->id . '" class="btn btn-small red darken-1 white-text botonEliminar" title="Mover a papelera" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">delete</i></a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-name="' . e($s->name) . '" data-id="' . $s->id . '" class="btn btn-small green darken-1 white-text botonRestaurar" title="Restaurar" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">restore</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['thumb', 'service_info', 'legal_badge', 'price_col', 'active_col', 'action'])
                ->make(true);
        }

        $all = Service::withTrashed()->get();
        $stats = [
            'total' => $all->count(),
            'active' => $all->whereNull('deleted_at')->where('active', 'Si')->count(),
            'legal_ready' => $all->filter(fn($s) => !empty($s->legal_framework))->count(),
            'with_brochure' => $all->filter(fn($s) => !empty($s->fileUrl()))->count(),
        ];

        return view('theme.backoffice.pages.service.index', compact('stats'));
    }

    public function create()
    {
        $this->authorize('create', Service::class);
        Service::ensureSchemaReady();

        $service = new Service([
            'active' => 'Si',
            'image_style' => 'editorial-emerald',
            'legal_updated_at' => date('Y-m-d'),
            'coverage' => 'Ibagué, Tolima y toda Colombia',
        ]);
        $legalProfile = ServiceLegalCatalogService::resolveFor($service);
        $imageStyles = ServiceLegalCatalogService::IMAGE_STYLES;

        return view('theme.backoffice.pages.service.create', [
            'service' => $service,
            'legalProfile' => $legalProfile,
            'imageStyles' => $imageStyles,
            'type_services' => TypeService::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_periods' => TypePeriod::where('active', 'Si')->orderBy('name', 'ASC')->get(),
        ]);
    }

    public function store(Request $request, Service $service)
    {
        $this->authorize('create', Service::class);
        Service::ensureSchemaReady();

        $request->validate([
            'name' => 'required|string|max:255',
            'type_service_id' => 'nullable|integer',
            'type_period_id' => 'nullable|integer',
            'sale_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|file|cmi_image|max:20480',
            'file' => 'nullable|mimes:pdf|max:12288',
            'active' => 'nullable|in:Si,No',
        ], [
            'name.required' => 'El nombre del servicio es obligatorio.',
            'image.image' => 'La fotografía debe ser una imagen válida (PNG, JPG, WEBP o SVG).',
            'image.max' => 'La fotografía no debe superar 6 MB.',
            'file.mimes' => 'El brochure adjunto debe estar en formato PDF.',
        ]);

        $created = $service->store($request);
        $this->handleUploads($request, $created);
        $created->code = 'CMI-SRV-' . str_pad((string) $created->id, 4, '0', STR_PAD_LEFT);
        \App\Support\BarcodeService::generateForService($created, false);
        $created->save();

        // Completar marco legal si quedó vacío
        if (empty($created->legal_framework)) {
            ServiceLegalCatalogService::enrichService($created, false);
        }

        alert()->success('Éxito', 'El servicio "' . $created->name . '" se creó con su estructura legal.');
        return redirect()->route('backoffice.service.show', $created);
    }

    public function show($slugOrId)
    {
        Service::ensureSchemaReady();
        $service = $this->resolveService($slugOrId);
        $this->authorize('view', $service);

        $legalProfile = $service->legalProfile();
        return view('theme.backoffice.pages.service.show', [
            'service' => $service,
            'legalProfile' => $legalProfile,
            'type_services' => TypeService::where('active', 'Si')->get(),
            'type_periods' => TypePeriod::where('active', 'Si')->get(),
        ]);
    }

    public function edit($slugOrId)
    {
        Service::ensureSchemaReady();
        $service = $this->resolveService($slugOrId);
        $this->authorize('update', $service);

        $legalProfile = $service->legalProfile();
        $imageStyles = ServiceLegalCatalogService::IMAGE_STYLES;

        return view('theme.backoffice.pages.service.edit', [
            'service' => $service,
            'legalProfile' => $legalProfile,
            'imageStyles' => $imageStyles,
            'type_services' => TypeService::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_periods' => TypePeriod::where('active', 'Si')->orderBy('name', 'ASC')->get(),
        ]);
    }

    public function update(Request $request, $slugOrId)
    {
        Service::ensureSchemaReady();
        $service = $this->resolveService($slugOrId);
        $this->authorize('update', $service);

        $request->validate([
            'name' => 'required|string|max:255',
            'type_service_id' => 'nullable|integer',
            'type_period_id' => 'nullable|integer',
            'sale_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|file|cmi_image|max:20480',
            'file' => 'nullable|mimes:pdf|max:12288',
            'active' => 'nullable|in:Si,No',
        ], [
            'name.required' => 'El nombre del servicio es obligatorio.',
            'image.image' => 'La fotografía debe ser una imagen válida (PNG, JPG, WEBP o SVG).',
            'image.max' => 'La fotografía no debe superar 6 MB.',
            'file.mimes' => 'El brochure adjunto debe estar en formato PDF.',
        ]);

        $service->my_update($request);
        $this->handleUploads($request, $service);
        if (empty($service->code)) {
            $service->code = 'CMI-SRV-' . str_pad((string) $service->id, 4, '0', STR_PAD_LEFT);
        }
        \App\Support\BarcodeService::generateForService($service, false);
        $service->save();

        alert()->success('Éxito', 'Servicio "' . $service->name . '" actualizado correctamente.');
        return redirect()->route('backoffice.service.show', $service);
    }

    public function enrichLegal(Request $request)
    {
        $this->authorize('index', User::class);
        $overwrite = (bool) $request->boolean('overwrite', false);
        $result = ServiceLegalCatalogService::enrichAll($overwrite);

        alert()->success(
            'Contenido Legal Actualizado',
            "Se actualizaron {$result['updated']} de {$result['total']} servicios con normatividad colombiana vigente (2026), entregables, requisitos, procesos y preguntas frecuentes."
        );
        return redirect()->route('backoffice.service.index');
    }

    public function enrichSingle($id)
    {
        $service = Service::withTrashed()->findOrFail($id);
        $this->authorize('update', $service);

        ServiceLegalCatalogService::enrichService($service, true);
        alert()->success('Plantilla Legal Cargada', 'Se actualizó "' . $service->name . '" con el contenido legal colombiano más reciente.');
        return redirect()->route('backoffice.service.edit', $service);
    }

    public function toggleActive($id)
    {
        $service = Service::findOrFail($id);
        $this->authorize('update', $service);
        $service->active = $service->active === 'Si' ? 'No' : 'Si';
        $service->save();

        return response()->json([
            'success' => true,
            'active' => $service->active,
            'message' => $service->active === 'Si'
                ? 'Servicio activado y visible en el sitio web.'
                : 'Servicio ocultado temporalmente del sitio web.',
        ]);
    }

    public function destroy(Service $service)
    {
        $this->authorize('delete', $service);
        $service->active = 'No';
        $service->save();
        $service->delete();
        return response()->json(['success' => true, 'message' => 'Servicio movido a la papelera exitosamente.'], 200);
    }

    public function destroy_ajax($id)
    {
        $service = Service::withTrashed()->find($id);
        if ($service) {
            $this->authorize('delete', $service);
            if (!$service->trashed()) {
                $service->active = 'No';
                $service->save();
                $service->delete();
            }
            return response()->json(['success' => true, 'message' => 'Servicio movido a la papelera exitosamente.'], 200);
        }
        return response()->json(['success' => false, 'message' => 'Servicio no encontrado.'], 404);
    }

    public function restore()
    {
        $this->authorize('index', User::class);
        $services = Service::onlyTrashed()->with('type_service')->orderBy('deleted_at', 'DESC')->get();
        return view('theme.backoffice.pages.service.restore', compact('services'));
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore(
            $request,
            Service::class,
            'backoffice.service.index',
            'Servicios',
            $id
        );
    }

    public function restore_ajax($id)
    {
        $service = Service::withTrashed()->find($id);
        if ($service) {
            $this->authorize('restore', $service);
            $service->restore();
            $service->active = 'Si';
            $service->save();
            return response()->json(['success' => true, 'message' => 'Servicio restaurado exitosamente.'], 200);
        }
        return response()->json(['success' => false, 'message' => 'Servicio no encontrado.'], 404);
    }

    public function forcedelete(Service $service)
    {
        $this->authorize('forceDelete', $service);
        if (!empty($service->image)) {
            $imagePath = public_path('images/services/image/' . $service->image);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }
        if (!empty($service->file)) {
            $filePath = public_path('archives/services/file/' . $service->file);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
        $service->forceDelete();
        alert('Éxito', 'Servicio eliminado permanentemente.', 'success')->showConfirmButton();
        return redirect()->route('backoffice.service.index');
    }

    public function print()
    {
        $this->authorize('index', User::class);
        Service::ensureSchemaReady();
        $services = Service::with(['type_service', 'type_period'])
            ->where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get();
        return view('theme.backoffice.pages.service.print', compact('services'));
    }

    public function generate()
    {
        return $this->print();
    }

    public function import(Request $request)
    {
        $this->authorize('import', Service::class);
        return view('theme.backoffice.pages.service.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', Service::class);
        $request->validate(['excel' => 'required|file|mimes:xlsx,xls,csv']);
        Excel::import(new ServiceImport, $request->file('excel'));
        alert()->success('Éxito', 'Servicios importados correctamente.');
        return redirect()->route('backoffice.service.index');
    }

    public function export(Request $request)
    {
        $this->authorize('export', Service::class);
        return Excel::download(new ServiceExport, 'Servicios_ConsultaMisInmuebles.xlsx');
    }

    private function resolveService($slugOrId): Service
    {
        if ($slugOrId instanceof Service) {
            return $slugOrId;
        }
        return Service::withTrashed()
            ->where(function ($q) use ($slugOrId) {
                $q->where('slug', $slugOrId);
                if (is_numeric($slugOrId)) {
                    $q->orWhere('id', (int) $slugOrId);
                }
            })
            ->firstOrFail();
    }

    private function handleUploads(Request $request, Service $service): void
    {
        if ($request->hasFile('image')) {
            $dir = public_path('images/services/image');
            $file = $request->file('image');
            $slug = Str::slug($service->slug ?: $service->name) ?: ('servicio-' . $service->id);
            $filename = \App\Support\ImageUploadHelper::moveAndProcess($file, $dir, $slug, [
                'max_width' => 1600,
                'max_height' => null,
                'quality' => 88,
            ]);
            $service->image = $filename;
        }

        if ($request->hasFile('file')) {
            $dir = public_path('archives/services/file');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $pdf = $request->file('file');
            $slug = Str::slug($service->slug ?: $service->name) ?: ('servicio-' . $service->id);
            $filename = $slug . '.pdf';
            $pdf->move($dir, $filename);
            $service->file = $filename;
        }
    }

    /**
     * Optimiza la resolución máxima (1600px) con PHP GD nativo sin depender de Intervention\Image.
     */
    private function optimizeUploadedImage(string $path, string $ext): void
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
            $maxW = 1600;
            if ($w <= $maxW) {
                return;
            }
            $newW = $maxW;
            $newH = (int) round(($h / $w) * $newW);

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
                @imagejpeg($dst, $path, 86);
            } elseif ($type === IMAGETYPE_PNG) {
                @imagepng($dst, $path, 7);
            } elseif ($type === IMAGETYPE_WEBP && function_exists('imagewebp')) {
                @imagewebp($dst, $path, 85);
            }

            imagedestroy($src);
            imagedestroy($dst);
        } catch (\Throwable $e) {
            // Keep original uploaded file on any GD error
        }
    }
}
