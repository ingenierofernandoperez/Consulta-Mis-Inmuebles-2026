<?php

namespace App\Exports;

use App\Models\Form;
use Maatwebsite\Excel\Concerns\FromCollection;

class FormExport implements FromCollection
{
    public function collection()
    {
        return Form::all();
    }
}
