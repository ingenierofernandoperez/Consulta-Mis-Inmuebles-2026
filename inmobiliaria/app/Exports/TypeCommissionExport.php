<?php

namespace App\Exports;

use App\Models\TypeCommission;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeCommissionExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeCommission::all();
    }
}
