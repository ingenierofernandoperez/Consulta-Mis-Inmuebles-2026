<?php

namespace App\Exports;

use App\Models\TypePeriod;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypePeriodExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypePeriod::all();
    }
}

