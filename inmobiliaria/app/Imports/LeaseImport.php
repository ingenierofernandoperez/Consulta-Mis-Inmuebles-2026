<?php

namespace App\Imports;

use App\Models\Lease;
use Maatwebsite\Excel\Concerns\ToModel;

class LeaseImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Lease([
            'id' => $row[0],
            'code_lease' => $row[1],
            'management_id' => $row[2],
            'type_period_id' => $row[3],
            'date_ini' => $row[4],
            'date_end' => $row[5],
            'canon' => $row[6],
            'property_id' => $row[7],
            'furnished' => $row[8],
            'owners' => $row[9],
            'tenants' => $row[10],
            'debtors' => $row[11],
            'agents' => $row[12],
            'referers' => $row[13],
            'description' => $row[14],
            'active' => $row[15],
            'creator_id' => $row[16],
        ]);
    }
}
