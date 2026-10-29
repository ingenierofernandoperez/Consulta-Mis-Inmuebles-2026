<?php

namespace App\Imports;

use App\Models\TypeInvoice;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeInvoiceImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeInvoice([
            //
        ]);
    }
}
