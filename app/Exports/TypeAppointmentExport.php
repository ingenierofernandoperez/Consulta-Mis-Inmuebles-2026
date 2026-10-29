<?php

namespace App\Exports;

use App\Models\TypeAppointment;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeAppointmentExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeAppointment::all();
    }
}
