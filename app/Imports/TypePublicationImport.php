<?php

namespace App\Imports;

use App\Models\TypePublication;
use Maatwebsite\Excel\Concerns\ToModel;

class TypePublicationImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypePublication([
            'id' => $row[0],
            'name' => $row[1],
        ]);
    }
}
