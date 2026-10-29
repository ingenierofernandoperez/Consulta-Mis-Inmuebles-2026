<?php

namespace App\Imports;

use App\Models\InvoiceMeta;
use Maatwebsite\Excel\Concerns\ToModel;

class InvoiceMetaImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new InvoiceMeta([
            //
        ]);
    }
}
