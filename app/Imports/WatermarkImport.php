<?php

namespace App\Imports;

use App\Models\Watermark;
use Maatwebsite\Excel\Concerns\ToModel;

class WatermarkImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Watermark([
            //
        ]);
    }
}
