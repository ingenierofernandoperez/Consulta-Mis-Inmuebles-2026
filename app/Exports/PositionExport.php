<?php

namespace App\Exports;

use App\Models\Position;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PositionExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        Position::ensureSchemaReady();
        return Position::withCount('users')
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Cargo',
            'Área Organizacional',
            'Orden Jerárquico',
            'Descripción',
            'Usuarios Asignados',
            'Estado',
            'Fecha Registro',
        ];
    }

    public function map($position): array
    {
        return [
            $position->id,
            $position->name,
            $position->area ?: 'General',
            $position->hierarchy_order ?? 50,
            trim(strip_tags(html_entity_decode((string) $position->description))),
            (int) ($position->users_count ?? 0),
            ($position->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo',
            $position->created_at ? $position->created_at->format('Y-m-d H:i') : '',
        ];
    }
}
