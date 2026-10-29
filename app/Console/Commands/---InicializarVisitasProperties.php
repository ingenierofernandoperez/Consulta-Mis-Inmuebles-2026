<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Property;

class AsignarVisitasInmuebles extends Command
{
    protected $signature = 'inmuebles:asignar-visitas
                            {--overwrite : Forzar a sobrescribir valores ya existentes}';

    protected $description = 'Asigna un contador de visitas por primera vez a los inmuebles, en chunks para evitar bloquear la BD.';

    public function handle()
    {
        $overwrite = $this->option('overwrite');

        $this->info("⏳ Iniciando asignación de visitas...");
        $this->info($overwrite
            ? "⚠️ Modo OVERWRITE: Se sobrescribirán valores existentes."
            : "🔒 Modo seguro: No se sobrescribirán valores existentes."
        );

        Property::chunk(500, function ($inmuebles) use ($overwrite) {
            foreach ($inmuebles as $inmueble) {

                // No sobrescribir si ya tiene visitas
                if (!$overwrite && !is_null($inmueble->visits)) {
                    continue;
                }

                $inmueble->visits = rand(10, 300); // valor inicial random
                $inmueble->save();
            }
        });

        $this->info("✅ Proceso finalizado.");
        return Command::SUCCESS;
    }
}
