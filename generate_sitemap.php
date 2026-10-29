<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Property;
use App\Models\Service;
use App\Models\Post;
use App\Models\Product;
use App\Models\Faq;
use App\Models\Glossary;
use Carbon\Carbon;

$xml = new XMLWriter();
$xml->openMemory();
$xml->setIndent(true);
$xml->startDocument('1.0', 'UTF-8');
$xml->startElement('urlset');
$xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

function addUrl($xml, $loc, $lastmod = null, $changefreq = 'weekly', $priority = '0.8') {
    $xml->startElement('url');
    $xml->writeElement('loc', $loc);
    if ($lastmod) {
        $xml->writeElement('lastmod', $lastmod);
    }
    $xml->writeElement('changefreq', $changefreq);
    $xml->writeElement('priority', $priority);
    $xml->endElement();
}

$baseUrl = 'https://consultamisinmuebles.com';
$now = Carbon::now()->format('Y-m-d');

// Find max date for static indexes
$maxFaqDate = Faq::max('updated_at') ?? $now;
$maxGlossaryDate = Glossary::max('updated_at') ?? $now;

if ($maxFaqDate instanceof Carbon) $maxFaqDate = $maxFaqDate->format('Y-m-d');
else $maxFaqDate = Carbon::parse($maxFaqDate)->format('Y-m-d');

if ($maxGlossaryDate instanceof Carbon) $maxGlossaryDate = $maxGlossaryDate->format('Y-m-d');
else $maxGlossaryDate = Carbon::parse($maxGlossaryDate)->format('Y-m-d');

$staticRoutes = [
    '/' => ['priority' => '1.0', 'lastmod' => $now],
    '/simulador-credito-hipotecario' => ['lastmod' => $now],
    '/simulador-leasing-habitacional' => ['lastmod' => $now],
    '/simulador-compra-cartera' => ['lastmod' => $now],
    '/simulador-gastos-notariales' => ['lastmod' => $now],
    '/nosotros' => ['lastmod' => $now],
    '/contactanos' => ['lastmod' => $now],
    '/inmuebles' => ['lastmod' => $now],
    '/inmuebles-en-venta' => ['lastmod' => $now],
    '/inmuebles-en-arriendo' => ['lastmod' => $now],
    '/servicios' => ['lastmod' => $now],
    '/noticias' => ['lastmod' => $now],
    '/glosario' => ['lastmod' => $maxGlossaryDate],
    '/preguntas-frecuentes' => ['lastmod' => $maxFaqDate],
    '/login' => ['lastmod' => $now],
    '/proteccion-de-datos' => ['lastmod' => $now],
    '/terminos-y-condiciones' => ['lastmod' => $now],
    '/politicas-de-privacidad' => ['lastmod' => $now],
    '/enseres' => ['lastmod' => $now],
    '/enseres-nuevos' => ['lastmod' => $now],
    '/enseres-usados' => ['lastmod' => $now],
];

foreach ($staticRoutes as $path => $data) {
    addUrl($xml, $baseUrl . $path, $data['lastmod'], 'weekly', $data['priority'] ?? '0.9');
}

// Properties
try {
    $properties = Property::where('status_id', 1)->get();
    foreach ($properties as $property) {
        $date = $property->updated_at ? $property->updated_at->format('Y-m-d') : $now;
        addUrl($xml, $baseUrl . '/detalle-de-inmueble/' . $property->slug, $date, 'weekly', '0.8');
    }
} catch (\Exception $e) { echo "Error with Properties: " . $e->getMessage() . "\n"; }

// Services
try {
    $services = Service::all();
    foreach ($services as $service) {
        if (strpos(strtolower($service->slug), 'administracion') !== false) {
            continue;
        }
        $date = $service->updated_at ? $service->updated_at->format('Y-m-d') : $now;
        addUrl($xml, $baseUrl . '/detalle-de-servicio/' . $service->slug, $date, 'weekly', '0.8');
    }
} catch (\Exception $e) { echo "Error with Services: " . $e->getMessage() . "\n"; }

// Posts
try {
    $posts = Post::all();
    foreach ($posts as $post) {
        $date = $post->updated_at ? $post->updated_at->format('Y-m-d') : $now;
        addUrl($xml, $baseUrl . '/detalle-de-noticia/' . $post->slug, $date, 'weekly', '0.8');
    }
} catch (\Exception $e) { echo "Error with Posts: " . $e->getMessage() . "\n"; }

// FAQs
try {
    $faqs = Faq::all();
    foreach ($faqs as $faq) {
        $date = $faq->updated_at ? $faq->updated_at->format('Y-m-d') : $now;
        addUrl($xml, $baseUrl . '/preguntas-frecuentes#faq-' . $faq->id, $date, 'weekly', '0.7');
    }
} catch (\Exception $e) { echo "Error with FAQs: " . $e->getMessage() . "\n"; }

// Glossaries
try {
    $glossaries = Glossary::all();
    foreach ($glossaries as $glossary) {
        $date = $glossary->updated_at ? $glossary->updated_at->format('Y-m-d') : $now;
        addUrl($xml, $baseUrl . '/glosario#' . $glossary->slug, $date, 'weekly', '0.7');
    }
} catch (\Exception $e) { echo "Error with Glossary: " . $e->getMessage() . "\n"; }

// Products
try {
    $products = Product::all();
    foreach ($products as $product) {
        $date = $product->updated_at ? $product->updated_at->format('Y-m-d') : $now;
        addUrl($xml, $baseUrl . '/detalle-de-enser/' . $product->slug, $date, 'weekly', '0.8');
    }
} catch (\Exception $e) { echo "Error with Products: " . $e->getMessage() . "\n"; }

$xml->endElement();
$content = $xml->outputMemory();

file_put_contents(__DIR__.'/sitemap.xml', $content);
if(is_dir(__DIR__.'/public')) {
    file_put_contents(__DIR__.'/public/sitemap.xml', $content);
}

echo "Sitemap generated with " . substr_count($content, '<url>') . " URLs.\n";
