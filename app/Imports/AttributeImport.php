<?php

namespace App\Imports;

use App\Models\Attribute;
use Maatwebsite\Excel\Concerns\ToModel;

class AttributeImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Attribute([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
