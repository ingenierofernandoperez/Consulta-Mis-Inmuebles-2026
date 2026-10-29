<?php

namespace App\Exports;

use App\Models\TypeBanner;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeBannerExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeBanner::all();
    }
}
