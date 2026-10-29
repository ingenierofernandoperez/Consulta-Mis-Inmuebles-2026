<?php

namespace App\Exports;

use App\Models\TypeInvoice;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeInvoiceExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeInvoice::all();
    }
}
