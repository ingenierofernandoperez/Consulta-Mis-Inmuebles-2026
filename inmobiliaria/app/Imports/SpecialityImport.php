<?php

namespace App\Imports;

use App\Models\Speciality;
use Maatwebsite\Excel\Concerns\ToModel;

class SpecialityImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Speciality([
            'id' => $row[0],
            'name' => $row[1],
            'description' => $row[2],
        ]);
    }
}
