<?php

namespace App\Exports;

use App\Models\TypeEntity;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeEntityExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeEntity::all();
    }
}
