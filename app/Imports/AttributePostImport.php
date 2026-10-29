<?php

namespace App\Imports;

use App\Models\AttributePost;
use Maatwebsite\Excel\Concerns\ToModel;

class AttributePostImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new AttributePost([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
        ]);
    }
}
