<?php

namespace App\Exports;

use App\Models\TypeComplex;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeComplexExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeComplex::all();
    }
}
