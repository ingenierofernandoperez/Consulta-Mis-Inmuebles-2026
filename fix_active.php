<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\App\Models\Glossary::where('active', '1')->update(['active' => 'Si']);
\App\Models\Faq::where('active', '1')->update(['active' => 'Si']);
echo "OK\n";
