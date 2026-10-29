<?php

namespace App\Exports;

use App\Models\TagPost;
use Maatwebsite\Excel\Concerns\FromCollection;

class TagPostExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TagPost::all();
    }
}
