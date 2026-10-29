<?php

namespace App\Exports;

use App\Models\TypeDocument;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeDocumentExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeDocument::all();
    }
}
