<?php

namespace App\Exports;

use App\Models\Watermark;
use Maatwebsite\Excel\Concerns\FromCollection;

class WatermarkExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Watermark::all();
    }
}
