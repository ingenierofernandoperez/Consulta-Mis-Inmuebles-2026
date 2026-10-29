<?php

namespace App\Imports;

use App\Models\CategoryPost;
use Maatwebsite\Excel\Concerns\ToModel;

class CategoryPostImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new CategoryPost([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'image' => $row[3],
            'description' => $row[4],
        ]);
    }
}
