<?php

namespace App\Exports;

use App\Models\TypeArea;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeAreaExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeArea::all();
    }
}
