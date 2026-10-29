<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
try {
    $request = Illuminate\Http\Request::create('/', 'GET');
    $response = $kernel->handle($request);
    echo "STATUS: " . $response->getStatusCode() . "\n";
    if ($response->getStatusCode() >= 500) {
        if (isset($response->exception) && $response->exception) {
            echo "EXCEPTION: " . $response->exception->getMessage() . "\n";
            echo $response->exception->getTraceAsString() . "\n";
        } else {
            echo "CONTENT:\n" . substr($response->getContent(), 0, 1000);
        }
    } else {
        echo "It works! Status: " . $response->getStatusCode() . "\n";
    }
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
