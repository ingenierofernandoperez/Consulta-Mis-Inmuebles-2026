<?php

namespace App\Imports;

use App\Models\TypeCommission;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeCommissionImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeCommission([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'symbol' => $row[3],
        ]);
    }
}
