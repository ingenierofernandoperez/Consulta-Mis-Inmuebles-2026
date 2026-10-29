<?php

namespace App\Exports;

use App\Models\Index;
use Maatwebsite\Excel\Concerns\FromCollection;

class IndexExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Index::all();
    }
}
