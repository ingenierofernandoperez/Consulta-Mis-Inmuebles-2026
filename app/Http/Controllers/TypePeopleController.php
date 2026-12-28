<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SimpleCatalogCrud;
use App\Models\TypePeople;

class TypePeopleController extends Controller
{
    use SimpleCatalogCrud;

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function catalogModel(): string
    {
        return TypePeople::class;
    }

    protected function catalogMeta(): array
    {
        return [
            'route_prefix' => 'typepeople',
            'singular' => 'Tipo de Persona',
            'plural' => 'Tipos de Persona',
            'icon' => 'people_outline',
            'code_field' => 'prefix',
            'code_label' => 'Prefijo',
        ];
    }
}
