<?php

namespace App\Http\Controllers;

use App\Services\GoogleSearchConsoleService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SeoConsoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified'])->except(['serveIndexNowKey']);
    }

    /**
     * Sirve dinámicamente el archivo oficial de verificación IndexNow: /{key}.txt
     */
    public function serveIndexNowKey(string $key): Response
    {
        $expected = GoogleSearchConsoleService::getIndexNowKey();
        if ($expected === '' || !hash_equals($expected, $key)) {
            abort(404);
        }
        return response($expected, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    /**
     * Panel Ejecutivo SEO, robots.txt, Sitemap XML, IndexNow y Google Search Console.
     */
    public function index()
    {
        $service = new GoogleSearchConsoleService();
        $cfg = GoogleSearchConsoleService::loadConfig();
        $health = $service->auditSeoHealth();
        $diag = $service->diagnoseConnection();

        $sitemapsGsc = [];
        $analyticsGsc = ['ok' => false, 'rows' => []];
        if (($diag['gsc_status'] ?? '') === 'connected' && !empty($diag['matched_site_url'])) {
            $sitemapsGsc = $service->listSitemaps($diag['matched_site_url']);
            $analyticsGsc = $service->fetchSearchAnalytics($diag['matched_site_url'], 28);
        }

        // Destacar primero las páginas nuevas y prioritarias para indexación rápida
        $priorityGroups = ['cursos', 'core', 'catalogos', 'simuladores', 'servicios', 'inmuebles', 'noticias'];
        $featuredUrls = [];
        foreach ($priorityGroups as $grp) {
            $cnt = 0;
            foreach ($health['urls'] as $u) {
                if (($u['group'] ?? '') === $grp) {
                    $featuredUrls[] = $u;
                    $cnt++;
                    if ($cnt >= 12) break;
                }
            }
        }

        return view('theme.backoffice.pages.sistemas.seo-console', [
            'cfg'          => $cfg,
            'health'       => $health,
            'diag'         => $diag,
            'sitemapsGsc'  => $sitemapsGsc,
            'analyticsGsc' => $analyticsGsc,
            'featuredUrls' => $featuredUrls,
            'sitemapUrl'   => SitemapController::baseUrl() . '/sitemap.xml',
            'robotsUrl'    => SitemapController::baseUrl() . '/robots.txt',
        ]);
    }

    /**
     * Guarda configuración de Google Search Console (propiedad + meta google-site-verification) y robots.txt.
     */
    public function saveConfig(Request $request)
    {
        $validated = $request->validate([
            'site_url'                 => ['required', 'string', 'max:200'],
            'google_site_verification' => ['nullable', 'string', 'max:200'],
            'robots_content'           => ['nullable', 'string'],
        ]);

        // Extraer solo el token si el usuario pegó la etiqueta <meta ... content="..."> completa
        $token = trim((string) ($validated['google_site_verification'] ?? ''));
        if (preg_match('/content=["\']([^"\']+)["\']/i', $token, $m)) {
            $token = trim($m[1]);
        }

        $cfg = GoogleSearchConsoleService::loadConfig();
        $cfg['site_url'] = trim($validated['site_url']);
        $cfg['google_site_verification'] = $token;
        GoogleSearchConsoleService::saveConfig($cfg);

        $robotsSaved = false;
        if ($request->filled('robots_content') && trim((string) $validated['robots_content']) !== '') {
            $robotsBody = rtrim((string) $validated['robots_content']) . "\n";
            if (@file_put_contents(public_path('robots.txt'), $robotsBody) !== false) {
                $robotsSaved = true;
            }
            if (is_file(base_path('robots.txt'))) {
                @file_put_contents(base_path('robots.txt'), $robotsBody);
            }
        }

        // Eliminar cualquier sitemap.xml estático obsoleto que bloquee el SitemapController dinámico
        if (is_file(public_path('sitemap.xml'))) {
            @unlink(public_path('sitemap.xml'));
        }

        SitemapController::clearCache();

        $msg = 'Configuración SEO y Google Search Console guardada correctamente.';
        if ($robotsSaved) {
            $msg .= ' Archivo public/robots.txt actualizado.';
        }

        return redirect()->route('backoffice.sistemas.seo')->with('success', $msg);
    }

    /**
     * Limpia y regenera el sitemap.xml dinámico inmediatamente.
     */
    public function refreshSitemap()
    {
        if (is_file(public_path('sitemap.xml'))) {
            @unlink(public_path('sitemap.xml'));
        }
        SitemapController::clearCache();
        $bundle = SitemapController::collectAllUrls();
        return redirect()
            ->route('backoffice.sistemas.seo')
            ->with('success', 'Sitemap XML regenerado con ' . count($bundle['urls']) . ' URLs públicas activas e imágenes SEO.');
    }

    /**
     * Envía sitemap.xml directamente a Google Search Console API.
     */
    public function syncGoogleSitemap(Request $request)
    {
        $service = new GoogleSearchConsoleService();
        $res = $service->submitSitemap();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($res, $res['ok'] ? 200 : 422);
        }

        $redirect = redirect()
            ->route('backoffice.sistemas.seo')
            ->with($res['ok'] ? 'success' : 'error', $res['message']);

        if (!$res['ok'] && !empty($res['owner_delegation_url'])) {
            $redirect->with('error_action_url', $res['owner_delegation_url'])
                     ->with('error_action_label', 'Abrir Webmaster Central → Añadir Propietario Delegado');
        } elseif (!$res['ok'] && !empty($res['activation_url'])) {
            $redirect->with('error_action_url', $res['activation_url'])
                     ->with('error_action_label', 'Habilitar API en Google Cloud');
        }

        return $redirect;
    }

    /**
     * Envía URLs nuevas o todo el sitemap al protocolo IndexNow (Bing, Yandex, DuckDuckGo, etc.).
     */
    public function submitIndexNow(Request $request)
    {
        $service = new GoogleSearchConsoleService();
        $urls = (array) $request->input('urls', []);
        $manual = trim((string) $request->input('manual_urls', ''));
        if ($manual !== '') {
            foreach (preg_split('/\r?\n/', $manual) as $line) {
                $line = trim($line);
                if (filter_var($line, FILTER_VALIDATE_URL)) {
                    $urls[] = $line;
                }
            }
        }
        if (empty($urls)) {
            $bundle = SitemapController::collectAllUrls();
            $urls = array_column($bundle['urls'], 'loc');
        }
        $res = $service->submitIndexNow($urls);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($res, $res['ok'] ? 200 : 422);
        }

        $redirect = redirect()
            ->route('backoffice.sistemas.seo')
            ->with($res['ok'] ? 'success' : 'error', $res['message']);

        if (!$res['ok'] && !empty($res['owner_delegation_url'])) {
            $redirect->with('error_action_url', $res['owner_delegation_url'])
                     ->with('error_action_label', 'Abrir Webmaster Central → Añadir Propietario Delegado');
        } elseif (!$res['ok'] && !empty($res['activation_url'])) {
            $redirect->with('error_action_url', $res['activation_url'])
                     ->with('error_action_label', 'Habilitar API en Google Cloud');
        }

        return $redirect;
    }

    /**
     * Solicita indexación prioritaria en Google Web Search Indexing API.
     */
    public function submitGoogleIndexing(Request $request)
    {
        $service = new GoogleSearchConsoleService();
        $urls = (array) $request->input('urls', []);
        $manual = trim((string) $request->input('manual_urls', ''));
        if ($manual !== '') {
            foreach (preg_split('/\r?\n/', $manual) as $line) {
                $line = trim($line);
                if (filter_var($line, FILTER_VALIDATE_URL)) {
                    $urls[] = $line;
                }
            }
        }
        if (empty($urls)) {
            $bundle = SitemapController::collectAllUrls();
            $urls = array_slice(array_column($bundle['urls'], 'loc'), 0, 25);
        }

        $res = $service->publishGoogleIndexingUrls($urls);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($res, $res['ok'] ? 200 : 422);
        }

        $redirect = redirect()
            ->route('backoffice.sistemas.seo')
            ->with($res['ok'] ? 'success' : 'error', $res['message']);

        if (!$res['ok'] && !empty($res['owner_delegation_url'])) {
            $redirect->with('error_action_url', $res['owner_delegation_url'])
                     ->with('error_action_label', 'Abrir Webmaster Central → Añadir Propietario Delegado');
        } elseif (!$res['ok'] && !empty($res['activation_url'])) {
            $redirect->with('error_action_url', $res['activation_url'])
                     ->with('error_action_label', 'Habilitar API en Google Cloud');
        }

        return $redirect;
    }

    /**
     * Inspecciona una URL en vivo mediante Google URL Inspection API.
     */
    public function inspectUrl(Request $request)
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:500'],
        ]);
        $service = new GoogleSearchConsoleService();
        $res = $service->inspectUrl($validated['url']);

        return response()->json($res, $res['ok'] ? 200 : 422);
    }
}
