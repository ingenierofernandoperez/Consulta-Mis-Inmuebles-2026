<?php

namespace App\Imports;

use App\Models\Swap;
use Maatwebsite\Excel\Concerns\ToModel;

class SwapImport implements ToModel
{
    public function model(array $row)
    {
        if (empty($row[0]) || strtolower(trim((string) $row[0])) === 'name') {
            return null;
        }
        return new Swap([
            'name' => trim((string) $row[0]),
        ]);
    }
}
