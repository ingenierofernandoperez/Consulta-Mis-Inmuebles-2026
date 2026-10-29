<?php

namespace App\Imports;

use App\Models\Country;
use Maatwebsite\Excel\Concerns\ToModel;

class CountryImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Country([
            'id' => $row[0],
            'country_name' => $row[1],
            'country_code' => $row[2],
            'flag' => $row[3],
        ]);
    }
}
