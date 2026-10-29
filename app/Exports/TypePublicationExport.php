<?php

namespace App\Exports;

use App\Models\TypePublication;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypePublicationExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypePublication::all();
    }
}
