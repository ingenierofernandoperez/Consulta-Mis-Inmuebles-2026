<?php

namespace App\Imports;

use App\Models\IndustryAttribute;
use Maatwebsite\Excel\Concerns\ToModel;

class IndustryAttributeImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new IndustryAttribute([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
