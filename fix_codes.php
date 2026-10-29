<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

App\Models\Service::where('id', 16)->update(['code' => 'cmi-16']);
App\Models\Service::where('id', 17)->update(['code' => 'cmi-17']);
echo "Updated codes for 16 and 17.";
