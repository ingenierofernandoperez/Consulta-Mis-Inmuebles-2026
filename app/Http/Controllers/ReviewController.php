<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Services\GoogleReviewsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        Review::seedLegacyFrontendTestimonials();

        $reviews = Review::orderByRaw("CASE WHEN active = 'Si' THEN 0 ELSE 1 END ASC")
            ->orderByRaw("CASE WHEN featured = 'Si' THEN 0 ELSE 1 END ASC")
            ->orderBy('display_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->get();

        $activeCount = $reviews->where('active', 'Si')->count();
        $hiddenCount = $reviews->where('active', '!=', 'Si')->count();
        $googleCount = $reviews->where('source', 'google')->count();
        $manualCount = $reviews->where('source', 'manual')->count();
        $avgRating = $reviews->where('active', 'Si')->count() > 0
            ? round((float) $reviews->where('active', 'Si')->avg('rating'), 1)
            : 5.0;

        $kpis = [
            'total' => $reviews->count(),
            'active' => $activeCount,
            'hidden' => $hiddenCount,
            'google' => $googleCount,
            'manual' => $manualCount,
            'avg_rating' => $avgRating,
            'trashed' => Review::onlyTrashed()->count(),
        ];

        $googleCfg = GoogleReviewsService::loadConfig();

        return view('theme.backoffice.pages.review.index', [
            'reviews' => $reviews,
            'kpis' => $kpis,
            'googleCfg' => $googleCfg,
            'placementOptions' => Review::placementOptions(),
        ]);
    }

    public function create()
    {
        Review::seedLegacyFrontendTestimonials();
        return view('theme.backoffice.pages.review.create', [
            'placementOptions' => Review::placementOptions(),
            'sourceOptions' => Review::sourceOptions(),
        ]);
    }

    public function store(Request $request)
    {
        Review::ensureSchemaReady();

        $validated = $request->validate([
            'author_name' => 'required|string|max:180',
            'author_role' => 'nullable|string|max:140',
            'source' => 'required|in:manual,google',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'placement' => 'required|in:home,nosotros,both',
            'display_order' => 'nullable|integer|min:0|max:9999',
            'active' => 'required|in:Si,No',
            'featured' => 'nullable|in:Si,No',
            'author_photo_url' => 'nullable|string|max:500',
            'author_url' => 'nullable|url|max:500',
            'reviewed_at' => 'nullable|date',
            'relative_time_description' => 'nullable|string|max:120',
        ]);

        $photoValue = $this->handlePhotoUpload($request, trim((string) ($validated['author_photo_url'] ?? '')));

        $review = Review::create([
            'source' => $validated['source'],
            'author_name' => trim($validated['author_name']),
            'author_role' => trim((string) ($validated['author_role'] ?? '')) ?: ($validated['source'] === 'google' ? 'Reseña Verificada de Google' : 'Cliente Verificado'),
            'author_photo' => $photoValue ?: null,
            'author_url' => $validated['author_url'] ?? null,
            'rating' => (int) $validated['rating'],
            'comment' => trim($validated['comment']),
            'relative_time_description' => trim((string) ($validated['relative_time_description'] ?? '')) ?: null,
            'reviewed_at' => !empty($validated['reviewed_at']) ? Carbon::parse($validated['reviewed_at']) : Carbon::now(),
            'placement' => $validated['placement'],
            'featured' => $validated['featured'] ?? 'No',
            'display_order' => isset($validated['display_order']) ? (int) $validated['display_order'] : 50,
            'active' => $validated['active'],
            'created_by' => auth()->id() ?: 1,
        ]);

        alert()->success('¡Testimonio creado!', 'La reseña de ' . $review->author_name . ' se guardó correctamente.');
        return redirect()->route('backoffice.review.index');
    }

    public function show($id)
    {
        Review::ensureSchemaReady();
        $review = Review::withTrashed()->with('creator')->findOrFail($id);

        return view('theme.backoffice.pages.review.show', [
            'review' => $review,
            'placementOptions' => Review::placementOptions(),
            'googleCfg' => GoogleReviewsService::loadConfig(),
        ]);
    }

    public function edit($id)
    {
        Review::ensureSchemaReady();
        $review = Review::findOrFail($id);

        return view('theme.backoffice.pages.review.edit', [
            'review' => $review,
            'placementOptions' => Review::placementOptions(),
            'sourceOptions' => Review::sourceOptions(),
        ]);
    }

    public function update(Request $request, $id)
    {
        Review::ensureSchemaReady();
        $review = Review::findOrFail($id);

        $validated = $request->validate([
            'author_name' => 'required|string|max:180',
            'author_role' => 'nullable|string|max:140',
            'source' => 'required|in:manual,google',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'placement' => 'required|in:home,nosotros,both',
            'display_order' => 'nullable|integer|min:0|max:9999',
            'active' => 'required|in:Si,No',
            'featured' => 'nullable|in:Si,No',
            'author_photo_url' => 'nullable|string|max:500',
            'author_url' => 'nullable|url|max:500',
            'reviewed_at' => 'nullable|date',
            'relative_time_description' => 'nullable|string|max:120',
        ]);

        $fallbackUrl = array_key_exists('author_photo_url', $validated) && trim((string) $validated['author_photo_url']) !== ''
            ? trim((string) $validated['author_photo_url'])
            : (string) ($review->author_photo ?? '');
        $photoValue = $this->handlePhotoUpload($request, $fallbackUrl);

        $review->update([
            'source' => $validated['source'],
            'author_name' => trim($validated['author_name']),
            'author_role' => trim((string) ($validated['author_role'] ?? '')) ?: $review->author_role,
            'author_photo' => $photoValue ?: null,
            'author_url' => $validated['author_url'] ?? $review->author_url,
            'rating' => (int) $validated['rating'],
            'comment' => trim($validated['comment']),
            'relative_time_description' => trim((string) ($validated['relative_time_description'] ?? '')) ?: $review->relative_time_description,
            'reviewed_at' => !empty($validated['reviewed_at']) ? Carbon::parse($validated['reviewed_at']) : $review->reviewed_at,
            'placement' => $validated['placement'],
            'featured' => $validated['featured'] ?? 'No',
            'display_order' => isset($validated['display_order']) ? (int) $validated['display_order'] : $review->display_order,
            'active' => $validated['active'],
        ]);

        alert()->success('¡Testimonio actualizado!', 'Se guardaron los cambios para ' . $review->author_name . '.');
        return redirect()->route('backoffice.review.index');
    }

    /**
     * Activar u ocultar un testimonio individual en 1 clic.
     */
    public function toggleActive(Request $request, $id)
    {
        Review::ensureSchemaReady();
        $review = Review::findOrFail($id);
        $review->active = ($review->active === 'Si') ? 'No' : 'Si';
        $review->save();

        $msg = $review->active === 'Si'
            ? 'Testimonio activado y visible en el sitio web.'
            : 'Testimonio ocultado del sitio web.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'active' => $review->active,
                'message' => $msg,
            ]);
        }

        alert()->success($review->active === 'Si' ? 'Visible' : 'Oculto', $msg);
        return redirect()->back();
    }

    /**
     * Marcar o quitar destacado en 1 clic.
     */
    public function toggleFeatured(Request $request, $id)
    {
        Review::ensureSchemaReady();
        $review = Review::findOrFail($id);
        $review->featured = ($review->featured === 'Si') ? 'No' : 'Si';
        $review->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'featured' => $review->featured,
                'message' => $review->featured === 'Si' ? 'Marcado como destacado.' : 'Destacado removido.',
            ]);
        }

        alert()->success('Actualizado', $review->featured === 'Si' ? 'Testimonio destacado.' : 'Destacado removido.');
        return redirect()->back();
    }

    /**
     * Guarda la configuración de Google Reviews (Place ID, API Key, URL, filtros).
     */
    public function saveGoogleConfig(Request $request)
    {
        GoogleReviewsService::saveConfig([
            'place_id' => $request->input('place_id'),
            'api_key' => $request->input('api_key'),
            'review_url' => $request->input('review_url'),
            'default_placement' => $request->input('default_placement', 'both'),
            'min_rating' => $request->input('min_rating', 1),
            'auto_publish' => $request->has('auto_publish'),
            'official_rating' => $request->input('official_rating'),
            'official_total_reviews' => $request->input('official_total_reviews'),
        ]);

        alert()->success('Configuración guardada', 'Los ajustes de Google Reviews se actualizaron correctamente.');
        return redirect()->route('backoffice.review.index');
    }

    /**
     * Extrae reseñas reales desde Google Reviews usando Google Places API.
     */
    public function syncGoogle(Request $request)
    {
        if ($request->filled('place_id') || $request->filled('api_key')) {
            GoogleReviewsService::saveConfig([
                'place_id' => $request->input('place_id'),
                'api_key' => $request->input('api_key'),
                'review_url' => $request->input('review_url'),
                'default_placement' => $request->input('default_placement', 'both'),
                'min_rating' => $request->input('min_rating', 1),
                'auto_publish' => $request->has('auto_publish') ? true : null,
            ]);
        }

        $res = GoogleReviewsService::syncFromGoogle(
            $request->filled('api_key') ? (string) $request->input('api_key') : null,
            $request->filled('place_id') ? (string) $request->input('place_id') : null
        );

        if (!empty($res['ok'])) {
            alert()->success('Google Reviews sincronizado', $res['message'])->autoClose(12000);
        } else {
            alert()->warning('Sincronización Google Reviews', $res['message'])->autoClose(16000);
        }
        return redirect()->route('backoffice.review.index');
    }

    /**
     * Importa reseñas de Google en lote pegando un JSON o subiendo un archivo .json (sin depender de API Key).
     */
    public function importJson(Request $request)
    {
        $rawJson = trim((string) $request->input('reviews_json', ''));

        if ($request->hasFile('reviews_json_file')) {
            $file = $request->file('reviews_json_file');
            if ($file && $file->isValid()) {
                $rawJson = (string) @file_get_contents($file->getRealPath());
            }
        }

        if (strlen(trim($rawJson)) < 2) {
            alert()->warning('Falta el JSON', 'Pega el contenido JSON de reseñas o selecciona un archivo .json antes de importar.')->autoClose(10000);
            return redirect()->route('backoffice.review.index');
        }

        $res = GoogleReviewsService::importFromJson($rawJson, [
            'default_placement' => $request->input('import_placement', 'both'),
            'auto_publish' => $request->has('import_auto_publish'),
        ]);

        if (!empty($res['ok'])) {
            alert()->success('Reseñas importadas', $res['message'])->autoClose(12000);
        } elseif (!empty($res['is_credential_file'])) {
            alert()->info('Archivo de credencial OAuth detectado', $res['message'])->autoClose(22000);
        } else {
            alert()->warning('Error en JSON', $res['message'])->autoClose(16000);
        }
        return redirect()->route('backoffice.review.index');
    }

    public function destroy(Request $request, $id)
    {
        Review::ensureSchemaReady();
        $review = Review::findOrFail($id);
        $review->delete();

        alert()->success('Enviado a papelera', 'El testimonio se movió a la papelera y dejó de mostrarse en el sitio.');
        return redirect()->route('backoffice.review.index');
    }

    public function restore()
    {
        Review::ensureSchemaReady();
        $reviews = Review::onlyTrashed()->orderBy('deleted_at', 'DESC')->get();

        return view('theme.backoffice.pages.review.restore', compact('reviews'));
    }

    public function make_restore(Request $request, $id = null)
    {
        Review::ensureSchemaReady();
        $targetId = $id ?: $request->input('id');
        if ($targetId) {
            $item = Review::onlyTrashed()->findOrFail($targetId);
            $item->restore();
            alert()->success('Restaurado', 'El testimonio fue restaurado correctamente.');
        } else {
            Review::onlyTrashed()->restore();
            alert()->success('Restaurados', 'Se restauraron todos los testimonios de la papelera.');
        }
        return redirect()->route('backoffice.review.index');
    }

    public function force_delete($id)
    {
        Review::ensureSchemaReady();
        $item = Review::onlyTrashed()->findOrFail($id);
        $item->forceDelete();
        alert()->success('Eliminado definitivamente', 'El testimonio fue eliminado permanentemente.');
        return redirect()->route('backoffice.review.restore');
    }

    private function handlePhotoUpload(Request $request, string $fallback = ''): string
    {
        if (!$request->hasFile('author_photo_file')) {
            return $fallback;
        }
        $file = $request->file('author_photo_file');
        if (!$file || !$file->isValid()) {
            return $fallback;
        }

        $ext = strtolower((string) $file->getClientOriginalExtension());
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'dng'];
        if (!in_array($ext, $allowed, true)) {
            return $fallback;
        }

        $dir = public_path('images/testimonials');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $safeName = 'rev-' . date('YmdHis') . '-' . Str::random(6) . '.' . $ext;
        $file->move($dir, $safeName);

        return '/images/testimonials/' . $safeName;
    }
}
