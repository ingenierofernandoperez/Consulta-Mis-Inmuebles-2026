<?php

namespace App\Imports;

use App\Models\Format;
use Maatwebsite\Excel\Concerns\ToModel;

class FormatImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Format([
            //
        ]);
    }
}
