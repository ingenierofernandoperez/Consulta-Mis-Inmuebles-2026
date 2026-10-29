<?php

namespace App\Imports;

use App\Models\TypeDirection;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeDirectionImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeDirection([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
