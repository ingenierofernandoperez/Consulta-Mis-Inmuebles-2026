<?php

namespace App\Imports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\ToModel;

class SaleImport implements ToModel
{
    public function model(array $row)
    {
        if (empty($row[0]) || strtolower(trim((string) $row[0])) === 'name') {
            return null;
        }
        return new Sale([
            'name' => trim((string) $row[0]),
        ]);
    }
}
