<?php

namespace App\Imports;

use App\Models\Notification;
use Maatwebsite\Excel\Concerns\ToModel;

class NotificationImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Notification([
            //
        ]);
    }
}
