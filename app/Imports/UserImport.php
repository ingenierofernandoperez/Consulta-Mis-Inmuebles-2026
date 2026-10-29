<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;

class UserImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new User([
            'id' => $row[0],
            'name' => $row[1],
            'last_name' => $row[2],
            'fullname' => $row[3],
            'slug' => $row[4],
            'dob' => $row[5],
            'code' => $row[6],
            'gender_id' => $row[7],
            'email' => $row[8],
            'phone' => $row[9],
            'type_people_id' => $row[10],
            'type_document_id' => $row[11],
            'document' => $row[12],
            'country_id' => $row[13],
            'state_id' => $row[14],
            'city_id' => $row[15],
            'type_direction_id' => $row[16],
            'complement' => $row[17],
            'numeral' => $row[18],
            'stripe' => $row[19],
            'neighborhood_id' => $row[20],
            'additional' => $row[21],
            'fulladdress' => $row[22],
            'zipcode' => $row[23],
            'description' => $row[24],
            'online' => $row[25],
            'password' => Hash::make($row[26]),
            'active' => $row[27],
            'photo' => $row[28],
        ]);
    }
}
