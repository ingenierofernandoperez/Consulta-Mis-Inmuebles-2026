<?php

namespace App\Exports;

use App\Models\Bank;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BankExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        Bank::ensureSchemaReady();
        return Bank::orderBy('name', 'ASC')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Codigo ACH/PSE',
            'Tipo Entidad',
            'Sitio Web',
            'Activo',
            'Descripcion',
        ];
    }

    public function map($bank): array
    {
        return [
            $bank->id,
            $bank->name,
            $bank->code ?? '',
            $bank->entity_type ?? 'Banco',
            $bank->website ?? '',
            $bank->active ?? 'Si',
            $bank->description ?? '',
        ];
    }
}
