<?php

namespace App\Imports;

use App\Models\Property;
use Maatwebsite\Excel\Concerns\ToModel;

class PropertyImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Property([
            'id' => $row[0],
            'code' => $row[1],
            'enrollment' => $row[2],
            'slug' => $row[3],
            'exclusive' => $row[4],
            'featured' => $row[5],
            'furnished' => $row[6],
            'negotiable' => $row[7],
            'category_id' => $row[8],
            'zone_id' => $row[9],
            'currency_id' => $row[10],
            'floors' => $row[11],
            'stratum_id' => $row[12],
            'status_id' => $row[13],
            'condition_id' => $row[14],
            'agent_id' => $row[15],
            'referer_id' => $row[16],
            'owner_id' => $row[17],
            'bedrooms' => $row[18],
            'bathrooms' => $row[19],
            'garages' => $row[20],
            'country_code' => $row[21],
            'state_code' => $row[22],
            'city_code' => $row[23],
            'type_direction_id' => $row[24],
            'complement' => $row[25],
            'numeral' => $row[26],
            'stripe' => $row[27],
            'additional' => $row[28],
            'neighborhood_id' => $row[29],
            'address' => $row[30],
            'zipcode' => $row[31],
            'sale_price' => $row[32],
            'rental_price' => $row[33],
            'administration_price' => $row[34],
            'swap_price' => $row[35],
            'latitude' => $row[36],
            'longitude' => $row[37],
            'map_link' => $row[38],
            'map_code' => $row[39],
            'area' => $row[40],
            'built_area' => $row[41],
            'total_area' => $row[42],
            'type_area_id' => $row[43],
            'antiquity' => $row[44],
            'internal_attributes' => $row[45],
            'external_attributes' => $row[46],
            'industry_attributes' => $row[47],
            'entities' => $row[48],
            'description' => $row[49],
            'views' => $row[50],
            'stars' => $row[51],
            'rating' => $row[52],
            'active' => $row[53],
            'main_document' => $row[54],
            'documents' => $row[55],
            'main_photo' => $row[56],
            'photos' => $row[57],
            'main_plan' => $row[58],
            'plans' => $row[59],
            'main_audio' => $row[60],
            'audios' => $row[61],
            'main_video' => $row[62],
            'videos' => $row[63],
            'link_youtube' => $row[64],
            'link_facebook' => $row[65],
            'title' => $row[66],
            'subtitle' => $row[67],
            'barcode' => $row[68],
            'qrcode' => $row[69],
            'concept' => $row[70],
            'created_at' => $row[71],
            'creator_id' => $row[72],
            'updated_at' => $row[73],
            'editor_id' => $row[74],
            'deleted_at' => $row[75],
            'deleter_id' => $row[76],
            'creator_id' => $row[77],
            'editor_id' => $row[78],
            'deleter_id' => $row[79],
        ]);
    }
}
