<?php

namespace App\Imports;

use App\Models\InternalAttribute;
use Maatwebsite\Excel\Concerns\ToModel;

class InternalAttributeImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new InternalAttribute([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
