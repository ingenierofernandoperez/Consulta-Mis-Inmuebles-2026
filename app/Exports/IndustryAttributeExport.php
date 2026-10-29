<?php

namespace App\Exports;

use App\Models\IndustryAttribute;
use Maatwebsite\Excel\Concerns\FromCollection;

class IndustryAttributeExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return IndustryAttribute::all();
    }
}
