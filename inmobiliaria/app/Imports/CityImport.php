<?php

namespace App\Imports;

use App\Models\City;
use Maatwebsite\Excel\Concerns\ToModel;

class CityImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new City([
            'id' => $row[0],
            'city_name' => $row[1],
            'city_code' => $row[2],
            'state_code' => $row[3],
            'country_code' => $row[4],
            'flag' => $row[5],
        ]);
    }
}
