<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\PopupBanner;
use App\Models\Post;
use App\Models\Property;
use App\Models\Service;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PopupBannerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified'])->except(['track']);
    }

    private function authorizeAdmin(): void
    {
        $user = Auth::user();
        if (!$user || !$user->has_any_role([config('app.administrador_role'), config('app.secretario_role')])) {
            abort(403, 'No tienes permisos para administrar ventanas emergentes.');
        }
    }

    private function loadModuleSelectors(): array
    {
        $defaultImg = asset('properties/images/main_photo/image_default.png');

        $saleProperties = Property::with(['status', 'currency', 'city', 'state', 'neighborhood', 'neighborhoodByCode', 'type_area'])
            ->where('active', 'Si')
            ->forSale()
            ->orderBy('created_at', 'DESC')
            ->get()
            ->map(function ($p) use ($defaultImg) {
                $sym = optional($p->currency)->symbol ?: '$';
                $price = (is_numeric($p->sale_price) && (float) $p->sale_price > 0) ? ($sym . $p->money_sale_price()) : 'Consultar';
                if ($p->isDualOperation() && is_numeric($p->rental_price) && (float) $p->rental_price > 0) {
                    $price .= ' (También Arr: ' . $sym . $p->money_rental_price() . '/mes)';
                }
                $nb = method_exists($p, 'resolvedNeighborhood') ? $p->resolvedNeighborhood() : $p->neighborhood;
                $loc = implode(', ', array_filter([optional($nb)->neighborhood_name, optional($p->city)->city_name]));
                $img = (!empty($p->main_photo) && !empty($p->code))
                    ? url('properties/photos/' . $p->code . '/main/' . $p->main_photo)
                    : $defaultImg;
                $dualMark = $p->isDualOperation() ? ' [Dual]' : '';
                return [
                    'id' => $p->id,
                    'label' => ($p->code ? '[' . $p->code . '] ' : '') . Str::limit($p->title ?: 'Inmueble', 50) . $dualMark . ' — ' . $price,
                    'title' => $p->title ?: ('Inmueble ' . $p->code),
                    'subtitle' => $loc ?: 'Ibagué, Tolima',
                    'price' => $price,
                    'image' => $img,
                    'url' => url('detalle-de-inmueble', $p),
                    'flipbook' => route('frontoffice.catalogo.inmueble', $p->slug ?: $p->id) . '#page/1',
                    'excerpt' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $p->description)))), 180),
                ];
            });

        $rentalProperties = Property::with(['status', 'currency', 'city', 'state', 'neighborhood', 'neighborhoodByCode', 'type_area'])
            ->where('active', 'Si')
            ->forRental()
            ->orderBy('created_at', 'DESC')
            ->get()
            ->map(function ($p) use ($defaultImg) {
                $sym = optional($p->currency)->symbol ?: '$';
                $price = (is_numeric($p->rental_price) && (float) $p->rental_price > 0) ? ($sym . $p->money_rental_price() . '/mes') : 'Consultar';
                if ($p->isDualOperation() && is_numeric($p->sale_price) && (float) $p->sale_price > 0) {
                    $price .= ' (También Venta: ' . $sym . $p->money_sale_price() . ')';
                }
                $nb = method_exists($p, 'resolvedNeighborhood') ? $p->resolvedNeighborhood() : $p->neighborhood;
                $loc = implode(', ', array_filter([optional($nb)->neighborhood_name, optional($p->city)->city_name]));
                $img = (!empty($p->main_photo) && !empty($p->code))
                    ? url('properties/photos/' . $p->code . '/main/' . $p->main_photo)
                    : $defaultImg;
                $dualMark = $p->isDualOperation() ? ' [Dual]' : '';
                return [
                    'id' => $p->id,
                    'label' => ($p->code ? '[' . $p->code . '] ' : '') . Str::limit($p->title ?: 'Inmueble', 50) . $dualMark . ' — ' . $price,
                    'title' => $p->title ?: ('Inmueble ' . $p->code),
                    'subtitle' => $loc ?: 'Ibagué, Tolima',
                    'price' => $price,
                    'image' => $img,
                    'url' => url('detalle-de-inmueble', $p),
                    'flipbook' => route('frontoffice.catalogo.inmueble', $p->slug ?: $p->id) . '#page/1',
                    'excerpt' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $p->description)))), 180),
                ];
            });

        $services = Service::with('type_service')
            ->where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get()
            ->map(function ($s) use ($defaultImg) {
                $rawPrice = method_exists($s, 'getRawOriginal') ? $s->getRawOriginal('sale_price') : ($s->getAttributes()['sale_price'] ?? null);
                $price = ($rawPrice !== null && $rawPrice !== '' && is_numeric($rawPrice) && (float) $rawPrice > 0)
                    ? ('$' . number_format((float) $rawPrice, 0, ',', '.'))
                    : '';
                return [
                    'id' => $s->id,
                    'label' => $s->name . (optional($s->type_service)->name ? ' (' . $s->type_service->name . ')' : ''),
                    'title' => $s->name,
                    'subtitle' => optional($s->type_service)->name ?: 'Servicio Inmobiliario',
                    'price' => $price,
                    'image' => !empty($s->image) ? asset('images/services/image/' . $s->image) : $defaultImg,
                    'url' => url('detalle-de-servicio', $s),
                    'flipbook' => route('frontoffice.catalogo.servicio', $s->slug ?: $s->id) . '#page/1',
                    'excerpt' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $s->description)))), 180),
                ];
            });

        $posts = Post::with('category_post')
            ->where('active', 'Si')
            ->orderBy('created_at', 'DESC')
            ->take(60)
            ->get()
            ->map(function ($post) use ($defaultImg) {
                $postTitle = $post->title ?? $post->name ?? ('Noticia #' . $post->id);
                return [
                    'id' => $post->id,
                    'label' => Str::limit($postTitle, 65) . ($post->created_at ? ' (' . $post->created_at->format('d/m/Y') . ')' : ''),
                    'title' => $postTitle,
                    'subtitle' => optional($post->category_post)->name ?: 'Actualidad Inmobiliaria',
                    'price' => '',
                    'image' => !empty($post->image) ? asset('posts/images/' . $post->id . '/main/' . $post->image) : $defaultImg,
                    'url' => url('detalle-de-noticia', $post),
                    'flipbook' => '',
                    'excerpt' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) ($post->extract ?: $post->description))))), 180),
                ];
            });

        $surveys = Survey::where('active', 'Si')
            ->orderBy('id', 'DESC')
            ->get()
            ->map(function ($sv) use ($defaultImg) {
                return [
                    'id' => $sv->id,
                    'label' => $sv->name,
                    'title' => $sv->name,
                    'subtitle' => 'Encuesta Interactiva · Consulta Mis Inmuebles',
                    'price' => '',
                    'image' => $defaultImg,
                    'url' => url('encuestas/' . $sv->slug),
                    'flipbook' => '',
                    'excerpt' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $sv->description)))), 180),
                ];
            });

        return [
            'saleProperties' => $saleProperties,
            'rentalProperties' => $rentalProperties,
            'services' => $services,
            'posts' => $posts,
            'surveys' => $surveys,
            'moduleOptions' => PopupBanner::moduleOptions(),
            'frequencyOptions' => PopupBanner::frequencyOptions(),
            'themeOptions' => PopupBanner::themeOptions(),
            'layoutOptions' => PopupBanner::layoutOptions(),
            'catalogTargets' => PopupBanner::catalogTargets(),
        ];
    }

    private function validatePopup(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:180',
            'badge' => 'nullable|string|max:80',
            'title' => 'nullable|string|max:200',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:3000',
            'module_type' => 'required|in:property_sale,property_rental,service,post,survey,catalog,glossary,custom',
            'target_id' => 'nullable|integer|min:1',
            'target_key' => 'nullable|string|max:100',
            'theme_style' => 'required|in:emerald,midnight,sapphire,gold,light',
            'layout_style' => 'required|in:split,hero_top,overlay',
            'primary_btn_text' => 'nullable|string|max:90',
            'primary_btn_url' => 'nullable|string|max:500',
            'secondary_btn_text' => 'nullable|string|max:90',
            'secondary_btn_url' => 'nullable|string|max:500',
            'whatsapp_text' => 'nullable|string|max:255',
            'frequency' => 'required|in:always,once_session,once_day,every_3_days,once_week,once_ever',
            'delay_seconds' => 'required|integer|min:0|max:30',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'priority' => 'nullable|integer|min:0|max:999',
            'active' => 'required|in:Si,No',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
        ]);
    }

    private function handleImageUpload(Request $request, ?string $currentImage = null): ?string
    {
        if ($request->boolean('remove_image')) {
            return null;
        }
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $dir = public_path('images/popups');
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            $filename = 'popup_' . time() . '_' . Str::random(6) . '.' . strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $file->move($dir, $filename);
            return $filename;
        }
        return $currentImage;
    }

    public function index()
    {
        $this->authorizeAdmin();
        PopupBanner::ensureTable();

        $popups = PopupBanner::orderBy('priority', 'DESC')
            ->orderBy('updated_at', 'DESC')
            ->get();
        $trashed = PopupBanner::onlyTrashed()->orderBy('deleted_at', 'DESC')->get();
        $activeCurrent = PopupBanner::activeForHomepage();

        $stats = [
            'total' => $popups->count(),
            'active_now' => $popups->filter(fn($p) => $p->isCurrentlyScheduled())->count(),
            'views' => (int) $popups->sum('views_count'),
            'clicks' => (int) $popups->sum('clicks_count'),
        ];
        $stats['ctr'] = $stats['views'] > 0 ? round(($stats['clicks'] / $stats['views']) * 100, 1) : 0.0;

        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $previewPayloads = [];
        foreach ($popups as $p) {
            $previewPayloads[$p->id] = $p->resolvePayload($agency);
        }

        return view('theme.backoffice.pages.popup_banner.index', [
            'popups' => $popups,
            'trashed' => $trashed,
            'activeCurrent' => $activeCurrent,
            'stats' => $stats,
            'moduleOptions' => PopupBanner::moduleOptions(),
            'frequencyOptions' => PopupBanner::frequencyOptions(),
            'themeOptions' => PopupBanner::themeOptions(),
            'previewPayloads' => $previewPayloads,
        ]);
    }

    public function create()
    {
        $this->authorizeAdmin();
        PopupBanner::ensureTable();

        return view('theme.backoffice.pages.popup_banner.form', array_merge(
            $this->loadModuleSelectors(),
            [
                'popup' => new PopupBanner([
                    'module_type' => 'property_sale',
                    'theme_style' => 'emerald',
                    'layout_style' => 'split',
                    'frequency' => 'once_day',
                    'delay_seconds' => 3,
                    'priority' => 10,
                    'active' => 'Si',
                    'show_flipbook_btn' => true,
                    'show_whatsapp_btn' => true,
                    'show_dismiss_today' => true,
                    'show_subscription_form' => false,
                    'show_countdown' => false,
                ]),
                'isEdit' => false,
            ]
        ));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        PopupBanner::ensureTable();

        $data = $this->validatePopup($request);
        $data['image'] = $this->handleImageUpload($request, null);
        $data['show_countdown'] = $request->boolean('show_countdown');
        $data['show_flipbook_btn'] = $request->boolean('show_flipbook_btn');
        $data['show_whatsapp_btn'] = $request->boolean('show_whatsapp_btn');
        $data['show_subscription_form'] = $request->boolean('show_subscription_form');
        $data['show_dismiss_today'] = $request->boolean('show_dismiss_today');
        $data['priority'] = isset($data['priority']) ? (int) $data['priority'] : 10;
        $data['created_by'] = Auth::id();
        unset($data['image_file']);

        if (!in_array($data['module_type'], ['property_sale', 'property_rental', 'service', 'post', 'survey'], true)) {
            $data['target_id'] = null;
        }
        if ($data['module_type'] !== 'catalog') {
            $data['target_key'] = null;
        }

        PopupBanner::create($data);
        alert()->success('¡Guardado!', 'La configuración de la ventana emergente ha sido creada con éxito.');
        return redirect()->route('backoffice.popup_banner.index');
    }

    public function edit($id)
    {
        $this->authorizeAdmin();
        PopupBanner::ensureTable();
        $popup = PopupBanner::findOrFail($id);

        return view('theme.backoffice.pages.popup_banner.form', array_merge(
            $this->loadModuleSelectors(),
            [
                'popup' => $popup,
                'isEdit' => true,
            ]
        ));
    }

    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();
        PopupBanner::ensureTable();
        $popup = PopupBanner::findOrFail($id);

        $data = $this->validatePopup($request);
        $data['image'] = $this->handleImageUpload($request, $popup->image);
        $data['show_countdown'] = $request->boolean('show_countdown');
        $data['show_flipbook_btn'] = $request->boolean('show_flipbook_btn');
        $data['show_whatsapp_btn'] = $request->boolean('show_whatsapp_btn');
        $data['show_subscription_form'] = $request->boolean('show_subscription_form');
        $data['show_dismiss_today'] = $request->boolean('show_dismiss_today');
        $data['priority'] = isset($data['priority']) ? (int) $data['priority'] : 10;
        unset($data['image_file']);

        if (!in_array($data['module_type'], ['property_sale', 'property_rental', 'service', 'post', 'survey'], true)) {
            $data['target_id'] = null;
        }
        if ($data['module_type'] !== 'catalog') {
            $data['target_key'] = null;
        }

        $popup->update($data);
        alert()->success('¡Actualizado!', 'La ventana emergente fue actualizada correctamente.');
        return redirect()->route('backoffice.popup_banner.index');
    }

    public function toggleActive($id)
    {
        $this->authorizeAdmin();
        PopupBanner::ensureTable();
        $popup = PopupBanner::findOrFail($id);
        $popup->active = $popup->active === 'Si' ? 'No' : 'Si';
        $popup->save();

        alert()->success('Estado actualizado', 'El banner emergente ahora está ' . ($popup->active === 'Si' ? 'ACTIVO' : 'INACTIVO') . '.');
        return redirect()->route('backoffice.popup_banner.index');
    }

    public function duplicate($id)
    {
        $this->authorizeAdmin();
        PopupBanner::ensureTable();
        $orig = PopupBanner::findOrFail($id);

        $copy = $orig->replicate(['views_count', 'clicks_count']);
        $copy->name = Str::limit($orig->name . ' (Copia)', 180, '');
        $copy->active = 'No';
        $copy->views_count = 0;
        $copy->clicks_count = 0;
        $copy->created_by = Auth::id();
        $copy->save();

        alert()->success('Duplicado', 'Se creó una copia inactiva para que puedas editarla.');
        return redirect()->route('backoffice.popup_banner.edit', $copy->id);
    }

    public function destroy($id)
    {
        $this->authorizeAdmin();
        PopupBanner::ensureTable();
        $popup = PopupBanner::findOrFail($id);
        $popup->delete();

        alert()->success('Eliminado', 'La ventana emergente fue movida a la papelera.');
        return redirect()->route('backoffice.popup_banner.index');
    }

    public function restore($id)
    {
        $this->authorizeAdmin();
        PopupBanner::ensureTable();
        $popup = PopupBanner::onlyTrashed()->findOrFail($id);
        $popup->restore();

        alert()->success('Restaurado', 'La ventana emergente fue restaurada correctamente.');
        return redirect()->route('backoffice.popup_banner.index');
    }

    /**
     * Endpoint público liviano para registrar impresiones y clics de participación
     */
    public function track(Request $request, $id)
    {
        try {
            if (!PopupBanner::ensureTable()) {
                return response()->json(['ok' => false], 200);
            }
            $event = $request->input('event', 'view');
            $column = $event === 'click' ? 'clicks_count' : 'views_count';
            DB::table('popup_banners')->where('id', (int) $id)->increment($column);
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false], 200);
        }
    }
}
