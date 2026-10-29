<?php

namespace App\Imports;

use App\Models\TypeProduct;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeProductImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeProduct([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'description' => $row[3],
            'icon' => $row[4],
            'active' => $row[5],
        ]);
    }
}
