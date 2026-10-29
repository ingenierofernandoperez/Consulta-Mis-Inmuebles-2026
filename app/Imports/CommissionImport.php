<?php

namespace App\Imports;

use App\Models\Commission;
use Maatwebsite\Excel\Concerns\ToModel;

class CommissionImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Commission([
            'id' => $row[0],
            'user_id' => $row[1],
            'date' => $row[2],
            'type_concept' => $row[3],
            'concept_id' => $row[4],
            'property_id' => $row[5],
            'consultancy_id' => $row[6],
            'product_id' => $row[7],
            'service_id' => $row[8],
            'amount' => $row[9],
            'approved' => $row[10],
            'paid' => $row[11],
            'title' => $row[12],
            'description' => $row[13],
        ]);
    }
}
