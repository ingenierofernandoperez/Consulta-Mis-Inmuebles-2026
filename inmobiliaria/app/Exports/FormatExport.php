<?php

namespace App\Exports;

use App\Models\Format;
use Maatwebsite\Excel\Concerns\FromCollection;

class FormatExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Format::all();
    }
}
