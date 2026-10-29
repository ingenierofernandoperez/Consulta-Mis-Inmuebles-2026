<?php

namespace App\Imports;

use App\Models\TypePeople;
use Maatwebsite\Excel\Concerns\ToModel;

class TypePeopleImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypePeople([
            //
        ]);
    }
}
