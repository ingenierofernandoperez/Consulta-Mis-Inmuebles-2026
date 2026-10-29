<?php

namespace App\Imports;

use App\Models\TypeAttribute;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeAttributeImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeAttribute([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
