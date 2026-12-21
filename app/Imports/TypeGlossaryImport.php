<?php

namespace App\Imports;

use App\Models\TypeGlossary;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;

class TypeGlossaryImport implements ToModel
{
    public function model(array $row)
    {
        $name = trim((string) ($row[0] ?? ''));
        if ($name === '' || in_array(strtolower($name), ['name', 'nombre', 'tipo'], true)) {
            return null;
        }
        return new TypeGlossary([
            'name' => $name,
            'slug' => Str::slug($name, '-'),
            'active' => 'Si',
        ]);
    }
}
