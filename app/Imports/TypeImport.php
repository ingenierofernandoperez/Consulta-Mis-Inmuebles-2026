<?php

namespace App\Imports;

use App\Models\TypeEntity;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeEntityImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeEntity([
            //
        ]);
    }
}
