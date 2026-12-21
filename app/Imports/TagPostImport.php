<?php

namespace App\Imports;

use App\Models\TagPost;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;

class TagPostImport implements ToModel
{
    public function model(array $row)
    {
        $name = trim((string) ($row[0] ?? ''));
        if ($name === '' || in_array(strtolower($name), ['name', 'nombre', 'etiqueta'], true)) {
            return null;
        }
        return new TagPost([
            'name' => $name,
            'slug' => Str::slug($name, '-'),
            'active' => 'Si',
        ]);
    }
}
