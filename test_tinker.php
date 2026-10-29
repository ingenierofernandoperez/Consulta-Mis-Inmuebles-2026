<?php
$request = Illuminate\Http\Request::create('/property', 'GET', ['draw' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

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
    echo substr($response->getContent(), 0, 500);
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
