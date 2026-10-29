<?php

namespace App\Imports;

use App\Models\TypeNotification;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeNotificationImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TypeNotification([
            //
        ]);
    }
}
