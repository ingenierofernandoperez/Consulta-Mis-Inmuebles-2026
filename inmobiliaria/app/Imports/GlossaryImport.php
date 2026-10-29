<?php

namespace App\Imports;

use App\Models\Glossary;
use Maatwebsite\Excel\Concerns\ToModel;

class GlossaryImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Glossary([
            'name' => $row[0],
            'slug' => $row[1],
            'type_glossary_id' => $row[2],
            'font' => $row[3],
            'link' => $row[4],
            'useful' => $row[5],
            'description' => $row[6],
            'active' => $row[7],
        ]);
    }
}
