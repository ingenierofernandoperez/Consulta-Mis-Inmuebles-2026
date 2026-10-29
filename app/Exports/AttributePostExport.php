<?php

namespace App\Exports;

use App\Models\AttributePost;
use Maatwebsite\Excel\Concerns\FromCollection;

class AttributePostExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return AttributePost::all();
    }
}
