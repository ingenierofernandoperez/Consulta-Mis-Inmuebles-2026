<?php

namespace App\Imports;

use App\Models\Currency;
use Maatwebsite\Excel\Concerns\ToModel;

class CurrencyImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Currency([
            'id' => $row[0],
            'name' => $row[1],
            'slug' => $row[2],
            'iso' => $row[3],
        ]);
    }
}
