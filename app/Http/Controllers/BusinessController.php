<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SimpleCatalogCrud;
use App\Models\Business;

class BusinessController extends Controller
{
    use SimpleCatalogCrud;

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function catalogModel(): string
    {
        return Business::class;
    }

    protected function catalogMeta(): array
    {
        return [
            'route_prefix' => 'business',
            'singular' => 'Negocio',
            'plural' => 'Negocios',
            'icon' => 'business_center',
            'code_field' => 'symbol',
            'code_label' => 'Código / Símbolo',
        ];
    }
}
