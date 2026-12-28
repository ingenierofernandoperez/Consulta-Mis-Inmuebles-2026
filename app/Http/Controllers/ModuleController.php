<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SimpleCatalogCrud;
use App\Models\Module;

class ModuleController extends Controller
{
    use SimpleCatalogCrud;

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function catalogModel(): string
    {
        return Module::class;
    }

    protected function catalogMeta(): array
    {
        return [
            'route_prefix' => 'module',
            'singular' => 'Módulo',
            'plural' => 'Módulos',
            'icon' => 'view_module',
            'code_field' => 'symbol',
            'code_label' => 'Código / Símbolo',
        ];
    }
}
