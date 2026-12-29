<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Post;
use App\Models\Product;
use App\Models\Property;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    public const CACHE_KEY = 'cmi_sitemap_xml_v6';

    public static function baseUrl(): string
    {
        $baseUrl = rtrim((string) config('app.url', 'https://consultamisinmuebles.com'), '/');
        if ($baseUrl === '' || strpos($baseUrl, 'localhost') !== false || strpos($baseUrl, '127.0.0.1') !== false) {
            $baseUrl = 'https://consultamisinmuebles.com';
        }
        if (stripos($baseUrl, 'consultamisinmuebles.com') !== false) {
            $baseUrl = preg_replace('/^http:\/\//i', 'https://', $baseUrl);
        }
        return rtrim((string) $baseUrl, '/');
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget('cmi_sitemap_xml_v5');
        Cache::forget('cmi_sitemap_xml_v4');
    }

    /**
     * Recolecta TODAS las URLs públicas indexables del portal con sus imágenes SEO y agrupación por categoría.
     *
     * @return array{urls: array<int, array<string, mixed>>, counts: array<string, int>, base_url: string}
     */
    public static function collectAllUrls(): array
    {
        $baseUrl = self::baseUrl();
        $today = now()->toAtomString();
        $urls = [];
        $seen = [];
        $counts = [
            'core'        => 0,
            'simuladores' => 0,
            'catalogos'   => 0,
            'cursos'      => 0,
            'inmuebles'   => 0,
            'servicios'   => 0,
            'noticias'    => 0,
            'agentes'     => 0,
            'enseres'     => 0,
        ];

        $push = function (string $group, string $loc, string $lastmod, string $changefreq, string $priority, ?string $image = null, ?string $imageTitle = null) use (&$urls, &$seen, &$counts) {
            if (isset($seen[$loc])) {
                return;
            }
            $seen[$loc] = true;
            $entry = [
                'group'      => $group,
                'loc'        => $loc,
                'lastmod'    => $lastmod,
                'changefreq' => $changefreq,
                'priority'   => $priority,
            ];
            if (!empty($image)) {
                $entry['image'] = preg_replace('/^http:\/\//i', 'https://', $image);
                $entry['image_title'] = trim((string) ($imageTitle ?? ''));
            }
            $urls[] = $entry;
            $counts[$group] = ($counts[$group] ?? 0) + 1;
        };

        // 1. Páginas principales y landings de negocio
        $corePages = [
            ['/', 'daily', '1.0', $baseUrl . '/images/seo/og-home.jpg', 'Consulta Mis Inmuebles S.A.S. — Inmobiliaria en Ibagué y Tolima'],
            ['/inmuebles-en-arriendo', 'daily', '0.95', $baseUrl . '/images/seo/og-arriendos.jpg', 'Inmuebles en Arriendo en Ibagué y Tolima'],
            ['/inmuebles-en-venta', 'daily', '0.95', $baseUrl . '/images/seo/og-ventas.jpg', 'Inmuebles en Venta en Ibagué y Colombia'],
            ['/inmuebles', 'daily', '0.92', $baseUrl . '/images/seo/og-inmuebles.jpg', 'Portafolio Completo de Inmuebles'],
            ['/servicios', 'weekly', '0.90', $baseUrl . '/images/seo/og-servicios.jpg', 'Servicios Inmobiliarios, Avalúos R.A.A. y Mantenimiento'],
            ['/cursos-y-capacitaciones', 'weekly', '0.90', $baseUrl . '/images/seo/og-home.jpg', 'Academia Inmobiliaria: Cursos y Capacitaciones Certificadas'],
            ['/entidades', 'weekly', '0.90', $baseUrl . '/images/seo/og-servicios.jpg', 'Directorio Nacional de Entidades Inmobiliarias de Colombia'],
            ['/directorio-inmobiliario', 'weekly', '0.85', $baseUrl . '/images/seo/og-servicios.jpg', 'Directorio de Notarías, Curadurías y ORIP en Colombia'],
            ['/noticias', 'daily', '0.85', $baseUrl . '/images/seo/og-noticias.jpg', 'Noticias y Blog Jurídico Inmobiliario Colombia'],
            ['/nosotros', 'monthly', '0.80', $baseUrl . '/images/seo/og-home.jpg', 'Nosotros — Consulta Mis Inmuebles S.A.S.'],
            ['/contactanos', 'monthly', '0.80', $baseUrl . '/images/seo/og-home.jpg', 'Contáctanos — Asesoría Inmobiliaria en Ibagué'],
            ['/enseres', 'weekly', '0.75', $baseUrl . '/images/seo/og-home.jpg', 'Catálogo de Enseres Nuevos, Usados y en Permuta'],
            ['/enseres-nuevos', 'weekly', '0.70', null, null],
            ['/enseres-usados', 'weekly', '0.70', null, null],
            ['/enseres-en-permuta', 'weekly', '0.70', null, null],
            ['/pagos', 'monthly', '0.72', null, null],
            ['/pqrsf', 'monthly', '0.70', null, null],
            ['/atencion-al-cliente', 'monthly', '0.68', null, null],
            ['/encuestas', 'weekly', '0.74', null, null],
            ['/preguntas-frecuentes', 'monthly', '0.75', $baseUrl . '/images/seo/og-faq.jpg', 'Preguntas Frecuentes Inmobiliarias Colombia'],
            ['/glosario', 'monthly', '0.74', null, null],
            ['/manual/ingresar-inmueble', 'monthly', '0.62', null, null],
            ['/politicas-de-privacidad', 'yearly', '0.40', null, null],
            ['/terminos-y-condiciones', 'yearly', '0.40', null, null],
            ['/proteccion-de-datos', 'yearly', '0.40', null, null],
        ];
        foreach ($corePages as [$path, $freq, $prio, $img, $imgTitle]) {
            $push('core', $baseUrl . $path, $today, $freq, $prio, $img, $imgTitle);
        }

        // 2. 10 Simuladores Inmobiliarios Colombia 2026
        $simulators = [
            ['/simulador-credito-hipotecario', '0.85', 'Simulador Crédito Hipotecario Colombia 2026'],
            ['/simulador-leasing-habitacional', '0.82', 'Simulador Leasing Habitacional Colombia 2026'],
            ['/simulador-compra-cartera', '0.82', 'Simulador Compra de Cartera Hipotecaria'],
            ['/simulador-gastos-notariales', '0.88', 'Calculadora Gastos Notariales, Registro y Timbre Colombia 2026'],
            ['/simulador-capacidad-compra', '0.82', 'Simulador Capacidad de Compra Vivienda'],
            ['/simulador-ganancia-ocasional', '0.82', 'Calculadora Ganancia Ocasional Venta Inmueble'],
            ['/simulador-incremento-arriendo', '0.88', 'Calculadora Incremento de Arriendo IPC Ley 820'],
            ['/simulador-canon-arriendo', '0.82', 'Simulador Canon y Prorrateo de Arriendo'],
            ['/simulador-requisitos-arriendo', '0.82', 'Simulador Requisitos y Póliza de Arriendo'],
            ['/simulador-rentabilidad-inmobiliaria', '0.84', 'Calculadora ROI y Comprar vs Arrendar Colombia'],
        ];
        foreach ($simulators as [$path, $prio, $title]) {
            $push('simuladores', $baseUrl . $path, $today, 'monthly', $prio, $baseUrl . '/images/seo/og-simuladores.jpg', $title);
        }

        // 3. Catálogos Flipbook 3D Maestros
        $catalogs = [
            ['/catalogo/arriendos', 'daily', '0.90', 'Catálogo 3D de Inmuebles en Arriendo'],
            ['/catalogo/ventas', 'daily', '0.90', 'Catálogo 3D de Inmuebles en Venta'],
            ['/catalogo/servicios', 'weekly', '0.85', 'Catálogo 3D de Servicios Inmobiliarios'],
            ['/catalogo/entidades', 'weekly', '0.88', 'Catálogo 3D Directorio Nacional de Entidades Inmobiliarias'],
        ];
        foreach ($catalogs as [$path, $freq, $prio, $title]) {
            $push('catalogos', $baseUrl . $path, $today, $freq, $prio, $baseUrl . '/images/seo/og-catalogos-3d.jpg', $title);
        }

        // 4. Cursos y Capacitaciones (Academia Inmobiliaria CMI)
        try {
            if (class_exists(Course::class) && Schema::hasTable('courses')) {
                Course::where('active', 'Si')
                    ->whereIn('status', ['publicado', 'proximamente', 'en_curso'])
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->orderByDesc('featured')
                    ->orderByDesc('updated_at')
                    ->get(['slug', 'title', 'image', 'updated_at', 'created_at'])
                    ->each(function ($c) use ($push, $baseUrl, $today) {
                        $dt = $c->updated_at ?: $c->created_at;
                        $img = method_exists($c, 'imageUrl')
                            ? preg_replace('/\?v=\d+$/', '', (string) $c->imageUrl())
                            : ($baseUrl . '/images/seo/og-home.jpg');
                        $push('cursos', $baseUrl . '/curso/' . rawurlencode($c->slug), $dt ? $dt->toAtomString() : $today, 'weekly', '0.88', $img, $c->title);
                    });
            }
        } catch (\Throwable $e) {
        }

        // 5. Inmuebles activos + Revista 3D individual + Imagen de fachada
        try {
            $cols = ['id', 'slug', 'code', 'title', 'main_photo', 'updated_at', 'created_at'];
            if (Schema::hasColumn('properties', 'agents_ids')) {
                $cols[] = 'agents_ids';
            }
            if (Schema::hasColumn('properties', 'agent_id')) {
                $cols[] = 'agent_id';
            }
            $agentIdsMap = [];

            Property::where('active', 'Si')
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->select($cols)
                ->orderBy('updated_at', 'DESC')
                ->chunk(200, function ($properties) use ($push, $baseUrl, $today, &$agentIdsMap) {
                    foreach ($properties as $p) {
                        $dt = $p->updated_at ?: $p->created_at;
                        $lm = $dt ? $dt->toAtomString() : $today;
                        $img = (!empty($p->main_photo) && !empty($p->code))
                            ? ($baseUrl . '/properties/photos/' . rawurlencode((string) $p->code) . '/main/' . rawurlencode((string) $p->main_photo))
                            : null;
                        $slugEnc = rawurlencode((string) $p->slug);

                        $push('inmuebles', $baseUrl . '/detalle-de-inmueble/' . $slugEnc, $lm, 'weekly', '0.92', $img, $p->title);
                        $push('catalogos', $baseUrl . '/catalogo/inmueble/' . $slugEnc, $lm, 'monthly', '0.78', $img, 'Revista 3D: ' . $p->title);

                        if (!empty($p->agent_id)) {
                            $agentIdsMap[(int) $p->agent_id] = true;
                        }
                        if (!empty($p->agents_ids)) {
                            $arr = is_array($p->agents_ids) ? $p->agents_ids : (json_decode((string) $p->agents_ids, true) ?: []);
                            foreach ($arr as $aid) {
                                if (is_numeric($aid) && (int) $aid > 0) {
                                    $agentIdsMap[(int) $aid] = true;
                                }
                            }
                        }
                    }
                });

            // 6. Agentes públicos (incluyendo co-agentes en agents_ids)
            if (!empty($agentIdsMap)) {
                User::whereIn('id', array_keys($agentIdsMap))
                    ->where('active', 'Si')
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->select(['slug', 'fullname', 'photo', 'updated_at', 'created_at'])
                    ->get()
                    ->each(function ($agent) use ($push, $baseUrl, $today) {
                        $dt = $agent->updated_at ?: $agent->created_at;
                        $img = !empty($agent->photo) ? ($baseUrl . '/images/users/photos/' . rawurlencode((string) $agent->photo)) : null;
                        $push('agentes', $baseUrl . '/detalle-de-agente/' . rawurlencode((string) $agent->slug), $dt ? $dt->toAtomString() : $today, 'monthly', '0.68', $img, 'Agente ' . $agent->fullname);
                    });
            }
        } catch (\Throwable $e) {
        }

        // 7. Servicios activos + Brochure 3D individual
        try {
            Service::where('active', 'Si')
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->select(['slug', 'name', 'image', 'updated_at', 'created_at'])
                ->orderBy('updated_at', 'DESC')
                ->get()
                ->each(function ($s) use ($push, $baseUrl, $today) {
                    $dt = $s->updated_at ?: $s->created_at;
                    $lm = $dt ? $dt->toAtomString() : $today;
                    $img = (!empty($s->image) && $s->image !== 'image_default.png')
                        ? ($baseUrl . '/images/services/image/' . rawurlencode((string) $s->image))
                        : null;
                    $slugEnc = rawurlencode((string) $s->slug);

                    $push('servicios', $baseUrl . '/detalle-de-servicio/' . $slugEnc, $lm, 'monthly', '0.84', $img, $s->name);
                    $push('catalogos', $baseUrl . '/catalogo/servicio/' . $slugEnc, $lm, 'monthly', '0.72', $img, 'Brochure 3D: ' . $s->name);
                });
        } catch (\Throwable $e) {
        }

        // 8. Noticias activas
        try {
            Post::where('active', 'Si')
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->select(['id', 'slug', 'title', 'image', 'updated_at', 'created_at'])
                ->orderBy('updated_at', 'DESC')
                ->get()
                ->each(function ($post) use ($push, $baseUrl, $today) {
                    $dt = $post->updated_at ?: $post->created_at;
                    $img = !empty($post->image)
                        ? ($baseUrl . '/posts/images/' . rawurlencode((string) $post->id) . '/main/' . rawurlencode((string) $post->image))
                        : null;
                    $push('noticias', $baseUrl . '/detalle-de-noticia/' . rawurlencode((string) $post->slug), $dt ? $dt->toAtomString() : $today, 'monthly', '0.78', $img, $post->title);
                });
        } catch (\Throwable $e) {
        }

        // 9. Enseres / Productos activos
        try {
            if (class_exists(Product::class) && Schema::hasTable('products')) {
                Product::where('active', 'Si')
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->select(['slug', 'name', 'image', 'updated_at', 'created_at'])
                    ->orderBy('updated_at', 'DESC')
                    ->limit(300)
                    ->get()
                    ->each(function ($prod) use ($push, $baseUrl, $today) {
                        $dt = $prod->updated_at ?: $prod->created_at;
                        $img = !empty($prod->image)
                            ? ($baseUrl . '/images/products/image/' . rawurlencode((string) $prod->image))
                            : null;
                        $push('enseres', $baseUrl . '/detalle-de-enser/' . rawurlencode((string) $prod->slug), $dt ? $dt->toAtomString() : $today, 'monthly', '0.68', $img, $prod->name);
                    });
            }
        } catch (\Throwable $e) {
        }

        return [
            'urls'     => $urls,
            'counts'   => $counts,
            'base_url' => $baseUrl,
        ];
    }

    public function index(): Response
    {
        $xml = Cache::remember(self::CACHE_KEY, 3600, function () {
            $bundle = self::collectAllUrls();
            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
            foreach ($bundle['urls'] as $u) {
                $out .= "  <url>\n";
                $out .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
                $out .= '    <lastmod>' . htmlspecialchars($u['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
                $out .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
                $out .= '    <priority>' . $u['priority'] . "</priority>\n";
                if (!empty($u['image'])) {
                    $out .= "    <image:image>\n";
                    $out .= '      <image:loc>' . htmlspecialchars($u['image'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</image:loc>\n";
                    if (!empty($u['image_title'])) {
                        $out .= '      <image:title>' . htmlspecialchars(mb_substr($u['image_title'], 0, 140, 'UTF-8'), ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</image:title>\n";
                    }
                    $out .= "    </image:image>\n";
                }
                $out .= "  </url>\n";
            }
            $out .= "</urlset>\n";

            return $out;
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
