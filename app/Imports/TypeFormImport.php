<?php

namespace App\Imports;

use App\Models\TypeForm;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeFormImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeForm([
            'id' => $row[0],
            'name' => $row[1],
            'prefix' => $row[2],
            'active' => $row[3],
        ]);
    }
}
