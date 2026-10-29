<?php

namespace App\Exports;

use App\Models\InternalAttribute;
use Maatwebsite\Excel\Concerns\FromCollection;

class InternalAttributeExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return InternalAttribute::all();
    }
}
