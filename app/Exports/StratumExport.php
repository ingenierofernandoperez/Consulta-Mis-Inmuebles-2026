<?php

namespace App\Exports;

use App\Models\Stratum;
use Maatwebsite\Excel\Concerns\FromCollection;

class StratumExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Stratum::all();
    }
}
