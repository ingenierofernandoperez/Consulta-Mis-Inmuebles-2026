<?php

namespace App\Exports;
use App\Models\Glossary;
use Maatwebsite\Excel\Concerns\FromCollection;

class GlossaryExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Glossary::all();
    }
}
