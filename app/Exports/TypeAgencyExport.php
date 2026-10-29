<?php

namespace App\Exports;

use App\Models\TypeAgency;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeAgencyExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeAgency::all();
    }
}
