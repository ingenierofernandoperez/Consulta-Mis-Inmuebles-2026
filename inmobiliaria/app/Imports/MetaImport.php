<?php

namespace App\Imports;

use App\Models\Meta;
use Maatwebsite\Excel\Concerns\ToModel;

class MetaImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Meta([
            //
        ]);
    }
}
