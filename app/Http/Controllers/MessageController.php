<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SimpleCatalogCrud;
use App\Models\Message;

class MessageController extends Controller
{
    use SimpleCatalogCrud;

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function catalogModel(): string
    {
        return Message::class;
    }

    protected function catalogMeta(): array
    {
        return [
            'route_prefix' => 'message',
            'singular' => 'Mensaje',
            'plural' => 'Mensajes',
            'icon' => 'forum',
            'code_field' => 'symbol',
            'code_label' => 'Código / Símbolo',
        ];
    }
}
