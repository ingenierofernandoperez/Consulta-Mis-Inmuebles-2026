<?php

namespace App\Imports;

use App\Models\Speciality;
use Maatwebsite\Excel\Concerns\ToModel;

class SpecialityImport implements ToModel
{
    public function model(array $row)
    {
        Speciality::ensureSchemaReady();

        // Soporta filas [id, name, description, active] o [name, description]
        $col0 = isset($row[0]) ? trim((string) $row[0]) : '';
        $col1 = isset($row[1]) ? trim((string) $row[1]) : '';
        $col2 = isset($row[2]) ? trim((string) $row[2]) : '';
        $col3 = isset($row[3]) ? trim((string) $row[3]) : '';

        if ($col0 === '' && $col1 === '') {
            return null;
        }

        // Saltar encabezados comunes
        $firstLower = mb_strtolower($col0, 'UTF-8');
        $secondLower = mb_strtolower($col1, 'UTF-8');
        if (in_array($firstLower, ['id', 'nombre', 'name', 'especialidad'], true)
            || in_array($secondLower, ['nombre', 'name', 'especialidad'], true)) {
            return null;
        }

        if (ctype_digit($col0) && $col1 !== '') {
            $name = $col1;
            $description = $col2 !== '' ? $col2 : null;
            $active = in_array($col3, ['Si', 'No'], true) ? $col3 : 'Si';
        } else {
            $name = $col0;
            $description = $col1 !== '' ? $col1 : null;
            $active = in_array($col2, ['Si', 'No'], true) ? $col2 : 'Si';
        }

        if ($name === '') {
            return null;
        }

        return Speciality::updateOrCreate(
            ['name' => $name],
            ['description' => $description, 'active' => $active]
        );
    }
}
