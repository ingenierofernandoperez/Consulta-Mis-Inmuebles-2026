<?php

namespace App\Imports;

use App\Models\Status;
use Maatwebsite\Excel\Concerns\ToModel;

class StatusImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Status([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'image' => $row[3],
            'description' => $row[4],
        ]);
    }
}
