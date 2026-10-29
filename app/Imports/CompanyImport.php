<?php

namespace App\Imports;

use App\Models\Company;
use Maatwebsite\Excel\Concerns\ToModel;

class CompanyImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Company([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'nit' => $row[3],
            'slogan' => $row[4],
            'type_company_id' => $row[5],
            'contact_id' => $row[6],
            'country_id' => $row[7],
            'state_id' => $row[8],
            'city_id' => $row[9],
            'type_direction_id' => $row[10],
            'complement' => $row[11],
            'numeral' => $row[12],
            'stripe' => $row[13],
            'address' => $row[14],
            'latitude' => $row[15],
            'longitude' => $row[16],
            'map_link' => $row[17],
            'map_code' => $row[18],
            'phone' => $row[19],
            'email' => $row[20],
            'url' => $row[21],
            'zipcode' => $row[22],
            'description' => $row[23],
            'long_logo' => $row[24],
            'short_logo' => $row[25],
            'rut' => $row[26],
        ]);
    }
}
