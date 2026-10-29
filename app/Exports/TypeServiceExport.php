<?php

namespace App\Exports;

use App\Models\TypeService;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeServiceExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeService::all();
    }
}

