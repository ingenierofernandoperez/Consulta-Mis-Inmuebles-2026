<?php

namespace App\Imports;

use App\Models\TypeCompany;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeCompanyImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeCompany([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
