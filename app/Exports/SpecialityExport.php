<?php

namespace App\Exports;

use App\Models\Speciality;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SpecialityExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Speciality::withCount('users')->orderBy('name')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Especialidad', 'Descripción', 'Estado', 'Usuarios Asignados', 'Creada'];
    }

    public function map($speciality): array
    {
        return [
            $speciality->id,
            $speciality->name,
            trim(strip_tags(html_entity_decode((string) $speciality->description))),
            ($speciality->active ?? 'Si') === 'Si' ? 'Activa' : 'Inactiva',
            (int) ($speciality->users_count ?? 0),
            $speciality->created_at ? $speciality->created_at->format('Y-m-d') : '',
        ];
    }
}
