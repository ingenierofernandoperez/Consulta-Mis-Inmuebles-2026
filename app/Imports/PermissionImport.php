<?php

namespace App\Imports;

use App\Models\Permission;
use Maatwebsite\Excel\Concerns\ToModel;

class PermissionImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Permission([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'description' => $row[3],
            'role_id' => $row[4],
        ]);
    }
}
