<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$property = App\Models\Property::first();
if (!$property) die("No property found");
try {
    echo view('theme.backoffice.pages.property.show', compact('property'))->render();
    echo "\nRENDER SUCCESSFUL\n";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
