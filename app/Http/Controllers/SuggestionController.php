<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SimpleCatalogCrud;
use App\Models\Suggestion;

class SuggestionController extends Controller
{
    use SimpleCatalogCrud;

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function catalogModel(): string
    {
        return Suggestion::class;
    }

    protected function catalogMeta(): array
    {
        return [
            'route_prefix' => 'suggestion',
            'singular' => 'Sugerencia',
            'plural' => 'Sugerencias',
            'icon' => 'feedback',
            'code_field' => 'symbol',
            'code_label' => 'Código / Referencia',
        ];
    }
}
