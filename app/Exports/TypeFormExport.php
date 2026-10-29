<?php

namespace App\Exports;

use App\Models\TypeForm;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeFormExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeForm::all();
    }
}
