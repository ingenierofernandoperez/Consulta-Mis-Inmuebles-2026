<?php

namespace App\Imports;

use App\Models\Condition;
use Maatwebsite\Excel\Concerns\ToModel;

class ConditionImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Condition([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
