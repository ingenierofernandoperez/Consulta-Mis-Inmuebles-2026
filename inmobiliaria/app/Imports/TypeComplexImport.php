<?php

namespace App\Imports;

use App\Models\TypeComplex;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeComplexImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeComplex([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'active' => $row[3],
        ]);
    }
}
