<?php

namespace App\Imports;

use App\Models\Banner;
use Maatwebsite\Excel\Concerns\ToModel;

class BannerImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Banner([
            'id' => $row[0],
            'code' => $row[1],
            'name' => $row[2],
            'slug' => $row[3],
            'nit' => $row[4],
            'slogan' => $row[5],
            'ceo_id' => $row[6],
            'type_banner_id' => $row[7],
            'contact_id' => $row[8],
            'country_id' => $row[9],
            'state_id' => $row[10],
            'city_id' => $row[11],
            'type_direction_id' => $row[12],
            'complement' => $row[13],
            'numeral' => $row[14],
            'stripe' => $row[15],
            'address' => $row[16],
            'latitude' => $row[17],
            'longitude' => $row[18],
            'map_link' => $row[19],
            'map_code' => $row[20],
            'phone' => $row[21],
            'email' => $row[22],
            'url' => $row[23],
            'zipcode' => $row[24],
            'description' => $row[25],
            'long_banner' => $row[26],
            'short_banner' => $row[27],
            'pdf' => $row[28],
        ]);
    }
}
