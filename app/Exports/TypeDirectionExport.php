<?php

namespace App\Exports;

use App\Models\TypeDirection;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeDirectionExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeDirection::all();
    }
}
