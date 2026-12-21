<?php

namespace App\Exports;

use App\Models\Swap;
use Maatwebsite\Excel\Concerns\FromCollection;

class SwapExport implements FromCollection
{
    public function collection()
    {
        return Swap::all();
    }
}
