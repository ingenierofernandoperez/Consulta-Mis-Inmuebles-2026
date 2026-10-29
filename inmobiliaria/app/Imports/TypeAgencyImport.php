<?php

namespace App\Imports;

use App\Models\TypeAgency;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeAgencyImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeAgency([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
