<?php

namespace App\Imports;

use App\Models\Index;
use Maatwebsite\Excel\Concerns\ToModel;

class IndexImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Index([
            'id' => $row[0],
            'type_form_id' => $row[1],
            'property_id' => $row[2],
            'service_id' => $row[3],
            'agent_id' => $row[4],
            'ceo_id' => $row[5],
            'name' => $row[6],
            'phone' => $row[7],
            'email' => $row[8],
            'subject' => $row[9],
            'message' => $row[10],
            'address_ip' => $row[11],
            'redirect' => $row[12],
            'active' => $row[13],
            'attachments' => $row[14],
        ]);
    }
}
