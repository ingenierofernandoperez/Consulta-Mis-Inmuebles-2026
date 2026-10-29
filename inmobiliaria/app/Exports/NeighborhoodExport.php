<?php

namespace App\Exports;

use App\Models\Neighborhood;
use Maatwebsite\Excel\Concerns\FromCollection;

class NeighborhoodExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Neighborhood::all();
    }
}
