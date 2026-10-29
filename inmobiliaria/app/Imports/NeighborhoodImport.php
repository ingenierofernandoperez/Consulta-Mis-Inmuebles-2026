<?php

namespace App\Imports;

use App\Models\Neighborhood;
use Maatwebsite\Excel\Concerns\ToModel;

class NeighborhoodImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Neighborhood([
            'id' => $row[0],
            'neighborhood_name' => $row[1],
            'neighborhood_code' => $row[2],
            'inspection_code' => $row[3],
            'city_code' => $row[4],
            'state_code' => $row[5],
            'country_code' => $row[6],
        ]);
    }
}
