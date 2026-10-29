<?php

namespace App\Exports;

use App\Models\Complex;
use Maatwebsite\Excel\Concerns\FromCollection;

class ComplexExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Complex::all();
    }
}
