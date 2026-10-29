<?php

namespace App\Exports;

use App\Models\TypeProduct;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeProductExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeProduct::all();
    }
}

