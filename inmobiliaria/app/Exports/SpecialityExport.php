<?php

namespace App\Exports;

use App\Models\Speciality;
use Maatwebsite\Excel\Concerns\FromCollection;

class SpecialityExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Speciality::all();
    }
}
