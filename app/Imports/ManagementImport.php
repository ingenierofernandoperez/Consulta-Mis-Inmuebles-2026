<?php

namespace App\Imports;

use App\Models\Management;
use Maatwebsite\Excel\Concerns\ToModel;

class ManagementImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Management([
            'id' => $row[0],
            'name' => $row[1],
            'image' => $row[2],
            'description' => $row[3],
        ]);
    }
}
