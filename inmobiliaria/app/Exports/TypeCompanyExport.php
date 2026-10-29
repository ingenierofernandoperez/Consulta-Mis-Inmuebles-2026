<?php

namespace App\Exports;

use App\Models\TypeCompany;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeCompanyExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeCompany::all();
    }
}
