<?php

namespace App\Exports;

use App\Models\CommentPost;
use Maatwebsite\Excel\Concerns\FromCollection;

class CommentPostExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return CommentPost::all();
    }
}
