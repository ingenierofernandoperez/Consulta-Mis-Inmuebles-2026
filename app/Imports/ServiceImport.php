<?php

namespace App\Imports;

use App\Models\Service;
use Maatwebsite\Excel\Concerns\ToModel;

class ServiceImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Service([
            'name' => $row[0],
            'type_service_id' => $row[1],
            'type_period_id' => $row[2],
            'code' => $row[3],
            'sale_price' => $row[4],
            'stock' => $row[5],
            'slug' => $row[6],
            'image' => $row[7],
            'file' => $row[8],
            'barcode' => $row[9],
            'qrcode' => $row[10],
            'description' => $row[11],
            'active' => $row[12],
        ]);
    }
}
