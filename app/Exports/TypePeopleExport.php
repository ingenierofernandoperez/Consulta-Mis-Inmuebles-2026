<?php

namespace App\Exports;

use App\Models\TypePeople;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypePeopleExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypePeople::all();
    }
}
