<?php

namespace App\Exports;

use App\Models\InvoiceMeta;
use Maatwebsite\Excel\Concerns\FromCollection;

class InvoiceMetaExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return InvoiceMeta::all();
    }
}
