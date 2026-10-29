<?php

namespace App\Exports;

use App\Models\Meta;
use Maatwebsite\Excel\Concerns\FromCollection;

class MetaExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Meta::all();
    }
}
