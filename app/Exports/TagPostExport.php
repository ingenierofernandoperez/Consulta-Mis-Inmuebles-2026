<?php

namespace App\Exports;

use App\Models\TagPost;
use Maatwebsite\Excel\Concerns\FromCollection;

class TagPostExport implements FromCollection
{
    public function collection()
    {
        return TagPost::all();
    }
}
