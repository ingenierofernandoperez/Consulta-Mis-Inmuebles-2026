<?php

namespace App\Exports;

use App\Models\TypeAttribute;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeAttributeExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeAttribute::all();
    }
}
