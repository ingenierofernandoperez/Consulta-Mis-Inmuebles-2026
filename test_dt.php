<?php
// Simulate the Datatable response
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/property', 'GET', ['draw' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

// We need to login as administrator to test
$user = App\Models\User::whereHas('roles', function($q) {
    $q->where('name', 'Administrador');
})->first();

if (!$user) {
    $user = App\Models\User::first();
}

Auth::login($user);

$controller = new App\Http\Controllers\PropertyController();
try {
    $response = $controller->index($request, new App\Models\Property());
    echo $response->getContent();
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString();
}
