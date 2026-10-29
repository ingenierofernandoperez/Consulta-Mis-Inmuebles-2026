<?php

namespace App\Exports;

use App\Models\TypeInventory;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeInventoryExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeInventory::all();
    }
}

