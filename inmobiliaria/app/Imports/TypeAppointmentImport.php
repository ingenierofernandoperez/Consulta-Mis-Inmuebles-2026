<?php

namespace App\Imports;

use App\Models\TypeAppointment;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeAppointmentImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeAppointment([
            //
        ]);
    }
}
