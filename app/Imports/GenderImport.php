<?php

namespace App\Imports;

use App\Models\Gender;
use Maatwebsite\Excel\Concerns\ToModel;

class GenderImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Gender([
            'id' => $row[0],
            'name' => $row[1],
            'symbol' => $row[2],
        ]);
    }
}
