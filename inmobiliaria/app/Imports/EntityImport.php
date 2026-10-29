<?php

namespace App\Imports;

use App\Models\Entity;
use Maatwebsite\Excel\Concerns\ToModel;

class EntityImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Entity([
            'id' => $row[0],
            'name' => $row[1],
            'nit' => $row[2],
            'entity_code' => $row[3],
            'type_entity_id' => $row[4],
            'country_code' => $row[5],
            'state_code' => $row[6],
            'city_code' => $row[7],
            'neighborhood_code' => $row[8],
            'type_direction_id' => $row[9],
            'complement' => $row[10],
            'numeral' => $row[11],
            'stripe' => $row[12],
            'additional' => $row[13],
            'address' => $row[14],
            'latitude' => $row[15],
            'longitude' => $row[16],
            'map_code' => $row[17],
            'map_link' => $row[18],
            'contact_id' => $row[19],
            'phone' => $row[20],
            'url' => $row[21],
            'zipcode' => $row[22],
            'email' => $row[23],
            'description' => $row[24],
            'logo' => $row[25],
            'active' => $row[26],
        ]);
    }
}
