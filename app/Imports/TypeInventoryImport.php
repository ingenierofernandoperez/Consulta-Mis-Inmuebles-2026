<?php

namespace App\Imports;

use App\Models\TypeInventory;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeInventoryImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeInventory([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'description' => $row[3],
            'icon' => $row[4],
            'active' => $row[5],
        ]);
    }
}
