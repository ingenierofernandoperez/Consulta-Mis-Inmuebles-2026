<?php

namespace App\Exports;

use App\Models\TypeNotification;
use Maatwebsite\Excel\Concerns\FromCollection;

class TypeNotificationExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return TypeNotification::all();
    }
}
