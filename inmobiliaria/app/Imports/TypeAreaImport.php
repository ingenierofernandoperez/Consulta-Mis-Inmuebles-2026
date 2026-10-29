<?php

namespace App\Imports;

use App\Models\TypeArea;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeAreaImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeArea([
            'id' => $row[0],
            'name' => $row[1],
            'prefix' => $row[2],
        ]);
    }
}
