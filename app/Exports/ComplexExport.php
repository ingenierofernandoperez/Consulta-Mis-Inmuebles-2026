<?php

namespace App\Exports;

use App\Models\Complex;
use Maatwebsite\Excel\Concerns\FromCollection;

class ComplexExport implements FromCollection
{
    public function collection()
    {
        return Complex::all();
    }
}
