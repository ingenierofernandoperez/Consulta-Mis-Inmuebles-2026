<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SimpleCatalogCrud;
use App\Models\Format;

class FormatController extends Controller
{
    use SimpleCatalogCrud;

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function catalogModel(): string
    {
        return Format::class;
    }

    protected function catalogMeta(): array
    {
        return [
            'route_prefix' => 'format',
            'singular' => 'Formato',
            'plural' => 'Formatos',
            'icon' => 'description',
            'code_field' => 'symbol',
            'code_label' => 'Código / Símbolo',
        ];
    }
}
