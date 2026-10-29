<?php

namespace App\Exports;

use App\Models\SocialNetwork;
use Maatwebsite\Excel\Concerns\FromCollection;

class SocialNetworkExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return SocialNetwork::all();
    }
}
