<?php

namespace App\Imports;

use App\Models\State;
use Maatwebsite\Excel\Concerns\ToModel;

class StateImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new State([
            'id' => $row[0],
            'state_name' => $row[1],
            'state_code' => $row[2],
            'country_code' => $row[3],
            'flag' => $row[4],
        ]);
    }
}
