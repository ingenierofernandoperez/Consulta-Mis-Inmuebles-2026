<?php

namespace App\Exports;

use App\Models\ExternalAttribute;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExternalAttributeExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return ExternalAttribute::all();
    }
}
