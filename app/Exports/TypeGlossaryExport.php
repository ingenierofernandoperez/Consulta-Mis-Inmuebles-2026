<?php

namespace App\Exports;

use App\Models\TypeGlossary;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeGlossaryExport implements FromCollection
{
    public function collection()
    {
        return TypeGlossary::all();
    }
}
