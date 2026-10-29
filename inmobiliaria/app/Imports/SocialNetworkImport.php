<?php

namespace App\Imports;

use App\Models\SocialNetwork;
use Maatwebsite\Excel\Concerns\ToModel;

class SocialNetworkImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new SocialNetwork([
            'id' => $row[0],
            'name' => $row[1],
            'icon' => $row[2],
            'url' => $row[3],
        ]);
    }
}
