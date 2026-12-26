<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Property;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('cmi_sitemap_xml_v4', 3600, function () {
            $baseUrl = rtrim((string) config('app.url', 'https://consultamisinmuebles.com'), '/');
            if ($baseUrl === '' || strpos($baseUrl, 'localhost') !== false) {
                $baseUrl = rtrim(url('/'), '/');
            }
            if (stripos($baseUrl, 'consultamisinmuebles.com') !== false) {
                $baseUrl = preg_replace('/^http:\/\//i', 'https://', $baseUrl);
            }
            $today = now()->toAtomString();

            $urls = [
                ['loc' => $baseUrl . '/', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '1.0'],
                ['loc' => $baseUrl . '/inmuebles-en-arriendo', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.95'],
                ['loc' => $baseUrl . '/inmuebles-en-venta', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.95'],
                ['loc' => $baseUrl . '/inmuebles', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.90'],
                ['loc' => $baseUrl . '/servicios', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'],
                ['loc' => $baseUrl . '/entidades', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.88'],
                ['loc' => $baseUrl . '/noticias', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.85'],
                ['loc' => $baseUrl . '/nosotros', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/contactanos', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/pagos', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.70'],
                ['loc' => $baseUrl . '/atencion-al-cliente', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.65'],
                ['loc' => $baseUrl . '/encuestas', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.72'],
                ['loc' => $baseUrl . '/preguntas-frecuentes', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.70'],
                ['loc' => $baseUrl . '/glosario', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.70'],
                ['loc' => $baseUrl . '/simulador-credito-hipotecario', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/simulador-leasing-habitacional', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/simulador-compra-cartera', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/simulador-gastos-notariales', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => $baseUrl . '/simulador-capacidad-compra', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/simulador-ganancia-ocasional', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/simulador-incremento-arriendo', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => $baseUrl . '/simulador-canon-arriendo', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/simulador-requisitos-arriendo', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/simulador-rentabilidad-inmobiliaria', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
                ['loc' => $baseUrl . '/manual/ingresar-inmueble', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.60'],
                ['loc' => $baseUrl . '/catalogo/arriendos', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.88'],
                ['loc' => $baseUrl . '/catalogo/ventas', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.88'],
                ['loc' => $baseUrl . '/catalogo/servicios', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.82'],
                ['loc' => $baseUrl . '/catalogo/entidades', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'],
                ['loc' => $baseUrl . '/politicas-de-privacidad', 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.40'],
                ['loc' => $baseUrl . '/terminos-y-condiciones', 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.40'],
                ['loc' => $baseUrl . '/proteccion-de-datos', 'lastmod' => $today, 'changefreq' => 'yearly', 'priority' => '0.40'],
            ];

            // Inmuebles activos
            try {
                Property::where('active', 'Si')
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->select(['slug', 'updated_at', 'created_at'])
                    ->orderBy('updated_at', 'DESC')
                    ->chunk(200, function ($properties) use (&$urls, $baseUrl, $today) {
                        foreach ($properties as $p) {
                            $dt = $p->updated_at ?: $p->created_at;
                            $urls[] = [
                                'loc' => $baseUrl . '/detalle-de-inmueble/' . rawurlencode($p->slug),
                                'lastmod' => $dt ? $dt->toAtomString() : $today,
                                'changefreq' => 'weekly',
                                'priority' => '0.90',
                            ];
                        }
                    });
            } catch (\Throwable $e) {}

            // Servicios activos
            try {
                Service::where('active', 'Si')
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->select(['slug', 'updated_at', 'created_at'])
                    ->orderBy('updated_at', 'DESC')
                    ->get()
                    ->each(function ($s) use (&$urls, $baseUrl, $today) {
                        $dt = $s->updated_at ?: $s->created_at;
                        $urls[] = [
                            'loc' => $baseUrl . '/detalle-de-servicio/' . rawurlencode($s->slug),
                            'lastmod' => $dt ? $dt->toAtomString() : $today,
                            'changefreq' => 'monthly',
                            'priority' => '0.80',
                        ];
                    });
            } catch (\Throwable $e) {}

            // Noticias activas
            try {
                Post::where('active', 'Si')
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->select(['slug', 'updated_at', 'created_at'])
                    ->orderBy('updated_at', 'DESC')
                    ->get()
                    ->each(function ($post) use (&$urls, $baseUrl, $today) {
                        $dt = $post->updated_at ?: $post->created_at;
                        $urls[] = [
                            'loc' => $baseUrl . '/detalle-de-noticia/' . rawurlencode($post->slug),
                            'lastmod' => $dt ? $dt->toAtomString() : $today,
                            'changefreq' => 'monthly',
                            'priority' => '0.75',
                        ];
                    });
            } catch (\Throwable $e) {}

            // Agentes públicos con propiedades activas
            try {
                $agentIds = Property::where('active', 'Si')->whereNotNull('agent_id')->distinct()->pluck('agent_id');
                if ($agentIds->isNotEmpty()) {
                    User::whereIn('id', $agentIds)
                        ->where('active', 'Si')
                        ->whereNotNull('slug')
                        ->where('slug', '!=', '')
                        ->select(['slug', 'updated_at', 'created_at'])
                        ->get()
                        ->each(function ($agent) use (&$urls, $baseUrl, $today) {
                            $dt = $agent->updated_at ?: $agent->created_at;
                            $urls[] = [
                                'loc' => $baseUrl . '/detalle-de-agente/' . rawurlencode($agent->slug),
                                'lastmod' => $dt ? $dt->toAtomString() : $today,
                                'changefreq' => 'monthly',
                                'priority' => '0.65',
                            ];
                        });
                }
            } catch (\Throwable $e) {}

            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($urls as $u) {
                $out .= "  <url>\n";
                $out .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
                $out .= '    <lastmod>' . htmlspecialchars($u['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
                $out .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
                $out .= '    <priority>' . $u['priority'] . "</priority>\n";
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
