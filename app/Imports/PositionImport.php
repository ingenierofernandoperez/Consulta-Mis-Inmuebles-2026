<?php

namespace App\Imports;

use App\Models\Position;
use Maatwebsite\Excel\Concerns\ToModel;

class PositionImport implements ToModel
{
    public function model(array $row)
    {
        Position::ensureSchemaReady();

        // Soportar tanto [name, area, description, active] como [id, name, slug, description]
        $col0 = trim((string) ($row[0] ?? ''));
        $col1 = trim((string) ($row[1] ?? ''));

        // Ignorar encabezados o filas vacías
        $low0 = mb_strtolower($col0, 'UTF-8');
        $low1 = mb_strtolower($col1, 'UTF-8');
        if ($col0 === '' && $col1 === '') {
            return null;
        }
        if (in_array($low0, ['id', 'cargo', 'nombre', 'name', 'position'], true) || in_array($low1, ['cargo', 'nombre', 'name'], true)) {
            return null;
        }

        if (ctype_digit($col0) && $col1 !== '') {
            $name = $col1;
            $area = trim((string) ($row[2] ?? 'Comercial e Inmobiliaria')) ?: 'Comercial e Inmobiliaria';
            $desc = trim((string) ($row[3] ?? ''));
            $activeRaw = trim((string) ($row[4] ?? 'Si'));
        } else {
            $name = $col0;
            $area = trim((string) ($row[1] ?? 'Comercial e Inmobiliaria')) ?: 'Comercial e Inmobiliaria';
            $desc = trim((string) ($row[2] ?? ''));
            $activeRaw = trim((string) ($row[3] ?? 'Si'));
        }

        if ($name === '') {
            return null;
        }

        $active = in_array(mb_strtolower($activeRaw, 'UTF-8'), ['no', 'inactivo', '0', 'false'], true) ? 'No' : 'Si';

        $candidate = [
            'name' => $name,
            'slug' => Position::generateUniqueSlug($name),
            'area' => $area,
            'hierarchy_order' => 50,
            'description' => $desc !== '' ? $desc : null,
            'active' => $active,
        ];
        $safe = array_intersect_key($candidate, array_flip(Position::tableColumns()));

        $existing = Position::withTrashed()->where('name', $name)->first();
        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }
            $existing->update($safe);
            return null;
        }

        return new Position($safe);
    }
}
