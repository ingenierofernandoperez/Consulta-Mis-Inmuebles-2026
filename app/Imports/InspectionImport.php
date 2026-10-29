<?php

namespace App\Imports;

use App\Models\Inspection;
use Maatwebsite\Excel\Concerns\ToModel;

class InspectionImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Inspection([
            'id' => $row[0],
            'inspection_name' => $row[1],
            'inspection_code' => $row[2],
            'city_code' => $row[3],
            'state_code' => $row[4],
            'country_code' => $row[5],
        ]);
    }
}
