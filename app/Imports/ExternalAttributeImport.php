<?php

namespace App\Imports;

use App\Models\ExternalAttribute;
use Maatwebsite\Excel\Concerns\ToModel;

class ExternalAttributeImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new ExternalAttribute([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
