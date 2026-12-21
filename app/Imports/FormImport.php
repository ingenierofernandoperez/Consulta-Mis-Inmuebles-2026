<?php

namespace App\Imports;

use App\Models\Form;
use Maatwebsite\Excel\Concerns\ToModel;

class FormImport implements ToModel
{
    public function model(array $row)
    {
        $name = trim((string) ($row[0] ?? ''));
        if ($name === '' || in_array(strtolower($name), ['name', 'nombre', 'formulario'], true)) {
            return null;
        }
        return new Form([
            'name' => $name,
            'symbol' => trim((string) ($row[1] ?? '')) ?: null,
            'active' => 'Si',
        ]);
    }
}
