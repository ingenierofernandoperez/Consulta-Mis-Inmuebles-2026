<?php

namespace App\Console\Commands;

use App\Support\BarcodeService;
use Illuminate\Console\Command;

class RegenerateBarcodes extends Command
{
    protected $signature = 'cmi:regenerate-barcodes';

    protected $description = 'Regenera códigos de barras Code 128 nítidos (con quiet zone y etiqueta) para usuarios, inmuebles, enseres, servicios, inventarios y agencias.';

    public function handle(): int
    {
        $this->info('Regenerando códigos de barras en todos los módulos...');
        $stats = BarcodeService::regenerateAll();

        foreach ($stats as $module => $count) {
            $this->line(sprintf('  - %-12s: %d regenerados', $module, $count));
        }

        $this->info('Regeneración completada.');
        return 0;
    }
}
