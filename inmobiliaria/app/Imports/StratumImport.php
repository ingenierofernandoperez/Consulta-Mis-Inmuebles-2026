<?php

namespace App\Imports;

use App\Models\Stratum;
use Maatwebsite\Excel\Concerns\ToModel;

class StratumImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Stratum([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'number' => $row[3],
        ]);
    }
}
